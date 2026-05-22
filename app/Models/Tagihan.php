<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tagihan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'tagihan';

    protected $fillable = [
        'penghuni_id',
        'bulan',
        'nominal',
        'jatuh_tempo',
        'status',
        'catatan',
    ];

    protected $casts = [
        'bulan'      => 'date',
        'jatuh_tempo'=> 'date',
        'nominal'    => 'decimal:2',
    ];

    /**
     * Tagihan belongs to Penghuni
     */
    public function penghuni(): BelongsTo
    {
        return $this->belongsTo(Penghuni::class);
    }

    /**
     * Tagihan has many Pembayaran
     */
    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class);
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopeLunas($query)
    {
        return $query->where('status', 'lunas');
    }

    public function scopeBelumBayar($query)
    {
        return $query->where('status', 'belum_bayar');
    }

    public function scopeTelat($query)
    {
        return $query->where('status', 'telat');
    }

    public function scopeOverdue($query)
    {
        return $query->whereIn('status', ['belum_bayar', 'telat']);
    }

    // ─── Accessors ────────────────────────────────────────────────────────────

    /**
     * Total amount already paid
     */
    public function getTotalBayarAttribute(): float
    {
        return (float) $this->pembayaran()->sum('nominal');
    }

    /**
     * Remaining balance
     */
    public function getSisaAttribute(): float
    {
        return max(0, (float) $this->nominal - $this->total_bayar);
    }
}
