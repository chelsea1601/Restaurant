@extends('templates.app')

@section('content')
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success')}}</div>
        @endif
        @if (Session::get('error'))
            <div class="alert alert-danger">{{ Session::get('error')}}</div>
        @endif
    <div class="container my-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.menus.index') }}" class="btn btn-secondary me-2">Kembali</a>
        </div>
        <h5 class="mb-3">Data Menu</h5>
        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>poster</th>
                <th>Nama Makanan</th>
                <th>Aksi</th>
            </tr>
            @foreach ($menuTrash as $index => $item)
                <tr class="align-middle">
                    <th>{{ $index+1}}</th>
                    <th><img src="{{asset('storage/'. $item ['poster'])}}" alt="" style="width: 150px; height: auto;"></th>
                    <th>{{ $item['menu_name']}}</th>
                    <th>
                        <div class="d-flex">
                            <form action="{{ route('admin.menus.restore', ['id' => $item['id']]) }}" method="post">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-danger me-2">Kembalikan</button>
                            </form>
                            <form action="{{ route('admin.menus.delete_permanent', ['id' => $item['id']]) }}" method="post">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger me-2">Hapus</button>
                            </form>
                        </div>
                    </th>
                </tr>
            @endforeach
        </table>
@endsection
