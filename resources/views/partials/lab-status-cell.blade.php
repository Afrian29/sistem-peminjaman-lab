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
    @elseif ($infoStatus)
        <button type="button"
            class="btn {{ $infoStatus['status'] === 'dipinjam' ? 'btn-primary' : 'btn-info' }}"
            style="min-width: 120px;"
            data-bs-toggle="modal"
            data-bs-target="#labStatusModal"
            data-status="{{ $infoStatus['status'] }}"
            data-nama="{{ $lab->nama_lab }}"
            data-kelas="{{ $infoStatus['kelas'] }}"
            data-jam="{{ $infoStatus['jam'] }}"
            data-tipe="{{ $infoStatus['tipe'] ?? '' }}">
            {{ $infoStatus['label'] }}
        </button>
        <small class="d-block text-secondary mt-1">{{ $infoStatus['tipe'] ?? '' }}</small>
    @else
        <form action="{{ route($toggleRoute, $lab) }}" method="POST" class="d-inline-block">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn-success" style="min-width: 120px;">
                Tersedia
            </button>
        </form>
    @endif
</td>
