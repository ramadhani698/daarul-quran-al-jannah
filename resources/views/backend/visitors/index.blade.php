@extends('backend.layouts')

@section('title', 'Statistik Pengunjung')

@section('content')
<div class="container-fluid dq-stagger">

    {{-- Alert Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Header & Tombol Bersihkan (Ditambahkan z-index biar dropdown selalu di paling depan) --}}
    <div class="d-flex justify-content-between align-items-center mb-3" style="position: relative; z-index: 1050;">
        <div>
            <h4 class="font-weight-bold mb-0 text-dark">
                <i class="fas fa-chart-line mr-2 text-primary"></i>Statistik Pengunjung Website
            </h4>
            <small class="text-muted">Pantau interaksi dan jumlah pengunjung website Daarul Qur'an Al-Jannah</small>
        </div>

        <div class="btn-group">
            <button type="button" class="btn btn-outline-danger btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-trash-alt mr-1"></i> Bersihkan Log
            </button>
            <div class="dropdown-menu dropdown-menu-right shadow-lg" style="z-index: 1060;">
                <form action="{{ route('admin.visitors.reset') }}" method="POST" onsubmit="return confirm('Hapus log yang lebih tua dari 30 hari?')">
                    @csrf
                    <input type="hidden" name="mode" value="old">
                    <button type="submit" class="dropdown-item text-warning">
                        <i class="fas fa-clock mr-1"></i> Hapus log > 30 hari
                    </button>
                </form>
                <div class="dropdown-divider"></div>
                <form action="{{ route('admin.visitors.reset') }}" method="POST" onsubmit="return confirm('PERINGATAN: Yakin ingin mengosongkan SEMUA data log pengunjung?')">
                    @csrf
                    <input type="hidden" name="mode" value="all">
                    <button type="submit" class="dropdown-item text-danger">
                        <i class="fas fa-skull-crossbones mr-1"></i> Kosongkan Semua Log
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- ================= ROW KARTU STATISTIK ================= --}}
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ number_format($summary['today_uniques']) }}</h3>
                    <p>Pengunjung Unik Hari Ini ({{ $summary['today_hits'] }} Views)</p>
                </div>
                <div class="icon"><i class="fas fa-user-clock"></i></div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ number_format($summary['month_uniques']) }}</h3>
                    <p>Pengunjung Unik Bulan Ini</p>
                </div>
                <div class="icon"><i class="fas fa-calendar-check"></i></div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ number_format($summary['total_hits']) }}</h3>
                    <p>Total Tayangan (All Time)</p>
                </div>
                <div class="icon"><i class="fas fa-eye"></i></div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ $summary['mobile_percent'] }}% <span style="font-size: 16px;">HP</span> / {{ $summary['desktop_percent'] }}% <span style="font-size: 16px;">PC</span></h3>
                    <p>Rasio Perangkat Pengunjung</p>
                </div>
                <div class="icon"><i class="fas fa-mobile-alt"></i></div>
            </div>
        </div>
    </div>

    {{-- ================= ROW GRAFIK & TOP HALAMAN ================= --}}
    <div class="row mt-2">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="card-title font-weight-bold mb-0">
                        <i class="fas fa-chart-area mr-1 text-primary"></i> Tren Pengunjung Unik (7 Hari Terakhir)
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="visitorChart" height="110"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="card-title font-weight-bold mb-0">
                        <i class="fas fa-fire mr-1 text-danger"></i> Halaman Paling Sering Dibuka
                    </h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Halaman</th>
                                <th class="text-right">Kali Dibuka</th>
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
                                    <td colspan="2" class="text-center text-muted py-3">Belum ada kunjungan</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    @if($topReferers->isNotEmpty())
                        <div class="p-3 border-top">
                            <small class="font-weight-bold text-muted d-block mb-1">SUMBER PENGUNJUNG TERATAS:</small>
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

    {{-- ================= TABEL LOG KUNJUNGAN TERBARU ================= --}}
    <div class="card shadow-sm mt-3">
        <div class="card-header bg-white border-0 py-3">
            <h5 class="card-title font-weight-bold mb-0">
                <i class="fas fa-list-ul mr-1 text-secondary"></i> 	Riwayat Kunjungan Pengunjung Terbaru
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Waktu</th>
                            <th>IP Address</th>
                            <th>Halaman Dikunjungi</th>
                            <th>Perangkat</th>
                            <th>Asal Kunjungan (Media Asal)</th>
                            <th>Lokasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td style="white-space: nowrap;">
                                    <small class="text-muted d-block">{{ $log->created_at->translatedFormat('d M Y') }}</small>
                                    <b>{{ $log->created_at->format('H:i:s') }}</b>
                                </td>
                                <td><code>{{ $log->ip_address ?? '-' }}</code></td>
                                <td>
                                    <a href="{{ $log->url }}" target="_blank" class="text-dark">
                                        {{ $log->url }} <i class="fas fa-external-link-alt fa-xs text-muted"></i>
                                    </a>
                                </td>
                                <td>
                                    @if($log->device === 'mobile')
                                        <span class="badge badge-primary"><i class="fas fa-mobile-alt mr-1"></i> HP</span>
                                    @elseif($log->device === 'tablet')
                                        <span class="badge badge-info"><i class="fas fa-tablet-alt mr-1"></i> Tablet</span>
                                    @else
                                        <span class="badge badge-secondary"><i class="fas fa-desktop mr-1"></i> PC</span>
                                    @endif
                                </td>
                                <td>
                                    @if($log->referer)
                                        <span class="badge badge-light border">{{ $log->referer }}</span>
                                    @else
                                        <span class="text-muted small">Langsung Buka Web</span>
                                    @endif
                                </td>
                                <td>
                                    @if($log->city || $log->region)
                                        <i class="fas fa-map-marker-alt text-danger mr-1"></i>
                                        <b>{{ $log->city ?? '-' }}</b>, <small class="text-muted">{{ $log->region ?? $log->country }}</small>
                                    @else
                                        <span class="text-muted small">Tidak diketahui</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    Belum ada catatan log aktivitas pengunjung.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($logs->hasPages())
            <div class="card-footer bg-white d-flex justify-content-end">
                {{ $logs->links() }}
            </div>
        @endif
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const ctx = document.getElementById('visitorChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($chart['labels']) !!},
                datasets: [{
                    label: 'Pengunjung Unik',
                    data: {!! json_encode($chart['data']) !!},
                    borderColor: '#007bff',
                    backgroundColor: 'rgba(0, 123, 255, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 4,
                    pointBackgroundColor: '#007bff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 }
                    }
                }
            }
        });
    }
});
</script>
@endpush