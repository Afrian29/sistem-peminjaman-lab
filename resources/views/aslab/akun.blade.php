@extends('layout.master')

@section('header')
    <h5 class="mb-0 fw-bold">Kelola Akun Aslab</h5>
@endsection

@section('custom-content')
<main class="app-main">
    <div class="app-content-header py-3">
        <div class="container-fluid"></div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row g-4">

                {{-- Card 1: Edit Profil --}}
                <div class="col-md-7">
                    <div class="card shadow-sm">
                        <div class="card-header">
                            <h5 class="card-title mb-0 fw-bold">
                                <i class="bi bi-person-gear me-2 red-tx"></i>Data Profil
                            </h5>
                        </div>
                        <form action="{{ route('aslab.akun.profil') }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">NIM / NIP</label>
                                    <input type="text" class="form-control" value="{{ $user->nim_nip }}" readonly>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Nama Lengkap</label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name', $user->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Email</label>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email', $user->email) }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Nomor WA</label>
                                        <input type="text" name="no_wa" class="form-control @error('no_wa') is-invalid @enderror"
                                            value="{{ old('no_wa', $user->no_wa) }}">
                                        @error('no_wa')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Prodi / Kelas</label>
                                        <input type="text" name="kelas_jurusan" class="form-control @error('kelas_jurusan') is-invalid @enderror"
                                            value="{{ old('kelas_jurusan', $user->kelas_jurusan) }}">
                                        @error('kelas_jurusan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save me-1"></i> Simpan Profil
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Card 2: Ganti Password --}}
                <div class="col-md-5">
                    <div class="card shadow-sm">
                        <div class="card-header">
                            <h5 class="card-title mb-0 fw-bold">
                                <i class="bi bi-shield-lock me-2 red-tx"></i>Ganti Password
                            </h5>
                        </div>
                        <form action="{{ route('aslab.akun.password') }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Password Lama</label>
                                    <input type="password" name="current_password"
                                        class="form-control @error('current_password') is-invalid @enderror" required>
                                    @error('current_password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Password Baru</label>
                                    <input type="password" name="password"
                                        class="form-control @error('password') is-invalid @enderror" required>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Konfirmasi Password Baru</label>
                                    <input type="password" name="password_confirmation" class="form-control" required>
                                </div>
                            </div>
                            <div class="card-footer text-end">
                                <button type="submit" class="btn btn-warning">
                                    <i class="bi bi-key me-1"></i> Ubah Password
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</main>

@if (session('success'))
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Swal.fire({
            toast: true,
            position: 'bottom-end',
            icon: 'success',
            title: @json(session('success')),
            showConfirmButton: false,
            timer: 3000,
        });
    </script>
@endif
@endsection