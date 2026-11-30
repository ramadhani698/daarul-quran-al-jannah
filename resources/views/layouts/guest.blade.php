<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Daarul Qur\'an Al-Jannah') }} — Admin</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-panel font-sans text-slate-100 antialiased bg-[#061e22] min-h-screen flex items-center justify-center p-4 sm:p-6 lg:p-8">
    {{-- ponytail: clean two-column layout matching reference screenshot --}}
    <div class="w-full max-w-5xl flex flex-col lg:flex-row items-center justify-center min-h-[500px] gap-8 lg:gap-0">

        {{-- Sisi Kiri: Brand Logo --}}
        <div class="w-full lg:w-1/2 flex items-center justify-center p-6 lg:p-12">
            <div class="flex items-center justify-center">
                <img src="{{ asset('images/logo-daqu.png') }}" alt="Logo Pesantren Daarul Qur'an" class="h-16 sm:h-20 lg:h-24 w-auto brightness-0 invert opacity-95">
            </div>
        </div>

        {{-- Divider vertikal di desktop --}}
        <div class="hidden lg:block w-px h-64 bg-slate-500/30 self-center"></div>

        {{-- Sisi Kanan: Form --}}
        <div class="w-full lg:w-1/2 flex items-center justify-center p-6 lg:p-12">
            <div class="w-full max-w-sm">
                {{ $slot }}
            </div>
        </div>

    </div>
</body>
</html>
