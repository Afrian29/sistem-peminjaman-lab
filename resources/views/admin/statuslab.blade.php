@extends('layout.master')

@section('header')
    <h4 class="mb-0 fw-bold">Data Lab</h4>
@endsection

@section('card-header')
    <div class="d-flex align-items-center justify-content-between w-100">
        <h5 class="mb-0 fw-bold">
            <i class="bi bi-pc-display me-2"></i>Daftar Laboratorium Komputer
        </h5>
        <div>
            <a href="#" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#TambahModal">
                <i class="bi bi-plus-circle"></i> Tambah
            </a>
        </div>
    </div>
@endsection

@section('card-body')
    <div class="border rounded-0 overflow-auto">
        <table class="table table-bordered text-center table-hover align-middle">
            <thead class="heading-table-red">
                <tr>
                    <th>No</th>
                    <th>Nama Lab</th>
                    <th>Lokasi</th>
                    <th>Kapasitas</th>
                    <th>Fasilitas</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($labs as $lab)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $lab->nama_lab }}</td>
                        <td>{{ $lab->lokasi }}</td>
                        <td>{{ $lab->kapasitas }}</td>
                        <td>
                            @foreach(explode(', ', $lab->fasilitas) as $item)
                                <span>{{ $item }}@if(!$loop->last), @endif</span>
                            @endforeach
                        </td>
                        @include('partials.lab-status-cell', ['lab' => $lab, 'toggleRoute' => 'admin.labs.toggle'])
                        <td class="align-items-center">
                            <button type="button" class="btn btn-sm btn-outline-primary btn-edit" data-bs-toggle="modal"
                                data-bs-target="#EditModal" data-action="{{ route('admin.lab.update', $lab) }}"
                                data-kode="{{ $lab->kode_lab }}" data-nama="{{ $lab->nama_lab }}"
                                data-lokasi="{{ $lab->lokasi }}" data-kapasitas="{{ $lab->kapasitas }}"
                                data-fasilitas="{{ $lab->fasilitas }}">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                data-bs-target="#DeleteModal" data-action="{{ route('admin.lab.destroy', $lab) }}"
                                data-nama="{{ $lab->nama_lab }}">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-4 d-block mb-1"></i>
                            Belum ada Laboratorium yang di Inputkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <!-- Modal untuk tambah data lab -->
    <div class="modal fade" id="TambahModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Lab</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form class="form-floating" action="{{ route('admin.lab.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="kode_lab" class="form-label">Kode Lab</label>
                            <input type="text" class="form-control" id="kode_lab" name="kode_lab" required>
                        </div>
                        <div class="mb-3">
                            <label for="nama_lab" class="form-label">Nama Lab</label>
                            <input type="text" class="form-control" id="nama_lab" name="nama_lab" required>
                        </div>
                        <div class="mb-3">
                            <label for="lokasi" class="form-label">Lokasi</label>
                            <input type="text" class="form-control" id="lokasi" name="lokasi" required>
                        </div>
                        <div class="mb-3">
                            <label for="kapasitas" class="form-label">Kapasitas</label>
                            <input for="floatinginput" type="number" class="form-control" id="kapasitas" name="kapasitas"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="fasilitas" class="form-label">Fasilitas</label>
                            <!-- <input type="text" class="form-control" id="fasilitas" name="fasilitas" required> -->
                            <div class="border border-1 mx-auto p-2">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="fasilitas[]" value="Komputer"
                                        id="fasilitas_komputer">
                                    <label class="form-check-label" for="fasilitas_komputer">
                                        Komputer
                                    </label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="fasilitas[]" value="Proyektor"
                                        id="fasilitas_proyektor">
                                    <label class="form-check-label" for="fasilitas_proyektor">
                                        Proyektor
                                    </label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="fasilitas[]" value="Papan Tulis"
                                        id="fasilitas_papan_tulis">
                                    <label class="form-check-label" for="fasilitas_papan_tulis">
                                        Papan Tulis
                                    </label>
                                </div>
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
    <!-- Akhir Modal untuk tambah data lab  -->

    <!-- Modal untuk edit data lab -->
    <div class="modal fade" id="EditModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog">
            <form id="editForm" action="" method="POST" class="modal-content">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title">Edit Data Lab</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_kode_lab" class="form-label">Kode Lab</label>
                        <input type="text" class="form-control" id="edit_kode_lab" name="kode_lab" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_nama_lab" class="form-label">Nama Lab</label>
                        <input type="text" class="form-control" id="edit_nama_lab" name="nama_lab" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_lokasi" class="form-label">Lokasi</label>
                        <input type="text" class="form-control" id="edit_lokasi" name="lokasi" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_kapasitas" class="form-label">Kapasitas</label>
                        <input type="number" class="form-control" id="edit_kapasitas" name="kapasitas" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fasilitas</label>
                        <div class="border border-1 mx-auto p-2">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="fasilitas[]" value="Komputer"
                                    id="edit_fasilitas_komputer">
                                <label class="form-check-label" for="edit_fasilitas_komputer">
                                    Komputer
                                </label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="fasilitas[]" value="Proyektor"
                                    id="edit_fasilitas_proyektor">
                                <label class="form-check-label" for="edit_fasilitas_proyektor">
                                    Proyektor
                                </label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="fasilitas[]" value="Papan Tulis"
                                    id="edit_fasilitas_papan_tulis">
                                <label class="form-check-label" for="edit_fasilitas_papan_tulis">
                                    Papan Tulis
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Simpan</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Akhir Modal untuk edit data lab  -->

    <!-- Modal untuk hapus data lab  -->
    <div class="modal fade" id="DeleteModal" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog">
            <form id="deleteForm" action="" method="POST" class="modal-content">
                @csrf
                @method('DELETE')

                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <p class="mb-0">
                        Yakin ingin menghapus <strong id="deleteNama"></strong>?</br>
                        Data yang dihapus tidak dapat dikembalikan.
                    </p>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </div>
            </form>
        </div>
    </div>

    @include('partials.lab-status-modal')

    <!-- Script untuk notif perubahan status -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if (session('success'))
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

    <script>
        const editModal = document.getElementById('EditModal');

        if (editModal) {
            editModal.addEventListener('show.bs.modal', function (event) {
                const btn = event.relatedTarget;
                if (!btn) return;

                document.getElementById('editForm').action = btn.dataset.action;
                document.getElementById('edit_kode_lab').value = btn.dataset.kode || '';
                document.getElementById('edit_nama_lab').value = btn.dataset.nama || '';
                document.getElementById('edit_lokasi').value = btn.dataset.lokasi || '';
                document.getElementById('edit_kapasitas').value = btn.dataset.kapasitas || '';

                const fasilitasTerpilih = new Set(
                    (btn.dataset.fasilitas || '')
                        .split(',')
                        .map(item => item.trim())
                        .filter(Boolean)
                );

                editModal.querySelectorAll('input[name="fasilitas[]"]').forEach(checkbox => {
                    checkbox.checked = fasilitasTerpilih.has(checkbox.value);
                });
            });
        }
    </script>
    <script>
        const deleteModal = document.getElementById('DeleteModal');

        if (deleteModal) {
            deleteModal.addEventListener('show.bs.modal', function (event) {
                const btn = event.relatedTarget;
                if (!btn) return;

                document.getElementById('deleteForm').action = btn.dataset.action;
                document.getElementById('deleteNama').textContent = btn.dataset.nama || '';
            });
        }
    </script>
@endsection