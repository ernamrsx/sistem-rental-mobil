<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'mobil_id',
        'nama_pelanggan',
        'no_hp_pelanggan',
        'tanggal_mulai',
        'tanggal_selesai',
        'total_biaya',
        'status',
    ];

    public function mobil(): BelongsTo
    {
        return $this->belongsTo(Mobil::class);
    }
}
