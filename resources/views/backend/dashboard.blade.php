@extends('backend.layouts')

@section('title', 'Dashboard')

@section('content')

<div class="space-y-8">

    {{-- Page header --}}
    <x-admin.page-header 
        title="Dashboard" 
        subtitle="Ringkasan data pesantren hari ini"
    />

    {{-- STAT CARDS --}}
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

    {{-- CHART + RECENT ACTIVITY --}}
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
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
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
</script>

@endsection
