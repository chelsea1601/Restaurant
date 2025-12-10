<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Restaurant</title>
    <!-- Font Awesome -->
    <link
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
    rel="stylesheet"
    />
    <!-- Google Fonts -->
    <link
    href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap"
    rel="stylesheet"
    />
    <!-- MDB -->
    <link
    href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.css"
    rel="stylesheet"
    />
</head>
<body>
<div class="container my-5">
    <div class="row justify-content-center align-items-center">
        <div class="col-md-6 mb-4 mb-md-0" style="text-align: center;">
            <img src="https://upload.wikimedia.org/wikipedia/sco/thumb/b/bf/KFC_logo.svg/1200px-KFC_logo.svg.png" alt="Logo Brand" style="max-width: 150px; height: auto;">
            <h1 class="mt-5">UNLOCK MORE FINGER <br> LICKIN` <br> GOOD BENEFITS</h1>
            <p>Get access to exclusive promos <br> and rewards, and reorder your favourites.</p>
        </div>
        <div class="col-md-6">
            <form class="w-100 mx-auto my-4" method="POST" action="{{ route('signup.send_data')}}">
     @if (Session::get('failed'))
        <div class="alert alert-danger my-3">{{ Session::get('failed')}}</div>
    @endif
@csrf
    <h5 class="text-center pb-2">Login</h5>
  <div class="row mb-4">
    <div class="col">
        @error('first_name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
        <div data-mdb-input-init class="form-outline">
            <input type="text" id="form3Example1" class="form-control"
            @error('first_name')
                is-invalid
            @enderror name="first_name"/>
            <label class="form-label" for="form3Example1">First name</label>
        </div>
    </div>
    <div class="col">
        @error('last_name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
      <div data-mdb-input-init class="form-outline">
        <input type="text" id="form3Example2" class="form-control"
        @error('last_name')
            is-invalid
        @enderror name="last_name"/>
        <label class="form-label" for="form3Example2">Last name</label>
      </div>
    </div>
  </div>

  @error('email')
    <small class="text-danger">{{ $message }}</small>
  @enderror
  <!-- Email input -->
  <div data-mdb-input-init class="form-outline mb-4">
    <input type="email" id="form3Example3" class="form-control"
    @error('email')
        is-invalid
    @enderror
    name="email"/>
    <label class="form-label" for="form3Example3">Email address</label>
  </div>

  @error('password')
    <small class="text-danger">{{ $message }}</small>
  @enderror
  <!-- Password input -->
  <div data-mdb-input-init class="form-outline mb-4">
    <input type="password" id="form3Example4" class="form-control"
    @error('password')
        is-invalid
    @enderror
    name="password"/>
    <label class="form-label" for="form3Example4">Password</label>
  </div>
  <!-- Submit button -->
  <button data-mdb-ripple-init type="submit" class="btn btn-danger btn-block">Sign in</button>
  <div class="text-center mt-3">
    <a href="{{ route('home')}}">Kembali</a>
</form>
        </div>
    </div>
</div>


<!-- MDB -->
<script
type="text/javascript"
src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.umd.min.js"
></script>
</body>
</html>
