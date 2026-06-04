<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Sistem Informasi Perpustakaan</title>

    {{-- ADMIN LTE --}}
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    {{-- FONT AWESOME --}}
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    {{-- GOOGLE FONT --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>

        *{
            font-family:'Poppins', sans-serif;
        }

        html,
        body{
            margin:0;
            padding:0;
            overflow-x:hidden;
            background:#f4f6f9;
        }

        body{
            font-size:14px;
        }

        /*
        |--------------------------------------------------------------------------
        | WRAPPER
        |--------------------------------------------------------------------------
        */

        .wrapper{
            width:100%;
        }

        /*
        |--------------------------------------------------------------------------
        | SIDEBAR
        |--------------------------------------------------------------------------
        */

        .main-sidebar{
            background:linear-gradient(180deg,#0f172a,#1e293b) !important;
            width:250px !important;
            position:fixed;
            top:0;
            left:0;
            height:100vh;
            overflow-y:auto;
            border:none !important;
        }

        .brand-link{
            background:#020617 !important;
            border:none !important;
            text-align:center;
            padding:18px 10px;
        }

        .brand-text{
            color:white !important;
            font-size:20px;
            font-weight:700 !important;
        }

        .sidebar{
            padding-top:10px;
        }

        .sidebar .user-panel{
            border-bottom:1px solid rgba(255,255,255,0.08);
            margin-bottom:10px;
            padding-bottom:15px;
        }

        .sidebar .info a{
            color:white !important;
            font-weight:600;
        }

        .sidebar .info small{
            color:#cbd5e1;
        }

        .nav-header{
            color:#94a3b8 !important;
            font-size:11px;
            letter-spacing:1px;
            margin-top:15px;
            font-weight:700;
        }

        .nav-sidebar .nav-link{
            border-radius:12px;
            margin:4px 10px;
            color:#f1f5f9 !important;
            transition:0.3s;
            padding:12px 14px;
        }

        .nav-sidebar .nav-link:hover{
            background:#334155;
            transform:translateX(4px);
        }

        .nav-sidebar .nav-link.active{
            background:linear-gradient(135deg,#2563eb,#1d4ed8);
            color:white !important;
            box-shadow:0 8px 20px rgba(37,99,235,0.3);
        }

        /*
        |--------------------------------------------------------------------------
        | NAVBAR
        |--------------------------------------------------------------------------
        */

        .main-header{
            margin-left:250px !important;
            border:none !important;
            box-shadow:0 2px 10px rgba(0,0,0,0.05);
        }

        /*
        |--------------------------------------------------------------------------
        | CONTENT
        |--------------------------------------------------------------------------
        */

        .content-wrapper{
            margin-left:250px !important;
            background:#f4f6f9 !important;
            min-height:100vh;
            padding:20px;
        }

        .content{
            padding:0 !important;
            margin:0 !important;
        }

        .container-fluid{
            padding-left:5px !important;
            padding-right:5px !important;
        }

        /*
        |--------------------------------------------------------------------------
        | CARD
        |--------------------------------------------------------------------------
        */

        .card{
            border:none;
            border-radius:18px;
            overflow:hidden;
            box-shadow:0 5px 20px rgba(0,0,0,0.06);
        }

        .card-header{
            border:none;
            padding:16px 20px;
        }

        /*
        |--------------------------------------------------------------------------
        | SMALL BOX
        |--------------------------------------------------------------------------
        */

        .small-box{
            border-radius:18px;
            overflow:hidden;
            transition:0.3s;
            box-shadow:0 5px 20px rgba(0,0,0,0.08);
        }

        .small-box:hover{
            transform:translateY(-5px);
        }

        .small-box .icon i{
            font-size:65px;
            opacity:0.15;
        }

        /*
        |--------------------------------------------------------------------------
        | BUTTON
        |--------------------------------------------------------------------------
        */

        .btn{
            border-radius:10px;
            font-weight:500;
        }

        /*
        |--------------------------------------------------------------------------
        | TABLE
        |--------------------------------------------------------------------------
        */

        .table{
            margin-bottom:0;
        }

        .table thead{
            background:#1e293b;
            color:white;
        }

        /*
        |--------------------------------------------------------------------------
        | FORM
        |--------------------------------------------------------------------------
        */

        .form-control{
            border-radius:10px;
        }

        .modal-content{
            border:none;
            border-radius:18px;
        }

        /*
        |--------------------------------------------------------------------------
        | RESPONSIVE
        |--------------------------------------------------------------------------
        */

        @media(max-width:768px){

            .main-sidebar{
                margin-left:-250px;
            }

            .main-header{
                margin-left:0 !important;
            }

            .content-wrapper{
                margin-left:0 !important;
                padding:15px;
            }

        }

    </style>

</head>

<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

    {{-- NAVBAR --}}
    @include('layouts.navbar')

    {{-- SIDEBAR --}}
   @if(Session::get('role') == 'admin')

    @include('layouts.sidebar')

@elseif(Session::get('role') == 'petugas')

    @include('layouts.sidebarpetugas')

@else

    @include('layouts.sidebarpeminjam')

@endif

    {{-- CONTENT --}}
    <div class="content-wrapper">

        <section class="content">

            <div class="container-fluid">

                @yield('content')

            </div>

        </section>

    </div>

</div>

{{-- SCRIPT --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

</body>
</html>