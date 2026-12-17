<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriSkill extends Model
{
    protected $fillable = [
        'nama',
    ];

    public function skills(): HasMany
    {
        return $this->hasMany(Skill::class, 'kategori_skill_id');
    }
}
