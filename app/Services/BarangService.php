<?php

namespace App\Services;

use App\Repositories\Contracts\BarangRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class BarangService
{
    protected $barangRepository;

    public function __construct(BarangRepositoryInterface $barangRepository)
    {
        $this->barangRepository = $barangRepository;
    }

    public function getAll(): Collection
    {
        return $this->barangRepository->getAllOrderedByKode();
    }
    
    public function getAvailableBarang(): Collection
    {
        return $this->barangRepository->getAvailableStock();
    }

    public function getByKode(string $kode_barang)
    {
        return $this->barangRepository->findByKode($kode_barang);
    }

    public function createBarang(array $data)
    {
        return $this->barangRepository->create($data);
    }

    public function updateBarang(string $kode_barang, array $data)
    {
        return $this->barangRepository->update($kode_barang, $data);
    }

    public function deleteBarang(string $kode_barang)
    {
        return $this->barangRepository->delete($kode_barang);
    }
}
