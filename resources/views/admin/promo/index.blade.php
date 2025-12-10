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
</style>

<div class="container admin-container mt-5">
    @if (Session::get('success'))
        <div class="alert alert-success" role="alert">{{ Session::get('success')}}</div>
    @endif
    @if (Session::get('error'))
        <div class="alert alert-danger" role="alert">{{ Session::get('error')}}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="admin-title mb-0">Kelola Data Promo</h3>
        <div class="action-buttons d-flex">
            <a href="" class="btn btn-outline-secondary me-2">
                <i class="fas fa-file-export me-1"></i> Export
            </a>
            <a href="{{ route('admin.promos.trash') }}" class="btn btn-outline-warning me-2">
                <i class="fas fa-trash-restore me-1"></i> Sampah
            </a>
            <a href="{{ route('admin.promos.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Tambah Promo
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover table-custom table-borderless">
            <thead>
                <tr>
                    <th scope="col" style="width: 5%;">No</th>
                    <th scope="col" style="width: 30%;">Kode Promo</th>
                    <th scope="col" style="width: 40%;">Total Potongan</th>
                    <th scope="col" style="width: 25%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($promos as $index => $item)
                    <tr class="align-middle">
                        <td>{{ $index+1}}</td>
                        <td>{{ $item['promo_code']}}</td>
                        <th>
                            @if ($item['type'] == 'percent')
                            <span>{{$item['discount']}}%</span>
                            @else
                            <span>Rp.{{ number_format($item['discount'], 0, ',', '.') }}</span>
                            @endif
                        </th>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.promos.edit', ['id' => $item['id']]) }}" class="btn btn-warning btn-sm btn-action-row">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('admin.promos.delete', ['id' => $item['id']]) }}" method="post" class="d-inline">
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
</div>
@endsection
