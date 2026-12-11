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
        <span id="easterEggTrigger" class="version-trigger">
            <i class="fas fa-code-branch mr-1"></i> Version <b>1.1.0</b>
        </span>
        <span class="system-code">DQ-SYS</span>
    </div>

</aside>



{{-- ================= MODAL PIN DEVELOPER ================= --}}
<div class="dq-pin-overlay" id="dqPinOverlay" aria-hidden="true">
    <div class="dq-pin-modal" role="dialog" aria-modal="true" aria-labelledby="dqPinTitle">
        <h3 class="dq-pin-title" id="dqPinTitle">Akses System Maintenance</h3>
        <p class="dq-pin-desc">
            Masukkan kode otorisasi 6 digit untuk membuka halaman pemeliharaan sistem:
        </p>

        <div class="dq-pin-boxes" id="dqPinBoxes">
            @for ($i = 0; $i < 6; $i++)
                <input type="password" class="dq-pin-input" maxlength="1"
                        inputmode="numeric" pattern="[0-9]*" autocomplete="off"
                        aria-label="Digit ke-{{ $i + 1 }}">
            @endfor
        </div>

        <p class="dq-pin-error" id="dqPinError"></p>

        <div class="dq-pin-actions">
            <button type="button" class="dq-pin-btn-cancel" id="dqPinCancel">Batal</button>
            <button type="button" class="dq-pin-btn-submit" id="dqPinSubmit">
                <span class="label">Aktifkan</span>
                <span class="dq-pin-spinner"></span>
            </button>
        </div>
    </div>
</div>

