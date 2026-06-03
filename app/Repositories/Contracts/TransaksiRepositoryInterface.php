<?php

namespace App\Repositories\Contracts;

use App\Models\Transaksi;
use Illuminate\Database\Eloquent\Collection;

interface TransaksiRepositoryInterface
{
    public function getTransactionsByType(string $type): Collection;
    public function getLatestTransactions(string $type, int $limit): Collection;
    public function create(array $data): Transaksi;
    public function countTotalItems(string $type): int;
    public function getMonthlyTotals(int $year, string $type): array;
    public function getDailyTotals(int $year, int $month, string $type): array;
}
