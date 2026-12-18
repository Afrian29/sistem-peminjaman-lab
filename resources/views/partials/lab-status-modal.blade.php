<!-- Modal pemberitahuan status lab yang tidak dapat diubah -->
<div class="modal fade" id="labStatusModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-exclamation-triangle-fill text-warning me-2"></i>
                    Status lab tidak dapat diubah
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2" id="labStatusModalPesan"></p>
                <small class="text-secondary" id="labStatusModalSaran"></small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Mengerti</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('labStatusModal');
        if (!modal) return;

        modal.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            if (!btn) return;

            const status = btn.dataset.status;
            const nama = btn.dataset.nama;
            const kelas = btn.dataset.kelas;
            const jam = btn.dataset.jam;
            const tipe = btn.dataset.tipe;

            const pesan = document.getElementById('labStatusModalPesan');
            const saran = document.getElementById('labStatusModalSaran');

            if (status === 'dipinjam') {
                pesan.innerHTML = '<strong>' + nama + '</strong> sedang dipinjam' +
                    (tipe ? ' (' + tipe + ')' : '') + ' oleh <strong>' + kelas +
                    '</strong> pada jam <strong>' + jam +
                    '</strong>. Status tidak dapat diubah menjadi Maintenance selama peminjaman masih berlangsung.';
                saran.textContent = 'Status dapat diubah setelah kunci dikembalikan dan peminjaman selesai.';
            } else {
                pesan.innerHTML = '<strong>' + nama + '</strong> sedang terjadwal' +
                    (tipe ? ' untuk peminjaman ' + tipe : '') + ' kelas <strong>' + kelas +
                    '</strong> pada jam <strong>' + jam +
                    '</strong>. Status tidak dapat diubah menjadi Maintenance selama jadwal tersebut berlangsung.';
                saran.textContent = 'Status dapat diubah setelah jadwal tersebut selesai.';
            }
        });
    });
</script>
