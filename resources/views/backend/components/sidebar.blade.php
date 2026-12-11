<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <a href="{{ route('dashboard') }}" class="brand-link dq-brand">
        <span class="dq-brand__logo">
            <img src="{{ asset('images/logo2.png') }}" alt="Logo" onerror="this.style.display='none'">
        </span>
        <span class="brand-text dq-brand__text">
            <strong>Daarul Qur'an Al-Jannah</strong>
            <small>Dashboard Admin</small>
        </span>
    </a>

    <div class="sidebar">

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                role="menu"
                data-accordion="false">

                <!-- ================= HOME ================= -->
                @php
                    $homeMenu =
                        request()->routeIs('admin.carousel.*') ||
                        request()->routeIs('admin.benefit.*') ||
                        request()->routeIs('admin.benefit-image.*') ||
                        request()->routeIs('admin.curiculum-section.*') ||
                        request()->routeIs('admin.curiculum-item.*') ||
                        request()->routeIs('admin.extracurriculars.*') ||
                        request()->routeIs('admin.extracurricular-categories.*') ||
                        request()->routeIs('admin.character-section.*') ||
                        request()->routeIs('admin.character-carousel.*') ||
                        request()->routeIs('admin.stats.*') ||
                        request()->routeIs('admin.organisasi-santri.*');
                @endphp

                <li class="nav-item has-treeview {{ $homeMenu ? 'menu-open' : '' }}">

                    <a href="#"
                    class="nav-link {{ $homeMenu ? 'active' : '' }}">

                        <i class="nav-icon fas fa-home"></i>

                        <p>
                            Beranda
                            <i class="right fas fa-angle-right"></i>
                        </p>

                    </a>

                    <ul class="nav nav-treeview">

                        {{-- Carousel --}}
                        <li class="nav-item">

                            <a href="{{ route('admin.carousel.index') }}"
                            class="nav-link {{ request()->routeIs('admin.carousel.*') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Banner Beranda</p>

                            </a>

                        </li>

                        {{-- Benefit --}}
                        <li class="nav-item">

                            <a href="{{ route('admin.benefit.index') }}"
                            class="nav-link {{
                                    request()->routeIs('admin.benefit.*') ||
                                    request()->routeIs('admin.benefit-image.*')
                                        ? 'active'
                                        : ''
                            }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Keunggulan Pesantren</p>

                            </a>

                        </li>

                        {{-- Pendidikan --}}
                        <li class="nav-item">

                            <a href="{{ route('admin.curiculum-section.index') }}"
                            class="nav-link {{ request()->routeIs('admin.curiculum-section.*') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Pendidikan</p>

                            </a>

                        </li>

                        {{-- Ekskul --}}
                        <li class="nav-item has-treeview {{ request()->routeIs('admin.extracurriculars.*') || request()->routeIs('admin.extracurricular-categories.*') ? 'menu-open' : '' }}">

                            <a href="#" class="nav-link {{ request()->routeIs('admin.extracurriculars.*') || request()->routeIs('admin.extracurricular-categories.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-running"></i>
                                <p>
                                    Daftar Ektrakurikuler
                                    <i class="right fas fa-angle-right"></i>
                                </p>
                            </a>

                            <ul class="nav nav-treeview">
                                
                                <li class="nav-item">
                                    <a href="{{ route('admin.extracurricular-categories.index') }}"
                                    class="nav-link {{ request()->routeIs('admin.extracurricular-categories.*') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Kategori Ekskul</p>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="{{ route('admin.extracurriculars.index') }}"
                                    class="nav-link {{ request()->routeIs('admin.extracurriculars.*') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Data Ekskul</p>
                                    </a>
                                </li>

                            </ul>
                        </li>

                        {{-- Karakter --}}
                        <li class="nav-item">

                            <a href="{{ route('admin.character-section.index') }}"
                            class="nav-link {{ request()->routeIs('admin.character-section.*') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Karakter</p>

                            </a>

                        </li>

                        {{-- Statistik --}}
                        <li class="nav-item">

                            <a href="{{ route('admin.stats.index') }}"
                            class="nav-link {{ request()->routeIs('admin.stats.*') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Angka Capaian</p>

                            </a>

                        </li>

                        {{-- Organisasi --}}
                        <li class="nav-item">

                            <a href="{{ route('admin.organisasi-santri.index') }}"
                            class="nav-link {{ request()->routeIs('admin.organisasi-santri.*') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Organisasi</p>

                            </a>

                        </li>

                    </ul>

                </li>

                <!-- ================= PROFIL ================= -->
                 @php
                    $sejarahMenu =
                        request()->routeIs('admin.sejarah.*') ||
                        request()->routeIs('admin.sejarah-images.*');
                @endphp
                <li class="nav-item has-treeview
                    {{ $sejarahMenu ? 'menu-open' : '' }}">

                    <a href="#"
                       class="nav-link
                       {{ $sejarahMenu ? 'active' : '' }}">

                        <i class="nav-icon fas fa-user"></i>

                        <p>
                            Profil
                            <i class="right fas fa-angle-right"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="{{ route('admin.sejarah.index') }}"
                               class="nav-link {{ request()->routeIs('admin.sejarah.*') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Sejarah</p>
                            </a>
                        </li>

                    </ul>
                </li>

                <!-- ================= NEWS ================= -->
                @php
                    $newsMenu =
                        request()->routeIs('admin.berita.*') ||
                        request()->routeIs('admin.info-akademik.*') ||
                        request()->routeIs('admin.info-santri.*') ||
                        request()->routeIs('admin.alumni.*');
                @endphp
                <li class="nav-item has-treeview {{ $newsMenu ? 'menu-open' : '' }}">

                    <a href="#" class="nav-link {{ $newsMenu ? 'active' : '' }}">
                        <i class="nav-icon fas fa-newspaper"></i>
                        <p>
                            Berita & Informasi
                            <i class="right fas fa-angle-right"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">

                        {{-- Berita --}}
                        <li class="nav-item">
                            <a href="{{ route('admin.berita.index') }}"
                            class="nav-link {{ request()->routeIs('admin.berita.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Berita Pilihan</p>
                            </a>
                        </li>

                        {{-- Info Akademik (sub-treeview) --}}
                        @php
                            $infoAkademikMenu = request()->routeIs('admin.info-akademik.*');
                        @endphp
                        <li class="nav-item">
                            <a href="{{ route('admin.info-akademik.index') }}"
                            class="nav-link {{ request()->routeIs('admin.info-akademik.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Info Akademik</p>
                            </a>
                        </li>

                        {{-- Info Santri (placeholder) --}}
                        <li class="nav-item">
                            <a href="{{ route('admin.info-santri.index') }}"
                            class="nav-link {{ request()->routeIs('admin.info-santri.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Info Santri</p>
                            </a>
                        </li>

                        {{-- Info Alumni (placeholder) --}}
                        <li class="nav-item">
                            <a href="{{ route('admin.alumni.index') }}"
                            class="nav-link {{ request()->routeIs('admin.alumni.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Info Alumni</p>
                            </a>
                        </li>

                    </ul>
                </li>

                <!-- ================= GALERI ================= -->
                <li class="nav-item has-treeview">
                    <a href="{{ route('admin.galeri.index') }}"
                        class="nav-link {{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-image"></i>

                        <p>
                            Galeri
                        </p>
                    </a>
                </li>

                <!-- ================= PRODUK ================= -->
                <li class="nav-item has-treeview">
                    <a href="{{ route('admin.produk.index') }}" class="nav-link {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-shopping-cart"></i>

                        <p>
                            Produk
                        </p>
                    </a>
                </li>

                <!-- ================= PENDAFTARAN ================= -->
                <li class="nav-item has-treeview">
                    <a href="{{ route('admin.pendaftaran.index') }}" class="nav-link {{ request()->routeIs('admin.pendaftaran.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-user-plus"></i>

                        <p>
                            Pendaftaran
                        </p>
                    </a>
                </li>

                <!-- ================= DONASI ================= -->
                @php
                    $donasiMenu =
                        request()->routeIs('admin.carousel-donasi.*') ||
                        request()->routeIs('admin.kategori-donasi.*') ||
                        request()->routeIs('admin.program-donasi.*') ||
                        request()->routeIs('admin.donasi.*');
                @endphp
                <li class="nav-item has-treeview {{ $donasiMenu ? 'menu-open' : '' }}">

                    <a href="#" class="nav-link {{ $donasiMenu ? 'active' : '' }}">

                        <i class="nav-icon fas fa-donate"></i>

                        <p>
                            Donasi
                            <i class="right fas fa-angle-right"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="{{ route('admin.carousel-donasi.index') }}"
                            class="nav-link {{ request()->routeIs('admin.carousel-donasi.*') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Banner Donasi</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.kategori-donasi.index') }}"
                            class="nav-link {{ request()->routeIs('admin.kategori-donasi.*') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Jenis Donasi</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.program-donasi.index') }}"
                            class="nav-link {{ request()->routeIs('admin.program-donasi.*') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Program Donasi</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.donasi.program') }}"
                            class="nav-link {{ request()->routeIs('admin.donasi.program') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Donasi Per Program</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.donasi.non-program') }}"
                            class="nav-link {{ request()->routeIs('admin.donasi.non-program') ? 'active' : '' }}">

                                <i class="far fa-circle nav-icon"></i>
                                <p>Donasi Umum</p>
                            </a>
                        </li>

                    </ul>
                </li>

                <!-- ================= PENGUNJUNG WEB ================= -->
                <li class="nav-item">
                    <a href="{{ route('admin.visitors.index') }}"
                    class="nav-link {{ request()->routeIs('admin.visitors.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-chart-line"></i>
                        <p>
                            Statistik Pengunjung
                        </p>
                    </a>
                </li>

            </ul>
        </nav>

    </div>

    <!-- ================= VERSION DI POJOK KIRI BAWAH SIDEBAR ================= -->
    <div class="sidebar-version-box">
        <span id="easterEggTrigger" class="version-trigger" title="Developer Access">
            <i class="fas fa-code-branch mr-1 text-warning"></i> Version <b>1.1.0</b>
        </span>
        <span class="system-code">DQ-SYS</span>
    </div>

