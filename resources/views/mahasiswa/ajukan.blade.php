@extends('layout.master')

@section('header')
    <div>
        <h4 class="mb-0 fw-bold">Ajukan Peminjaman</h4>
    </div>
@endsection

@section('custom-content')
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
                    <p class="text-secondary small mb-0">Lengkapi lab, tanggal, jam, dan keperluan. Sistem memeriksa ketersediaan dan konflik jadwal sebelum pengajuan dikirim.</p>
                </div>
                <div class="card-body">
                    <form action="{{ route('mahasiswa.ajukan.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="lab_id" class="form-label fw-medium">Lab</label>
                            <select name="lab_id" id="lab_id" class="form-select" required>
                                <option value="" disabled selected>Pilih Laboratorium</option>
                                @foreach ($labs as $lab)
                                    <option value="{{ $lab->id }}" {{ $lab->status === \App\Enums\LabStatus::Maintenance ? 'disabled' : '' }}>
                                        {{ $lab->nama_lab }} {{ $lab->status === \App\Enums\LabStatus::Maintenance ? '(Maintenance - Tidak bisa dipinjam)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('lab_id')
                                <small class="text-danger d-block mt-1">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="mata_kuliah" class="form-label fw-medium">Mata kuliah</label>
                            <div class="input-group">
                                <select id="semester" class="form-select flex-grow-0 w-auto bg-light" aria-label="Filter semester">
                                    @foreach (array_keys($mataKuliahPerSemester) as $sem)
                                        <option value="{{ $sem }}" {{ (int) old('semester', $semesterDefault) === (int) $sem ? 'selected' : '' }}>
                                            Semester {{ $sem }}
                                        </option>
                                    @endforeach
                                </select>
                                <select name="mata_kuliah" id="mata_kuliah" class="form-select" required>
                                    <option value="" disabled selected>Pilih Mata Kuliah</option>
                                </select>
                            </div>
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
                                <input type="time" name="jam_mulai" id="jam_mulai" class="form-control"
                                    value="{{ old('jam_mulai') }}" required>
                                @error('jam_mulai')
                                    <small class="text-danger d-block mt-1">{{ $message }}</small>
                                @enderror
                                <small id="jamMinimalHint" class="text-secondary d-block mt-1 d-none"></small>
                            </div>
                            <div class="col-md-6">
                                <label for="jam_selesai" class="form-label fw-medium">Jam selesai</label>
                                <input type="time" name="jam_selesai" id="jam_selesai" class="form-control"
                                    value="{{ old('jam_selesai') }}" required>
                                @error('jam_selesai')
                                    <small class="text-danger d-block mt-1">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="keperluan" class="form-label fw-medium">Keperluan</label>
                            <textarea name="keperluan" id="keperluan" rows="4" class="form-control" 
                                      placeholder="isi keperluan peminjaman lab disini" required>{{ old('keperluan') }}</textarea>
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

<script>
    const mataKuliahPerSemester = @json($mataKuliahPerSemester);
    const oldMataKuliah = @json(old('mata_kuliah'));
    const semesterSelect = document.getElementById('semester');
    const mkSelect = document.getElementById('mata_kuliah');

    function renderMataKuliah(selectedSemester, selectedMk = null) {
        const daftar = mataKuliahPerSemester[selectedSemester] || [];
        mkSelect.innerHTML = '<option value="" disabled>Pilih Mata Kuliah</option>';

        daftar.forEach(function (mk) {
            const opt = document.createElement('option');
            opt.value = mk;
            opt.textContent = mk;
            if (selectedMk === mk) {
                opt.selected = true;
            }
            mkSelect.appendChild(opt);
        });

        const lainnya = document.createElement('option');
        lainnya.value = 'Lainnya / Non-Mata Kuliah';
        lainnya.textContent = 'Lainnya / Non-Mata Kuliah';
        if (selectedMk === lainnya.value) {
            lainnya.selected = true;
        }
        mkSelect.appendChild(lainnya);

        if (!selectedMk) {
            mkSelect.selectedIndex = 0;
        }
    }

    if (oldMataKuliah) {
        for (const [sem, list] of Object.entries(mataKuliahPerSemester)) {
            if (list.includes(oldMataKuliah)) {
                semesterSelect.value = sem;
                break;
            }
        }
    }

    renderMataKuliah(semesterSelect.value, oldMataKuliah);

    semesterSelect.addEventListener('change', function () {
        renderMataKuliah(this.value, null);
    });

    // Cegah memilih jam mulai yang sudah lewat untuk tanggal hari ini
    const hariIni = @json(now()->toDateString());
    const jamSekarang = @json(now()->format('H:i'));
    const tanggalInput = document.getElementById('tanggal_peminjaman');
    const jamMulaiInput = document.getElementById('jam_mulai');
    const jamHint = document.getElementById('jamMinimalHint');

    function jamMinimalBerikutnya() {
        const [jam, menit] = jamSekarang.split(':').map(Number);
        // bulatkan ke kelipatan 5 menit berikutnya, +1 menit agar jam yang sedang berjalan tidak lolos
        const total = Math.ceil((jam * 60 + menit + 1) / 5) * 5;
        if (total >= 24 * 60) {
            return null;
        }
        return String(Math.floor(total / 60)).padStart(2, '0') + ':' + String(total % 60).padStart(2, '0');
    }

    const batasJamMulai = jamMinimalBerikutnya();

    function perbaruiBatasJamMulai() {
        if (tanggalInput.value !== hariIni) {
            jamMulaiInput.removeAttribute('min');
            jamHint.classList.add('d-none');
            jamHint.textContent = '';
            return;
        }

        if (batasJamMulai) {
            jamMulaiInput.min = batasJamMulai;
            jamHint.textContent = 'Untuk hari ini, pilih jam mulai setelah ' + batasJamMulai + '.';
        } else {
            jamMulaiInput.removeAttribute('min');
            jamHint.textContent = 'Untuk hari ini sudah tidak ada jam yang bisa diajukan, silakan pilih tanggal lain.';
        }
        jamHint.classList.remove('d-none');
    }

    tanggalInput.addEventListener('change', perbaruiBatasJamMulai);
    perbaruiBatasJamMulai();
</script>
@endsection
