@php
    $infoStatus = $statusLab[$lab->id] ?? null;
    $sisaJadwal = $jadwalTersisa[$lab->id] ?? null;
@endphp
<td class="align-middle">
    @if ($lab->status === \App\Enums\LabStatus::Maintenance)
        <form action="{{ route($toggleRoute, $lab) }}" method="POST" class="d-inline-block">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn-warning" style="min-width: 120px;">
                Maintenance
            </button>
        </form>
        @if ($sisaJadwal)
            <small class="text-danger d-block mt-1">
                {{ $sisaJadwal['jumlah'] }} jadwal hari ini ({{ $sisaJadwal['jam'] }}) tidak bisa dipakai
            </small>
        @endif
    @elseif ($infoStatus)
        <button type="button"
            class="btn {{ $infoStatus['status'] === 'dipinjam' ? 'btn-primary' : 'btn-info' }}"
            style="min-width: 120px;"
            data-bs-toggle="modal"
            data-bs-target="#labStatusModal"
            data-status="{{ $infoStatus['status'] }}"
            data-nama="{{ $lab->nama_lab }}"
            data-kelas="{{ $infoStatus['kelas'] }}"
            data-jam="{{ $infoStatus['jam'] }}">
            {{ $infoStatus['label'] }}
        </button>
        <small class="text-secondary d-block mt-1">{{ $infoStatus['kelas'] }} &middot; {{ $infoStatus['jam'] }}</small>
    @else
        <form action="{{ route($toggleRoute, $lab) }}" method="POST" class="d-inline-block">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn-success" style="min-width: 120px;">
                Tersedia
            </button>
        </form>
        @if ($sisaJadwal)
            <small class="text-warning-emphasis d-block mt-1">
                Jadwal berikutnya {{ $sisaJadwal['jam'] }} ({{ $sisaJadwal['jumlah'] }} slot)
            </small>
        @endif
    @endif
</td>
