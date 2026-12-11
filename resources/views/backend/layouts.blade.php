<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') | Daarul Qur'an Al-Jannah</title>
    <link rel="icon" href="{{ asset('images/logo2-removebg-preview.png') }}">

    <!-- Google Fonts (sama kayak halaman login) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Admin LTE -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <!-- Tema Daqu (HARUS setelah AdminLTE, sebelum @stack('styles')) -->
    <link rel="stylesheet" href="{{ asset('css/admin-daqu.css') }}?v={{ @filemtime(public_path('css/admin-daqu.css')) }}">

    @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed dq-admin">
    @include('backend.components.navbar')

    @include('backend.components.sidebar')

    <div class="content-wrapper p-3">
        @yield('content')
    </div>

    @include('backend.components.footer')
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- AdminLTE -->
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

    <!-- SortableJS -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

    @stack('scripts')

</body>
</html>