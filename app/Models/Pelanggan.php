<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelanggan extends Model
{
    // Aturan program member: setelah 3 kali sewa selesai, dapat diskon 10%
    public const SYARAT_MEMBER = 3;
    public const PERSEN_DISKON = 10;

    protected $table = 'pelanggan';

    protected $fillable = ['user_id', 'nama', 'nik', 'no_hp', 'alamat'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class);
    }

    public function jumlahSewaSelesai(): int
    {
        return $this->transaksi()->where('status', 'selesai')->count();
    }

    public function isMember(): bool
    {
        return $this->jumlahSewaSelesai() >= self::SYARAT_MEMBER;
    }
}
