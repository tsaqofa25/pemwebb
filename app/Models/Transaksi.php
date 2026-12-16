<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Transaksi extends Model
{
    protected $table = 'transaksi';

    protected $fillable = [
        'kode', 'pelanggan_id', 'kendaraan_id', 'waktu_mulai', 'waktu_selesai',
        'jumlah_hari', 'subtotal', 'diskon', 'total', 'status',
    ];

    protected function casts(): array
    {
        return [
            'waktu_mulai' => 'datetime',
            'waktu_selesai' => 'datetime',
        ];
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class)->withDefault();
    }

    public function kendaraan(): BelongsTo
    {
        return $this->belongsTo(Kendaraan::class)->withDefault();
    }

    public function pengembalian(): HasOne
    {
        return $this->hasOne(Pengembalian::class);
    }

    // Warna badge Bootstrap untuk tiap status
    public function warnaStatus(): string
    {
        return [
            'menunggu' => 'warning',
            'disewa' => 'primary',
            'selesai' => 'success',
            'batal' => 'secondary',
        ][$this->status] ?? 'secondary';
    }
}
