<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Barang;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $barangData = [
            ['kode_barang' => 'BRG001', 'nama_barang' => 'Beras Premium 5kg',   'stok' => 120],
            ['kode_barang' => 'BRG002', 'nama_barang' => 'Gula Pasir 1kg',      'stok' => 85],
            ['kode_barang' => 'BRG003', 'nama_barang' => 'Minyak Goreng 2L',    'stok' => 45],
            ['kode_barang' => 'BRG004', 'nama_barang' => 'Tepung Terigu 1kg',   'stok' => 30],
            ['kode_barang' => 'BRG005', 'nama_barang' => 'Kopi Bubuk 250g',     'stok' => 0],
            ['kode_barang' => 'BRG006', 'nama_barang' => 'Teh Celup Box',       'stok' => 200],
            ['kode_barang' => 'BRG007', 'nama_barang' => 'Sabun Cuci 800ml',    'stok' => 15],
            ['kode_barang' => 'BRG008', 'nama_barang' => 'Deterjen Bubuk 1kg',  'stok' => 60],
            ['kode_barang' => 'BRG009', 'nama_barang' => 'Susu UHT 1L',         'stok' => 48],
            ['kode_barang' => 'BRG010', 'nama_barang' => 'Mie Instan Box',      'stok' => 0],
            ['kode_barang' => 'BRG011', 'nama_barang' => 'Sarden Kaleng Besar', 'stok' => 25],
            ['kode_barang' => 'BRG012', 'nama_barang' => 'Kecap Manis 500ml',   'stok' => 90],
            ['kode_barang' => 'BRG013', 'nama_barang' => 'Saus Sambal Botol',   'stok' => 75],
            ['kode_barang' => 'BRG014', 'nama_barang' => 'Garam Beryodium',     'stok' => 150],
            ['kode_barang' => 'BRG015', 'nama_barang' => 'Margarin Sachet',     'stok' => 110],
        ];

        foreach ($barangData as $b) {
            Barang::updateOrCreate(
                ['kode_barang' => $b['kode_barang']],
                ['nama_barang' => $b['nama_barang'], 'stok' => $b['stok']]
            );
        }
    }
}
