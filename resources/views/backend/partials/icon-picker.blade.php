@php
    $icons = [
        // ================= KEISLAMAN & DAKWAH =================
        'fas fa-quran'              => "Al-Qur'an",
        'fas fa-mosque'             => 'Masjid',
        'fas fa-kaaba'              => 'Ka\'bah',
        'fas fa-pray'               => 'Ibadah / Sholat',
        'fas fa-star-and-crescent'  => 'Bulan Bintang',
        'fas fa-hand-holding-heart' => 'Sedekah / Infaq',
        'fas fa-hands-holding-child'=> 'Keluarga / Yatim',
        'fas fa-compass'            => 'Arah Kiblat',

        // ================= PENDIDIKAN & AKADEMIK =================
        'fas fa-book'               => 'Buku',
        'fas fa-book-open'          => 'Buku Terbuka',
        'fas fa-book-reader'        => 'Membaca',
        'fas fa-graduation-cap'     => 'Wisuda / Kelulusan',
        'fas fa-user-graduate'      => 'Mahasiswa / Santri',
        'fas fa-chalkboard-teacher' => 'Guru / Ustadz',
        'fas fa-school'             => 'Sekolah / Madrasah',
        'fas fa-university'         => 'Kampus / Lembaga',
        'fas fa-pen-fancy'          => 'Kaligrafi / Menulis',
        'fas fa-pencil-alt'         => 'Pensil / Belajar',
        'fas fa-language'           => 'Bahasa Asing',
        'fas fa-globe'              => 'Internasional / Dunia',
        'fas fa-microscope'         => 'Sains / Lab',
        'fas fa-brain'              => 'Kecerdasan / Hafalan',
        'fas fa-calculator'         => 'Matematika / Hitung',

        // ================= KARAKTER & KEORGANISASIAN =================
        'fas fa-heart'              => 'Akhlak / Cinta',
        'fas fa-hands-helping'      => 'Gotong Royong',
        'fas fa-users'              => 'Kebersamaan / Santri',
        'fas fa-user-friends'       => 'Sahabat / Teman',
        'fas fa-user-tie'           => 'Kepemimpinan',
        'fas fa-user-check'         => 'Kedisiplinan',
        'fas fa-handshake'          => 'Perjanjian / Kerjasama',
        'fas fa-lightbulb'          => 'Inspirasi / Ide',
        'fas fa-seedling'           => 'Pertumbuhan / Pembinaan',
        'fas fa-bullhorn'           => 'Pengumuman / Orasi',

        // ================= PRESTASI & PENGHARGAAN =================
        'fas fa-trophy'             => 'Piala Juara',
        'fas fa-medal'              => 'Medali',
        'fas fa-award'              => 'Piagam Penghargaan',
        'fas fa-certificate'        => 'Sertifikat / Syahadah',
        'fas fa-star'               => 'Bintang Prestasi',
        'fas fa-crown'              => 'Mahkota / Terbaik',
        'fas fa-ribbon'             => 'Pita Kehormatan',
        'fas fa-gem'                => 'Berharga / Mulia',

        // ================= EKSKUL & OLAHRAGA =================
        'fas fa-futbol'             => 'Sepak Bola / Futsal',
        'fas fa-volleyball-ball'    => 'Bola Voli',
        'fas fa-basketball-ball'    => 'Bola Basket',
        'fas fa-table-tennis'       => 'Tenis Meja',
        'fas fa-bullseye'           => 'Memanah / Target',
        'fas fa-running'            => 'Lari / Atletik',
        'fas fa-swimmer'            => 'Berenang',
        'fas fa-shield-alt'         => 'Bela Diri / Silat',
        'fas fa-hiking'             => 'Pramuka / Hiking',
        'fas fa-campground'         => 'Perkemahan',
        'fas fa-horse'              => 'Berkuda',
        'fas fa-bicycle'            => 'Bersepeda',

        // ================= SENI, KREATIF & MEDIA =================
        'fas fa-palette'            => 'Seni Rupa / Lukis',
        'fas fa-music'              => 'Hadroh / Seni Musik',
        'fas fa-drum'               => 'Rebana / Drum',
        'fas fa-microphone'         => 'Pidato / Khitobah',
        'fas fa-camera'             => 'Fotografi',
        'fas fa-video'              => 'Videografi / Multimedia',
        'fas fa-newspaper'          => 'Jurnalistik / Buletin',

        // ================= TEKNOLOGI & KOMPUTER =================
        'fas fa-laptop-code'        => 'Coding / Pemrograman',
        'fas fa-desktop'            => 'Komputer Lab',
        'fas fa-laptop'             => 'Laptop / IT',
        'fas fa-robot'              => 'Robotika',
        'fas fa-wifi'               => 'Internet / Jaringan',

        // ================= FASILITAS & SARANA ASRAMA =================
        'fas fa-bed'                => 'Kamar Asrama',
        'fas fa-building'           => 'Gedung Asrama',
        'fas fa-home'               => 'Pondok / Rumah',
        'fas fa-utensils'           => 'Dapur / Makan',
        'fas fa-hospital'           => 'Poskestren / Klinik',
        'fas fa-medkit'             => 'P3K / Obat',
        'fas fa-bus'                => 'Transportasi Santri',
        'fas fa-clock'              => 'Waktu / Jam Asrama',
        'fas fa-calendar-alt'       => 'Jadwal / Kalender',
        'fas fa-tree'               => 'Taman / Lingkungan',
        'fas fa-bath'               => 'Tempat Wudhu / Mandi',
        'fas fa-door-open'          => 'Gerbang / Masuk',
    ];

    $selected = old('icon', $selected ?? null);

    // Ikon lama yang nggak ada di daftar tetap dipertahankan
    if ($selected && !array_key_exists($selected, $icons)) {
        $icons = [$selected => 'Ikon Kustom Saat Ini'] + $icons;
    }
