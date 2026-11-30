@php
    $icons = [
        'fas fa-quran'              => "Al-Qur'an",
        'fas fa-mosque'             => 'Masjid',
        'fas fa-book'               => 'Buku',
        'fas fa-book-open'          => 'Buku Terbuka',
        'fas fa-pray'               => 'Ibadah',
        'fas fa-kaaba'              => 'Ka\'bah',
        'fas fa-graduation-cap'     => 'Lulusan',
        'fas fa-user-graduate'      => 'Mahasiswa',
        'fas fa-language'           => 'Bahasa',
        'fas fa-globe'              => 'Dunia',
        'fas fa-users'              => 'Kebersamaan',
        'fas fa-star'               => 'Prestasi',
        'fas fa-award'              => 'Prestasi',
        'fas fa-hands-helping'      => 'Tolong-menolong',
        'fas fa-heart'              => 'Akhlak',
        'fas fa-school'             => 'Sekolah',
        'fas fa-chalkboard-teacher' => 'Pengajaran',
        'fas fa-calendar-alt'       => 'Kalender',
        'fas fa-pen-fancy'          => 'Menulis',
        'fas fa-lightbulb'          => 'Ide',
        'fas fa-laptop-code'        => 'Komputer',
        'fas fa-microphone'         => 'Pidato',
        'fas fa-music'              => 'Seni Islami',
        'fas fa-palette'            => 'Seni Rupa',
        'fas fa-futbol'             => 'Sepak Bola',
        'fas fa-running'            => 'Olahraga',
        'fas fa-swimmer'            => 'Renang',
        'fas fa-bullseye'           => 'Memanah',
        'fas fa-medal'              => 'Prestasi',
        'fas fa-seedling'           => 'Pertumbuhan',
    ];

    $selected = old('icon', $selected ?? null);

    // ikon lama yang nggak ada di daftar tetap muncul biar nggak hilang pas edit
    if ($selected && ! array_key_exists($selected, $icons)) {
        $icons = [$selected => 'Ikon saat ini'] + $icons;
    }
@endphp

<div class="icon-grid">
    @foreach ($icons as $class => $name)
        <label class="icon-option">
            <input type="radio" name="icon" value="{{ $class }}"
                   {{ $selected === $class ? 'checked' : '' }}>
            <div class="icon-box">
                <i class="{{ $class }}"></i>
                <span>{{ $name }}</span>
            </div>
        </label>
    @endforeach
</div>

@error('icon')
    <div class="invalid-feedback d-block">{{ $message }}</div>
@enderror

@push('styles')
<style>
    .icon-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(96px, 1fr)); gap: .5rem; }
    .icon-option { margin: 0; cursor: pointer; position: relative; }
    .icon-option input { position: absolute; opacity: 0; pointer-events: none; }
    .icon-box { border: 1px solid #dee2e6; border-radius: .35rem; padding: .6rem .25rem; text-align: center; height: 100%; transition: .15s; }
    .icon-box i { font-size: 1.5rem; display: block; margin-bottom: .35rem; color: #6c757d; }
    .icon-box span { font-size: .75rem; line-height: 1.2; display: block; }
    .icon-option:hover .icon-box { border-color: #80bdff; }
    .icon-option input:checked + .icon-box { border-color: #007bff; background: #e7f1ff; box-shadow: 0 0 0 1px #007bff; }
    .icon-option input:checked + .icon-box i { color: #007bff; }
    .icon-option input:focus-visible + .icon-box { outline: 2px solid #007bff; }
</style>
@endpush