<?php

namespace App\Services;

use App\Repositories\Contracts\TransaksiRepositoryInterface;

class LaporanService
{
    protected $transaksiRepository;

    public function __construct(TransaksiRepositoryInterface $transaksiRepository)
    {
        $this->transaksiRepository = $transaksiRepository;
    }

    public function formatMonthlyData(int $year): array
    {
        $monthlyTotals = $this->transaksiRepository->getMonthlyTotals($year, 'Out');
        $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        
        $data = [];
        for ($i = 1; $i <= 12; $i++) {
            $data[] = [
                'bulan' => $labels[$i - 1],
                'bulan_num' => $i,
                'total' => $monthlyTotals[$i] ?? 0,
            ];
        }
        
        return $data;
    }

    public function formatDailyData(int $year, int $month): array
    {
        $dailyTotals = $this->transaksiRepository->getDailyTotals($year, $month, 'Out');
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
        
        $data = [];
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $data[] = [
                'hari' => $i,
                'total' => $dailyTotals[$i] ?? 0,
            ];
        }
        
        return $data;
    }
}