@endphp

<div class="icon-picker-component">

    {{-- Kolom Pencarian / Input Class Pintar --}}
    <div class="mb-2">
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text bg-white" id="activeIconBadge">
                    <i class="{{ $selected ?: 'fas fa-icons' }} text-primary"></i>
                </span>
            </div>
            <input type="text" id="smartIconInput" class="form-control" 
                   placeholder="Cari ikon atau ketik nama/class FontAwesome (contoh: buku, bola, fas fa-rocket)...">
            <div class="input-group-append">
                <button type="button" id="btnClearSearch" class="btn btn-outline-secondary" style="display: none;">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        <small class="form-text text-muted mt-1">
            Ikon terpilih: <code id="selectedIconCode" class="text-primary font-weight-bold">{{ $selected ?: 'Belum dipilih' }}</code>
        </small>
    </div>

    {{-- Grid Icon (Scrollable) --}}
    <div class="icon-grid-wrapper border rounded p-2" style="max-height: 240px; overflow-y: auto; background-color: #fcfcfc;">
        <div class="icon-grid" id="iconGridContainer">

            {{-- Kartu Dinamis Khusus (Otomatis muncul jika admin ngetik class baru) --}}
            <label class="icon-option custom-generated-card" id="customDynamicCard" style="display: none;">
                <input type="radio" name="icon" id="customDynamicRadio" value="">
                <div class="icon-box border-primary bg-light">
                    <i id="customDynamicIcon" class="fas fa-icons text-primary"></i>
                    <span id="customDynamicLabel" class="text-primary font-weight-bold">Gunakan Ikon Ini</span>
                </div>
            </label>

            {{-- Daftar Icon Default --}}
            @foreach ($icons as $class => $name)
                <label class="icon-option standard-icon-card" data-class="{{ $class }}" data-keywords="{{ strtolower($class . ' ' . $name) }}">
                    <input type="radio" name="icon" value="{{ $class }}"
                           {{ $selected === $class ? 'checked' : '' }}>
                    <div class="icon-box">
                        <i class="{{ $class }}"></i>
                        <span>{{ $name }}</span>
                    </div>
                </label>
            @endforeach

        </div>
    </div>

</div>

