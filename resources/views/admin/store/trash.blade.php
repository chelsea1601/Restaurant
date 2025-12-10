@extends('templates.app')

@section('content')
    <div class="container mt-5">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success')}}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.stores.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        <h5 class="mt-3">Data Sampah Store</h5>
        <table class="table table-bordered">
            <tr>
                <th>No</th>
                <th>Nama Store</th>
                <th>Lokasi Store</th>
                <th>Aksi</th>
            </tr>
            @foreach ($storeTrash as $index => $item)
                <tr>
                    {{-- $index dari 0, biar muncul dr 1-> +1 --}}
                    <th>{{ $index+1}}</th>
                    {{-- name, location dari fillable model cinema --}}
                    <th>{{ $item['name']}}</th>
                    <th>{{ $item['location']}}</th>
                    <th class="d-flex">
                        {{-- ['id' => $item['id']] : mengirimkan $item['id'] ke route {id} --}}

                        <form action="{{ route('admin.stores.restore', ['id' => $item['id']]) }}" method="post">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-success me-2">Kembalikan</button>
                        </form>
                        <form action="{{ route('admin.stores.delete_permanent', ['id' => $item['id']]) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger">Hapus</button>
                        </form>
                    </th>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
