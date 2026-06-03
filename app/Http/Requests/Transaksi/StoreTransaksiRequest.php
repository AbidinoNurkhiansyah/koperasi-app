<?php

namespace App\Http\Requests\Transaksi;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransaksiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Asumsikan user terotorisasi untuk menambah transaksi, bisa ditambahkan role check
    }

    public function rules(): array
    {
        return [
            'kode_barang'        => 'required|exists:barang,kode_barang',
            'qty'                => 'required|integer|min:1',
            'harga'              => 'required|numeric|min:0',
            'tanggal'            => 'required|date',
        ];
    }
}
