@extends('layout.default')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Produk</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('admin.products.create') }}" class="btn btn-success">
                        <i class="fas fa-plus mr-1"></i> Tambah Produk
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="card">
                <div class="card-body table-responsive p-0">
                    <table id="productsTable" class="table table-striped table-hover mb-0 w-100">
                        <thead>
                            <tr>
                                <th style="width:60px;">#</th>
                                <th style="width:90px;">Gambar</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Urutan</th>
                                <th>Status</th>
                                <th style="width:150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <img src="{{ $product->image_url }}" alt="{{ $product->alt }}" style="width:64px;height:64px;object-fit:cover;border-radius:6px;">
                                    </td>
                                    <td>
                                        <strong>{{ $product->nama }}</strong>
                                        <div class="text-muted small">{{ \Illuminate\Support\Str::limit($product->deskripsi, 70) }}</div>
                                    </td>
                                    <td>{{ $product->category->nama ?? '-' }}</td>
                                    <td>{{ $product->urutan }}</td>
                                    <td>
                                        @if($product->unggulan)
                                            <span class="badge badge-warning">Unggulan</span>
                                        @else
                                            <span class="badge badge-secondary">Reguler</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    var table = $('#productsTable').DataTable({
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'Semua']],
        order: [],
        autoWidth: false,
        columnDefs: [
            { targets: [0, 1, 6], orderable: false },
            { targets: [1, 6], searchable: false }
        ],
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
        }
    });

    table.on('order.dt search.dt draw.dt', function () {
        table.column(0, { search: 'applied', order: 'applied' }).nodes().each(function (cell, i) {
            cell.innerHTML = i + 1;
        });
    }).draw();
});
</script>
@endpush
