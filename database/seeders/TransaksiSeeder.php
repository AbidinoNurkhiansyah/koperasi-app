<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaksi;
use App\Models\User;
use Carbon\Carbon;

class TransaksiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Static chart data (from previous DatabaseSeeder)
        $staticData = [
            // Januari
            ['jenis_transaksi' => 'Out', 'tanggal' => '2026-01-05', 'kode_barang' => 'BRG001', 'username' => 'admin', 'qty' => 10, 'harga' => 75000],
            ['jenis_transaksi' => 'Out', 'tanggal' => '2026-01-12', 'kode_barang' => 'BRG002', 'username' => 'admin', 'qty' => 20, 'harga' => 16000],
            ['jenis_transaksi' => 'Out', 'tanggal' => '2026-01-20', 'kode_barang' => 'BRG003', 'username' => 'admin', 'qty' => 5, 'harga' => 32000],
            // Februari
            ['jenis_transaksi' => 'Out', 'tanggal' => '2026-02-03', 'kode_barang' => 'BRG001', 'username' => 'admin', 'qty' => 15, 'harga' => 75000],
            ['jenis_transaksi' => 'Out', 'tanggal' => '2026-02-14', 'kode_barang' => 'BRG006', 'username' => 'admin', 'qty' => 30, 'harga' => 12000],
            ['jenis_transaksi' => 'Out', 'tanggal' => '2026-02-25', 'kode_barang' => 'BRG004', 'username' => 'admin', 'qty' => 8, 'harga' => 14000],
            // Maret
            ['jenis_transaksi' => 'Out', 'tanggal' => '2026-03-02', 'kode_barang' => 'BRG002', 'username' => 'admin', 'qty' => 25, 'harga' => 16000],
            ['jenis_transaksi' => 'Out', 'tanggal' => '2026-03-10', 'kode_barang' => 'BRG008', 'username' => 'admin', 'qty' => 12, 'harga' => 28000],
            ['jenis_transaksi' => 'Out', 'tanggal' => '2026-03-22', 'kode_barang' => 'BRG009', 'username' => 'admin', 'qty' => 20, 'harga' => 18000],
            // April
            ['jenis_transaksi' => 'Out', 'tanggal' => '2026-04-05', 'kode_barang' => 'BRG001', 'username' => 'admin', 'qty' => 8, 'harga' => 75000],
            ['jenis_transaksi' => 'Out', 'tanggal' => '2026-04-18', 'kode_barang' => 'BRG003', 'username' => 'admin', 'qty' => 10, 'harga' => 32000],
            // Mei
            ['jenis_transaksi' => 'Out', 'tanggal' => '2026-05-02', 'kode_barang' => 'BRG005', 'username' => 'admin', 'qty' => 15, 'harga' => 15000],
            ['jenis_transaksi' => 'Out', 'tanggal' => '2026-05-14', 'kode_barang' => 'BRG007', 'username' => 'admin', 'qty' => 5, 'harga' => 18000],
            ['jenis_transaksi' => 'Out', 'tanggal' => '2026-05-28', 'kode_barang' => 'BRG010', 'username' => 'admin', 'qty' => 12, 'harga' => 110000],
            ['jenis_transaksi' => 'Out', 'tanggal' => '2026-05-20', 'kode_barang' => 'BRG001', 'username' => 'admin', 'qty' => 12, 'harga' => 75000],
            ['jenis_transaksi' => 'Out', 'tanggal' => '2026-05-25', 'kode_barang' => 'BRG004', 'username' => 'admin', 'qty' => 20, 'harga' => 14000],
            // Juni
            ['jenis_transaksi' => 'Out', 'tanggal' => '2026-06-01', 'kode_barang' => 'BRG001', 'username' => 'admin', 'qty' => 5, 'harga' => 75000],
        ];

        foreach ($staticData as $t) {
            Transaksi::create($t);
        }

        // Dynamic data (from DummyDataSeeder)
        $hargaRef = [
            'BRG001' => 75000,
            'BRG002' => 16000,
            'BRG003' => 32000,
            'BRG004' => 14000,
            'BRG005' => 15000,
            'BRG006' => 8000,
            'BRG007' => 18000,
            'BRG008' => 22000,
            'BRG009' => 18000,
            'BRG010' => 110000,
            'BRG011' => 25000,
            'BRG012' => 20000,
            'BRG013' => 15000,
            'BRG014' => 5000,
            'BRG015' => 7000,
        ];

        $transaksiData = [];
        $currentMonth = date('n');
        $currentYear = date('Y');
        $user = User::first();
        $username = $user ? $user->username : 'admin';

        for ($month = 1; $month <= $currentMonth; $month++) {
            $jumlahTransaksi = rand(5, 15);
            for ($i = 0; $i < $jumlahTransaksi; $i++) {
                $day = rand(1, 28);
                $tanggal = Carbon::create($currentYear, $month, $day)->format('Y-m-d');
                $kodeBarang = array_rand($hargaRef);
                $qty = rand(1, 10);
                if ($month == 6 && rand(0, 1) == 1) {
                    $qty += rand(5, 15);
                }

                $transaksiData[] = [
                    'jenis_transaksi' => 'Out',
                    'tanggal' => $tanggal,
                    'kode_barang' => $kodeBarang,
                    'username' => $username,
                    'qty' => $qty,
                    'harga' => $hargaRef[$kodeBarang]
                ];
            }
        }

        foreach ($transaksiData as $t) {
            Transaksi::create($t);
        }

        $transaksiIn = [];
        for ($i = 0; $i < 10; $i++) {
            $kodeBarang = array_rand($hargaRef);
            $transaksiIn[] = [
                'jenis_transaksi' => 'In',
                'tanggal' => Carbon::now()->subDays(rand(1, 30))->format('Y-m-d'),
                'kode_barang' => $kodeBarang,
                'username' => $username,
                'qty' => rand(10, 50),
                'harga' => $hargaRef[$kodeBarang]
            ];
        }
        
        foreach ($transaksiIn as $tIn) {
            Transaksi::create($tIn);
        }
    }
}
