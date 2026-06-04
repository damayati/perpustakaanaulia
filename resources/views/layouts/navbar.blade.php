<nav class="main-header navbar navbar-expand navbar-white navbar-light shadow-sm">

    {{-- LEFT NAVBAR --}}
    <ul class="navbar-nav">

        <li class="nav-item">

            <a class="nav-link"
               data-widget="pushmenu"
               href="#"
               role="button">

                <i class="fas fa-bars"></i>

            </a>

        </li>

    </ul>

    {{-- RIGHT NAVBAR --}}
    <ul class="navbar-nav ml-auto">

        {{-- USER --}}
        <li class="nav-item dropdown">

            <a class="nav-link d-flex align-items-center"
               data-toggle="dropdown"
               href="#">

                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                     class="img-circle elevation-2 mr-2"
                     width="35"
                     height="35">

                <span class="font-weight-bold">

                    {{ Session::get('peminjamnama') }}

                </span>

            </a>

            <div class="dropdown-menu dropdown-menu-right">

                <a href="/profilpeminjam"
                   class="dropdown-item">

                    <i class="fas fa-user mr-2"></i>

                    Profil Saya

                </a>

                <div class="dropdown-divider"></div>

                <a href="/logout"
                   class="dropdown-item text-danger">

                    <i class="fas fa-sign-out-alt mr-2"></i>

                    Logout

                </a>

            </div>

        </li>

    </ul>

</nav>