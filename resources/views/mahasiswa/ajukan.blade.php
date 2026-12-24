@extends('layout.master')

@section('header')
    <div>
        <h4 class="mb-0 fw-bold">Ajukan Peminjaman</h4>
    </div>
@endsection

@section('custom-content')
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <h3 class="mb-0"></h3>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title fw-bold mb-0">Perhatikan Sebelum Meminjam!</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-2">Pengajuan masuk ke Aslab untuk ditinjau. Hasilnya muncul di Notifikasi.</p>
                        <p class="mb-0">Pembatalan hanya bisa selama status masih pending.</p>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header d-block">
                        <h5 class="fw-bold mb-1">Data peminjaman</h5>
                        <p class="text-secondary small mb-0">Lengkapi lab, tanggal, jam, dan keperluan. Sistem memeriksa
                            ketersediaan dan konflik jadwal sebelum pengajuan dikirim.</p>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('mahasiswa.ajukan.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="lab_id" class="form-label fw-medium">Lab</label>
                                <select name="lab_id" id="lab_id" class="form-select" required>
                                    <option value="" disabled selected @selected(!old('lab_id'))>Pilih Laboratorium</option>
                                    @foreach ($labs as $lab)
                                        <!-- <option value="{{ $lab->id }}" {{ $lab->status === \App\Enums\LabStatus::Maintenance ? 'disabled' : '' }}>
                                                    {{ $lab->nama_lab }}
                                                    {{ $lab->status === \App\Enums\LabStatus::Maintenance ? '(Maintenance - Tidak bisa dipinjam)' : '' }}
                                                </option> -->
                                        <option value="{{ $lab->id }}" @selected(old('lab_id') == $lab->id)
                                            @disabled($lab->status === \App\Enums\LabStatus::Maintenance)>
                                            {{ $lab->nama_lab }}
                                            {{ $lab->status === \App\Enums\LabStatus::Maintenance ? '(Maintenance - Tidak bisa dipinjam)' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('lab_id')
                                    <small class="text-danger d-block mt-1">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="mata_kuliah" class="form-label fw-medium">Mata kuliah</label>
                                <select id="mata_kuliah" name="mata_kuliah" class="form-select" required>
                                    <option value="">Ketik atau pilih mata kuliah...</option>
                                    @foreach ($daftarMatkul as $matkul)
                                        <option value="{{ $matkul }}" {{ old('mata_kuliah') === $matkul ? 'selected' : '' }}>
                                            {{ $matkul }}
                                        </option>
                                    @endforeach
                                    @if (old('mata_kuliah') && !$daftarMatkul->contains(old('mata_kuliah')))
                                        <option value="{{ old('mata_kuliah') }}" selected>{{ old('mata_kuliah') }}</option>
                                    @endif
                                </select>
                                @error('mata_kuliah')
                                    <small class="text-danger d-block mt-1">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="tanggal_peminjaman" class="form-label fw-medium">Tanggal</label>
                                <input type="date" name="tanggal_peminjaman" id="tanggal_peminjaman" class="form-control"
                                    min="{{ now()->toDateString() }}" max="{{ now()->addDays(7)->toDateString() }}"
                                    value="{{ old('tanggal_peminjaman') }}" required>
                                @error('tanggal_peminjaman')
                                    <small class="text-danger d-block mt-1">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="jam_mulai" class="form-label fw-medium">Jam mulai</label>
                                    <!-- testing tanpa batas waktu -->
                                    <!-- <input type="time" name="jam_mulai" id="jam_mulai" class="form-control"
                                            min="06:00" max="17:59" value="{{ old('jam_mulai') }}" required> -->
                                    <input type="time" name="jam_mulai" id="jam_mulai" class="form-control" min="00:00"
                                        max="23:59" value="{{ old('jam_mulai') }}" required>
                                    @error('jam_mulai')
                                        <small class="text-danger d-block mt-1">{{ $message }}</small>
                                    @enderror
                                    <small id="jamMinimalHint" class="text-secondary d-block mt-1">Jam operasional lab:
                                        06:00 - 18:00.</small>
                                </div>
                                <div class="col-md-6">
                                    <label for="jam_selesai" class="form-label fw-medium">Jam selesai</label>
                                    <!-- testing tanpa batas waktu -->
                                    <!-- <input type="time" name="jam_selesai" id="jam_selesai" class="form-control"
                                            min="06:00" max="18:00" value="{{ old('jam_selesai') }}" required> -->
                                    <input type="time" name="jam_selesai" id="jam_selesai" class="form-control" min="00:00"
                                        max="23:59" value="{{ old('jam_selesai') }}" required>
                                    @error('jam_selesai')
                                        <small class="text-danger d-block mt-1">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="keperluan" class="form-label fw-medium">Keperluan</label>
                                <textarea name="keperluan" id="keperluan" rows="4" class="form-control"
                                    placeholder="isi keperluan peminjaman lab disini"
                                    required>{{ old('keperluan') }}</textarea>
                            </div>

                            <div class="row g-2">
                                <div class="col-md-6">
                                    <button type="submit" class="btn red-bg w-100 py-2 fw-medium">
                                        Kirim pengajuan
                                    </button>
                                </div>
                                <div class="col-md-6">
                                    <a href="{{ route('mahasiswa.beranda') }}" class="btn red-outline w-100 py-2 fw-medium">
                                        Batal
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="alert alert-warning border border-warning d-flex align-items-center mb-4" role="alert"
                    style="background-color: #fffbeb; color: #854d0e;">
                    <i class="bi bi-exclamation-triangle me-2 fs-5"></i>
                    <div>Kunci diambil sendiri di meja depan Ruang Server dengan menaruh KTM.</div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script>
        new TomSelect('#mata_kuliah', {
            create: true,
            sortField: { field: 'text', direction: 'asc' },
            placeholder: 'Ketik atau pilih mata kuliah...',
        });

        // Batas jam mulai: 06:00 - 18:00 (dan untuk hari ini minimal menit sekarang)
        const hariIni = @json(now()->toDateString());
        const jamSekarang = @json(now()->format('H:i'));
        const tanggalInput = document.getElementById('tanggal_peminjaman');
        const jamMulaiInput = document.getElementById('jam_mulai');
        const jamHint = document.getElementById('jamMinimalHint');

        function perbaruiBatasJamMulai() {
            if (tanggalInput.value !== hariIni) {
                jamMulaiInput.min = '06:00';
                jamHint.textContent = 'Jam operasional lab: 06:00 - 18:00.';
                return;
            }

            const minHariIni = jamSekarang > '06:00' ? jamSekarang : '06:00';
            jamMulaiInput.min = minHariIni;
            jamHint.textContent = jamSekarang >= '18:00'
                ? 'Jam operasional hari ini (06:00 - 18:00) sudah berakhir, silakan pilih tanggal lain.'
                : 'Jam operasional: 06:00 - 18:00 (untuk hari ini minimal ' + minHariIni + ').';
        }

        tanggalInput.addEventListener('change', perbaruiBatasJamMulai);
        perbaruiBatasJamMulai();
    </script>
@endsection