<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kos extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'kos';

    protected $fillable = [
        'owner_id',
        'nama_kos',
        'alamat',
        'deskripsi',
        'fasilitas',
        'peraturan',
        'foto',
        'jumlah_kamar',
    ];

    protected $casts = [
        'fasilitas' => 'array',
    ];

    /**
     * Kos belongs to an Owner (User)
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * Kos has many Kamar
     */
    public function kamar(): HasMany
    {
        return $this->hasMany(Kamar::class);
    }

    /**
     * Kos has many Maintenance records
     */
    public function maintenance(): HasMany
    {
        return $this->hasMany(Maintenance::class);
    }

    // ─── Accessors ────────────────────────────────────────────────────────────

    /**
     * Count available rooms
     */
    public function getKamarKosongCountAttribute(): int
    {
        return $this->kamar()->where('status', 'kosong')->count();
    }

    /**
     * Count occupied rooms
     */
    public function getKamarTerisiCountAttribute(): int
    {
        return $this->kamar()->where('status', 'terisi')->count();
    }

    /**
     * Occupancy rate percentage
     */
    public function getOkupansiAttribute(): float
    {
        $total = $this->kamar()->count();
        if ($total === 0) return 0;
        return round(($this->kamar_terisi_count / $total) * 100, 1);
    }
}
