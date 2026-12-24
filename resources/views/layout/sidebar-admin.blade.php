<li class="nav-item">
    <a href="{{ route('admin.akun') }}" class="nav-link {{ request()->routeIs('admin.akun') ? 'active' : '' }}">
        <i class="nav-icon bi bi-person"></i>
        <p>Akun</p>
    </a>
</li>
<li class="nav-item">
    <a href="{{ route('admin.riwayat-peminjaman') }}"
        class="nav-link {{ request()->routeIs('admin.riwayat-peminjaman') ? 'active' : '' }}">
        <i class="nav-icon bi bi-clock-history"></i>
        <p>Riwayat</p>
    </a>
</li>
<li class="nav-item">
    <a href="{{ route('admin.lab.index') }}" class="nav-link {{ request()->routeIs('admin.lab.*') ? 'active' : '' }}">
        <i class="nav-icon bi bi-hdd-stack-fill"></i>
        <p>Data Lab</p>
    </a>
</li>