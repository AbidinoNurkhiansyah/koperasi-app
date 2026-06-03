<?php

namespace App\Services;

use App\Repositories\Contracts\BarangRepositoryInterface;
use App\Repositories\Contracts\TransaksiRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Exception;

class TransaksiService
{
    protected $transaksiRepository;
    protected $barangRepository;

    public function __construct(
        TransaksiRepositoryInterface $transaksiRepository,
        BarangRepositoryInterface $barangRepository
    ) {
        $this->transaksiRepository = $transaksiRepository;
        $this->barangRepository = $barangRepository;
    }

    public function getAllBarangKeluar()
    {
        return $this->transaksiRepository->getTransactionsByType('Out');
    }

    public function processBarangKeluar(array $data, string $username)
    {
        $barang = $this->barangRepository->findByKode($data['kode_barang']);

        if ($barang->stok < $data['qty']) {
            throw new Exception("Stok tidak mencukupi! Stok tersedia: {$barang->stok}");
        }

        DB::transaction(function () use ($data, $barang, $username) {
            $this->transaksiRepository->create([
                'jenis_transaksi'    => 'Out',
                'tanggal'            => $data['tanggal'],
                'kode_barang'        => $data['kode_barang'],
                'username'           => $username,
                'qty'                => $data['qty'],
                'harga'              => $data['harga'],
            ]);

            $this->barangRepository->decrementStock($data['kode_barang'], $data['qty']);
        });
    }
}
