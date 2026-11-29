@extends('backend.layouts')

@section('title', 'Dashboard')

@section('content')

<div class="space-y-8">

    {{-- Page header --}}
    <x-admin.page-header 
        title="Dashboard" 
        subtitle="Ringkasan data pesantren hari ini"
    />

    {{-- STAT CARDS KONTEN --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        <x-admin.stat-card 
            icon="users" 
            label="Total Santri" 
            :value="$stats['santri']" 
            subtext="santri terdata" 
            color="default"
        />
        <x-admin.stat-card 
            icon="graduation-cap" 
            label="Total Alumni" 
            :value="$stats['alumni']" 
            subtext="alumni terdaftar" 
            color="emerald"
        />
        <x-admin.stat-card 
            icon="award" 
            label="Prestasi Santri" 
            :value="$stats['prestasi']" 
            subtext="prestasi diraih" 
            color="amber"
        />
        <x-admin.stat-card 
            icon="newspaper" 
            label="Total Berita" 
            :value="$stats['berita']" 
            subtext="artikel dipublikasikan" 
            color="default"
        />
        <x-admin.stat-card 
            icon="calendar" 
            label="Agenda Aktif" 
            :value="$stats['agenda']" 
            subtext="kegiatan terjadwal" 
            color="neutral"
        />
        <x-admin.stat-card 
            icon="images" 
            label="Total Galeri" 
            :value="$stats['galeri']" 
            subtext="foto diunggah" 
            color="neutral"
        />
    </div>

    {{-- PENDAFTARAN SANTRI --}}
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-base font-semibold text-gray-800 flex items-center gap-2">
                <x-lucide-user-plus class="w-4 h-4 text-primary-600" />
                Pendaftaran Santri
            </h2>
            <a href="{{ route('admin.pendaftaran.index') }}" class="text-xs font-medium text-primary-600 hover:text-primary-700">
                Lihat semua &rarr;
            </a>
        </div>

        @if($pendaftarError)
            <div class="rounded-xl bg-amber-50 border border-amber-200 px-4 py-3 text-sm text-amber-800">
                Data pendaftaran belum bisa diambil dari Google Sheets. Coba
                <a href="{{ route('admin.pendaftaran.refresh') }}" class="font-semibold underline">refresh data</a>
                atau cek koneksi/credentials Google API.
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <x-admin.stat-card
                    icon="users"
                    label="Total Pendaftar"
                    :value="$pendaftarStats['total']"
                    subtext="calon santri"
                    color="default"
                />
                <x-admin.stat-card
                    icon="clock"
                    label="Pendaftar Hari Ini"
                    :value="$pendaftarStats['hari_ini']"
                    subtext="masuk hari ini"
                    color="emerald"
                />
                <x-admin.stat-card
                    icon="calendar-days"
                    label="Pendaftar Bulan Ini"
                    :value="$pendaftarStats['bulan_ini']"
                    subtext="masuk bulan ini"
                    color="amber"
                />
                <x-admin.stat-card
                    icon="map-pin"
                    label="Provinsi Terbanyak"
                    :value="$pendaftarStats['provinsi_top']"
                    :subtext="$pendaftarStats['provinsi_total'] . ' pendaftar'"
                    color="neutral"
                />
            </div>
        @endif
    </div>

    {{-- DONASI --}}
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-base font-semibold text-gray-800 flex items-center gap-2">
                <x-lucide-heart-handshake class="w-4 h-4 text-primary-600" />
                Ringkasan Donasi
            </h2>
            <a href="{{ ($donasiStats['pending_program'] > 0 || $donasiStats['pending_umum'] == 0)
                        ? route('admin.donasi.program')
                        : route('admin.donasi.non-program') }}"
               class="text-xs font-medium text-primary-600 hover:text-primary-700">
                Verifikasi donasi &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <x-admin.stat-card
                icon="hourglass"
                label="Menunggu Verifikasi"
                :value="$donasiStats['pending']"
                :subtext="$donasiStats['pending_program'] . ' program · ' . $donasiStats['pending_umum'] . ' umum'"
                :color="$donasiStats['pending'] > 0 ? 'amber' : 'emerald'"
            />
            <x-admin.stat-card
                icon="coins"
                label="Total Terkumpul"
                :value="'Rp ' . number_format($donasiStats['terkumpul'], 0, ',', '.')"
                subtext="donasi terverifikasi"
                color="emerald"
            />
            <x-admin.stat-card
                icon="sparkles"
                label="Program Donasi Aktif"
                :value="$donasiStats['program_aktif']"
                subtext="program berjalan"
                color="default"
            />
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <div class="lg:col-span-2 rounded-2xl bg-white border border-gray-100 p-6 shadow-sm">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="font-semibold text-gray-800">Donasi Terverifikasi</h3>
                        <p class="text-xs text-gray-500 mt-0.5">6 bulan terakhir</p>
                    </div>
                    <x-lucide-bar-chart-2 class="w-5 h-5 text-gray-300" />
                </div>
                <canvas id="chartBulan" height="110"></canvas>
            </div>
            <div class="rounded-2xl bg-white border border-gray-100 p-6 shadow-sm">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="font-semibold text-gray-800">Donasi per Kategori</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Distribusi terverifikasi</p>
                    </div>
                    <x-lucide-pie-chart class="w-5 h-5 text-gray-300" />
                </div>
                <canvas id="chartKategori" height="220"></canvas>
            </div>
        </div>
    </div>

    {{-- CHART BERITA + RECENT ACTIVITY --}}
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-5">

        {{-- Chart --}}
        <div class="lg:col-span-3 rounded-2xl bg-white border border-gray-100 p-6 shadow-sm">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="font-semibold text-gray-800">Berita per Bulan</h2>
                    <p class="text-xs text-gray-500 mt-0.5">6 bulan terakhir</p>
                </div>
                <x-lucide-bar-chart-2 class="w-5 h-5 text-gray-300" />
            </div>
            <canvas id="beritaChart" height="120"></canvas>
        </div>

        {{-- Recent Activity --}}
        <div class="lg:col-span-2 rounded-2xl bg-white border border-gray-100 p-6 shadow-sm">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="font-semibold text-gray-800">Aktivitas Terbaru</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Berita & galeri terbaru</p>
                </div>
                <x-lucide-activity class="w-5 h-5 text-gray-300" />
            </div>
            <ul class="space-y-3">
                @forelse($recentActivity as $item)
                <li>
                    <a href="{{ $item['url'] }}" class="flex items-start gap-3 group">
                        <div class="mt-0.5 w-7 h-7 rounded-lg flex items-center justify-center shrink-0 bg-primary-50">
                            @if($item['type'] === 'berita')
                                <x-lucide-newspaper class="w-3.5 h-3.5 text-primary-500" />
                            @else
                                <x-lucide-image class="w-3.5 h-3.5 text-primary-500" />
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm text-gray-700 truncate group-hover:text-primary-600 transition-colors">
                                {{ $item['label'] }}
                            </p>
                            <p class="text-xs text-gray-500">
                                {{ $item['time'] ? $item['time']->diffForHumans() : '-' }}
                            </p>
                        </div>
                    </a>
                </li>
                @empty
                <li class="text-sm text-gray-500">Belum ada aktivitas.</li>
                @endforelse
            </ul>
        </div>

    </div>

    {{-- QUICK ACTIONS - KONSISTEN STYLE --}}
    <div class="rounded-2xl bg-white border border-gray-100 p-6 shadow-sm">
        <h2 class="font-semibold text-gray-800 mb-4">Quick Actions</h2>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.info-santri.create') }}"
               class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-primary-600 text-white text-sm font-medium hover:bg-primary-700 transition-colors">
                <x-lucide-user-plus class="w-4 h-4" />
                Tambah Santri
            </a>
            <a href="{{ route('admin.berita.create') }}"
               class="flex items-center gap-2 px-4 py-2.5 rounded-xl border border-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">
                <x-lucide-plus class="w-4 h-4" />
                Tambah Berita
            </a>
            <a href="{{ route('admin.alumni.create') }}"
               class="flex items-center gap-2 px-4 py-2.5 rounded-xl border border-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">
                <x-lucide-graduation-cap class="w-4 h-4" />
                Tambah Alumni
            </a>
            <a href="{{ route('admin.galeri.create') }}"
               class="flex items-center gap-2 px-4 py-2.5 rounded-xl border border-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">
                <x-lucide-upload class="w-4 h-4" />
                Upload Galeri
            </a>
            <a href="{{ route('admin.carousel.create') }}"
               class="flex items-center gap-2 px-4 py-2.5 rounded-xl border border-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">
                <x-lucide-image class="w-4 h-4" />
                Tambah Carousel
            </a>
        </div>
    </div>

