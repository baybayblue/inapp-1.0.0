<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <title>Dashboard - Portal Pelanggan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Dashboard pelanggan laundry - pantau status cucian dan riwayat transaksi">
    @vite(['resources/assets/scss/style.scss', 'resources/assets/js/main.js'])
    <style>
        body { background: #f3f6ff; }
        .portal-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            padding-bottom: 5rem;
            margin-bottom: -4rem;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .stat-card {
            transition: transform .2s, box-shadow .2s;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(13,110,253,.15) !important;
        }
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            border-radius: 50px;
            font-size: .72rem;
            font-weight: 600;
        }
        .topnav {
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(10px);
        }
    </style>
</head>

<body>
    <!-- TOPBAR -->
    <nav class="navbar px-4 py-3 sticky-top" style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <div class="bg-white bg-opacity-25 p-2 rounded-circle">
                    <i class="ti ti-washing-machine fs-4 text-white"></i>
                </div>
                <span class="fs-5 fw-bold text-white">Portal Pelanggan</span>
            </div>

            <ul class="navbar-nav align-items-center flex-row gap-2">
                <!-- Notifications placeholder -->
                <li class="nav-item">
                    <a href="{{ route('customer.transactions.index') }}" class="btn btn-sm btn-white text-primary rounded-pill px-3 bg-white bg-opacity-20 text-white border-0 d-none d-md-flex align-items-center gap-1">
                        <i class="ti ti-receipt"></i> Transaksi Saya
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link d-flex align-items-center gap-2 p-0" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="d-flex align-items-center justify-content-center rounded-circle bg-white text-primary fw-bold"
                             style="width:36px;height:36px;font-size:14px;flex-shrink:0;">
                            {{ strtoupper(substr(Auth::guard('customer')->user()->name, 0, 1)) }}
                        </div>
                        <span class="d-none d-md-inline fw-medium text-white">{{ Auth::guard('customer')->user()->name }}</span>
                        <i class="ti ti-chevron-down fs-6 text-white opacity-75"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-4 mt-2 p-0" style="min-width:200px;">
                        <li>
                            <div class="px-3 py-3 border-bottom">
                                <div class="fw-semibold small">{{ Auth::guard('customer')->user()->name }}</div>
                                <div class="text-muted" style="font-size:.75rem;">{{ Auth::guard('customer')->user()->email }}</div>
                            </div>
                        </li>
                        <li>
                            <a href="{{ route('customer.profile.edit') }}" class="dropdown-item d-flex align-items-center gap-2 py-2">
                                <i class="ti ti-user-circle text-primary"></i> Edit Profil
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('customer.transactions.index') }}" class="dropdown-item d-flex align-items-center gap-2 py-2">
                                <i class="ti ti-receipt text-muted"></i> Semua Transaksi
                            </a>
                        </li>
                        <li><hr class="dropdown-divider m-0"></li>
                        <li>
                            <form method="POST" action="{{ route('customer.logout') }}" class="m-0">
                                @csrf
                                <button type="submit" class="dropdown-item d-flex align-items-center gap-2 py-2 text-danger">
                                    <i class="ti ti-logout"></i> Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>

    <!-- HEADER HERO -->
    <div class="portal-header text-white pt-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <span class="badge bg-white text-primary mb-3 px-3 py-2 rounded-pill small fw-semibold">
                        <i class="ti ti-star-filled me-1"></i>Selamat Datang
                    </span>
                    <h1 class="display-5 fw-bold mb-2">Halo, {{ explode(' ', Auth::guard('customer')->user()->name)[0] }}! 👋</h1>
                    <p class="fs-5 opacity-75 mb-0">Pantau status cucian dan riwayat transaksi Anda di sini.</p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <span class="badge bg-white bg-opacity-25 text-white px-3 py-2 rounded-pill">
                        <i class="ti ti-calendar me-1"></i>{{ now()->format('d M Y') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- STATS CARDS (overlapping header) -->
    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm rounded-4 stat-card glass-card h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="rounded-3 p-2" style="background:linear-gradient(135deg,#0d6efd,#3b82f6);">
                                <i class="ti ti-receipt-2 text-white fs-4"></i>
                            </div>
                            <div>
                                <div class="text-muted small fw-medium">Total Transaksi</div>
                                <h3 class="fw-bold mb-0 text-primary">{{ $totalTransactions }}</h3>
                            </div>
                        </div>
                        <div class="progress" style="height:4px;">
                            <div class="progress-bar bg-primary" style="width:{{ min(100, $totalTransactions * 10) }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm rounded-4 stat-card glass-card h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="rounded-3 p-2" style="background:linear-gradient(135deg,#198754,#22c55e);">
                                <i class="ti ti-wallet text-white fs-4"></i>
                            </div>
                            <div>
                                <div class="text-muted small fw-medium">Total Pengeluaran</div>
                                <h3 class="fw-bold mb-0 text-success" style="font-size:1.4rem;">Rp {{ number_format($totalSpending, 0, ',', '.') }}</h3>
                            </div>
                        </div>
                        <div class="progress" style="height:4px;">
                            <div class="progress-bar bg-success" style="width:70%"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm rounded-4 stat-card glass-card h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <div class="rounded-3 p-2" style="background:linear-gradient(135deg,#fd7e14,#fb923c);">
                                <i class="ti ti-clock text-white fs-4"></i>
                            </div>
                            <div class="flex-grow-1 min-w-0">
                                <div class="text-muted small fw-medium">Transaksi Terakhir</div>
                                @if($lastTransaction)
                                <div class="fw-bold text-dark small font-monospace text-truncate">{{ $lastTransaction->invoice_number }}</div>
                                @else
                                <div class="fw-bold text-muted small">Belum ada</div>
                                @endif
                            </div>
                        </div>
                        @if($lastTransaction)
                        <div class="d-flex align-items-center justify-content-between mt-2">
                            <span class="status-badge" style="background:{{ $lastTransaction->order_status_color }}20;color:{{ $lastTransaction->order_status_color }};">
                                {{ $lastTransaction->order_status_label }}
                            </span>
                            <span class="fw-semibold text-dark small">{{ $lastTransaction->formatted_total }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- ACTIVE TRANSACTIONS -->
        @if($activeTransactions->count() > 0)
        <div class="card border-0 shadow-sm rounded-4 glass-card mb-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-2 mb-4">
                    <div class="bg-warning bg-opacity-15 rounded-2 p-2">
                        <i class="ti ti-loader text-warning fs-5"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0">Cucian Aktif</h5>
                        <p class="text-muted small mb-0">Pesanan yang sedang diproses</p>
                    </div>
                </div>
                <div class="row g-3">
                    @foreach($activeTransactions as $trx)
                    <div class="col-12 col-md-6">
                        <div class="rounded-4 p-3 h-100" style="background:#f8faff;border:1.5px solid #e8eeff;">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="fw-semibold small font-monospace text-primary">{{ $trx->invoice_number }}</div>
                                <span class="status-badge" style="background:{{ $trx->order_status_color }}20;color:{{ $trx->order_status_color }};">
                                    {{ $trx->order_status_label }}
                                </span>
                            </div>
                            <div class="small text-muted mb-2">{{ $trx->items->pluck('service_name')->join(', ') }}</div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted small">{{ $trx->created_at->diffForHumans() }}</span>
                                <span class="fw-bold text-dark small">{{ $trx->formatted_total }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- RECENT TRANSACTIONS -->
        <div class="card border-0 shadow-sm rounded-4 glass-card mb-5">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="d-flex align-items-center gap-2">
                        <div class="bg-primary bg-opacity-10 rounded-2 p-2">
                            <i class="ti ti-history text-primary fs-5"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">Riwayat Transaksi</h5>
                            <p class="text-muted small mb-0">5 transaksi terbaru</p>
                        </div>
                    </div>
                    <a href="{{ route('customer.transactions.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                        Lihat semua <i class="ti ti-arrow-right ms-1"></i>
                    </a>
                </div>

                @forelse($recentTransactions as $trx)
                <div class="d-flex align-items-center gap-3 py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:44px;height:44px;background:{{ $trx->order_status_color }}20;">
                        <i class="ti ti-shopping-bag fs-5" style="color:{{ $trx->order_status_color }};"></i>
                    </div>
                    <div class="flex-grow-1 min-w-0">
                        <div class="fw-semibold small font-monospace text-truncate text-primary">{{ $trx->invoice_number }}</div>
                        <div class="text-muted small text-truncate">{{ $trx->items->pluck('service_name')->join(', ') }}</div>
                        <div class="text-muted" style="font-size:.7rem;">{{ $trx->created_at->format('d M Y') }}</div>
                    </div>
                    <div class="text-end flex-shrink-0">
                        <div class="fw-bold small">{{ $trx->formatted_total }}</div>
                        <span class="status-badge" style="background:{{ $trx->order_status_color }}20;color:{{ $trx->order_status_color }};">
                            {{ $trx->order_status_label }}
                        </span>
                    </div>
                </div>
                @empty
                <div class="text-center py-5">
                    <i class="ti ti-receipt-off text-muted opacity-25 mb-3" style="font-size:4rem;display:block;"></i>
                    <h5 class="fw-bold text-dark mb-1">Belum ada transaksi</h5>
                    <p class="text-muted mb-0 mx-auto" style="max-width:350px;">
                        Ketika Anda menitipkan pakaian untuk dicuci, riwayat transaksi akan muncul di sini.
                    </p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <footer class="text-center py-4 text-muted small">
        <div class="container">
            &copy; {{ date('Y') }} Laundry Management System. All rights reserved.
        </div>
    </footer>
</body>
</html>