</aside>

<style>
    /* Saat sub-menu terbuka, putar panah > 90 derajat ke bawah */
    .nav-sidebar .menu-open > .nav-link i.right,
    .nav-sidebar .menu-is-opening > .nav-link i.right {
        transform: rotate(90deg) !important;
        transition: transform 0.25s ease;
    }

    .sidebar-version-box {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        z-index: 100;
        height: 38px;
        padding: 8px 16px;
        border-top: 1px solid rgba(244, 196, 48, 0.22); /* Garis emas tipis khas Daqu */
        background: rgba(40, 5, 8, 0.95); /* Maroon gelap pekat */
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    /* Beri ruang di menu terbawah agar tidak tertutup */
    .dq-admin .main-sidebar .sidebar {
        padding-bottom: 45px !important;
    }

    .version-trigger {
        cursor: pointer;
        user-select: none;
        font-size: 11px;
        color: rgba(253, 249, 240, 0.65);
        transition: all 0.2s ease;
    }
    .version-trigger:hover {
        color: #f4c430; /* Emas pas dihover */
    }
    .system-code {
        font-size: 10px;
        color: rgba(253, 249, 240, 0.3);
        letter-spacing: 0.5px;
    }

    /* Saat sub-menu terbuka, putar panah > 90 derajat ke bawah */
    .nav-sidebar .menu-open > .nav-link i.right,
    .nav-sidebar .menu-is-opening > .nav-link i.right {
        transform: rotate(90deg) !important;
        transition: transform 0.25s ease;
    }
</style>

{{-- Script Klik 5x & Pop-up Sandi --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const trigger = document.getElementById('easterEggTrigger');
    if (trigger) {
        let count = 0;
        let timer = null;

        trigger.addEventListener('click', function () {
            count++;
            clearTimeout(timer);

            timer = setTimeout(() => {
                count = 0;
            }, 2500);

            if (count >= 5) {
                count = 0;

                Swal.fire({
                    title: '🔒 Developer Access',
                    text: 'Masukkan sandi pengembang untuk membuka System Maintenance:',
                    input: 'password',
                    inputPlaceholder: 'Ketik sandi rahasia...',
                    showCancelButton: true,
                    confirmButtonText: 'Verifikasi & Buka',
                    cancelButtonText: 'Batal',
                    buttonsStyling: false,
                    customClass: {
                        confirmButton: 'btn btn-primary px-4 py-2 font-weight-bold mr-2',
                        cancelButton: 'btn btn-secondary px-4 py-2 font-weight-bold'
                    },
                    preConfirm: (secret) => {
                        if (!secret) {
                            Swal.showValidationMessage('Sandi tidak boleh kosong!');
                            return false;
                        }

                        return fetch("{{ route('admin.artisan.verify') }}", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": "{{ csrf_token() }}"
                            },
                            body: JSON.stringify({ secret: secret })
                        })
                        .then(response => {
                            if (!response.ok) {
                                return response.json().then(err => { throw new Error(err.message || 'Sandi salah!'); });
                            }
                            return response.json();
                        })
                        .catch(error => {
                            Swal.showValidationMessage(error.message);
                        });
                    }
                }).then((result) => {
                    if (result.isConfirmed && result.value && result.value.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Sandi Cocok!',
                            text: 'Membuka System Maintenance Utility...',
                            showConfirmButton: false,
                            timer: 1000
                        }).then(() => {
                            window.location.href = result.value.redirect;
                        });
                    }
                });
            }
        });
    }
});
</script>