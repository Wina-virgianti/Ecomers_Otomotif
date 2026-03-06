<aside class="sidebar">
    <!-- Logo -->
    <div class="sidebar-logo">
        <a href="{{ route('dashboard') }}" class="text-white text-decoration-none d-flex align-items-center">
            <x-application-logo class="text-white" style="height: 24px; width:auto;" />
            <span class="ms-2">STARION PT WOOIN</span>
        </a>
    </div>

    <!-- Menu -->
    <ul class="sidebar-menu mt-3">
        <li>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li>
            <a href="{{ route('barang.index') }}" class="{{ request()->routeIs('barang.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i>
                <span>Barang</span>
            </a>
        </li>
        <li>
            <a href="{{ route('lokasi.index') }}" class="{{ request()->routeIs('lokasi.*') ? 'active' : '' }}">
                <i class="bi bi-geo-alt"></i>
                <span>Lokasi</span>
            </a>
        </li>
        <li>
            <a href="{{ route('kategori.index') }}" class="{{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                <i class="bi bi-tag"></i>
                <span>Kategori</span>
            </a>
        </li>
        @role('admin')
        <li>
            <a href="{{ route('pembayaran.index') }}" class="{{ request()->routeIs('pembayaran.*') ? 'active' : '' }}">
                <i class="bi bi-credit-card"></i>
                <span>Pembayaran</span>
            </a>
        </li>
        <li>
            <a href="{{ route('pelacakan.index') }}" class="{{ request()->routeIs('pelacakan.*') ? 'active' : '' }}">
                <i class="bi bi-truck"></i>
                <span>Pelacakan Pesanan</span>
            </a>
        </li>
        <li>
            <a href="#" class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}" data-bs-toggle="collapse" data-bs-target="#laporanMenu">
                <i class="bi bi-file-earmark-bar-graph"></i>
                <span>Laporan</span>
                <i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul class="collapse {{ request()->routeIs('laporan.*') ? 'show' : '' }}" id="laporanMenu" style="list-style: none; padding-left: 2rem;">
                <li>
                    <a href="{{ route('laporan.penjualan') }}" class="{{ request()->routeIs('laporan.penjualan*') ? 'active' : '' }}" style="font-size: 0.9rem; padding: 0.5rem 1rem;">
                        <i class="bi bi-cart-check"></i> Penjualan
                    </a>
                </li>
                <li>
                    <a href="{{ route('laporan.keuangan') }}" class="{{ request()->routeIs('laporan.keuangan*') ? 'active' : '' }}" style="font-size: 0.9rem; padding: 0.5rem 1rem;">
                        <i class="bi bi-cash-coin"></i> Keuangan
                    </a>
                </li>
            </ul>
        </li>
        <li>
            <a href="{{ route('user.index') }}" class="{{ request()->routeIs('user.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                <span>User</span>
            </a>
        </li>
        @endrole
    </ul>

    <!-- User Section -->
    <div class="sidebar-user">
        <div class="dropdown dropup">
            <a href="#" class="text-white text-decoration-none d-flex align-items-center" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle me-2" style="font-size: 1.5rem;"></i>
                <div class="flex-grow-1">
                    <div class="fw-semibold">{{ Auth::user()->name }}</div>
                    <small class="text-white-50">{{ Auth::user()->email }}</small>
                </div>
                <i class="bi bi-chevron-up ms-2"></i>
            </a>
            <ul class="dropdown-menu w-100">
                <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Profile</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</aside>
