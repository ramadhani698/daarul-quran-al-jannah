<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4 text-emerald-400 text-sm" :status="session('status')" />

    {{-- ponytail: typography & form structure faithfully matching reference screenshot --}}
    <div class="mb-8 text-center lg:text-left">
        <h1 class="text-3xl sm:text-4xl font-light text-white tracking-wide">Welcome</h1>
        <p class="text-[11px] font-medium tracking-[0.22em] text-slate-300 uppercase mt-2">
            Please login to admin dashboard.
        </p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   placeholder="USERNAME"
                   class="w-full px-4 py-2.5 bg-white text-gray-800 placeholder:text-gray-400 placeholder:text-xs placeholder:font-medium placeholder:tracking-widest placeholder:uppercase rounded text-sm border-0 focus:ring-2 focus:ring-[#ff5722] focus:outline-none shadow-sm">
            @error('email')
                <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <div class="relative" x-data="{ show: false }">
            <input id="password" :type="show ? 'text' : 'password'" name="password" required autocomplete="current-password"
                   placeholder="PASSWORD"
                   class="w-full pl-4 pr-10 py-2.5 bg-white text-gray-800 placeholder:text-gray-400 placeholder:text-xs placeholder:font-medium placeholder:tracking-widest placeholder:uppercase rounded text-sm border-0 focus:ring-2 focus:ring-[#ff5722] focus:outline-none shadow-sm">
            <button type="button" @click="show = !show"
                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 transition-colors">
                <x-lucide-eye class="w-4 h-4" x-show="!show" />
                <x-lucide-eye-off class="w-4 h-4" x-show="show" />
            </button>
            @error('password')
                <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between pt-1">
            <label class="flex items-center gap-2 cursor-pointer text-xs text-slate-300 hover:text-white">
                <input type="checkbox" name="remember" class="rounded border-slate-600 bg-white/10 text-[#ff5722] focus:ring-0 focus:ring-offset-0">
                <span>Ingat saya</span>
            </label>
        </div>

        <div class="pt-4 flex flex-col items-center">
            <button type="submit" class="w-48 sm:w-56 py-2.5 px-6 bg-[#ff5722] hover:bg-[#f4511e] active:bg-[#e64a19] text-white text-xs font-semibold tracking-widest uppercase rounded shadow transition-all duration-200">
                Login
            </button>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="mt-4 text-[11px] font-medium tracking-widest text-slate-300 hover:text-white uppercase transition-colors">
                    Forgotten Your Password?
                </a>
            @endif
        </div>
    </form>
</x-guest-layout>
