<div class="card mb-4">
    <div class="card-header">
        <h4>Edit Akun</h4>
    </div>
</div>

<div class="card-body">
    <form action="{{ route('admin.akun.update', ['nim_nip' => $editUser->nim_nip]) }}" method="post">
        @csrf
        @method('PUT')
        <div>
            <label for="name" class="form-label">Nama</label>
            <input type="text" id="name" name="name" class="form-control"
            value="{{ old('name', $editUser->name) }}" required>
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

                if($selectedRoles === null){
                $selectedRoles = [];
                foreach ($editUser->roles as $userRole){
                    $selectedRoles[] = $userRole->nama_role;
                    }
                }
            @endphp
            <label class="form-label">Role</label>
            <div>
            <label for="aslab">Asisten Lab</label>
            <input type="checkbox" name="roles[]" value="Asisten Lab" id="aslab" @checked(in_array('Asisten Lab',$selectedRoles))>
            </div>  
        </div>
        <!--  -->
        <div>
            <label for="email" class="form-label">Email</label>
            <input type="text" id="email" name="email" class="form-control"
            value="{{ old('email', $editUser->email) }}" required>
            @error('email')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div>
            <label for="no_wa" class="form-label">Nomor WhatsApp</label>
            <input type="text" id="no_wa" name="no_wa" class="form-control"
            value="{{ old('no_wa', $editUser->no_wa) }}" required>
            @error('name')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div>
            <label for="kelas_jurusan" class="form-label">Kelas dan Prodi</label>
            <input type="text" id="kelas_jurusan" name="kelas_jurusan" class="form-control"
            value="{{ old('kelas_jurusan', $editUser->kelas_jurusan) }}" required>
            @error('kelas_jurusan')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.akun') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>