<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Maintenance extends Model
{
    use HasFactory;

    protected $table = 'maintenance';

    protected $fillable = [
        'kos_id',
        'kamar_id',
        'nama_kerusakan',
        'lokasi',
        'biaya',
        'status',
        'tanggal_laporan',
        'tanggal_selesai',
        'keterangan',
    ];

    protected $casts = [
        'biaya'           => 'decimal:2',
        'tanggal_laporan' => 'date',
        'tanggal_selesai' => 'date',
    ];

    /**
     * Maintenance belongs to Kos
     */
    public function kos(): BelongsTo
    {
        return $this->belongsTo(Kos::class);
    }

    /**
     * Maintenance optionally belongs to Kamar
     */
    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class);
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeDiproses($query)
    {
        return $query->where('status', 'diproses');
    }

    public function scopeSelesai($query)
    {
        return $query->where('status', 'selesai');
    }
}