@error('icon')
    <div class="invalid-feedback d-block">{{ $message }}</div>
@enderror

@push('styles')
<style>
    .icon-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(92px, 1fr));
        gap: .45rem;
    }
    .icon-option {
        margin: 0;
        cursor: pointer;
        position: relative;
    }
    .icon-option input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }
    .icon-box {
        border: 1px solid #dee2e6;
        border-radius: .4rem;
        padding: .5rem .2rem;
        text-align: center;
        height: 100%;
        background: #fff;
        transition: all .15s ease-in-out;
    }
    .icon-box i {
        font-size: 1.45rem;
        display: block;
        margin-bottom: .25rem;
        color: #555;
    }
    .icon-box span {
        font-size: .72rem;
        line-height: 1.15;
        display: block;
        color: #444;
        word-break: break-word;
    }
    .icon-option:hover .icon-box {
        border-color: #007bff;
        transform: translateY(-2px);
        box-shadow: 0 2px 6px rgba(0,123,255,0.15);
    }
    .icon-option input:checked + .icon-box {
        border-color: #007bff;
        background: #e7f1ff;
        box-shadow: 0 0 0 1px #007bff;
    }
    .icon-option input:checked + .icon-box i {
        color: #007bff;
    }
    .icon-option input:checked + .icon-box span {
        font-weight: 600;
        color: #0056b3;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const input       = document.getElementById('smartIconInput');
    const btnClear    = document.getElementById('btnClearSearch');
    const badgeIcon   = document.querySelector('#activeIconBadge i');
    const selectedTxt = document.getElementById('selectedIconCode');
    const dynamicCard = document.getElementById('customDynamicCard');
    const dynamicRadio= document.getElementById('customDynamicRadio');
    const dynamicIcon = document.getElementById('customDynamicIcon');
    const dynamicLbl  = document.getElementById('customDynamicLabel');
    const allCards    = document.querySelectorAll('.standard-icon-card');

    function updateSelection(val) {
        if (!val) return;
        if (selectedTxt) selectedTxt.textContent = val;
        if (badgeIcon) badgeIcon.className = val + ' text-primary';
    }

    // 1. Saat Admin Mengetik
    if (input) {
        input.addEventListener('input', function () {
            const rawVal = this.value.trim();
            const q = rawVal.toLowerCase();

            btnClear.style.display = rawVal ? 'block' : 'none';

            let exactMatchFound = false;

            // Filter kartu yang sudah ada
            allCards.forEach(card => {
                const keywords = card.getAttribute('data-keywords') || '';
                const cardClass = card.getAttribute('data-class') || '';

                if (keywords.includes(q)) {
                    card.style.display = '';
                    if (cardClass.toLowerCase() === q) {
                        exactMatchFound = true;
                    }
                } else {
                    card.style.display = 'none';
                }
            });

            // 2. Jika admin mengetik format class atau nama icon baru
            if (rawVal.length >= 2 && !exactMatchFound) {
                // Standarisasi: jika belum ada prefix 'fa', tambahkan 'fas fa-'
                let fullClass = rawVal;
                if (!fullClass.includes('fa-')) {
                    fullClass = 'fas fa-' + fullClass;
                } else if (!fullClass.startsWith('fa')) {
                    fullClass = 'fas ' + fullClass;
                }

                // Munculkan kartu dinamis di paling awal
                dynamicCard.style.display = '';
                dynamicIcon.className = fullClass + ' text-primary';
                dynamicLbl.textContent = 'Gunakan: ' + fullClass;
                dynamicRadio.value = fullClass;
            } else {
                dynamicCard.style.display = 'none';
            }
        });

        // Tombol Hapus (X)
        btnClear.addEventListener('click', function () {
            input.value = '';
            input.dispatchEvent(new Event('input'));
            this.style.display = 'none';
        });
    }

    // 3. Listener saat icon mana saja diklik
    document.getElementById('iconGridContainer').addEventListener('change', function (e) {
        if (e.target && e.target.name === 'icon' && e.target.checked) {
            updateSelection(e.target.value);
        }
    });
});
</script>
@endpush