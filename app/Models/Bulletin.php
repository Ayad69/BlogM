<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Bulletin extends Model
{
    protected $table = 'bulletins';
    protected $primaryKey = 'id';
    public function skills():BelongsToMany{
        return $this->belongsToMany(Skill::class, 'bulletin_skill')->withPivot('status')->withTimestamps();
    }

    public function eleve(): BelongsTo
    {
        return $this->belongsTo(Eleve::class);
    }

    public function trimestre(): BelongsTo
    {
        return $this->belongsTo(Trimestre::class);
    }
}
