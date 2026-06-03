<?php

namespace App\Repositories\Contracts;

use App\Models\Barang;
use Illuminate\Database\Eloquent\Collection;

interface BarangRepositoryInterface
{
    public function getAllOrderedByKode(): Collection;
    public function getAvailableStock(): Collection;
    public function findByKode(string $kode_barang): ?Barang;
    public function create(array $data): Barang;
    public function update(string $kode_barang, array $data): bool;
    public function delete(string $kode_barang): bool;
    public function decrementStock(string $kode_barang, int $qty): bool;
    public function countOutofStock(): int;
    public function countLowStock(): int;
    public function countSafeStock(): int;
}
