@extends('layouts.app')

@section('title', 'Transaksi Barang Keluar')

@section('breadcrumb')
    <li class="breadcrumb-item active">Transaksi Keluar</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="box">
                <div class="box-header with-border">
                    <h4 class="box-title">Daftar Transaksi Barang Keluar</h4>
                    <a href="{{ route('transaksi.create') }}" class="btn btn-primary btn-sm float-end">
                        <i class="fa fa-plus"></i> Tambah Transaksi
                    </a>
                </div>
                <div class="box-body">
                    <div class="table-responsive">
                        <table id="transaksiTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Kode Barang</th>
                                    <th>Nama Barang</th>
                                    <th>Qty</th>
                                    <th>Harga Satuan</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transaksi as $i => $t)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>{{ $t->tanggal->format('d/m/Y') }}</td>
                                        <td><strong>{{ $t->kode_barang }}</strong></td>
                                        <td>{{ $t->barang->nama_barang ?? '-' }}</td>
                                        <td>{{ $t->qty }}</td>
                                        <td>Rp {{ number_format($t->harga, 0, ',', '.') }}</td>
                                        <td><strong>Rp {{ number_format($t->total, 0, ',', '.') }}</strong></td>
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
        $(document).ready(function () {
            $('#transaksiTable').DataTable({
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                    paginate: { previous: "Sebelumnya", next: "Selanjutnya" }
                }
            });
        });
    </script>
@endpush