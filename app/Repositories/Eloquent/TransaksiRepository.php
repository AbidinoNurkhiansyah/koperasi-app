<?php

namespace App\Repositories\Eloquent;

use App\Models\Transaksi;
use App\Repositories\Contracts\TransaksiRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class TransaksiRepository implements TransaksiRepositoryInterface
{
    public function getTransactionsByType(string $type): Collection
    {
        return Transaksi::with('barang', 'user')
            ->where('jenis_transaksi', $type)
            ->orderBy('tanggal', 'desc')
            ->orderBy('id', 'desc')
            ->get();
    }

    public function getLatestTransactions(string $type, int $limit): Collection
    {
        return Transaksi::with('barang')
            ->where('jenis_transaksi', $type)
            ->orderBy('tanggal', 'desc')
            ->orderBy('id', 'desc')
            ->take($limit)
            ->get();
    }

    public function create(array $data): Transaksi
    {
        return Transaksi::create($data);
    }

    public function countTotalItems(string $type): int
    {
        return (int) Transaksi::where('jenis_transaksi', $type)->sum('qty');
    }

    public function getMonthlyTotals(int $year, string $type): array
    {
        return Transaksi::where('jenis_transaksi', $type)
            ->whereYear('tanggal', $year)
            ->selectRaw('EXTRACT(MONTH FROM tanggal) as "bulan", SUM(qty * harga) as "total_nominal"')
            ->groupByRaw('EXTRACT(MONTH FROM tanggal)')
            ->pluck('total_nominal', 'bulan')
            ->toArray();
    }

    public function getDailyTotals(int $year, int $month, string $type): array
    {
        return Transaksi::where('jenis_transaksi', $type)
            ->whereYear('tanggal', $year)
            ->whereMonth('tanggal', $month)
            ->selectRaw('EXTRACT(DAY FROM tanggal) as "hari", SUM(qty * harga) as "total_nominal"')
            ->groupByRaw('EXTRACT(DAY FROM tanggal)')
            ->pluck('total_nominal', 'hari')
            ->toArray();
    }
}