</div>

{{-- Chart.js via CDN --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const labels = @json($beritaPerBulan->keys()->map(fn($b) => \Carbon\Carbon::createFromFormat('Y-m', $b)->translatedFormat('M Y')));
    const data   = @json($beritaPerBulan->values());

    new Chart(document.getElementById('beritaChart'), {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                label: 'Jumlah Berita',
                data,
                backgroundColor: 'rgba(16, 185, 129, 0.15)',
                borderColor: 'rgba(16, 185, 129, 0.8)',
                borderWidth: 2,
                borderRadius: 8,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: 'rgba(0,0,0,0.04)' } },
                x: { grid: { display: false } }
            }
        }
    });

    const rupiah = v => 'Rp ' + Number(v).toLocaleString('id-ID');

    new Chart(document.getElementById('chartBulan'), {
        type: 'bar',
        data: {
            labels: @json($chartBulan['labels']),
            datasets: [{
                label: 'Donasi',
                data: @json($chartBulan['data']),
                backgroundColor: '#4e733a',
                borderRadius: 6
            }]
        },
        options: {
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: c => rupiah(c.parsed.y) } }
            },
            scales: { y: { beginAtZero: true, ticks: { callback: rupiah } } }
        }
    });

    new Chart(document.getElementById('chartKategori'), {
        type: 'doughnut',
        data: {
            labels: @json($chartKategori['labels']),
            datasets: [{
                data: @json($chartKategori['data']),
                backgroundColor: ['#a70e13', '#f4c430', '#4e733a', '#17a2b8', '#6c757d']
            }]
        },
        options: {
            plugins: { tooltip: { callbacks: { label: c => c.label + ': ' + rupiah(c.parsed) } } }
        }
    });
</script>

@endsection
