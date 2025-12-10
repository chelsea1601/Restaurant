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
    .table-custom img {
        width: 100px;
        height: 70px;
        object-fit: cover;
        border-radius: 4px;
        transition: transform 0.3s;
    }
    .table-custom tbody tr:hover img {
        transform: scale(1.05);
    }

    .badge-status {
        padding: 0.5em 0.8em;
        border-radius: 50px;
        font-weight: 700;
        letter-spacing: 0.5px;
    }
    .badge-success { background-color: var(--success-active); color: white; }
    .badge-danger { background-color: var(--danger-delete); color: white; }

    /* Modal Styling */
    .modal-content {
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }
    .modal-title {
        font-weight: 700;
        color: var(--secondary-dark);
    }
    .modal-detail-list {
        list-style: none;
        padding: 0;
    }
    .modal-detail-list li {
        padding: 8px 0;
        border-bottom: 1px dashed #eee;
    }
    .modal-detail-list li strong {
        display: inline-block;
        width: 120px;
        font-weight: 600;
        color: #555;
    }
</style>

<div class="container admin-container">
    @if (Session::get('success'))
        <div class="alert alert-success" role="alert">{{ Session::get('success')}}</div>
    @endif
    @if (Session::get('error'))
        <div class="alert alert-danger" role="alert">{{ Session::get('error')}}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="admin-title mb-0">Kelola Data Menu Makanan</h3>
        <div class="action-buttons d-flex">
            <a href="{{ route('admin.menus.export') }}" class="btn btn-outline-secondary me-2">
                <i class="fas fa-file-export me-1"></i> Export
            </a>
            <a href="{{ route('admin.menus.trash') }}" class="btn btn-outline-warning me-2">
                <i class="fas fa-trash-restore me-1"></i> Sampah
            </a>
            <a href="{{ route('admin.menus.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Tambah Menu
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover table-custom table-borderless">
            <thead>
                <tr>
                    <th scope="col" style="width: 5%;">#</th>
                    <th scope="col" style="width: 15%;">Poster</th>
                    <th scope="col">Nama Makanan</th>
                    <th scope="col" style="width: 15%;">Status Aktif</th>
                    <th scope="col" style="width: 35%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($menus as $index => $item)
                    <tr class="align-middle">
                        <td>{{ $index+1}}</td>
                        <td>
                            <img src="{{asset('storage/'. $item ['poster'])}}" alt="{{ $item['menu_name'] }}">
                        </td>
                        <td>{{ $item['menu_name']}}</td>
                        <td>
                            @if ($item['actived']==1)
                                <span class="badge badge-status badge-success">Aktif</span>
                            @else
                                <span class="badge badge-status badge-danger">Non Aktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex flex-wrap gap-2">
                                <button class="btn btn-info btn-sm text-white" onclick="showModal({{ $item }})">
                                    <i class="fas fa-eye"></i> Detail
                                </button>
                                <a href="{{ route('admin.menus.edit', ['id' => $item['id']])}}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('admin.menus.delete', ['id' => $item['id']]) }}" method="post" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                                @if ($item['actived'] == 1)
                                <form action="{{ route('admin.menus.deactive', ['id' => $item['id']])}}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    <button class="btn btn-secondary btn-sm">
                                        <i class="fas fa-toggle-off"></i> Non-Aktif
                                    </button>
                                </form>
                                @else
                                <form action="{{ route('admin.menus.active', ['id' => $item['id']])}}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    <button class="btn btn-success btn-sm">
                                        <i class="fas fa-toggle-on"></i> Aktifkan
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="modalDetailLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalDetailLabel">Detail Menu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="modalDetailBody">
                    </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
    <script>
        function showModal(item){
            let baseUrl = "{{ asset('storage/') }}";
            let imageUrl = baseUrl + "/" + item.poster;

            let statusBadge = item.actived === 1
                ? '<span class="badge badge-status badge-success">Aktif</span>'
                : '<span class="badge badge-status badge-danger">Non Aktif</span>';

            let content =`
                <div class="text-center mb-4">
                    <img src="${imageUrl}" style="width: 150px; height: 100px; object-fit: cover; border-radius: 8px;" class="shadow-sm">
                </div>
                <ul class="modal-detail-list">
                    <li><strong>Nama Menu</strong> : ${item.menu_name}</li>
                    <li><strong>Tipe Menu</strong> : ${item.menu_type || 'Tidak Ada'}</li>
                    <li><strong>Deskripsi</strong> : ${item.menu_description || 'Tidak ada deskripsi.'}</li>
                    <li><strong>Status</strong> : ${statusBadge}</li>
                </ul>
            `;

            let modalDetailBody = document.querySelector("#modalDetailBody");
            modalDetailBody.innerHTML = content;

            document.querySelector("#modalDetailLabel").textContent = `Detail: ${item.menu_name}`;

            let modalDetail = document.querySelector("#modalDetail");
            let bootstrapModal = bootstrap.Modal.getOrCreateInstance(modalDetail);
            bootstrapModal.show();
        }
    </script>
@endpush
