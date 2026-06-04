<aside class="main-sidebar sidebar-dark-primary elevation-4">

    {{-- LOGO --}}
    <a href="/dashboardpeminjam" class="brand-link text-center">

        <i class="fas fa-book-reader mr-2"></i>

        <span class="brand-text font-weight-bold">
            PERPUSTAKAAN
        </span>

    </a>

    <div class="sidebar">

        {{-- PROFIL PEMINJAM --}}
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">

            <div class="image">

                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                    class="img-circle elevation-2"
                    alt="Peminjam">

            </div>

            <div class="info">

                <a href="#" class="d-block">

                    {{ Session::get('peminjamnama') }}

                </a>

                <small class="text-light">
                    PEMINJAM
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

                    <a href="/dashboardpeminjam"
                        class="nav-link {{ request()->is('dashboardpeminjam') ? 'active' : '' }}">

                        <i class="nav-icon fas fa-home"></i>

                        <p>Dashboard</p>

                    </a>

                </li>

                {{-- MENU --}}
                <li class="nav-header">
                    MENU PEMINJAM
                </li>

                <li class="nav-item">

                    <a href="/katalog"
                        class="nav-link">

                        <i class="nav-icon fas fa-book"></i>

                        <p>Katalog Buku</p>

                    </a>

                </li>

                <li class="nav-item">

                    <a href="/bukusaya"
                        class="nav-link">

                        <i class="nav-icon fas fa-book-reader"></i>

                        <p>Buku Saya</p>

                    </a>

                </li>

                <li class="nav-item">

                    <a href="/riwayatpeminjaman"
                        class="nav-link">

                        <i class="nav-icon fas fa-history"></i>

                        <p>Riwayat Peminjaman</p>

                    </a>

                </li>

                <li class="nav-item">

                    <a href="/profilpeminjam"
                        class="nav-link">

                        <i class="nav-icon fas fa-user"></i>

                        <p>Profil Saya</p>

                    </a>

                </li>

                {{-- LOGOUT --}}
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