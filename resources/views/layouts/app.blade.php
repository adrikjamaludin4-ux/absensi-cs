<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Presensi Cleaning Service')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 antialiased" @yield('body_attrs')>

<div class="min-h-screen lg:flex">
    <!-- Backdrop Mobile -->
    <div id="sidebarBackdrop"
         onclick="closeSidebar()"
         class="fixed inset-0 z-30 hidden bg-slate-900/50 backdrop-blur-xs lg:hidden"></div>

    <!-- Sidebar -->
    <aside id="appSidebar"
           class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-blue-900 text-white transition-transform duration-200 ease-in-out lg:sticky lg:top-0 lg:h-screen lg:translate-x-0 lg:shrink-0">
        @if(auth()->user()->role === 'admin')
            @include('layouts.partials.sidebar-admin')
        @else
            @include('layouts.partials.sidebar-cs')
        @endif
    </aside>

    <!-- Konten Utama -->
    <div class="flex min-w-0 flex-1 flex-col">
        @include('layouts.partials.navbar')

        <main class="flex-1">
            @yield('content')
        </main>
    </div>
</div>

<script>
    function openSidebar() {
        document.getElementById('appSidebar')?.classList.remove('-translate-x-full');
        document.getElementById('sidebarBackdrop')?.classList.remove('hidden');
    }

    function closeSidebar() {
        document.getElementById('appSidebar')?.classList.add('-translate-x-full');
        document.getElementById('sidebarBackdrop')?.classList.add('hidden');
    }
</script>
@stack('scripts')
</body>
</html>
