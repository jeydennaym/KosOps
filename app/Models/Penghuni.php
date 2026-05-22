<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Penghuni extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'penghuni';

    protected $fillable = [
        'kamar_id',
        'nama',
        'nomor_hp',
        'alamat_asal',
        'identitas',
        'tanggal_masuk',
        'tanggal_keluar',
        'status',
    ];

    protected $casts = [
        'tanggal_masuk'  => 'date',
        'tanggal_keluar' => 'date',
    ];

    /**
     * Penghuni belongs to Kamar
     */
    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class);
    }

    /**
     * Penghuni has many Tagihan
     */
    public function tagihan(): HasMany
    {
        return $this->hasMany(Tagihan::class);
    }

    /**
     * Only unpaid / overdue bills
     */
    public function tagihanBelumLunas(): HasMany
    {
        return $this->hasMany(Tagihan::class)->whereIn('status', ['belum_bayar', 'telat']);
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    public function scopeKeluar($query)
    {
        return $query->where('status', 'keluar');
    }

    /**
     * Tenants with overdue bills
     */
    public function scopeMenunggak($query)
    {
        return $query->whereHas('tagihan', fn ($q) => $q->where('status', 'telat'));
    }
}
