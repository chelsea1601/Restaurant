@extends('templates.app')

@section('content')

<style>
    :root {
        --primary-brand: #007bff;
        --success-active: #28a745;
        --danger-delete: #dc3545;
    }

    .admin-container {
        padding: 40px 0;
    }
    .admin-title {
        font-weight: 700;
        color: #343a40;
        border-bottom: 2px solid #eee;
        padding-bottom: 10px;
        margin-bottom: 25px;
    }

    .action-buttons a, .action-buttons button {
        border-radius: 8px;
        font-weight: 500;
    }

    .table-responsive {
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        background: white;
    }
    .table-custom th, .table-custom td {
        vertical-align: middle;
        padding: 15px;
    }
    .table-custom thead th {
        background-color: #f8f9fa;
        color: #495057;
        font-weight: 600;
    }
    .table-custom tbody tr {
        transition: background-color 0.2s ease;
    }
    .table-custom tbody tr:hover {
        background-color: #f0f8ff;
    }

    .btn-action-row {
        border-radius: 6px;
        font-size: 0.9rem;
    }

    .modal-content {
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }
    .modal-title {
        font-weight: 700;
        color: #343a40;
    }
</style>

<div class="container admin-container mt-5">
    @if (Session::get('success'))
        <div class="alert alert-success" role="alert">{{ Session::get('success') }}</div>
    @endif
    @if (Session::get('error'))
        <div class="alert alert-danger" role="alert">{{ Session::get('error') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="admin-title mb-0">Kelola Data Pesanan (Orders)</h3>
        <div class="action-buttons d-flex">
            <a href="{{ route('admin.orders.export') }}" class="btn btn-outline-secondary me-2">
                <i class="fas fa-file-export me-1"></i> Export
            </a>
            <a href="{{ route('admin.orders.trash') }}" class="btn btn-outline-warning me-2">
                <i class="fas fa-trash-restore me-1"></i> Sampah
            </a>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAdd">
                <i class="fas fa-plus me-1"></i> Tambah Pesanan
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover table-custom table-borderless">
            <thead>
                <tr>
                    <th scope="col" style="width: 5%;">#</th>
                    <th scope="col" style="width: 20%;">Nama Store</th>
                    <th scope="col" style="width: 20%;">Nama Makanan</th>
                    <th scope="col" style="width: 15%;">Harga</th>
                    <th scope="col" style="width: 15%;">Tipe</th>
                    <th scope="col" style="width: 25%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $key => $order)
                    <tr class="align-middle">
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $order['store']['name'] ?? '-' }}</td>
                        <td>{{ $order['menu']['menu_name'] ?? '-'}}</td>
                        <td class="fw-bold text-success">Rp. {{ number_format($order['price'] ?? 0, 0 ,',', '.')}}</td>
                        <td>{{ $order['menu']['menu_type'] ?? '-'}}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.orders.edit', $order->id) }}" class="btn btn-warning btn-sm btn-action-row">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('admin.orders.delete', $order->id) }}" method="post" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm btn-action-row">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="modal fade" id="modalAdd" tabindex="-1" aria-labelledby="modalAddLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalAddLabel">Tambah Data Pesanan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('admin.orders.store') }}">
                    @csrf
                    <div class="modal-body">

                        <div class="mb-3">
                            <label for="store_id" class="form-label fw-bold">Store</label>
                            <select name="store_id" id="store_id" class="form-select @error('store_id') is-invalid @enderror">
                                <option disabled hidden selected>Pilih Store</option>
                                @foreach ($stores as $store)
                                <option value="{{ $store['id'] }}" {{ old('store_id') == $store['id'] ? 'selected' : '' }}>{{ $store['name'] }}</option>
                                @endforeach
                            </select>
                            @error('store_id')
                                <small class="text-danger d-block mt-1">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="menu_id" class="form-label fw-bold">Nama Menu</label>
                            <select name="menu_id" id="menu_id" class="form-select @error('menu_id') is-invalid @enderror" >
                                <option disabled hidden selected>Pilih Makanan</option>
                                @foreach ($menus as $menu)
                                    <option value="{{ $menu['id'] }}" {{ old('menu_id') == $menu['id'] ? 'selected' : '' }}>{{ $menu['menu_name'] }} ({{ $menu['menu_type'] }})</option>
                                @endforeach
                            </select>
                            @error('menu_id')
                                <small class="text-danger d-block mt-1">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="price" class="form-label fw-bold">Harga</label>
                            <input type="number" name="price" id="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price') }}" placeholder="Masukkan harga pesanan">
                            @error('price')
                                <small class="text-danger d-block mt-1">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- PERHATIAN: Pilihan Tipe Makanan di modal tampaknya duplikasi dari Menu ID, dan juga looping melalui $menus yang menampilkan TIPE. Seharusnya ini diambil otomatis dari Menu ID yang dipilih, atau dihapus jika tidak diperlukan di sini. --}}
                        {{-- Saya akan menonaktifkannya sementara atau Anda bisa menghapusnya jika memang redundant. --}}
                        {{-- <div class="mb-3">
                            <label for="menu_type_display" class="form-label fw-bold">Tipe Makanan</label>
                            <select name="menu_id_type_only" id="menu_type_display" class="form-select" disabled>
                                <option disabled hidden selected>Tipe akan muncul otomatis</option>
                            </select>
                        </div> --}}

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Pesanan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
    <script>
        @if ($errors->any())
            $(document).ready(function() {
                let modalAdd = document.querySelector("#modalAdd");
                let bsModal = bootstrap.Modal.getOrCreateInstance(modalAdd);
                bsModal.show();
            });
        @endif
    </script>
@endpush
