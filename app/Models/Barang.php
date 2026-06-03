<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'kode_barang';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'stok',
    ];

    /**
     * Get transaksi for this barang.
     */
    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'kode_barang', 'kode_barang');
    }

    /**
     * Get stock status color.
     */
    public function getStokStatusAttribute(): string
    {
        if ($this->stok == 0) return 'danger';   // Merah
        if ($this->stok < 50) return 'warning';   // Kuning
        return 'success';                          // Hijau
    }

    /**
     * Get stock status label.
     */
    public function getStokLabelAttribute(): string
    {
        if ($this->stok == 0) return 'Habis';
        if ($this->stok < 50) return 'Menipis';
        return 'Tersedia';
    }
}
