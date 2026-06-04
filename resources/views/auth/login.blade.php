<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin & Petugas</title>

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap"
        rel="stylesheet">

    <style>

        *{
            font-family:'Poppins',sans-serif;
        }

        body{
            margin:0;
            padding:0;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#4e73df,#224abe);
        }

        .login-box{
            width:100%;
            max-width:420px;
        }

        .card{
            border:none;
            border-radius:20px;
            overflow:hidden;
            box-shadow:0 10px 30px rgba(0,0,0,0.2);
        }

        .card-body{
            padding:40px;
        }

        .logo{
            width:90px;
            height:90px;
            background:#4e73df;
            border-radius:50%;
            display:flex;
            align-items:center;
            justify-content:center;
            margin:auto;
            color:white;
            font-size:35px;
            margin-bottom:20px;
        }

        .title{
            text-align:center;
            font-weight:600;
            margin-bottom:5px;
        }

        .subtitle{
            text-align:center;
            color:#777;
            margin-bottom:30px;
            font-size:14px;
        }

        .form-control{
            height:50px;
            border-radius:12px;
        }

        .input-group-text{
            border-radius:0 12px 12px 0;
            cursor:pointer;
        }

        .btn-login{
            height:50px;
            border:none;
            border-radius:12px;
            background:linear-gradient(135deg,#4e73df,#224abe);
            color:white;
            font-weight:600;
        }

        .btn-login:hover{
            opacity:0.9;
        }

        .footer{
            text-align:center;
            margin-top:20px;
            color:#888;
            font-size:13px;
        }

    </style>
</head>

<body>

<div class="login-box">

    <div class="card">

        <div class="card-body">

            <div class="logo">
                <i class="fas fa-user-shield"></i>
            </div>

            <h3 class="title">
                Login Admin & Petugas
            </h3>

            <p class="subtitle">
                Sistem Informasi Perpustakaan
            </p>

            @if(session('error'))

                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>

            @endif

            <form action="/login" method="POST">

                @csrf

                <div class="form-group">

                    <label>Username</label>

                    <input type="text"
                        name="username"
                        class="form-control"
                        placeholder="Masukkan username"
                        required>

                </div>

                <div class="form-group">

                    <label>Password</label>

                    <div class="input-group">

                        <input type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            placeholder="Masukkan password"
                            required>

                        <div class="input-group-append">

                            <span class="input-group-text"
                                onclick="togglePassword()">

                                <i class="fas fa-eye" id="iconPassword"></i>

                            </span>

                        </div>

                    </div>

                </div>

                <button type="submit"
                    class="btn btn-login btn-block">

                    <i class="fas fa-sign-in-alt"></i>
                    Login

                </button>

            </form>

            <div class="footer">
                © {{ date('Y') }} Perpustakaan Aulia
            </div>

        </div>

    </div>

</div>

<script>

function togglePassword(){

    const password = document.getElementById('password');
    const icon = document.getElementById('iconPassword');

    if(password.type === 'password'){

        password.type = 'text';

        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');

    }else{

        password.type = 'password';

        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');

    }

}

</script>

</body>
</html>