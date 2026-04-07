<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Edit Profil - Portal Pelanggan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/assets/scss/style.scss', 'resources/assets/js/main.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background: #f3f6ff; }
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
            <div class="d-flex align-items-center gap-2">
                <div class="d-flex align-items-center justify-content-center rounded-circle bg-white text-primary fw-bold"
                     style="width:32px;height:32px;font-size:13px;">
                    {{ strtoupper(substr($customer->name, 0, 1)) }}
                </div>
                <span class="text-white fw-medium d-none d-md-inline small">{{ $customer->name }}</span>
            </div>
        </div>
    </nav>

    <div class="container py-5" style="max-width:680px;">
        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="rounded-3 p-2 bg-primary bg-opacity-10">
                <i class="ti ti-user-circle fs-3 text-primary"></i>
            </div>
            <div>
                <h1 class="h3 fw-bold mb-0">Edit Profil</h1>
                <p class="text-muted small mb-0">Perbarui informasi akun Anda</p>
            </div>
        </div>

        @if(session('success'))
        <div class="alert border-0 rounded-4 shadow-sm mb-4 d-flex align-items-center gap-2"
            style="background:#19875415;border-left:4px solid #198754 !important;">
            <i class="ti ti-circle-check text-success fs-5"></i>
            <span class="small fw-medium text-success">{{ session('success') }}</span>
        </div>
        @endif

        <!-- Informasi Dasar -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4 d-flex align-items-center gap-2">
                    <i class="ti ti-user text-primary"></i> Informasi Pribadi
                </h5>
                <form method="POST" action="{{ route('customer.profile.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium small">Nama Lengkap <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="ti ti-user text-muted"></i></span>
                                <input type="text" class="form-control border-start-0 @error('name') is-invalid @enderror"
                                    name="name" value="{{ old('name', $customer->name) }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium small">Email <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="ti ti-mail text-muted"></i></span>
                                <input type="email" class="form-control border-start-0 @error('email') is-invalid @enderror"
                                    name="email" value="{{ old('email', $customer->email) }}" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium small">Nomor HP</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="ti ti-phone text-muted"></i></span>
                                <input type="text" class="form-control border-start-0 @error('phone') is-invalid @enderror"
                                    name="phone" value="{{ old('phone', $customer->phone) }}" placeholder="08XXXXXXXXXX">
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium small">Alamat</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="ti ti-map-pin text-muted"></i></span>
                                <input type="text" class="form-control border-start-0 @error('address') is-invalid @enderror"
                                    name="address" value="{{ old('address', $customer->address) }}" placeholder="Alamat singkat">
                                @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                        <i class="ti ti-lock text-muted"></i> Ubah Password <span class="text-muted small fw-normal">(kosongkan jika tidak ingin mengubah)</span>
                    </h6>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-medium small">Password Saat Ini</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="ti ti-lock text-muted"></i></span>
                                <input type="password" class="form-control border-start-0 @error('current_password') is-invalid @enderror"
                                    name="current_password" placeholder="Masukkan password saat ini">
                                @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium small">Password Baru</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="ti ti-key text-muted"></i></span>
                                <input type="password" class="form-control border-start-0 @error('password') is-invalid @enderror"
                                    name="password" placeholder="Min. 8 karakter">
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium small">Konfirmasi Password Baru</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="ti ti-key text-muted"></i></span>
                                <input type="password" class="form-control border-start-0"
                                    name="password_confirmation" placeholder="Ulangi password baru">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-3 mt-4">
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">
                            <i class="ti ti-check me-1"></i>Simpan Perubahan
                        </button>
                        <a href="{{ route('customer.dashboard') }}" class="btn btn-light rounded-pill px-4 border">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <footer class="text-center py-4 text-muted small">
        &copy; {{ date('Y') }} Laundry Management System.
    </footer>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        @if(session('success'))
        Swal.mixin({toast:true, position:'top-end', showConfirmButton:false, timer:3000}).fire({
            icon: 'success', title: '{{ session("success") }}'
        });
        @endif
    });
    </script>
</body>
</html>
