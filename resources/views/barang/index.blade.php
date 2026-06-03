@extends('layouts.app')

@section('title', 'Data Barang')

@section('breadcrumb')
    <li class="breadcrumb-item active">Data Barang</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="box">
            <div class="box-header with-border">
                <h4 class="box-title">Daftar Barang</h4>
                <a href="{{ route('barang.create') }}" class="btn btn-primary btn-sm float-end">
                    <i class="fa fa-plus"></i> Tambah Barang
                </a>
            </div>
            <div class="box-body">
                <div class="table-responsive">
                    <table id="barangTable" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Stok</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($barang as $i => $b)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td><strong>{{ $b->kode_barang }}</strong></td>
                                <td>{{ $b->nama_barang }}</td>
                                <td>
                                    <span class="badge badge-{{ $b->stok_status }} badge-pill fs-14">{{ $b->stok }}</span>
                                </td>
                                <td>
                                    @if($b->stok == 0)
                                        <span class="badge badge-danger">🔴 Habis</span>
                                    @elseif($b->stok < 50)
                                        <span class="badge badge-warning">🟡 Menipis</span>
                                    @else
                                        <span class="badge badge-success">🟢 Tersedia</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('barang.edit', $b->kode_barang) }}" class="btn btn-warning btn-sm">
                                        <i class="fa fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('barang.destroy', $b->kode_barang) }}" method="POST" class="d-inline delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm btn-delete">
                                            <i class="fa fa-trash"></i> Hapus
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
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#barangTable').DataTable({
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            paginate: { previous: "Sebelumnya", next: "Selanjutnya" }
        }
    });

    // SweetAlert2 delete confirmation
    $(document).on('click', '.btn-delete', function(e) {
        e.preventDefault();
        let form = $(this).closest('form');
        Swal.fire({
            title: 'Yakin hapus barang ini?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>
@endpush
