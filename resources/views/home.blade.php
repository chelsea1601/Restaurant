@extends('templates.app')

@section('content')
@if (Session::get('success'))
<div class="alert alert-success" data-aos="fade-down">
    {{ Session::get('success')}}
    @auth
        <b>Selamat Datang {{ Auth::user()->name }}</b>
    @endauth
</div>
@endif
@if (Session::get('logout'))
<div class="alert alert-warning" data-aos="fade-down">{{ Session::get('logout')}}</div>
@endif

<style>
    .menu-card-premium {
    transition: transform 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94), box-shadow 0.3s ease;
    cursor: pointer;
    border-radius: 10px;
}

.menu-card-premium:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.25) !important;
}

.btn-order-primary {
    background-color: #dc3545;
    border-color: #dc3545;
    transition: background-color 0.2s;
}

.btn-order-primary:hover {
    background-color: #c82333;
    border-color: #bd2130;
}

.carousel-caption h5 {
    font-weight: 500;
    text-shadow: 2px 2px 5px rgba(238, 111, 111, 0.8);
}

footer.bg-dark {
    border-top: 5px solid #dc3545;
}

.carousel-img {
    height: 700px;
    object-fit: cover;
}

@media (max-width: 768px) {
    .carousel-img {
        height: 250px;
    }
}
</style>

<div class="dropdown mb-4 container" data-aos="fade-up">
    <button
        class="btn btn-light w-100 text-start dropdown-toggle shadow-sm"
        type="button"
        id="dropdownMenuButton"
        data-bs-toggle="dropdown"
        aria-expanded="false">
        <i class="fa-solid fa-location-dot me-2"></i>
        Bogor
    </button>
    <ul class="dropdown-menu w-100" aria-labelledby="dropdownMenuButton">
        <li><a class="dropdown-item" href="#">Jakarta</a></li>
        <li><a class="dropdown-item" href="#">Bandung</a></li>
        <li><a class="dropdown-item" href="#">Depok</a></li>
    </ul>
</div>

<div class="container-fluid p-0">
    <div id="carouselBasicExample" class="carousel slide carousel-fade mb-5" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselBasicExample" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselBasicExample" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselBasicExample" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>

        <div class="carousel-inner">
            <div class="carousel-item active">
                <img class="d-block w-100 carousel-img" src="https://files.kfcku.com/uploads/media/slider/wide/jagonya-kualitas.jpg" alt="Jagonya Kualitas"/>
            </div>
            <div class="carousel-item">
                <img class="d-block w-100 carousel-img" src="https://static.kfc.com.sg/images/content/home/carousel/lg/MacNC.jpg?v=3QXNNg" alt="Mac N Cheese"/>
            </div>
            <div class="carousel-item">
                <img class="d-block w-100 carousel-img" src="https://pimwp.s3-accelerate.amazonaws.com/2021/12/Screenshot-2021-12-28-132323.jpg" alt="Promo Desember"/>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselBasicExample" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselBasicExample" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</div>

<div class="container-fluid bg-light py-5 mb-5 border-bottom border-danger border-3">
    <div class="container text-center" data-aos="zoom-in-up">

        <div class="mx-auto mb-3" style="width: 50px; height: 5px; background-color: #dc3545; border-radius: 3px;"></div>

        <span class="text-secondary fw-bold text-uppercase d-block mb-2" style="letter-spacing: 2px;">
            Menu Pilihan Kami
        </span>
        <h2 class="display-5 fw-bolder text-dark mb-4">
            <span class="text-danger">HUNGRY TODAY? </span> LET'S ORDER
        </h2>

        <a href="{{ route('home.menus.all') }}" class="btn btn-danger rounded-pill" data-aos="fade-up" data-aos-delay="300">Semua</a>
    </div>
</div>

<div class="container pb-5">
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 justify-content-center">
        @foreach ($menu as $index => $item )
            <div class="col" data-aos="fade-up" data-aos-delay="{{ 100 * $index }}">
                <div class="card shadow-lg h-100 text-center border-0 menu-card-premium">

                    <img
                        src="{{ asset('storage/' . $item['poster']) }}"
                        class="card-img-top p-3"
                        alt="{{ $item['menu_name'] }}"
                        style="height: 200px; object-fit: cover; border-radius: 20px;">

                    <div class="card-body d-flex flex-column justify-content-between p-4">
                        <h5 class="card-title fw-bolder text-dark mb-2">
                            {{ $item['menu_name'] }}
                        </h5>
                        <a href="{{ route('orders.detail', $item['id']) }}" class="btn btn-danger mt-auto rounded-lg fw-bold btn-order-primary">
                            <i class="fa-solid fa-cart-shopping me-2"></i>
                            Pesan Sekarang
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<footer class="bg-dark text-center text-lg-start mt-5 text-light">
    <div class="text-center p-4" style="background-color: rgba(0, 0, 0, 0.2);">
        © {{ date('Y') }} Copyright:
        <a class="text-light" href="#">FoodOrderApp</a>
    </div>
</footer>
@endsection
