<aside class="main-sidebar sidebar-dark-primary elevation-4">

    {{-- LOGO --}}
    @if(Session::get('role') == 'admin')

        <a href="/dashboardadmin" class="brand-link text-center">

    @else

        <a href="/dashboardpetugas" class="brand-link text-center">

    @endif

        <i class="fas fa-book-reader mr-2"></i>

        <span class="brand-text font-weight-bold">
            PERPUSTAKAAN
        </span>

    </a>

    {{-- SIDEBAR --}}
    <div class="sidebar">

        {{-- USER PANEL --}}
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">

            <div class="image">

                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                    class="img-circle elevation-2"
                    alt="User">

            </div>

            <div class="info">

                <a href="#" class="d-block">

                    {{ Session::get('nama') }}

                </a>

                <small class="text-light text-uppercase">

                    {{ Session::get('role') }}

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

                    @if(Session::get('role') == 'admin')

                        <a href="/dashboardadmin"
                            class="nav-link {{ request()->is('dashboardadmin') ? 'active' : '' }}">

                    @else

                        <a href="/dashboardpetugas"
                            class="nav-link {{ request()->is('dashboardpetugas') ? 'active' : '' }}">

                    @endif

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

                <li class="nav-item">

                    <a href="/peminjam"
                        class="nav-link {{ request()->is('peminjam') ? 'active' : '' }}">

                        <i class="nav-icon fas fa-users"></i>

                        <p>Data Peminjam</p>

                    </a>

                </li>

                {{-- KHUSUS ADMIN --}}
                @if(Session::get('role') == 'admin')

                <li class="nav-item">

                    <a href="/user"
                        class="nav-link {{ request()->is('user') ? 'active' : '' }}">

                        <i class="nav-icon fas fa-user-shield"></i>

                        <p>Admin & Petugas</p>

                    </a>

                </li>

                @endif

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

                <li class="nav-item has-treeview">

                    <a href="#" class="nav-link">

                        <i class="nav-icon fas fa-file-alt"></i>

                        <p>

                            Menu Laporan

                            <i class="right fas fa-angle-left"></i>

                        </p>

                    </a>

                    <ul class="nav nav-treeview">

                        {{-- KHUSUS ADMIN --}}
                        @if(Session::get('role') == 'admin')

                        <li class="nav-item">

                            <a href="/laporan/buku" class="nav-link">

                                <i class="far fa-circle nav-icon"></i>

                                <p>Laporan Buku</p>

                            </a>

                        </li>

                        @endif

                        <li class="nav-item">

                            <a href="/laporan/peminjaman" class="nav-link">

                                <i class="far fa-circle nav-icon"></i>

                                <p>Laporan Peminjaman</p>

                            </a>

                        </li>

                        <li class="nav-item">

                            <a href="/laporan/pengembalian" class="nav-link">

                                <i class="far fa-circle nav-icon"></i>

                                <p>Laporan Pengembalian</p>

                            </a>

                        </li>

                        <li class="nav-item">

                            <a href="/laporan/denda" class="nav-link">

                                <i class="far fa-circle nav-icon"></i>

                                <p>Laporan Denda</p>

                            </a>

                        </li>

                    </ul>

                </li>

                {{-- SURAT --}}
                <li class="nav-header">
                    SURAT
                </li>

                <li class="nav-item">

                    <a href="/suratbebaspustaka"
                        class="nav-link {{ request()->is('suratbebaspustaka') ? 'active' : '' }}">

                        <i class="nav-icon fas fa-envelope"></i>

                        <p>Surat Bebas Pustaka</p>

                    </a>

                </li>

                {{-- AKUN --}}
                <li class="nav-header">
                    AKUN
                </li>

                <li class="nav-item">

                    <a href="/logout" class="nav-link text-danger">

                        <i class="nav-icon fas fa-sign-out-alt"></i>

                        <p>Logout</p>

                    </a>

                </li>

            </ul>

        </nav>

    </div>

</aside>