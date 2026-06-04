<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Aulia</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <style>
        *{
            font-family:'Poppins',sans-serif;
        }

        html{
            scroll-behavior:smooth;
        }

        body{
            background:#f5f7fb;
            overflow-x:hidden;
        }

        .navbar-custom{
            background:rgba(0,0,0,.75);
            backdrop-filter:blur(10px);
            z-index:1000;
        }

        .hero-slider{
            height:100vh;
        }

        .hero-slide{
            height:100vh;
            background-size:cover;
            background-position:center;
            position:relative;
        }

        .hero-slide::before{
            content:'';
            position:absolute;
            inset:0;
            background:rgba(0,0,0,.6);
        }

        .hero-content{
            position:absolute;
            top:50%;
            left:50%;
            transform:translate(-50%,-50%);
            text-align:center;
            color:white;
            width:90%;
            z-index:2;
        }

        .hero-content h1{
            font-size:70px;
            font-weight:700;
        }

        .hero-content p{
            font-size:22px;
        }

        .btn-main{
            border-radius:50px;
            padding:12px 35px;
            font-weight:600;
        }

        .section-title{
            font-size:42px;
            font-weight:700;
            text-align:center;
        }

        .section-sub{
            text-align:center;
            color:#777;
            margin-bottom:50px;
        }

        .stats-box{
            background:white;
            border-radius:20px;
            padding:30px;
            box-shadow:0 10px 25px rgba(0,0,0,.08);
            transition:.3s;
        }

        .stats-box:hover{
            transform:translateY(-8px);
        }

        .stats-number{
            font-size:45px;
            font-weight:700;
            color:#0d6efd;
        }

        .swiper{
            padding-bottom:50px;
        }

        .book-card{
            background:white;
            border-radius:20px;
            overflow:hidden;
            box-shadow:0 10px 25px rgba(0,0,0,.08);
            transition:.3s;
        }

        .book-card:hover{
            transform:translateY(-10px);
        }

        .book-cover{
            height:330px;
            width:100%;
            object-fit:cover;
        }

        .category-card{
            background:white;
            border-radius:20px;
            padding:25px;
            text-align:center;
            height:100%;
            cursor:pointer;
            transition:.3s;
            box-shadow:0 10px 25px rgba(0,0,0,.08);
        }

        .category-card:hover{
            background:#0d6efd;
            color:white;
            transform:translateY(-8px);
        }

        .rak-card{
            background:white;
            border-radius:20px;
            padding:30px;
            text-align:center;
            box-shadow:0 10px 25px rgba(0,0,0,.08);
        }

        .footer{
            background:#111827;
            color:white;
            padding:50px 0;
        }

                    .modal{
                z-index:99999 !important;
            }

                    .modal-backdrop{
                display:none !important;
            }
           
            .modal-dialog{
                margin-top:80px;
            }

    </style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom fixed-top">

    <div class="container">

        <a class="navbar-brand font-weight-bold" href="#">
            <i class="fas fa-book-reader"></i>
            Perpustakaan Aulia
        </a>

        <button class="navbar-toggler"
            data-toggle="collapse"
            data-target="#menu">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav ml-auto">

                <li class="nav-item">
                    <a href="#koleksi" class="nav-link">
                        Koleksi Buku
                    </a>
                </li>

                <li class="nav-item">
                    <a href="#kategori" class="nav-link">
                        Kategori
                    </a>
                </li>

                <li class="nav-item">
                    <a href="#statistik" class="nav-link">
                        Statistik
                    </a>
                </li>

                <li class="nav-item ml-2">
                    <a href="/login"
                        class="btn btn-light btn-sm">
                        Login User
                    </a>
                </li>

                <li class="nav-item ml-2">
                    <a href="/loginpeminjam"
                        class="btn btn-warning btn-sm">
                        Login Peminjam
                    </a>
                </li>

            </ul>

        </div>

    </div>

</nav>

