<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';

    protected $fillable = [
        'tagihan_id',
        'tanggal_bayar',
        'nominal',
        'metode_pembayaran',
        'bukti_transfer',
        'catatan',
    ];

    protected $casts = [
        'tanggal_bayar' => 'date',
        'nominal'       => 'decimal:2',
    ];

    /**
     * Pembayaran belongs to Tagihan
     */
    public function tagihan(): BelongsTo
    {
        return $this->belongsTo(Tagihan::class);
    }
}
