<aside class="main-sidebar sidebar-dark-primary elevation-4">

    {{-- LOGO --}}
    <a href="/dashboardpetugas" class="brand-link text-center">

        <i class="fas fa-book-reader mr-2"></i>

        <span class="brand-text font-weight-bold">
            PETUGAS PANEL
        </span>

    </a>

    {{-- SIDEBAR --}}
    <div class="sidebar">

        {{-- PROFIL PETUGAS --}}
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">

            <div class="image">

                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                    class="img-circle elevation-2"
                    alt="Petugas">

            </div>

            <div class="info">

                <a href="#" class="d-block">

                    {{ Session::get('nama') }}

                </a>

                <small class="text-light">
                    PETUGAS
                </small>

            </div>

        </div>

        {{-- MENU --}}
        <nav class="mt-2">

            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                role="menu"
                data-accordion="false">

                {{-- DASHBOARD --}}
                <li class="nav-item">

                    <a href="/dashboardpetugas"
                        class="nav-link {{ request()->is('dashboardpetugas') ? 'active' : '' }}">

                        <i class="nav-icon fas fa-home"></i>

                        <p>Dashboard</p>

                    </a>

                </li>

                {{-- MASTER DATA --}}
                <li class="nav-header">
                    MASTER DATA
                </li>

                <li class="nav-item">

                    <a href="/buku"
                        class="nav-link {{ request()->is('buku') ? 'active' : '' }}">

                        <i class="nav-icon fas fa-book"></i>

                        <p>Data Buku</p>

                    </a>

                </li>

                <li class="nav-item">

                    <a href="/kategori"
                        class="nav-link {{ request()->is('kategori') ? 'active' : '' }}">

                        <i class="nav-icon fas fa-list"></i>

                        <p>Kategori</p>

                    </a>

                </li>

                <li class="nav-item">

                    <a href="/rak"
                        class="nav-link {{ request()->is('rak') ? 'active' : '' }}">

                        <i class="nav-icon fas fa-layer-group"></i>

                        <p>Rak Buku</p>

                    </a>

                </li>

                <li class="nav-item">

                    <a href="/penerbit"
                        class="nav-link {{ request()->is('penerbit') ? 'active' : '' }}">

                        <i class="nav-icon fas fa-building"></i>

                        <p>Penerbit</p>

                    </a>

                </li>

                {{-- TRANSAKSI --}}
                <li class="nav-header">
                    TRANSAKSI
                </li>

                <li class="nav-item">

                    <a href="/peminjaman"
                        class="nav-link {{ request()->is('peminjaman') ? 'active' : '' }}">

                        <i class="nav-icon fas fa-book-reader"></i>

                        <p>Peminjaman</p>

                    </a>

                </li>

                <li class="nav-item">

                    <a href="/pengembalian"
                        class="nav-link {{ request()->is('pengembalian') ? 'active' : '' }}">

                        <i class="nav-icon fas fa-undo"></i>

                        <p>Pengembalian</p>

                    </a>

                </li>

                <li class="nav-item">

                    <a href="/denda"
                        class="nav-link {{ request()->is('denda') ? 'active' : '' }}">

                        <i class="nav-icon fas fa-money-bill-wave"></i>

                        <p>Denda</p>

                    </a>

                </li>

                {{-- LAPORAN --}}
                <li class="nav-header">
                    LAPORAN
                </li>

                <li class="nav-item">

                    <a href="/laporan/peminjaman"
                        class="nav-link">

                        <i class="nav-icon fas fa-file"></i>

                        <p>Laporan Peminjaman</p>

                    </a>

                </li>

                <li class="nav-item">

                    <a href="/laporan/pengembalian"
                        class="nav-link">

                        <i class="nav-icon fas fa-file-alt"></i>

                        <p>Laporan Pengembalian</p>

                    </a>

                </li>

                {{-- AKUN --}}
                <li class="nav-header">
                    AKUN
                </li>

                <li class="nav-item">

                    <a href="/logout"
                        class="nav-link text-danger">

                        <i class="nav-icon fas fa-sign-out-alt"></i>

                        <p>Logout</p>

                    </a>

                </li>

            </ul>

        </nav>

    </div>

</aside>