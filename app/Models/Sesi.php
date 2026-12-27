<?php

namespace App\Models;

use Database\Factories\SesiFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sesi extends Model
{
    /** @use HasFactory<SesiFactory> */
    use HasFactory;

    protected $fillable = [
        'skill_id',
        'pemberi_id',
        'penerima_id',
        'jadwal_mulai',
        'durasi_jam',
        'lokasi',
        'status',
        'konfirmasi_pemberi',
        'konfirmasi_penerima',
        'catatan',
    ];

    /** @return BelongsTo<Skill, $this> */
    public function skill(): BelongsTo
    {
        return $this->belongsTo(Skill::class);
    }

    /** @return BelongsTo<User, $this> */
    public function pemberi(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pemberi_id');
    }

    /** @return BelongsTo<User, $this> */
    public function penerima(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penerima_id');
    }

    /** @return HasMany<Ulasan, $this> */
    public function ulasans(): HasMany
    {
        return $this->hasMany(Ulasan::class);
    }
}
