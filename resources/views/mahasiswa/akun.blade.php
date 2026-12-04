@extends('layout.master')

@section('header')
    <div>
        <h4 class="mb-0 fw-bold">Edit Informasi Akun</h4>
    </div>
@endsection

@section('title', 'Edit Informasi Akun')

@section('custom-content')
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="mb-0"></h3>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row g-4 align-items-start">
                {{-- Kolom Kiri: Informasi Akun --}}
                <div class="col-lg-8">
                    <form action="{{ route('mahasiswa.akun.profil') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="card mb-3">
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-1">Informasi akun</h5>
                                <p class="text-secondary small mb-4">
                                    Data ini dipakai sebagai identitas saat mengambil kunci di Ruang Server.
                                </p>

                                <div class="mb-3">
                                    <label for="nim_nip" class="form-label fw-medium">NIM</label>
                                    <input type="text" id="nim_nip" class="form-control bg-light" value="{{ $user->nim_nip }}" readonly>
                                </div>

                                <div class="mb-3">
                                    <label for="name" class="form-label fw-medium">Nama lengkap</label>
                                    <input type="text" id="name" name="name"
                                        class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name', $user->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="kelas_jurusan" class="form-label fw-medium">Kelas / Prodi</label>
                                        <select id="kelas_jurusan" name="kelas_jurusan"
                                            class="form-select @error('kelas_jurusan') is-invalid @enderror" required>
                                            <option value="">-- Pilih Kelas / Prodi --</option>
                                            @foreach (config('akademik.kelas') as $kelas)
                                                <option value="{{ $kelas }}" {{ old('kelas_jurusan', $user->kelas_jurusan) === $kelas ? 'selected' : '' }}>
                                                    {{ $kelas }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('kelas_jurusan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="angkatan" class="form-label fw-medium">Angkatan</label>
                                        <select id="angkatan" name="angkatan"
                                            class="form-select @error('angkatan') is-invalid @enderror" required>
                                            <option value="">-- Pilih Angkatan --</option>
                                            @foreach (config('akademik.angkatan') as $angkatan)
                                                <option value="{{ $angkatan }}" {{ old('angkatan', $user->angkatan) === $angkatan ? 'selected' : '' }}>
                                                    {{ $angkatan }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('angkatan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label fw-medium">Email</label>
                                    <input type="email" id="email" name="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email', $user->email) }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-0">
                                    <label for="no_wa" class="form-label fw-medium">Nomor WhatsApp</label>
                                    <input type="text" id="no_wa" name="no_wa"
                                        class="form-control @error('no_wa') is-invalid @enderror"
                                        value="{{ old('no_wa', $user->no_wa) }}" required>
                                    @error('no_wa')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn text-white fw-medium px-4 py-2" style="background-color: #001F3F;">
                                Simpan perubahan
                            </button>
                            <a href="{{ route('mahasiswa.beranda') }}" class="btn btn-outline-secondary px-4 py-2">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>

                {{-- Kolom Kanan: Ubah Password & Info --}}
                <div class="col-lg-4">
                    <div class="card mb-3">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3">Ubah password</h5>
                            <form action="{{ route('mahasiswa.akun.password') }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="mb-3">
                                    <label for="current_password" class="form-label fw-medium">Password saat ini</label>
                                    <div class="position-relative">
                                        <input type="password" id="current_password" name="current_password"
                                            class="form-control pe-5 @error('current_password') is-invalid @enderror"
                                            placeholder="Masukkan password" required>
                                        <button type="button" class="btn border-0 bg-transparent text-secondary position-absolute top-50 end-0 translate-middle-y me-1 p-1 toggle-pw" data-target="current_password" aria-label="Tampilkan password">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                    @error('current_password')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="password" class="form-label fw-medium">Password baru</label>
                                    <div class="position-relative">
                                        <input type="password" id="password" name="password"
                                            class="form-control pe-5 @error('password') is-invalid @enderror"
                                            placeholder="Minimal 8 karakter" required>
                                        <button type="button" class="btn border-0 bg-transparent text-secondary position-absolute top-50 end-0 translate-middle-y me-1 p-1 toggle-pw" data-target="password" aria-label="Tampilkan password">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                    @error('password')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="password_confirmation" class="form-label fw-medium">Konfirmasi password baru</label>
                                    <div class="position-relative">
                                        <input type="password" id="password_confirmation" name="password_confirmation"
                                            class="form-control pe-5" placeholder="Ulangi password baru" required>
                                        <button type="button" class="btn border-0 bg-transparent text-secondary position-absolute top-50 end-0 translate-middle-y me-1 p-1 toggle-pw" data-target="password_confirmation" aria-label="Tampilkan password">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-outline-secondary">
                                    Perbarui password
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="alert alert-info d-flex align-items-start mb-0" role="alert">
                        <i class="bi bi-info-circle me-2 mt-1"></i>
                        <small>
                            Ganti password bila orang lain mengetahuinya. Pengambilan dan pengembalian kunci tercatat memakai akun Anda.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    document.querySelectorAll('.toggle-pw').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const input = document.getElementById(this.dataset.target);
            const icon = this.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        });
    });
</script>
@endsection
