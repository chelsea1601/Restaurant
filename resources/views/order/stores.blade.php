@extends('templates.app')

@section('content')
    <div class="container my-5">

        <!-- Header Gaya Modern -->
        <h3 class="fw-bold text-dark mb-4 border-start border-4 border-danger ps-3">
            Pilih Lokasi Bioskop
        </h3>

        <!-- Daftar Store -->
        <div class="row">
            @foreach ($stores as $store)
                <div class="col-12 mb-3">
                    {{--
                        Card Link:
                        - Tambahkan 'shadow-sm' untuk bayangan halus
                        - Tambahkan 'border-0' untuk menghilangkan border default
                        - 'hover:shadow-md' (memerlukan Tailwind atau custom CSS, kita gunakan inline style)
                        - Gunakan 'text-decoration-none' agar link tidak bergaris bawah
                    --}}
                    <a href="{{ route('store.orders', $store->id) }}" class="text-decoration-none">
                        <div
                            class="card store-card rounded-3 p-2 border-0 shadow-sm transition duration-300"
                            style="cursor: pointer; transition: all 0.2s ease-in-out;"
                            onmouseover="this.style.boxShadow='0 0.5rem 1rem rgba(0, 0, 0, 0.15)'"
                            onmouseout="this.style.boxShadow='0 0.125rem 0.25rem rgba(0, 0, 0, 0.075)'"
                        >
                            <div class="card-body d-flex justify-content-between align-items-center p-3">
                                <div class="d-flex align-items-center">
                                    {{-- Icon Store --}}
                                    <i class="fa-solid fa-store fa-lg text-danger me-4"></i>

                                    {{-- Detail Store --}}
                                    <div>
                                        <b class="d-block text-dark fw-bold fs-5">{{ $store['name'] }}</b>
                                        <small class="text-muted">{{ $store['location'] ?? 'Lokasi tidak tersedia' }}</small>
                                    </div>
                                </div>

                                {{-- Arrow Indicator --}}
                                <div>
                                    <i class="fa-solid fa-chevron-right text-secondary"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Custom CSS untuk memperjelas efek hover --}}
    <style>
        .store-card {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); /* Bayangan default yang lebih halus */
        }

        /* Jika Anda menggunakan Bootstrap, efek hover bisa ditambahkan dengan class atau custom CSS: */
        /* .store-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
        } */
    </style>
@endsection