<section>

    <div id="heroSlider"
        class="carousel slide carousel-fade"
        data-ride="carousel">

        <div class="carousel-inner">

            <div class="carousel-item active">

                <div class="hero-slide"
                    style="background-image:url('https://images.unsplash.com/photo-1521587760476-6c12a4b040da');">

                    <div class="hero-content">

                        <h1>
                            Perpustakaan Digital Modern
                        </h1>

                        <p>
                            Temukan ribuan koleksi buku terbaik untuk belajar dan membaca
                        </p>

                        <a href="#koleksi"
                            class="btn btn-warning btn-main">
                            Jelajahi Koleksi
                        </a>

                    </div>

                </div>

            </div>

            <div class="carousel-item">

                <div class="hero-slide"
                    style="background-image:url('https://images.unsplash.com/photo-1507842217343-583bb7270b66');">

                    <div class="hero-content">

                        <h1>
                            Ribuan Buku Menunggumu
                        </h1>

                        <p>
                            Novel, Teknologi, Sains, Pendidikan dan banyak lagi
                        </p>

                    </div>

                </div>

            </div>

            <div class="carousel-item">

                <div class="hero-slide"
                    style="background-image:url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f');">

                    <div class="hero-content">

                        <h1>
                            Belajar Lebih Mudah
                        </h1>

                        <p>
                            Sistem Perpustakaan Online Berbasis Laravel
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<section id="statistik" class="py-5">

    <div class="container">

        <h2 class="section-title">
            Statistik Perpustakaan
        </h2>

        <p class="section-sub">
            Data realtime dari database perpustakaan
        </p>

        <div class="row">

            <div class="col-lg-3 col-md-6 mb-4">

                <div class="stats-box text-center">

                    <i class="fas fa-book fa-3x text-primary mb-3"></i>

                    <div class="stats-number">
                        {{ $totalBuku }}
                    </div>

                    <h5>Total Buku</h5>

                </div>

            </div>

            <div class="col-lg-3 col-md-6 mb-4">

                <div class="stats-box text-center">

                    <i class="fas fa-tags fa-3x text-success mb-3"></i>

                    <div class="stats-number">
                        {{ $totalKategori }}
                    </div>

                    <h5>Kategori</h5>

                </div>

            </div>

            <div class="col-lg-3 col-md-6 mb-4">

                <div class="stats-box text-center">

                    <i class="fas fa-building fa-3x text-warning mb-3"></i>

                    <div class="stats-number">
                        {{ $totalPenerbit }}
                    </div>

                    <h5>Penerbit</h5>

                </div>

            </div>

            <div class="col-lg-3 col-md-6 mb-4">

                <div class="stats-box text-center">

                    <i class="fas fa-users fa-3x text-danger mb-3"></i>

                    <div class="stats-number">
                        {{ $totalPeminjam }}
                    </div>

                    <h5>Peminjam</h5>

                </div>

            </div>

        </div>

    </div>

</section>


<section id="koleksi" class="py-5 bg-light">

    <div class="container">

        <h2 class="section-title">
            Koleksi Buku Terbaru
        </h2>

        <p class="section-sub">
            Geser untuk melihat koleksi buku terbaru
        </p>

        <div class="swiper bukuSwiper">

            <div class="swiper-wrapper">

                @foreach($buku as $item)

                <div class="swiper-slide">

                    <div class="book-card">

                        @if($item->cover)

                        <img
                            src="{{asset('coverbuku/'.$item->cover) }}"
                            class="book-cover">

                        @else

                        <img
                            src="https://via.placeholder.com/300x400?text=No+Cover"
                            class="book-cover">

                        @endif

                        <div class="p-3">

                            <h5 class="font-weight-bold">
                                {{ $item->judul }}
                            </h5>

                            <p class="text-muted mb-2">
                                {{ $item->penulis }}
                            </p>

                            <span class="badge badge-primary">
                                {{ $item->namakategori }}
                            </span>

                            <span class="badge badge-success">
                                Stok {{ $item->stok }}
                            </span>

                            <button
                                class="btn btn-primary btn-block mt-3"
                                data-toggle="modal"
                                data-target="#buku{{ $item->id }}">

                                Detail Buku

                            </button>

                        </div>

                    </div>

                </div>

                <div class="modal"
                    id="buku{{ $item->id }}">

                    <div class="modal-dialog modal-lg">

                        <div class="modal-content">

                            <div class="modal-header bg-primary text-white">

                                <h5>
                                    {{ $item->judul }}
                                </h5>

                               <button
                                type="button"
                                class="btn btn-danger btn-sm"
                                data-dismiss="modal">
                                X
                            </button>

                            </div>

                            <div class="modal-body">

                                <div class="row">

                                   <div class="col-md-4">

                                    @if($item->cover)

                                    <img
                                        src="{{ asset('coverbuku/'.$item->cover) }}"
                                        class="img-fluid rounded">

                                    @else

                                    <img
                                        src="https://via.placeholder.com/300x400?text=No+Cover"
                                        class="img-fluid rounded">

                                    @endif

                                </div>

                                    <div class="col-md-8">

                                        <table class="table table-bordered">

                                            <tr>
                                                <th>Kode Buku</th>
                                                <td>{{ $item->kodebuku }}</td>
                                            </tr>

                                            <tr>
                                                <th>Judul</th>
                                                <td>{{ $item->judul }}</td>
                                            </tr>

                                            <tr>
                                                <th>Penulis</th>
                                                <td>{{ $item->penulis }}</td>
                                            </tr>

                                            <tr>
                                                <th>Kategori</th>
                                                <td>{{ $item->namakategori }}</td>
                                            </tr>

                                            <tr>
                                                <th>Penerbit</th>
                                                <td>{{ $item->namapenerbit }}</td>
                                            </tr>

                                            <tr>
                                                <th>Tahun</th>
                                                <td>{{ $item->tahunterbit }}</td>
                                            </tr>

                                            <tr>
                                                <th>Stok</th>
                                                <td>{{ $item->stok }}</td>
                                            </tr>

                                        </table>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                @endforeach

            </div>

            <div class="swiper-pagination"></div>

        </div>

    </div>

