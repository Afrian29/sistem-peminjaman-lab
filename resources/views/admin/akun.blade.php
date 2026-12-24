@extends('layout.master')

@section('header')
    <h4 class="mb-0 fw-bold">Akun</h4>
@endsection
@section('custom-content')
    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <h3 class="mb-0">
                </h3>
            </div>
        </div>
        <div class="app-content">
            <div class="container-fluid">
                <!-- Card 1 -->
                <div class="card">
                    <!-- Card Header -->
                    <div class="card-header">
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-people-fill me-2"></i>Akun User Aktif
                        </h5>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body">
                        <div class="border rounded-2 overflow-auto">
                            <!-- tabel edit -->
                            @if (isset($editUser))
                                @include('admin.edit-akun')
                            @endif
                            <!-- ================= -->
                            <table border="0" class="table table-bordered text-center align-middle mb-0">
                                <thead class="heading-table-red" style="font-weight: bold !important;">
                                    <tr>
                                        <th scope="row">Nama</th>
                                        <th scope="row">Email</th>
                                        <th scope="row">NIM</th>
                                        <th scope="row">Jenis Pengguna</th>
                                        <th scope="row">Prodi dan Kelas</th>
                                        <th scope="row">Nomor WA</th>
                                        <th scope="row" style="text-align: center;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($akun as $user)
                                        <tr>
                                            <td>{{ $user->name }}</td>
                                            <td>{{$user->email}}</td>
                                            <td>{{$user->nim_nip}}</td>
                                            <td>
                                                @php
                                                    $i = 0;
                                                @endphp
                                                @foreach($user->roles as $role)
                                                    @if ($i > 0)
                                                        ||
                                                    @endif
                                                    {{$role->nama_role}}
                                                    @php
                                                        $i++;
                                                    @endphp
                                                @endforeach
                                            </td>
                                            <td>{{$user->kelas_jurusan}}</td>
                                            <td>{{$user->no_wa}}</td>
                                            <td>
                                                <div class="d-flex justify-content-center gap-2">
                                                    <!-- delete -->
                                                    @if (!$user->roles->contains('nama_role', 'Admin'))
                                                        <form method="POST"
                                                            action="{{ route('admin.delete', ['nim_nip' => $user->nim_nip])}}"
                                                            onsubmit="return confirm(@js('Yakin Ingin menghapus akun atas nama ' . $user->name . '?'))">
                                                            @csrf
                                                            <button type="submit" class="btn btn-danger"><i
                                                                    class="bi bi-trash3"></i></button>
                                                        </form>
                                                    @endif
                                                    <!-- edit -->
                                                    <a href="{{ route('admin.akun.edit', ['nim_nip' => $user->nim_nip]) }}"
                                                        class="btn btn-info">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div><br>

                <!-- Card 2 Untuk Yang menampilkan akun yang sudah dihapus-->
                <div class="card" style="background-color: #D31F28; !important; color: white!important;">
                    <!-- Card Header -->
                    <div class="card-header">
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-person-x-fill me-2"></i>Akun yang Sudah Dihapus
                        </h5>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body">
                        <div class="border rounded-1 overflow-auto">
                            <table class="table table-bordered text-center align-middle mb-0">
                                <thead class="table heading-table-red" style="font-weight: bold;">
                                    <tr>
                                        <th scope="row">Nama</th>
                                        <th scope="row">Email</th>
                                        <th scope="row">NIM</th>
                                        <th scope="row">Jenis Pengguna</th>
                                        <th scope="row">Prodi dan Kelas</th>
                                        <th scope="row">Nomor WA</th>
                                        <th scope="row" style="text-align: center;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($akundeleted as $user)
                                        <tr>
                                            <td>{{$user->name }}</td>
                                            <td>{{$user->email}}</td>
                                            <td>{{$user->nim_nip}}</td>
                                            <td>
                                                @php
                                                    $i = 0;
                                                @endphp
                                                @foreach($user->roles as $role)
                                                    @if ($i > 0)
                                                        ||
                                                    @endif
                                                    {{$role->nama_role}}
                                                    @php
                                                        $i++;
                                                    @endphp
                                                @endforeach
                                            </td>
                                            <td>{{$user->kelas_jurusan}}</td>
                                            <td>{{$user->no_wa}}</td>
                                            <td>
                                                <div class="d-flex justify-content-center">
                                                    <form method="POST"
                                                        action="{{ route('admin.restore', ['nim_nip' => $user->nim_nip])}}"
                                                        onsubmit="return confirm(@js('Yakin Ingin Memulihkan akun atas nama ' . $user->name . '?'))">
                                                        @csrf
                                                        <button type="submit" class="btn btn-Warning"
                                                            style="background-color: #01d057; !important"><i
                                                                class="bi bi-arrow-repeat"></i></button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center text-muted py-4">
                                                <i class="bi bi-inbox fs-4 d-block mb-1"></i>
                                                Belum ada akun non aktif.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

            </div>
            @if (session('success'))
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                <script>
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: @json(session('success')),
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true

                    });
                </script>
            @endif
            @if (session('error'))
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                <script>
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'error',
                        title: @json(session('error')),
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true
                    });
                </script>
            @endif
    </main>
@endsection