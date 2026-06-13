<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIKMP') — Koperasi Desa Jajar</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-gray-50 font-sans text-gray-900 antialiased flex h-screen overflow-hidden" x-data="{ sidebarOpen: true, mobileMenu: false }">

    {{-- Mobile overlay --}}
    <div x-show="mobileMenu" x-transition:enter="transition-opacity ease-out duration-300" x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-in duration-200"
         x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-30 bg-black/50 lg:hidden" @click="mobileMenu = false" x-cloak></div>

    {{-- Sidebar --}}
    @php
        $role = $authUser['role'] ?? '';
        $roleColors = match($role) {
            'ADMIN_SISTEM' => ['bg' => 'bg-red-600', 'text' => 'text-red-600', 'bgLight' => 'bg-red-50', 'hover' => 'hover:bg-red-50', 'border' => 'border-red-600', 'badge' => 'bg-red-100 text-red-700'],
            'ADMIN_GUDANG' => ['bg' => 'bg-purple-600', 'text' => 'text-purple-600', 'bgLight' => 'bg-purple-50', 'hover' => 'hover:bg-purple-50', 'border' => 'border-purple-600', 'badge' => 'bg-purple-100 text-purple-700'],
            'KASIR' => ['bg' => 'bg-blue-600', 'text' => 'text-blue-600', 'bgLight' => 'bg-blue-50', 'hover' => 'hover:bg-blue-50', 'border' => 'border-blue-600', 'badge' => 'bg-blue-100 text-blue-700'],
            'OWNER_PENGAWAS' => ['bg' => 'bg-emerald-600', 'text' => 'text-emerald-600', 'bgLight' => 'bg-emerald-50', 'hover' => 'hover:bg-emerald-50', 'border' => 'border-emerald-600', 'badge' => 'bg-emerald-100 text-emerald-700'],
            default => ['bg' => 'bg-gray-600', 'text' => 'text-gray-600', 'bgLight' => 'bg-gray-50', 'hover' => 'hover:bg-gray-50', 'border' => 'border-gray-600', 'badge' => 'bg-gray-100 text-gray-700'],
        };
        $roleLabel = match($role) {
            'ADMIN_SISTEM' => 'Admin Sistem',
            'ADMIN_GUDANG' => 'Admin Gudang',
            'KASIR' => 'Kasir',
            'OWNER_PENGAWAS' => 'Owner/Pengawas',
            default => 'User',
        };
    @endphp

    <aside :class="{
        'translate-x-0': mobileMenu,
        '-translate-x-full': !mobileMenu,
        'lg:w-64 lg:translate-x-0': sidebarOpen,
        'lg:w-0 lg:-translate-x-full lg:opacity-0 lg:overflow-hidden lg:border-r-0': !sidebarOpen
    }"
           class="fixed inset-y-0 left-0 z-40 w-64 transform transition-all duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-auto flex flex-col border-r border-gray-200 bg-white flex-shrink-0">
        {{-- Logo Header --}}
        <div class="{{ $roleColors['bg'] }} px-5 py-5">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('assets/images/sikmp_white.png') }}" class="h-10 w-10 object-contain" alt="Logo">
                    <span class="text-white font-bold text-lg select-none">SIKMP</span>
                </div>
                <button @click="mobileMenu = false" class="lg:hidden text-white/80 hover:text-white p-1 rounded-lg hover:bg-white/10 focus:outline-none">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="mt-4 flex items-center gap-2">
                <div class="h-8 w-8 rounded-full bg-white/20 flex items-center justify-center">
                    <svg class="h-4 w-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-medium text-white truncate">{{ $authUser['name'] ?? 'User' }}</p>
                </div>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 overflow-y-auto sidebar-scroll px-3 py-4 space-y-1">
            @if($role === 'ADMIN_SISTEM')
                @include('partials.nav-admin')
            @elseif($role === 'ADMIN_GUDANG')
                @include('partials.nav-gudang')
            @elseif($role === 'KASIR')
                @include('partials.nav-kasir')
            @elseif($role === 'OWNER_PENGAWAS')
                @include('partials.nav-owner')
            @endif
        </nav>

        {{-- Logout --}}
        <div class="border-t border-gray-200 p-3">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-red-50 hover:text-red-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content --}}
    <div class="flex flex-1 flex-col overflow-y-auto bg-gray-50 lg:ml-0">
        {{-- Top Bar --}}
        <header class="sticky top-0 z-20 flex h-16 shrink-0 items-center gap-4 border-b border-gray-200 bg-white/80 px-4 backdrop-blur-lg sm:px-6">
            {{-- Mobile hamburger --}}
            <button @click="mobileMenu = !mobileMenu" class="lg:hidden rounded-lg p-2 text-gray-500 hover:bg-gray-100 focus:outline-none">
                <svg class="h-6 w-6 text-gray-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            
            {{-- Desktop hamburger --}}
            <button @click="sidebarOpen = !sidebarOpen" class="hidden lg:block rounded-lg p-2 text-gray-500 hover:bg-gray-100 focus:outline-none">
                <svg class="h-6 w-6 text-gray-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            {{-- Title, logo and subtitle section --}}
            <div class="flex items-center gap-3 select-none">
                <img src="{{ asset('assets/images/sikmp_red.png') }}" 
                     :class="sidebarOpen ? 'lg:hidden' : 'lg:block'"
                     class="h-8 w-8 object-contain transition-all duration-300" alt="Logo">
                <div>
                    <h2 class="text-base font-bold text-gray-900 leading-tight">@yield('page-title', 'Dashboard')</h2>
                    <p :class="sidebarOpen ? 'lg:hidden' : 'lg:block'"
                       class="text-[10px] text-gray-500 transition-all duration-300">Koperasi Merah Putih</p>
                </div>
            </div>

            <div class="ml-auto flex items-center gap-3">
                <span class="hidden md:block text-sm font-semibold text-gray-800">{{ $authUser['name'] ?? 'User' }}</span>
                <span class="hidden sm:inline-flex items-center rounded-full {{ $roleColors['badge'] }} px-3 py-1 text-xs font-medium">{{ $roleLabel }}</span>
                <div class="h-8 w-8 rounded-full {{ $roleColors['bg'] }} flex items-center justify-center text-white text-sm font-bold">
                    {{ strtoupper(substr($authUser['name'] ?? 'U', 0, 1)) }}
                </div>
            </div>
        </header>

        {{-- Flash Messages --}}
        @if(session('success') || session('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" x-transition
             class="mx-4 mt-4 sm:mx-6">
            @if(session('success'))
                <div class="rounded-lg bg-emerald-50 border border-emerald-200 p-4 flex items-center gap-3">
                    <svg class="h-5 w-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p class="text-sm text-emerald-700">{{ session('success') }}</p>
                </div>
            @endif
            @if(session('error'))
                <div class="rounded-lg bg-red-50 border border-red-200 p-4 flex items-center gap-3">
                    <svg class="h-5 w-5 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p class="text-sm text-red-700">{{ session('error') }}</p>
                </div>
            @endif
        </div>
        @endif

        {{-- Page Content --}}
        <main class="flex-1 p-4 sm:p-6">
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>