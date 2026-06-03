<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaksi extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'jenis_transaksi',
        'tanggal',
        'kode_barang',
        'username',
        'qty',
        'harga',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'harga' => 'decimal:2',
        ];
    }

    /**
     * Get the barang for this transaksi.
     */
    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'kode_barang', 'kode_barang');
    }

    /**
     * Get the user for this transaksi (LEFT JOIN - may be null if user deleted).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'username', 'username');
    }

    /**
     * Get total nominal (qty * harga).
     */
    public function getTotalAttribute(): float
    {
        return $this->qty * $this->harga;
    }
}
