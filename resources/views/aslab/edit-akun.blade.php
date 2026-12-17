@extends('layout.master')

@section('card-header')
    <h5 class="card-title mb-0 fw-bold p-1">Edit Akun</h5>
@endsection

@section('card-body')
    <div class="card-body">
        <form action="{{ route('aslab.daftar-akun.update', ['nim_nip' => $editUser->nim_nip]) }}" method="post">
            @csrf
            @method('PUT')
            <div>
                <label for="name" class="form-label">Nama</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $editUser->name) }}"
                    required>
                @error('name')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label for="nim_nip" class="form-label">NIM</label>
                <input type="text" id="nim_nip" name="nim_nip" class="form-control"
                    value="{{ old('nim_nip', $editUser->nim_nip) }}" required>
                @error('nim_nip')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <!-- checkbox -->
            <div>
                <!-- 'if' untuk ngambil role lama berdasarkan  -->
                @php
                    $selectedRoles = old('roles');

                    if ($selectedRoles === null) {
                        $selectedRoles = [];
                        foreach ($editUser->roles as $userRole) {
                            $selectedRoles[] = $userRole->nama_role;
                        }
                    }
                @endphp
                <label class="form-label">Role</label>
                <!-- <div>
                    <label for="aslab">Asisten Lab</label>
                    <input type="checkbox" name="roles[]" value="Asisten Lab" id="aslab" @checked(in_array('Asisten Lab', $selectedRoles))>
                </div> -->
                <div>
                    <label for="keting">Ketua Tingkat</label>
                    <input type="checkbox" name="keting" value="1" id="keting" @checked(old('keting', $editUser->keting))>
                </div>
            </div>
            <!--  -->
            <div>
                <label for="email" class="form-label">Email</label>
                <input type="text" id="email" name="email" class="form-control" value="{{ old('email', $editUser->email) }}"
                    required>
                @error('email')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label for="no_wa" class="form-label">Nomor WhatsApp</label>
                <input type="text" id="no_wa" name="no_wa" class="form-control" value="{{ old('no_wa', $editUser->no_wa) }}"
                    required>
                @error('name')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label for="kelas_jurusan" class="form-label">Kelas / Prodi</label>
                <select id="kelas_jurusan" name="kelas_jurusan" class="form-select" required>
                    <option value="">-- Pilih Kelas / Prodi --</option>
                    @foreach (config('akademik.kelas') as $kelas)
                        <option value="{{ $kelas }}" {{ old('kelas_jurusan', $editUser->kelas_jurusan) === $kelas ? 'selected' : '' }}>
                            {{ $kelas }}
                        </option>
                    @endforeach
                </select>
                @error('kelas_jurusan')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label for="angkatan" class="form-label">Angkatan</label>
                <select id="angkatan" name="angkatan" class="form-select">
                    <option value="">-- Pilih Angkatan --</option>
                    @foreach (config('akademik.angkatan') as $angkatan)
                        <option value="{{ $angkatan }}" {{ old('angkatan', $editUser->angkatan) === $angkatan ? 'selected' : '' }}>
                            {{ $angkatan }}
                        </option>
                    @endforeach
                </select>
                @error('angkatan')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('aslab.daftar-akun') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection