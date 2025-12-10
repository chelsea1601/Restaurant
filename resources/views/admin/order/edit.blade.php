@extends('templates.app')

@section('content')
    <div class="container my-5">
        <form method="POST" action="{{ route('admin.orders.update', $order->id) }}">
            @csrf
            {{-- route method menggunakan patch karena hanya akan mengubah --}}
            @method('PATCH')
                <div class="mb-3">
                    <label for="store_id" class="col-form-label">Bioskop</label>
                    <input type="text" name="store_id" id="store_id" value="{{ $order['store']['name'] }}"
                    class="form-control" disabled>
                </div>
                <div class="mb-3">
                    <label for="menu_id" class="col-form-label">Film:</label>
                    <input type="text" name="menu_id" id="menu_id" value="{{ $order['menu']['menu_name'] }}"
                    class="form-control" disabled>
                </div>
                <div class="mb-3">
                    <label for="price" class="col-form-label">Harga:</label>
                    <input type="number" name="price" id="price" class="form-control @error('price') is-invalid @enderror"
                    value="{{ $order['price'] }}">
                    @error('price')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="menu_type" class="col-form-label">Tipe:</label>
                    <input type="text" name="menu_type" id="menu_type" value="{{ $order['menu']['menu_type'] }}"
                    class="form-control" disabled>
                </div>
                <button type="submit" class="btn btn-primary">Kirim</button>
            </form>
    </div>
@endsection
