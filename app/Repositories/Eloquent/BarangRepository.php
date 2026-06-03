<?php

namespace App\Repositories\Eloquent;

use App\Models\Barang;
use App\Repositories\Contracts\BarangRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class BarangRepository implements BarangRepositoryInterface
{
    public function getAllOrderedByKode(): Collection
    {
        return Barang::orderBy('kode_barang')->get();
    }

    public function getAvailableStock(): Collection
    {
        return Barang::where('stok', '>', 0)->orderBy('nama_barang')->get();
    }

    public function findByKode(string $kode_barang): ?Barang
    {
        return Barang::findOrFail($kode_barang);
    }

    public function create(array $data): Barang
    {
        return Barang::create($data);
    }

    public function update(string $kode_barang, array $data): bool
    {
        $barang = $this->findByKode($kode_barang);
        return $barang->update($data);
    }

    public function delete(string $kode_barang): bool
    {
        $barang = $this->findByKode($kode_barang);
        return $barang->delete();
    }

    public function decrementStock(string $kode_barang, int $qty): bool
    {
        $barang = $this->findByKode($kode_barang);
        return (bool) $barang->decrement('stok', $qty);
    }

    public function countOutofStock(): int
    {
        return Barang::where('stok', 0)->count();
    }

    public function countLowStock(): int
    {
        return Barang::where('stok', '>', 0)->where('stok', '<', 50)->count();
    }

    public function countSafeStock(): int
    {
        return Barang::where('stok', '>=', 50)->count();
    }
}
