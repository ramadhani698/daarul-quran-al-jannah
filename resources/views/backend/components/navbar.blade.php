@php
    $namaAdmin = auth()->user()->name ?? 'Admin';
@endphp

<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a href="#" class="nav-link" data-widget='pushmenu' aria-label="Buka/tutup menu">
                <i class="fas fa-bars"></i>
            </a>
        </li>

        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ route('dashboard') }}" class="nav-link">Home</a>
        </li>
    </ul>

    <ul class="navbar-nav ml-auto align-items-center">
        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ url('/') }}" target="_blank" rel="noopener" class="nav-link">
                <i class="fas fa-up-right-from-square mr-1"></i> Lihat website
            </a>
        </li>

        <li class="nav-item d-none d-sm-block">
            <div class="dq-user">
                <span class="dq-user__avatar">{{ mb_strtoupper(mb_substr($namaAdmin, 0, 1)) }}</span>
                <span class="d-none d-md-inline">{{ $namaAdmin }}</span>
            </div>
        </li>

        <li class="nav-item">
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm dq-logout">
                    <i class="fas fa-right-from-bracket mr-1"></i> Logout
                </button>
            </form>
        </li>
    </ul>
</nav>