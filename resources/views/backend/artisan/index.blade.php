@extends('backend.layouts')

@section('title', 'System Maintenance Utility')

@section('content')
<div class="maintenance-wrapper py-3">

    {{-- Top Navigation & Action --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 pb-3 border-bottom">
        <div class="d-flex align-items-center mb-2 mb-md-0">
            <div class="p-2 bg-dark rounded-circle mr-3 shadow-sm" style="width: 48px; height: 48px; display:flex; align-items:center; justify-content:center;">
                <i class="fas fa-terminal text-warning" style="font-size: 20px;"></i>
            </div>
            <div>
                <h4 class="font-weight-bold mb-0 text-dark" style="letter-spacing: -0.5px;">
                    System Maintenance Utility
                </h4>
                <small class="text-muted">Pusat kendali artisan & pemeliharaan server pesantren Daarul Qur'an Al-Jannah</small>
            </div>
        </div>
        <div>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-dark btn-back-dashboard px-3 py-2 shadow-sm">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>

    {{-- Alert Notifikasi Biasa (Fallback) --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-4">
            <i class="fas fa-exclamation-triangle mr-2"></i> {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    {{-- Top Info Status Cards --}}
    <div class="row mb-4">
        <!-- Environment & Version -->
        <div class="col-lg-4 col-md-6 mb-3 mb-lg-0">
            <div class="card status-card h-100 p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted font-weight-bold text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">Environment & Version</small>
                    <span class="badge badge-pill badge-primary px-2 py-1">{{ $systemInfo['app_version'] }}</span>
                </div>
                <h5 class="font-weight-bold mt-2 mb-0 text-dark text-capitalize">{{ $systemInfo['env'] }}</h5>
                <small class="text-muted mt-2">PHP {{ $systemInfo['php_version'] }} &middot; Laravel {{ $systemInfo['laravel_ver'] }}</small>
            </div>
        </div>

        <!-- Cache Store -->
        <div class="col-lg-4 col-md-6 mb-3 mb-lg-0">
            <div class="card status-card h-100 p-3">
                <small class="text-muted font-weight-bold text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">Cache Store</small>
                <h5 class="font-weight-bold mt-2 mb-0 text-dark">{{ $systemInfo['cache_driver'] }}</h5>
                <small class="text-muted mt-2">Driver cache yang sedang aktif</small>
            </div>
        </div>

        <!-- Total System Logs -->
        <div class="col-lg-4 col-md-12 mb-3 mb-lg-0">
            <div class="card status-card h-100 p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted font-weight-bold text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">Total File Log</small>
                    <span class="badge badge-pill badge-danger px-2 py-1">{{ $systemInfo['log_count'] }} File</span>
                </div>
                <h5 class="font-weight-bold mt-2 mb-0 text-danger">{{ $systemInfo['log_size'] }}</h5>
                <small class="text-muted mt-2">Ukuran file di <code>storage/logs/</code></small>
            </div>
        </div>
    </div>

    {{-- Layar Output Terminal Hitam --}}
    @if(session('output'))
        <div class="card terminal-card shadow-lg mb-4 border-0">
            <div class="card-header bg-dark border-secondary d-flex justify-content-between align-items-center py-2 px-3">
                <div class="d-flex align-items-center">
                    <span class="terminal-dot red mr-1"></span>
                    <span class="terminal-dot yellow mr-1"></span>
                    <span class="terminal-dot green mr-2"></span>
                    <span class="font-weight-bold text-light small"><i class="fas fa-terminal mr-2 text-success"></i>Terminal Output</span>
                </div>
                <small class="text-muted">{{ now()->format('H:i:s') }}</small>
            </div>
            <div class="card-body bg-darker p-3">
                <pre class="terminal-text mb-0">{{ session('output') }}</pre>
            </div>
        </div>
    @endif

    {{-- Grid 6 Kartu Aksi --}}
    <div class="row">

        <!-- 1. Clear All Caches -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card utility-action-card h-100">
                <div>
                    <div class="d-flex align-items-center mb-3">
                        <div class="action-icon-wrapper bg-orange-soft text-orange mr-3">
                            <i class="fas fa-trash-alt"></i>
                        </div>
                        <h6 class="action-title mb-0">Clear All Caches</h6>
                    </div>
                    <p class="action-desc">
                        Membersihkan cache rute, konfigurasi, tampilan blade, dan cache aplikasi sekaligus.
                    </p>
                    <div class="command-snippet">
                        <code>php artisan optimize:clear</code>
                    </div>
                </div>
                <form action="{{ route('admin.artisan.run') }}" method="POST" class="mt-3 form-artisan">
                    @csrf
                    <input type="hidden" name="action" value="optimize_clear">
                    <button type="button" class="btn btn-action-trigger btn-orange" 
                            data-title="Clear All Caches?" 
                            data-desc="Perintah [optimize:clear] akan mereset seluruh cache aplikasi dan rute." 
                            data-btn="Ya, Bersihkan!">
                        Clear All Caches
                    </button>
                </form>
            </div>
        </div>

        <!-- 2. Clear Blade Views -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card utility-action-card h-100">
                <div>
                    <div class="d-flex align-items-center mb-3">
                        <div class="action-icon-wrapper bg-amber-soft text-amber mr-3">
                            <i class="fas fa-eye"></i>
                        </div>
                        <h6 class="action-title mb-0">Clear Blade Views</h6>
                    </div>
                    <p class="action-desc">
                        Menghapus semua file compile template view Blade di storage framework.
                    </p>
                    <div class="command-snippet">
                        <code>php artisan view:clear</code>
                    </div>
                </div>
                <form action="{{ route('admin.artisan.run') }}" method="POST" class="mt-3 form-artisan">
                    @csrf
                    <input type="hidden" name="action" value="view_clear">
                    <button type="button" class="btn btn-action-trigger btn-amber" 
                            data-title="Clear Blade Views?" 
                            data-desc="Perintah [view:clear] akan menghapus seluruh cache render template HTML." 
                            data-btn="Ya, Hapus Cache View!">
                        Clear Blade Views
                    </button>
                </form>
            </div>
        </div>

        <!-- 3. Clear System Logs -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card utility-action-card h-100">
                <div>
                    <div class="d-flex align-items-center mb-3">
                        <div class="action-icon-wrapper bg-rose-soft text-rose mr-3">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h6 class="action-title mb-0">Clear System Logs</h6>
                    </div>
                    <p class="action-desc">
                        Mengosongkan dan menghapus seluruh file log error di storage/logs/*.log.
                    </p>
                    <div class="command-snippet">
                        <code>rm -f storage/logs/*.log</code>
                    </div>
                </div>
                <form action="{{ route('admin.artisan.run') }}" method="POST" class="mt-3 form-artisan">
                    @csrf
                    <input type="hidden" name="action" value="clear_logs">
                    <button type="button" class="btn btn-action-trigger btn-rose" 
                            data-title="Kosongkan File Log?" 
                            data-desc="Semua riwayat error log di storage/logs akan dihapus bersih untuk menghemat kuota hosting." 
                            data-btn="Ya, Hapus Log!">
                        Clear System Logs
                    </button>
                </form>
            </div>
        </div>

        <!-- 4. Optimize Cache (Production) -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card utility-action-card h-100">
                <div>
                    <div class="d-flex align-items-center mb-3">
                        <div class="action-icon-wrapper bg-blue-soft text-blue mr-3">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <h6 class="action-title mb-0">Optimize Cache (Production)</h6>
                    </div>
                    <p class="action-desc">
                        Mengkompilasi konfigurasi, rute, dan view sekaligus agar website super cepat.
                    </p>
                    <div class="command-snippet">
                        <code>config:cache &middot; route:cache &middot; view:cache</code>
                    </div>
                </div>
                <form action="{{ route('admin.artisan.run') }}" method="POST" class="mt-3 form-artisan">
                    @csrf
                    <input type="hidden" name="action" value="build_cache">
                    <button type="button" class="btn btn-action-trigger btn-blue" 
                            data-title="Build Cache Produksi?" 
                            data-desc="Semua rute dan konfigurasi akan dikunci ke memori cache agar loading web ngebut." 
                            data-btn="Ya, Buat Cache!">
                        Build Cache
                    </button>
                </form>
            </div>
        </div>

        <!-- 5. Prune Expired Records -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card utility-action-card h-100">
                <div>
                    <div class="d-flex align-items-center mb-3">
                        <div class="action-icon-wrapper bg-green-soft text-green mr-3">
                            <i class="fas fa-recycle"></i>
                        </div>
                        <h6 class="action-title mb-0">Prune Expired Records</h6>
                    </div>
                    <p class="action-desc">
                        Menghapus donasi pending lebih dari 7 hari dan catatan log visitor lebih dari 30 hari.
                    </p>
                    <div class="command-snippet">
                        <code>php artisan model:prune</code>
                    </div>
                </div>
                <form action="{{ route('admin.artisan.run') }}" method="POST" class="mt-3 form-artisan">
                    @csrf
                    <input type="hidden" name="action" value="model_prune">
                    <button type="submit" class="btn btn-action-trigger btn-green" 
                            data-title="Bersihkan Data Kadaluarsa?" 
                            data-desc="Donasi pending >7 hari & visitor log >30 hari akan dihapus otomatis." 
                            data-btn="Ya, Bersihkan!">
                        Prune Records
                    </button>
                </form>
            </div>
        </div>

        <!-- 6. Run Scheduler Manually -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card utility-action-card h-100">
                <div>
                    <div class="d-flex align-items-center mb-3">
                        <div class="action-icon-wrapper bg-teal-soft text-teal mr-3">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h6 class="action-title mb-0">Run Scheduler Manually</h6>
                    </div>
                    <p class="action-desc">
                        Memicu dan mengeksekusi semua jadwal tugas Laravel cron job sekarang juga.
                    </p>
                    <div class="command-snippet">
                        <code>php artisan schedule:run</code>
                    </div>
                </div>
                <form action="{{ route('admin.artisan.run') }}" method="POST" class="mt-3 form-artisan">
                    @csrf
                    <input type="hidden" name="action" value="schedule_run">
                    <button type="button" class="btn btn-action-trigger btn-teal" 
                            data-title="Jalankan Task Scheduler?" 
                            data-desc="Perintah schedule:run akan mengevaluasi dan mengeksekusi jadwal tugas otomatis sekarang." 
                            data-btn="Ya, Jalankan!">
                        Run Scheduler
                    </button>
                </form>
            </div>
        </div>

    </div>

</div>
@endsection

@push('styles')
{{-- SweetAlert2 CDN untuk Pop-up Elegan --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.6/dist/sweetalert2.min.css">

<style>
    /* ================= 1. HIDE SIDEBAR & FULL WIDTH MODE ================= */
    body .main-sidebar,
    body [data-widget="pushmenu"] {
        display: none !important;
    }
    body .content-wrapper {
        margin-left: 0 !important;
        background-color: #f8fafc !important;
        min-height: 100vh !important;
        padding: 1.5rem 2.5rem !important;
    }
    body .main-footer {
        margin-left: 0 !important;
    }
    body .main-header {
        margin-left: 0 !important;
    }

    /* Container */
    .maintenance-wrapper {
        max-width: 1400px;
        margin: 0 auto;
    }

    /* Tombol Kembali */
    .btn-back-dashboard {
        border-radius: 50px;
        font-weight: 600;
        font-size: 13.5px;
        transition: all 0.25s ease;
    }
    .btn-back-dashboard:hover {
        background-color: #1e293b;
        color: #fff;
        transform: translateX(-3px);
    }

    /* Status Card */
    .status-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.04);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .status-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.08);
    }

    /* Terminal Hitam */
    .terminal-card {
        border-radius: 12px;
        overflow: hidden;
    }
    .bg-darker {
        background-color: #0b0f19;
    }
    .terminal-dot {
        display: inline-block;
        width: 10px;
        height: 10px;
        border-radius: 50%;
    }
    .terminal-dot.red { background-color: #ef4444; }
    .terminal-dot.yellow { background-color: #f59e0b; }
    .terminal-dot.green { background-color: #10b981; }
    .terminal-text {
        color: #4ade80;
        font-family: 'JetBrains Mono', 'Fira Code', 'Courier New', monospace;
        font-size: 13px;
        line-height: 1.6;
        white-space: pre-wrap;
    }

    /* ================= 2. KARTU AKSI & ANIMASI SMOOTH ================= */
    .utility-action-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 16px;
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        position: relative;
    }
    .utility-action-card:hover {
        transform: translateY(-7px) scale(1.01);
        border-color: #cbd5e1;
        box-shadow: 0 16px 32px rgba(0, 0, 0, 0.08);
    }

    /* Icon Wrappers */
    .action-icon-wrapper {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }
    .bg-orange-soft { background-color: #ffedd5; }
    .text-orange { color: #ea580c; }
    
    .bg-amber-soft  { background-color: #fef3c7; }
    .text-amber  { color: #d97706; }

    .bg-rose-soft   { background-color: #ffe4e6; }
    .text-rose   { color: #e11d48; }

    .bg-blue-soft   { background-color: #dbeafe; }
    .text-blue   { color: #2563eb; }

    .bg-green-soft  { background-color: #dcfce7; }
    .text-green  { color: #16a34a; }

    .bg-teal-soft   { background-color: #ccfbf1; }
    .text-teal   { color: #0d9488; }

    /* Title & Desc */
    .action-title {
        font-weight: 700;
        font-size: 15.5px;
        color: #0f172a;
    }
    .action-desc {
        font-size: 13px;
        color: #64748b;
        line-height: 1.5;
        min-height: 42px;
        margin-bottom: 0.85rem;
    }

    /* Snippet Box */
    .command-snippet {
        background-color: #f1f5f9;
        border-radius: 8px;
        padding: 6px 10px;
        font-size: 12px;
        margin-bottom: 0.5rem;
    }
    .command-snippet code {
        color: #ef4444;
        font-weight: 600;
    }

    /* Action Buttons */
    .btn-action-trigger {
        width: 100%;
        border-radius: 10px;
        font-weight: 700;
        font-size: 13.5px;
        padding: 9px 14px;
        color: #ffffff;
        border: none;
        transition: all 0.2s ease-in-out;
        letter-spacing: 0.2px;
    }
    .btn-action-trigger:hover {
        color: #fff;
        opacity: 0.92;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.18);
    }
    .btn-action-trigger:active {
        transform: scale(0.98);
    }

    .btn-orange { background-color: #ea580c; }
    .btn-amber  { background-color: #d97706; }
    .btn-rose   { background-color: #e11d48; }
    .btn-blue   { background-color: #2563eb; }
    .btn-green  { background-color: #16a34a; }
    .btn-teal   { background-color: #0d9488; }
</style>
@endpush

@push('scripts')
{{-- SweetAlert2 JS --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.6/dist/sweetalert2.all.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    // Tangani semua klik tombol aksi
    document.querySelectorAll('.btn-action-trigger').forEach(button => {
        button.addEventListener('click', function () {
            const form  = this.closest('form');
            const title = this.getAttribute('data-title') || 'Yakin jalankan perintah?';
            const text  = this.getAttribute('data-desc')  || 'Tindakan ini akan dieksekusi di server.';
            const btn   = this.getAttribute('data-btn')   || 'Ya, Jalankan';

            Swal.fire({
                title: title,
                text: text,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#0f172a',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: btn,
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'rounded-xl shadow-2xl',
                    confirmButton: 'px-4 py-2 rounded-lg font-weight-bold',
                    cancelButton: 'px-4 py-2 rounded-lg font-weight-bold'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Tampilkan pop-up loading yang elegan saat artisan sedang diproses
                    Swal.fire({
                        title: 'Mengeksekusi Perintah...',
                        html: 'Mohon tunggu sebentar, server sedang memproses perintah artisan.',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Submit form
                    form.submit();
                }
            });
        });
    });
});
</script>
@endpush