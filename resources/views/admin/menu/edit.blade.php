@extends('templates.app')

@section('content')
    <div class="w-75 d-block mx-auto my-5">
        <form action="{{ route('admin.menus.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row mb-3">
                <div class="col-6">
                    <label for="menu_name" class="form-label">Nama Makanan</label>
                    <input type="text" name="menu_name" id="menu_name" class="form-control @error('menu_name') is-invalid
                    @enderror" value="{{ $menu->menu_name }}">
                    @error('menu_name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-6">
                    <label for="menu_type" class="form-label">Menu Type</label>
                    <input type="text" name="menu_type" id="menu_type" class="form-control @error('menu_type') is-invalid
                    @enderror" value="{{ $menu->menu_type }}">
                    @error('menu_type')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-6">
                    <label for="menu_description" class="form-label">Menu Description</label>
                    <input type="text" name="menu_description" id="menu_description" class="form-control @error('menu_description') is-invalid
                    @enderror" value="{{ $menu->menu_description }}">
                    @error('menu_description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-6">
                    <label for="poster" class="form-label">Poster</label>
                    <img src="{{ asset('storage/'. $menu->poster)}}" alt="" style="height: 150px; object-fit: cover;"
                    class="d-block mx-auto mb-3">
                    <input type="file" name="poster" id="poster" class="form-control @error('poster') is-invalid
                    @enderror">
                    @error('poster')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Kirim</button>
        </form>
    </div>
@endsection
