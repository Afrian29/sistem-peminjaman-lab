@extends('layout.master')

@section('header')
    <h2>Notifikasi</h2>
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
                <h1>Riwayat Peminjaman</h1>
                <h5 class="card-title"></h5>
            </div>

            <!-- Card Body -->
            <div class="card-body">
                <div class="border rounded-3 overflow-auto">
                    @forelse ($riwayatPeminjaman as $peminjaman)
                        <div class="alert alert-light border">
                            {{ optional($peminjaman->user)->name ?? 'Pengguna tidak tersedia'}}
                            mengajukan peminjaman lab
                            {{ optional($peminjaman->lab)->nama_lab ?? 'Lab tidak tersedia'}}, {{ $peminjaman->status }} oleh {{ optional($peminjaman->verifikator)->name ?? 'Belum diverifikasi' }} <br>
                            <small>
                                {{ $peminjaman->created_at->format('d-m-Y H:i') }}
                            </small>
                        </div>
                    @empty
                        <p>Belum ada Notikasi peminjaman apapun</p>
                    @endforelse
                </div>
            </div>
          </div><br>

                    <div class="card">
                        <!-- Card Header -->
                        <div class="card-header">
                            <h1>Pengguna Baru</h1>
                            <h5 class="card-title"></h5>
                        </div>

                        <!-- Card Body -->
                        <div class="card-body">
                            <div class="border rounded-3 overflow-auto">
                                @forelse ($penggunaBaru as $user)
                                    <div class="alert alert-light border">
                                        Pengguna baru bernama {{ $user->name }}.<br>
                                        <small>
                                            {{ $user->created_at->format('d-m-Y H:i') }}
                                        </small>
                                    </div>
                                @empty
                                    <p>Belum ada Pengguna baru</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection 