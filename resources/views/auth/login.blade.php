<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>TIXID | Login</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet"/>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.css" rel="stylesheet"/>

    <style>
        /* CSS Kustom untuk tampilan full height */
        body {
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8f9fa; /* Latar belakang abu-abu terang */
        }
        .login-container {
            border-radius: 15px;
            overflow: hidden; /* Penting untuk menjaga border-radius */
        }
        .left-panel {
            background-color: #dc3545; /* Merah KFC */
            color: white;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            min-height: 550px; 
        }
        .right-panel {
            background-color: white;
            padding: 50px 40px;
        }
        .form-control.is-invalid + .form-label {
            color: #dc3545 !important;
        }
    </style>
</head>
<body>

<div class="container my-5">
    <div class="row shadow-lg login-container">

        <div class="col-md-5 left-panel">
            <img src="https://upload.wikimedia.org/wikipedia/sco/thumb/b/bf/KFC_logo.svg/1200px-KFC_logo.svg.png" alt="Logo Brand" style="max-width: 150px; height: auto;">
            <h1 class="mt-5 fw-bold display-5">UNLOCK MORE FINGER <br> LICKIN` <br> GOOD BENEFITS</h1>
            <p class="lead mt-3 mb-0">Get access to exclusive promos and rewards, and reorder your favourites.</p>
        </div>

        <div class="col-md-7 right-panel">
            <form class="w-100 mx-auto" method="POST" action="{{ route('auth')}}">
                @csrf
                <h3 class="text-center fw-bold text-dark pb-4">Login ke Akun Anda</h3>

                @if (Session::get('success'))
                    <div class="alert alert-success my-3">{{ Session::get('success') }}</div>
                @endif
                @if (Session::get('error'))
                    <div class="alert alert-danger">{{ Session::get('error')}}</div>
                @endif

                @error('email')
                    <small class="text-danger d-block mb-1">{{ $message }}</small>
                @enderror
                <div data-mdb-input-init class="form-outline mb-4">
                    <input type="email" id="form1Example1" class="form-control @error('email') is-invalid @enderror"
                           name="email" value="{{ old('email') }}" required/>
                    <label class="form-label" for="form1Example1">Email address</label>
                </div>

                @error('password')
                    <small class="text-danger d-block mb-1">{{ $message }}</small>
                @enderror
                <div data-mdb-input-init class="form-outline mb-4">
                    <input type="password" id="form1Example2" class="form-control @error('password') is-invalid @enderror"
                           name="password" required/>
                    <label class="form-label" for="form1Example2">Password</label>
                </div>

                <button data-mdb-ripple-init type="submit" class="btn btn-danger btn-lg btn-block shadow-sm">Sign in</button>

                <div class="text-center mt-4">
                    <a class="text-secondary" href="#">Lupa Password?</a>
                </div>

                <hr class="my-4">

                <div class="text-center">
                    <p class="text-muted mb-2">Belum punya akun? <a class="text-danger fw-bold" href="{{ route('signup') }}">Daftar Sekarang</a></p>
                    <a style="color: #495057;" href="{{ route('home')}}" class="text-decoration-none">
                        <i class="fa-solid fa-arrow-left me-2"></i>Kembali ke Beranda
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.umd.min.js"></script>
</body>
</html>
