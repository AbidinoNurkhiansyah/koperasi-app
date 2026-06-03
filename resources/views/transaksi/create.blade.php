@extends('layouts.app')

@section('title', 'Tambah Transaksi Keluar')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('transaksi.index') }}">Transaksi Keluar</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-6 col-12">
        <div class="box">
            <div class="box-header with-border">
                <h4 class="box-title">Form Transaksi Barang Keluar</h4>
            </div>
            <div class="box-body">
                <form action="{{ route('transaksi.store') }}" method="POST">
                    @csrf
                    <div class="form-group mb-3">
                        <label class="form-label">Tanggal Transaksi <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror"
                               value="{{ old('tanggal', date('Y-m-d')) }}" required>
                        @error('tanggal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Pilih Barang <span class="text-danger">*</span></label>
                        <select name="kode_barang" id="kode_barang" class="form-control @error('kode_barang') is-invalid @enderror" required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach($barang as $b)
                                <option value="{{ $b->kode_barang }}"
                                        data-stok="{{ $b->stok }}"
                                        {{ old('kode_barang') == $b->kode_barang ? 'selected' : '' }}>
                                    {{ $b->kode_barang }} - {{ $b->nama_barang }} (Stok: {{ $b->stok }})
                                </option>
                            @endforeach
                        </select>
                        @error('kode_barang')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted" id="stokInfo"></small>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Jumlah (Qty) <span class="text-danger">*</span></label>
                        <input type="number" name="qty" class="form-control @error('qty') is-invalid @enderror"
                               value="{{ old('qty') }}" min="1" placeholder="Jumlah barang keluar" required>
                        @error('qty')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Harga Satuan (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="harga" class="form-control @error('harga') is-invalid @enderror"
                               value="{{ old('harga') }}" min="0" step="100" placeholder="Harga per unit" required>
                        @error('harga')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Admin</label>
                        <input type="text" class="form-control" value="{{ Auth::user()->username }}" disabled>
                        <small class="text-muted">Otomatis diisi berdasarkan session admin yang aktif.</small>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save"></i> Simpan Transaksi
                        </button>
                        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
                            <i class="fa fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#kode_barang').change(function() {
        let selected = $(this).find(':selected');
        let stok = selected.data('stok');
        if (stok !== undefined) {
            $('#stokInfo').html('Stok tersedia: <strong>' + stok + '</strong>');
        } else {
            $('#stokInfo').html('');
        }
    });
});
</script>
@endpush
