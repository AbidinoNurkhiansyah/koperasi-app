<?php

namespace App\Services;

use App\Repositories\Contracts\BarangRepositoryInterface;
use App\Repositories\Contracts\TransaksiRepositoryInterface;

class DashboardService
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

    public function getDashboardData(): array
    {
        return [
            'totalBarangMasuk' => $this->transaksiRepository->countTotalItems('In'),
            'totalBarangKeluar' => $this->transaksiRepository->countTotalItems('Out'),
            'stokHabis' => $this->barangRepository->countOutofStock(),
            'stokMenipis' => $this->barangRepository->countLowStock(),
            'stokAman' => $this->barangRepository->countSafeStock(),
            'transaksiTerbaru' => $this->transaksiRepository->getLatestTransactions('Out', 5),
        ];
    }
}
