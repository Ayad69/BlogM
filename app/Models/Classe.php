<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Classe extends Model
{
    protected $table = 'classes';
    protected $primaryKey = 'id';

    public function enseignants(): BelongsToMany
    {
        return $this->belongsToMany(Enseignant::class, 'user_classe', 'classe_id', 'user_id')->withTimestamps();
    }

    public function eleves(): HasMany
    {
        return $this->hasMany(Eleve::class);
    }
}
