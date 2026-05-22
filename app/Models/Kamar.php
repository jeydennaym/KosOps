<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kamar extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'kamar';

    protected $fillable = [
        'kos_id',
        'nomor_kamar',
        'harga',
        'ukuran',
        'fasilitas',
        'status',
    ];

    protected $casts = [
        'fasilitas' => 'array',
        'harga'     => 'decimal:2',
    ];

    /**
     * Kamar belongs to Kos
     */
    public function kos(): BelongsTo
    {
        return $this->belongsTo(Kos::class);
    }

    /**
     * Kamar has many Penghuni (history)
     */
    public function penghuni(): HasMany
    {
        return $this->hasMany(Penghuni::class);
    }

    /**
     * Currently active tenant (only one at a time)
     */
    public function penghuniAktif(): HasOne
    {
        return $this->hasOne(Penghuni::class)->where('status', 'aktif')->latest();
    }

    /**
     * Maintenance records for this room
     */
    public function maintenance(): HasMany
    {
        return $this->hasMany(Maintenance::class);
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopeKosong($query)
    {
        return $query->where('status', 'kosong');
    }

    public function scopeTerisi($query)
    {
        return $query->where('status', 'terisi');
    }

    public function scopeMaintenance($query)
    {
        return $query->where('status', 'maintenance');
    }
}
