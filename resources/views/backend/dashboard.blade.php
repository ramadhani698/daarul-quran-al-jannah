@extends('backend.layouts')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid dq-stagger">

    {{-- ================= HERO SAPAAN ================= --}}
    @php
        $namaAdmin = auth()->user()->name ?? 'Admin';
        $linkAntrian = ($donasiStats['pending_program'] > 0 || $donasiStats['pending_umum'] == 0)
            ? route('admin.donasi.program')
            : route('admin.donasi.non-program');
    @endphp
    <div class="dq-hero">
        <div>
            <span class="dq-hero__date"><i class="far fa-calendar-alt mr-1"></i> {{ now()->translatedFormat('l, j F Y') }}</span>
            <h2>Assalamu'alaikum, {{ $namaAdmin }}</h2>
            <p>Ini ringkasan website dan donasi pesantren hari ini.</p>
        </div>

        @if($donasiStats['pending'] > 0)
            <a href="{{ $linkAntrian }}" class="dq-hero__pill is-alert">
                <i class="fas fa-hourglass-half"></i>
                {{ $donasiStats['pending'] }} donasi menunggu verifikasi
            </a>
        @else
            <span class="dq-hero__pill is-ok">
                <i class="fas fa-check-circle"></i>
                Tidak ada donasi yang menunggu verifikasi
            </span>
        @endif
    </div>

    {{-- ================= PENDAFTARAN ================= --}}
    <h5 class="dq-heading mb-3"><i class="fas fa-user-plus mr-1"></i> Pendaftaran Santri</h5>

    @if($pendaftarError)
        <div class="alert alert-warning">
            Data pendaftaran belum bisa diambil dari Google Sheets. Coba
            <a href="{{ route('admin.pendaftaran.refresh') }}">refresh data</a>
            atau cek koneksi/cek pengaturan akun Google API.
        </div>
    @else
        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{ $pendaftarStats['total'] }}</h3>
                        <p>Total Pendaftar</p>
                    </div>
                    <div class="icon"><i class="fas fa-users"></i></div>
                    <a href="{{ route('admin.pendaftaran.index') }}" class="small-box-footer stretched-link">
                        Lihat data <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>{{ $pendaftarStats['hari_ini'] }}</h3>
                        <p>Pendaftar Hari Ini</p>
                    </div>
                    <div class="icon"><i class="fas fa-user-clock"></i></div>
                    <a href="{{ route('admin.pendaftaran.index') }}" class="small-box-footer stretched-link">
                        Lihat data <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>{{ $pendaftarStats['bulan_ini'] }}</h3>
                        <p>Pendaftar Bulan Ini</p>
                    </div>
                    <div class="icon"><i class="fas fa-calendar-alt"></i></div>
                    <a href="{{ route('admin.pendaftaran.index') }}" class="small-box-footer stretched-link">
                        Lihat data <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3 style="font-size:1.6rem; line-height:2.3rem;">{{ $pendaftarStats['provinsi_top'] }}</h3>
                        <p>Provinsi Terbanyak ({{ $pendaftarStats['provinsi_total'] }} pendaftar)</p>
                    </div>
                    <div class="icon"><i class="fas fa-map-marked-alt"></i></div>
                    <a href="{{ route('admin.pendaftaran.index') }}" class="small-box-footer stretched-link">
                        Lihat data <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
        </div>
    @endif

    {{-- ================= KONTEN WEBSITE ================= --}}
    <h5 class="dq-heading mb-3 mt-2"><i class="fas fa-globe mr-1"></i> Konten Website</h5>

    @php
        $konten = [
            [
                'label'  => 'Berita',
                'icon'   => 'fa-newspaper',
                // kuning kalau masih ada draf yang belum dipublish
                'color'  => $stats['berita']['draf'] > 0 ? 'bg-warning' : 'bg-info',
                'number' => $stats['berita']['total'],
                'note'   => $stats['berita']['terbit'] . ' terbit · ' . $stats['berita']['draf'] . ' draf',
                'url'    => route('admin.berita.index'),
            ],
            [
                'label'  => 'Info Akademik',
                'icon'   => 'fa-graduation-cap',
                'color'  => 'bg-success',
                'number' => $stats['akademik'],
                'note'   => 'Kurikulum, jadwal, evaluasi, dll',
                'url'    => route('admin.info-akademik.index'),
            ],
            [
                'label'  => 'Prestasi Santri',
                'icon'   => 'fa-medal',
                'color'  => 'bg-teal',
                'number' => $stats['santri'],
                'note'   => 'Info Santri',
                'url'    => route('admin.info-santri.index'),
            ],
            [
                'label'  => 'Alumni',
                'icon'   => 'fa-user-graduate',
                'color'  => 'bg-primary',
                'number' => $stats['alumni']['total'],
                'note'   => $stats['alumni']['sebaran'] . ' sebaran · ' . $stats['alumni']['kiprah'] . ' kiprah',
                'url'    => route('admin.alumni.index'),
            ],
            [
                'label'  => 'Galeri',
                'icon'   => 'fa-image',
                'color'  => 'bg-maroon',
                'number' => $stats['galeri'],
                'note'   => 'Foto & album',
                'url'    => route('admin.galeri.index'),
            ],
            [
                'label'  => 'Produk',
                'icon'   => 'fa-shopping-cart',
                'color'  => 'bg-orange',
                'number' => $stats['produk'],
                'note'   => 'Produk pesantren',
                'url'    => route('admin.produk.index'),
            ],

            // Tambah menu baru (Galeri, Produk, Ekskul) cukup nambah 1 blok di sini
        ];
    @endphp

    <div class="row">
        @foreach($konten as $k)
            <div class="col-lg-4 col-md-6 col-12">
                <div class="info-box">
                    <span class="info-box-icon {{ $k['color'] }}"><i class="fas {{ $k['icon'] }}"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">{{ $k['label'] }}</span>
                        <span class="info-box-number">{{ $k['number'] }}</span>
                        <small class="text-muted">{{ $k['note'] }}</small>
                    </div>
                    <a href="{{ $k['url'] }}" class="stretched-link" title="Kelola {{ $k['label'] }}"></a>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ================= DONASI ================= --}}
    <h5 class="dq-heading mb-3 mt-2"><i class="fas fa-donate mr-1"></i> Donasi</h5>

    <div class="row">
        <div class="col-lg-4 col-md-6 col-12">
            <div class="info-box">
                <span class="info-box-icon {{ $donasiStats['pending'] > 0 ? 'bg-danger' : 'bg-success' }}">
                    <i class="fas fa-hourglass-half"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Menunggu Verifikasi</span>
                    <span class="info-box-number">{{ $donasiStats['pending'] }}</span>
                    <small class="text-muted">
                        {{ $donasiStats['pending_program'] }} program · {{ $donasiStats['pending_umum'] }} umum
                    </small>
                </div>
                {{-- klik ke tab yang lagi ada antrian --}}
                <a href="{{ ($donasiStats['pending_program'] > 0 || $donasiStats['pending_umum'] == 0)
                            ? route('admin.donasi.program')
                            : route('admin.donasi.non-program') }}"
                   class="stretched-link"></a>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 col-12">
            <div class="info-box">
                <span class="info-box-icon bg-success"><i class="fas fa-coins"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Terkumpul</span>
                    <span class="info-box-number">Rp {{ number_format($donasiStats['terkumpul'], 0, ',', '.') }}</span>
                    <small class="text-muted">Terverifikasi saja</small>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-12 col-12">
            <div class="info-box">
                <span class="info-box-icon bg-info"><i class="fas fa-hands-helping"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Program Aktif</span>
                    <span class="info-box-number">{{ $donasiStats['program_aktif'] }}</span>
                </div>
                <a href="{{ route('admin.program-donasi.index') }}" class="stretched-link"></a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Donasi Terverifikasi (6 Bulan Terakhir)</h3>
                </div>
                <div class="card-body"><canvas id="chartBulan" height="110"></canvas></div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Per Kategori</h3></div>
                <div class="card-body"><canvas id="chartKategori" height="220"></canvas></div>
            </div>
        </div>
    </div>

    

    {{-- ================= STATISTIK PENGUNJUNG ================= --}}
    <h5 class="dq-heading mb-3 mt-4"><i class="fas fa-chart-line mr-1"></i> Pengunjung Website</h5>

    <div class="row">
        <!-- Pengunjung Hari Ini -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h3>{{ number_format($visitorStats['today_uniques']) }}</h3>
                    <p>Pengunjung Unik Hari Ini ({{ $visitorStats['today_pageviews'] }} Kali Dilihat)</p>
                </div>
                <div class="icon"><i class="fas fa-user-clock"></i></div>
            </div>
        </div>

        <!-- Pengunjung Bulan Ini -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-teal">
                <div class="inner">
                    <h3>{{ number_format($visitorStats['month_uniques']) }}</h3>
                    <p>Pengunjung Unik Bulan Ini</p>
                </div>
                <div class="icon"><i class="fas fa-calendar-check"></i></div>
            </div>
        </div>

        <!-- Total Pageviews Keseluruhan -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-indigo">
                <div class="inner">
                    <h3>{{ number_format($visitorStats['total_pageviews']) }}</h3>
                    <p>Total Dilihat (Sepanjang Waktu)</p>
                </div>
                <div class="icon"><i class="fas fa-eye"></i></div>
            </div>
        </div>

        <!-- Rasio Perangkat -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-secondary">
                <div class="inner">
                    <h3>{{ $visitorStats['mobile_count'] }} <span style="font-size: 16px;">HP</span> / {{ $visitorStats['desktop_count'] }} <span style="font-size: 16px;">PC</span></h3>
                    <p>Perangkat Pengunjung</p>
                </div>
                <div class="icon"><i class="fas fa-mobile-alt"></i></div>
            </div>
        </div>
    </div>

    <div class="row mt-2">
        <!-- Grafik Kunjungan 7 Hari -->
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header border-0">
                    <h3 class="card-title font-weight-bold"><i class="fas fa-chart-area mr-1"></i> Tren Pengunjung (7 Hari Terakhir)</h3>
                </div>
                <div class="card-body">
                    <canvas id="chartVisitorCanvas" height="180"></canvas>
                </div>
            </div>
        </div>

        <!-- Top Halaman & Referrer -->
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header border-0">
                    <h3 class="card-title font-weight-bold"><i class="fas fa-fire mr-1"></i> Halaman Terpopuler & Sumber Datang</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Halaman</th>
                                <th class="text-right">Dilihat</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topPages as $page)
                                <tr>
                                    <td><code class="text-primary">{{ $page->url }}</code></td>
                                    <td class="text-right font-weight-bold">{{ number_format($page->total) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted">Belum ada data kunjungan</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    @if($topReferers->isNotEmpty())
                        <div class="p-3 border-top">
                            <strong class="d-block mb-1 small text-muted">PENGUNJUNG DATANG DARI:</strong>
                            @foreach($topReferers as $ref)
                                <span class="badge badge-light border mr-1 mb-1">
                                    {{ $ref->referer }}: <b>{{ $ref->total }}</b>
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const rupiah = v => 'Rp ' + Number(v).toLocaleString('id-ID');

    Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
    Chart.defaults.color = '#7a6a5c';

    // 1. Chart Donasi Bulanan
    const elBulan = document.getElementById('chartBulan');
    if (elBulan) {
        new Chart(elBulan, {
            type: 'bar',
            data: {
                labels: @json($chartBulan['labels']),
                datasets: [{
                    label: 'Donasi',
                    data: @json($chartBulan['data']),
                    backgroundColor: '#a70e13',
                    hoverBackgroundColor: '#f4c430',
                    borderRadius: 6,
                    maxBarThickness: 46
                }]
            },
            options: {
                plugins: {
                    legend: { display: false },
                    tooltip: { callbacks: { label: c => rupiah(c.parsed.y) } }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { callback: rupiah }, grid: { color: '#efe6cf' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    // 2. Chart Kategori Donasi
    const elKategori = document.getElementById('chartKategori');
    if (elKategori) {
        new Chart(elKategori, {
            type: 'doughnut',
            data: {
                labels: @json($chartKategori['labels']),
                datasets: [{
                    data: @json($chartKategori['data']),
                    backgroundColor: ['#a70e13', '#f4c430', '#4e733a', '#2f7d7a', '#7b2d3f'],
                    borderColor: '#fff',
                    borderWidth: 3
                }]
            },
            options: {
                plugins: { tooltip: { callbacks: { label: c => c.label + ': ' + rupiah(c.parsed) } } }
            }
        });
    }

    // 3. Chart Tren Pengunjung (Visitor 7 Hari) - TAMBAHAN BARU
    const elVisitor = document.getElementById('chartVisitorCanvas');
    if (elVisitor) {
        new Chart(elVisitor, {
            type: 'line',
            data: {
                labels: @json($chartPengunjung['labels']),
                datasets: [{
                    label: 'Pengunjung Unik',
                    data: @json($chartPengunjung['data']),
                    borderColor: '#20c997', // Warna hijau tosca/teal lembut
                    backgroundColor: 'rgba(32, 201, 151, 0.15)',
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#20c997'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: c => c.parsed.y + ' Pengunjung'
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 },
                        grid: { color: '#efe6cf' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }
</script>
@endpush