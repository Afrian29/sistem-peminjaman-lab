@extends('layout.master')

@section('header')
    <h4 class="mb-0 fw-bold">Daftar Akun</h4>
@endsection

@section('card-header')
    <div class="d-flex align-items-center justify-content-between w-100">
        <h5 class="mb-0 fw-bold">
            <i class="bi bi-people-fill me-2 red-tx"></i>Daftar Akun
        </h5>
        <!-- <div>
                                        <a href="#" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#TambahModal">
                                            <i class="bi bi-plus-circle"></i> Tambah
                                        </a>
                                    </div> -->
    </div>
@endsection

@section('card-body')
    <div class="border rounded-0 overflow-auto">
        <table class="table table-bordered text-center table-hover align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Kelas</th>
                    <th>Whatsapp</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($akun as $user)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="text-start">
                            <div class="fw-semibold">{{ $user->name ?? '-' }}</div>
                            <small class="text-muted">{{ $user->nim_nip ?? '' }}</small>
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <div class="d-flex justify-content-center">
                                <div class="d-flex flex-column gap-2" style="width: 85px;">
                                    @php
                                        $hasKeting = $user->roles->contains('nama_role', 'Ketua Tingkat');
                                        $displayRoles = $hasKeting
                                            ? $user->roles->reject(fn($r) => $r->nama_role === 'Mahasiswa')
                                            : $user->roles;
                                    @endphp
                                    @foreach($displayRoles as $role)
                                        @php
                                            $roleEnum = \App\Enums\RoleEnum::tryFrom($role->nama_role);
                                            $badgeClass = $roleEnum?->badgeClass() ?? 'text-bg-secondary';
                                            $label = $roleEnum?->label() ?? $role->nama_role;
                                        @endphp
                                        <span class="badge {{ $badgeClass }}">{{ $label }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </td>
                        <td>{{ $user->kelas_jurusan }}</td>
                        <td>{{ $user->no_wa }}</td>
                        <td class="align-items-center">
                            <button type="button" class="btn btn-sm btn-outline-primary btn-edit" data-bs-toggle="modal"
                                data-bs-target="#EditModal"
                                data-action="{{ route('aslab.daftar-akun.update', $user->nim_nip) }}"
                                data-nim="{{ $user->nim_nip }}" data-name="{{ $user->name }}" data-email="{{ $user->email }}"
                                data-kelas="{{ $user->kelas_jurusan }}" data-whatsapp="{{ $user->no_wa }}"
                                data-roles='@json($user->roles->pluck("nama_role"))'>
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                data-bs-target="#DeleteModal"
                                data-action="{{ route('aslab.daftar-akun.destroy', $user->nim_nip) }}"
                                data-nama="{{ $user->name }}">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Modal untuk Edit user -->
        <div class="modal fade" id="EditModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form id="editForm" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="modal-header">
                            <h5 class="modal-title">Edit Akun</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">NIM / NIP</label>
                                <input type="text" id="edit_nim" class="form-control" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama</label>
                                <input type="text" name="name" id="edit_name" class="form-control" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" id="edit_email" class="form-control" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kelas / Jurusan</label>
                                <input type="text" name="kelas_jurusan" id="edit_kelas" class="form-control" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">WhatsApp</label>
                                <input type="text" name="whatsapp" id="edit_whatsapp" class="form-control" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label d-block">Role Tambahan</label>
                                <!-- <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="checkbox" name="roles[]" id="role_aslab" value="Asisten Lab">
                                                            <label class="form-check-label" for="role_aslab">Asisten Lab</label>
                                                        </div> -->
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="roles[]" id="role_ketua"
                                        value="Ketua Tingkat">
                                    <label class="form-check-label" for="role_ketua">Ketua Tingkat</label>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Hapus -->
    <!-- Modal untuk Delete user -->
    <div class="modal fade" id="DeleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')

                    <div class="modal-header">
                        <h5 class="modal-title">Hapus Akun</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        Apakah Anda yakin ingin menghapus akun <strong id="delete_nama"></strong>?
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Javascipt -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const editModal = document.getElementById('EditModal');
            editModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;

                document.getElementById('editForm').action = button.getAttribute('data-action');
                document.getElementById('edit_nim').value = button.getAttribute('data-nim');
                document.getElementById('edit_name').value = button.getAttribute('data-name');
                document.getElementById('edit_email').value = button.getAttribute('data-email');
                document.getElementById('edit_kelas').value = button.getAttribute('data-kelas') ?? '';
                document.getElementById('edit_whatsapp').value = button.getAttribute('data-whatsapp') ?? '';

                const roles = JSON.parse(button.getAttribute('data-roles') || '[]');
                const roleAslab = document.getElementById('role_aslab');
                if (roleAslab) {
                    roleAslab.checked = roles.includes('Asisten Lab');
                }
                document.getElementById('role_ketua').checked = roles.includes('Ketua Tingkat');
            });

            const deleteModal = document.getElementById('DeleteModal');
            deleteModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                document.getElementById('deleteForm').action = button.getAttribute('data-action');
                document.getElementById('delete_nama').textContent = button.getAttribute('data-nama');
            });
        });
    </script>
@endsection