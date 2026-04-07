<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Semua Transaksi - Portal Pelanggan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/assets/scss/style.scss', 'resources/assets/js/main.js'])
    <style>
        body { background: #f3f6ff; }
        .status-badge {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 4px 10px; border-radius: 50px; font-size: .72rem; font-weight: 600;
        }
    </style>
</head>
<body>
    <!-- TOPBAR -->
    <nav class="navbar px-4 py-3 sticky-top" style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('customer.dashboard') }}" class="text-white text-decoration-none d-flex align-items-center gap-2">
                    <i class="ti ti-arrow-left fs-5"></i>
                    <div class="bg-white bg-opacity-25 p-2 rounded-circle">
                        <i class="ti ti-washing-machine fs-5 text-white"></i>
                    </div>
                    <span class="fs-5 fw-bold text-white">Portal Pelanggan</span>
                </a>
            </div>
            <ul class="navbar-nav align-items-center flex-row gap-2">
                <li class="nav-item dropdown">
                    <a class="nav-link d-flex align-items-center gap-2 p-0" href="#" role="button" data-bs-toggle="dropdown">
                        <div class="d-flex align-items-center justify-content-center rounded-circle bg-white text-primary fw-bold"
                             style="width:32px;height:32px;font-size:13px;">
                            {{ strtoupper(substr(Auth::guard('customer')->user()->name, 0, 1)) }}
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-4 mt-2 p-0">
                        <li><a href="{{ route('customer.dashboard') }}" class="dropdown-item py-2"><i class="ti ti-home me-2 text-primary"></i>Dashboard</a></li>
                        <li><a href="{{ route('customer.profile.edit') }}" class="dropdown-item py-2"><i class="ti ti-user-circle me-2 text-muted"></i>Edit Profil</a></li>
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

    <div class="container py-5">
        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="rounded-3 p-2 bg-primary bg-opacity-10">
                <i class="ti ti-receipt-2 fs-3 text-primary"></i>
            </div>
            <div>
                <h1 class="h3 fw-bold mb-0">Semua Transaksi</h1>
                <p class="text-muted small mb-0">Riwayat lengkap transaksi laundry Anda</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr style="background:linear-gradient(90deg,#f0f4ff,#e8eeff);border-bottom:2px solid #e9ecef;">
                                <th class="py-3 ps-4 text-muted fw-semibold small text-uppercase" style="letter-spacing:.5px;">Invoice</th>
                                <th class="py-3 text-muted fw-semibold small text-uppercase" style="letter-spacing:.5px;">Layanan</th>
                                <th class="py-3 text-muted fw-semibold small text-uppercase" style="letter-spacing:.5px;">Total</th>
                                <th class="py-3 text-muted fw-semibold small text-uppercase" style="letter-spacing:.5px;">Status</th>
                                <th class="py-3 pe-4 text-muted fw-semibold small text-uppercase" style="letter-spacing:.5px;">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $trx)
                            <tr>
                                <td class="ps-4 py-3">
                                    <div class="fw-semibold small font-monospace text-primary">{{ $trx->invoice_number }}</div>
                                    <div class="badge rounded-pill px-2 mt-1" style="background:{{ $trx->payment_status_color }}20;color:{{ $trx->payment_status_color }};font-size:.65rem;">
                                        {{ $trx->payment_status_label }}
                                    </div>
                                </td>
                                <td class="py-3" style="max-width:200px;">
                                    <div class="small fw-medium">{{ $trx->items->count() }} item</div>
                                    <div class="text-muted text-truncate" style="font-size:.72rem;">{{ $trx->items->pluck('service_name')->join(', ') }}</div>
                                </td>
                                <td class="py-3">
                                    <span class="fw-bold text-dark small">{{ $trx->formatted_total }}</span>
                                </td>
                                <td class="py-3">
                                    <span class="status-badge" style="background:{{ $trx->order_status_color }}20;color:{{ $trx->order_status_color }};">
                                        {{ $trx->order_status_label }}
                                    </span>
                                </td>
                                <td class="pe-4 py-3">
                                    <div class="small text-muted">{{ $trx->created_at->format('d M Y') }}</div>
                                    <div class="text-muted" style="font-size:.7rem;">{{ $trx->created_at->format('H:i') }}</div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="ti ti-receipt-off text-muted opacity-25 mb-3" style="font-size:3rem;display:block;"></i>
                                    <h5 class="fw-bold text-muted mb-1">Belum ada transaksi</h5>
                                    <p class="text-muted small">Riwayat cucian Anda akan muncul di sini.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($transactions->hasPages())
            <div class="card-footer border-top-0 bg-transparent px-4 py-3">
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <div class="text-muted small">
                        Menampilkan {{ $transactions->firstItem() }}–{{ $transactions->lastItem() }} dari {{ $transactions->total() }}
                    </div>
                    <div>{{ $transactions->links('vendor.pagination.custom') }}</div>
                </div>
            </div>
            @endif
        </div>
    </div>

    <footer class="text-center py-4 text-muted small">
        &copy; {{ date('Y') }} Laundry Management System.
    </footer>
</body>
</html>