<style>
    /* ---------- Version box di bawah sidebar ---------- */
    .dq-admin .main-sidebar .sidebar { padding-bottom: 45px !important; }

    .sidebar-version-box {
        position: absolute;
        left: 0; right: 0; bottom: 0;
        z-index: 100;
        height: 38px;
        padding: 8px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-top: 1px solid rgba(244, 196, 48, .22);
        background: rgba(40, 5, 8, .95);
    }
    .version-trigger {
        cursor: pointer;
        user-select: none;
        font-size: 11px;
        color: rgba(253, 249, 240, .65);
        transition: color .2s ease;
    }
    .version-trigger:hover { color: #f4c430; }
    .system-code {
        font-size: 10px;
        letter-spacing: .5px;
        color: rgba(253, 249, 240, .3);
    }

    /* Panah submenu > berputar ke bawah saat dibuka */
    .nav-sidebar .menu-open > .nav-link i.right,
    .nav-sidebar .menu-is-opening > .nav-link i.right {
        transform: rotate(90deg) !important;
        transition: transform .25s ease;
    }

    /* ---------- Overlay & Modal ---------- */
    .dq-pin-overlay {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(30, 20, 18, .55);
        opacity: 0;
        visibility: hidden;
        transition: opacity .25s ease, visibility .25s ease;
    }
    .dq-pin-overlay.is-open {
        opacity: 1;
        visibility: visible;
    }
    .dq-pin-modal {
        width: 100%;
        max-width: 440px;
        padding: 32px 30px 26px;
        border-radius: 28px;
        background: #fff;
        box-shadow: 0 24px 60px rgba(0, 0, 0, .25);
        font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        transform: translateY(16px) scale(.96);
        transition: transform .3s cubic-bezier(.2, .7, .2, 1);
    }
    .dq-pin-overlay.is-open .dq-pin-modal { transform: translateY(0) scale(1); }

    .dq-pin-title {
        margin: 0 0 14px;
        font-size: 1.2rem;
        font-weight: 700;
        color: #2b1a14;
    }
    .dq-pin-desc {
        margin: 0 0 22px;
        font-size: .92rem;
        font-weight: 600;
        line-height: 1.55;
        color: #7a7470;
    }

    /* ---------- Kotak PIN ---------- */
    .dq-pin-boxes {
        display: flex;
        justify-content: space-between;
        gap: 8px;
    }
    .dq-pin-input {
        width: 100%;
        max-width: 56px;
        height: 64px;
        padding: 0;
        border: 1.5px solid #6b5f5a;
        border-radius: 14px;
        background: #fff;
        text-align: center;
        font-size: 1.5rem;
        font-weight: 700;
        color: #2b1a14;
        caret-color: #a70e13;
        outline: none;
        transition: border-color .15s ease, box-shadow .15s ease, transform .15s ease;
    }
    .dq-pin-input:focus {
        border: 2.5px solid #a70e13;
        box-shadow: 0 0 0 4px rgba(167, 14, 19, .1);
    }
    .dq-pin-input.is-filled { border-color: #a70e13; }

    .dq-pin-boxes.is-error .dq-pin-input {
        border-color: #dc2626;
        background: #fef2f2;
    }
    .dq-pin-boxes.is-error { animation: dqShake .4s ease; }

    @keyframes dqShake {
        0%, 100% { transform: translateX(0); }
        20%, 60% { transform: translateX(-8px); }
        40%, 80% { transform: translateX(8px); }
    }

    .dq-pin-error {
        min-height: 20px;
        margin: 10px 0 0;
        font-size: .82rem;
        font-weight: 600;
        color: #dc2626;
    }

    /* ---------- Tombol ---------- */
    .dq-pin-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 14px;
        margin-top: 18px;
    }
    .dq-pin-btn-cancel {
        padding: 12px 18px;
        border: none;
        border-radius: 999px;
        background: transparent;
        font-size: 1rem;
        font-weight: 700;
        color: #8b4a3f;
        cursor: pointer;
        transition: background .15s ease;
    }
    .dq-pin-btn-cancel:hover { background: #fbf1ee; }

    .dq-pin-btn-submit {
        position: relative;
        min-width: 140px;
        padding: 14px 30px;
        border: none;
        border-radius: 999px;
        background: #a70e13;
        font-size: 1rem;
        font-weight: 700;
        color: #fff;
        cursor: pointer;
        box-shadow: 0 6px 16px rgba(167, 14, 19, .3);
        transition: background .15s ease, transform .15s ease, box-shadow .15s ease;
    }
    .dq-pin-btn-submit:hover {
        background: #8f0c10;
        transform: translateY(-1px);
        box-shadow: 0 10px 22px rgba(167, 14, 19, .35);
    }
    .dq-pin-btn-submit:active { transform: scale(.98); }
    .dq-pin-btn-submit:disabled { opacity: .75; cursor: wait; }

    .dq-pin-spinner {
        display: none;
        position: absolute;
        top: 50%; left: 50%;
        width: 18px; height: 18px;
        margin: -9px 0 0 -9px;
        border: 2.5px solid rgba(255, 255, 255, .4);
        border-top-color: #fff;
        border-radius: 50%;
        animation: dqSpin .7s linear infinite;
    }
    .dq-pin-btn-submit.is-loading .label { visibility: hidden; }
    .dq-pin-btn-submit.is-loading .dq-pin-spinner { display: block; }

    @keyframes dqSpin { to { transform: rotate(360deg); } }

    @media (max-width: 400px) {
        .dq-pin-modal { padding: 26px 20px 20px; }
        .dq-pin-input { height: 54px; font-size: 1.25rem; }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var trigger   = document.getElementById('easterEggTrigger');
    var overlay   = document.getElementById('dqPinOverlay');
    var boxWrap   = document.getElementById('dqPinBoxes');
    var inputs    = Array.prototype.slice.call(document.querySelectorAll('.dq-pin-input'));
    var errorText = document.getElementById('dqPinError');
    var btnCancel = document.getElementById('dqPinCancel');
    var btnSubmit = document.getElementById('dqPinSubmit');

    if (!trigger || !overlay) return;

    // ---------- Klik 5x ----------
    var count = 0, timer = null;
    trigger.addEventListener('click', function () {
        count++;
        clearTimeout(timer);
        timer = setTimeout(function () { count = 0; }, 2500);

        if (count >= 5) {
            count = 0;
            openModal();
        }
    });

    function openModal() {
        resetPin();
        overlay.classList.add('is-open');
        overlay.setAttribute('aria-hidden', 'false');
        setTimeout(function () { inputs[0].focus(); }, 150);
    }

    function closeModal() {
        overlay.classList.remove('is-open');
        overlay.setAttribute('aria-hidden', 'true');
    }

    function resetPin() {
        inputs.forEach(function (el) {
            el.value = '';
            el.classList.remove('is-filled');
        });
        clearError();
    }

    function clearError() {
        boxWrap.classList.remove('is-error');
        errorText.textContent = '';
    }

    function showError(msg) {
        errorText.textContent = msg;
        boxWrap.classList.remove('is-error');
        void boxWrap.offsetWidth; // restart animasi goyang
        boxWrap.classList.add('is-error');
    }

    function getPin() {
        return inputs.map(function (el) { return el.value; }).join('');
    }

    // ---------- Perilaku kotak PIN ----------
    inputs.forEach(function (el, idx) {
        el.addEventListener('input', function () {
            el.value = el.value.replace(/\D/g, '').slice(-1);
            el.classList.toggle('is-filled', el.value !== '');
            clearError();

            if (el.value && idx < inputs.length - 1) {
                inputs[idx + 1].focus();
            }
            if (getPin().length === inputs.length) {
                submitPin(); // otomatis kirim kalau 6 digit sudah terisi
            }
        });

        el.addEventListener('keydown', function (e) {
            if (e.key === 'Backspace' && !el.value && idx > 0) {
                inputs[idx - 1].focus();
                inputs[idx - 1].value = '';
                inputs[idx - 1].classList.remove('is-filled');
            }
            if (e.key === 'ArrowLeft' && idx > 0) inputs[idx - 1].focus();
            if (e.key === 'ArrowRight' && idx < inputs.length - 1) inputs[idx + 1].focus();
            if (e.key === 'Enter') submitPin();
            if (e.key === 'Escape') closeModal();
        });

        el.addEventListener('paste', function (e) {
            e.preventDefault();
            var digits = (e.clipboardData || window.clipboardData)
                .getData('text').replace(/\D/g, '').slice(0, inputs.length);

            digits.split('').forEach(function (d, i) {
                inputs[i].value = d;
                inputs[i].classList.add('is-filled');
            });

            var next = Math.min(digits.length, inputs.length - 1);
            inputs[next].focus();
            if (digits.length === inputs.length) submitPin();
        });
    });

    // ---------- Kirim ke server ----------
    var sending = false;

    function submitPin() {
        if (sending) return;

        var pin = getPin();
        if (pin.length !== inputs.length) {
            showError('Lengkapi 6 digit kode otorisasi.');
            return;
        }

        sending = true;
        btnSubmit.disabled = true;
        btnSubmit.classList.add('is-loading');

        fetch("{{ route('admin.artisan.verify') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            body: JSON.stringify({ secret: pin })
        })
        .then(function (res) {
            if (res.status === 429) throw new Error('Terlalu banyak percobaan. Coba lagi 1 menit lagi.');
            return res.json().then(function (data) {
                if (!res.ok || !data.success) throw new Error(data.message || 'Kode otorisasi salah.');
                return data;
            });
        })
        .then(function (data) {
            window.location.href = data.redirect;
        })
        .catch(function (err) {
            showError(err.message);
            inputs.forEach(function (el) { el.value = ''; el.classList.remove('is-filled'); });
            inputs[0].focus();
        })
        .finally(function () {
            sending = false;
            btnSubmit.disabled = false;
            btnSubmit.classList.remove('is-loading');
        });
    }

    btnSubmit.addEventListener('click', submitPin);
    btnCancel.addEventListener('click', closeModal);
    overlay.addEventListener('click', function (e) {
        if (e.target === overlay) closeModal();
    });
});
</script>