<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — Daarul Qur'an Al-Jannah</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="admin-panel bg-gray-50 font-sans text-base text-gray-800 antialiased" x-data="{ sidebarOpen: window.innerWidth >= 1024 }">

    <div class="flex h-screen overflow-hidden">

        {{-- Mobile Backdrop --}}
        <div x-show="sidebarOpen"
             @click="sidebarOpen = false"
             x-transition:enter="transition-opacity duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-black/30 z-30 lg:hidden"
             aria-hidden="true">
        </div>

        {{-- Sidebar --}}
        @include('backend.components.sidebar')

        {{-- Main area --}}
        <div class="flex flex-col flex-1 min-w-0 overflow-hidden">

            {{-- Topbar --}}
            @include('backend.components.navbar')

            {{-- Content --}}
            <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-10">
                @if(session('success'))
                    <div x-data="{ show: true }"
                         x-show="show"
                         x-init="setTimeout(() => show = false, 5000)"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100 transform scale-100"
                         x-transition:leave-end="opacity-0 transform scale-95"
                         class="mb-5 flex items-center justify-between gap-3 rounded-xl bg-emerald-50 border border-emerald-200 px-5 py-4 text-base text-emerald-800"
                         role="alert">
                        <div class="flex items-center gap-3">
                            <x-lucide-check-circle class="w-5 h-5 shrink-0 text-emerald-600" />
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button"
                                @click="show = false"
                                class="text-emerald-600 hover:text-emerald-800 transition-colors p-1 rounded-lg hover:bg-emerald-100/50"
                                aria-label="Tutup notifikasi">
                            <x-lucide-x class="w-5 h-5" />
                        </button>
                    </div>
                @endif
                @if(session('error'))
                    <div x-data="{ show: true }"
                         x-show="show"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100 transform scale-100"
                         x-transition:leave-end="opacity-0 transform scale-95"
                         class="mb-5 flex items-center justify-between gap-3 rounded-xl bg-red-50 border border-red-200 px-5 py-4 text-base text-red-800"
                         role="alert">
                        <div class="flex items-center gap-3">
                            <x-lucide-alert-circle class="w-5 h-5 shrink-0 text-red-600" />
                            <span>{{ session('error') }}</span>
                        </div>
                        <button type="button"
                                @click="show = false"
                                class="text-red-600 hover:text-red-800 transition-colors p-1 rounded-lg hover:bg-red-100/50"
                                aria-label="Tutup notifikasi">
                            <x-lucide-x class="w-5 h-5" />
                        </button>
                    </div>
                @endif
                @yield('content')
            </main>

            {{-- Footer --}}
            @include('backend.components.footer')

        </div>
    </div>

    @stack('scripts')
</body>
</html>
