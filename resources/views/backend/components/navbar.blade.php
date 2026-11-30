<header class="flex items-center justify-between px-6 py-4 bg-white border-b border-gray-100 shadow-sm">

    {{-- Sidebar toggle (mobile) --}}
    <button @click="sidebarOpen = !sidebarOpen"
            class="text-gray-500 hover:text-gray-700 transition-colors lg:hidden"
            aria-label="Buka navigasi sidebar">
        <x-lucide-menu class="w-6 h-6" />
    </button>

    {{-- Spacer for desktop alignment --}}
    <div class="hidden lg:block"></div>

    {{-- Greeting / Admin info --}}
    <p class="text-sm md:text-base text-gray-500">
        Selamat datang, <span class="font-semibold text-gray-700">{{ (auth()->user() ? auth()->user()->name : 'Admin') }}</span>
    </p>

</header>
