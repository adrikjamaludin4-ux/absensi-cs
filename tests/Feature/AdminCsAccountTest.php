<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminCsAccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_cs_accounts_and_search(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'name' => 'Admin Utama']);
        $otherAdmin = User::factory()->create(['role' => 'admin', 'name' => 'Admin Lainnya']);
        $cs1 = User::factory()->create(['role' => 'cs', 'name' => 'Budi Santoso', 'email' => 'budi@cs.local']);
        $cs2 = User::factory()->create(['role' => 'cs', 'name' => 'Siti Aminah', 'email' => 'siti@cs.local']);

        $response = $this->actingAs($admin)->get(route('admin.cs-accounts.index'));

        $response->assertStatus(200);
        $response->assertSee('Manajemen Akun CS');
        $response->assertSee('Budi Santoso');
        $response->assertSee('Siti Aminah');
        $response->assertDontSee('Admin Lainnya');

        $searchResponse = $this->actingAs($admin)->get(route('admin.cs-accounts.index', ['search' => 'budi']));
        $searchResponse->assertStatus(200);
        $searchResponse->assertSee('Budi Santoso');
        $searchResponse->assertDontSee('Siti Aminah');
    }

    public function test_admin_can_create_cs_account_and_cs_can_login(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.cs-accounts.store'), [
            'name' => 'Petugas Baru',
            'email' => 'petugas.baru@cs.local',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect(route('admin.cs-accounts.index'));
        $response->assertSessionHas('success');

        $created = User::where('email', 'petugas.baru@cs.local')->first();
        $this->assertNotNull($created);
        $this->assertSame('cs', $created->role);
        $this->assertTrue(Hash::check('rahasia123', $created->password));

        // Pastikan akun CS baru bisa login
        auth()->logout();
        $loginResponse = $this->post('/login', [
            'name' => 'Petugas Baru',
            'role' => 'cs',
            'password' => 'rahasia123',
        ]);

        $loginResponse->assertRedirect(route('dashboard.cs', absolute: false));
        $this->assertAuthenticatedAs($created);
    }

    public function test_admin_can_update_cs_account_with_and_without_password(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $cs = User::factory()->create([
            'role' => 'cs',
            'name' => 'Nama Lama',
            'email' => 'lama@cs.local',
            'password' => Hash::make('passwordlama'),
        ]);

        // Update tanpa mengganti password
        $response1 = $this->actingAs($admin)->put(route('admin.cs-accounts.update', $cs), [
            'name' => 'Nama Baru',
            'email' => 'lama@cs.local',
            'password' => '',
            'password_confirmation' => '',
        ]);

        $response1->assertRedirect(route('admin.cs-accounts.index'));
        $response1->assertSessionHas('success');
        $cs->refresh();
        $this->assertSame('Nama Baru', $cs->name);
        $this->assertTrue(Hash::check('passwordlama', $cs->password));

        // Update dengan mengganti password
        $response2 = $this->actingAs($admin)->put(route('admin.cs-accounts.update', $cs), [
            'name' => 'Nama Baru Lagi',
            'email' => 'baru@cs.local',
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ]);

        $response2->assertRedirect(route('admin.cs-accounts.index'));
        $response2->assertSessionHas('success');
        $cs->refresh();
        $this->assertSame('Nama Baru Lagi', $cs->name);
        $this->assertSame('baru@cs.local', $cs->email);
        $this->assertTrue(Hash::check('passwordbaru123', $cs->password));
    }

    public function test_admin_can_delete_cs_account_but_cannot_delete_admin(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $otherAdmin = User::factory()->create(['role' => 'admin']);
        $cs = User::factory()->create(['role' => 'cs']);

        // Proteksi: tidak bisa hapus akun admin
        $forbidden = $this->actingAs($admin)->delete(route('admin.cs-accounts.destroy', $otherAdmin));
        $forbidden->assertStatus(403);
        $this->assertDatabaseHas('users', ['id' => $otherAdmin->id]);

        // Bisa hapus akun CS
        $response = $this->actingAs($admin)->delete(route('admin.cs-accounts.destroy', $cs));
        $response->assertRedirect(route('admin.cs-accounts.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $cs->id]);
    }
}
