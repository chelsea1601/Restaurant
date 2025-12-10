@extends('templates.app')

@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        <h3 class="my-3">Data Sampah Order</h3>
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>Nama Store</th>
                <th>Nama Makanan</th>
                <th>Aksi</th>
            </tr>
            @foreach ($orderTrash as $key => $order)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $order['store']['name'] ?? '-' }}</td>
                    <td>{{ $order['menu']['menu_name'] ?? '-'}}</td>
                    <td class="d-flex">
                        <form action="{{ route('admin.orders.restore', $order->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-success ms-2">Kembalikan</button>
                        </form>
                        <form action="{{ route('admin.orders.delete_permanent', $order->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger ms-2">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