</section>

<section id="kategori" class="py-5">

    <div class="container">

        <h2 class="section-title">
            Kategori Buku
        </h2>

        <p class="section-sub">
            Pilih kategori koleksi yang ingin dijelajahi
        </p>

        <div class="row">

            @foreach($kategori as $item)

            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">

                <div class="category-card">

                    <i class="fas fa-book-open fa-3x mb-3"></i>

                    <h5>
                        {{ $item->namakategori }}
                    </h5>

                    <small>
                        Klik untuk melihat kategori
                    </small>

                </div>

            </div>

            @endforeach

        </div>

    </div>

</section>

<section class="py-5 bg-light">

    <div class="container">

        <h2 class="section-title">
            Rak Buku Perpustakaan
        </h2>

        <p class="section-sub">
            Lokasi penyimpanan buku berdasarkan klasifikasi rak
        </p>

        <div class="row">

            @foreach($rak as $item)

            <div class="col-lg-4 col-md-6 mb-4">

                <div class="rak-card h-100">

                    <i class="fas fa-layer-group fa-3x text-primary mb-3"></i>

                    <h4>
                        {{ $item->koderak }}
                    </h4>

                    <h5>
                        {{ $item->namarak }}
                    </h5>

                    <p class="text-muted mb-0">
                        {{ $item->lokasi }}
                    </p>

                </div>

            </div>

            @endforeach

        </div>

    </div>

</section>

<section id="kontak" class="py-5">

    <div class="container">

        <h2 class="section-title">
            Hubungi Kami
        </h2>

        <p class="section-sub">
            Informasi kontak perpustakaan
        </p>

        <div class="row justify-content-center">

            <div class="col-lg-8">

                <div class="card shadow border-0">

                    <div class="card-body p-5">

                        <div class="row">

                            <div class="col-md-4 text-center mb-4">

                                <i class="fas fa-map-marker-alt fa-3x text-danger mb-3"></i>

                                <h5>Alamat</h5>

                                <p>
                                    Aceh Tamiang
                                </p>

                            </div>

                            <div class="col-md-4 text-center mb-4">

                                <i class="fas fa-phone fa-3x text-success mb-3"></i>

                                <h5>Telepon</h5>

                                <p>
                                    08123456789
                                </p>

                            </div>

                            <div class="col-md-4 text-center mb-4">

                                <i class="fas fa-envelope fa-3x text-primary mb-3"></i>

                                <h5>Email</h5>

                                <p>
                                    perpustakaan@gmail.com
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<footer class="footer">

    <div class="container text-center">

        <h4>
            Perpustakaan Aulia Damayati
        </h4>

        <p>
            Sistem Informasi Perpustakaan Berbasis Laravel 13
        </p>

        <hr style="background:rgba(255,255,255,.2)">

        <small>
            © {{ date('Y') }} All Rights Reserved
        </small>

    </div>

</footer>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>

new Swiper(".bukuSwiper", {

    slidesPerView: 4,

    spaceBetween: 25,

    loop: true,

    autoplay: {
        delay: 2500,
    },

    pagination: {
        el: ".swiper-pagination",
        clickable: true,
    },

    breakpoints: {

        320: {
            slidesPerView: 1
        },

        768: {
            slidesPerView: 2
        },

        992: {
            slidesPerView: 4
        }

    }

});

$('.carousel').carousel({
    interval:3000
});

</script>

</body>
</html>