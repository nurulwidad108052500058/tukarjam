<?php

namespace App\Models;

use Database\Factories\SkillFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Skill extends Model
{
    /** @use HasFactory<SkillFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'kategori_skill_id',
        'title',
        'description',
        'level',
        'photo',
        'is_aktif',
    ];

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsTo<KategoriSkill, $this> */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriSkill::class, 'kategori_skill_id');
    }
}
