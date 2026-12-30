<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Skill extends Model
{
    protected $table = 'skills';
    protected $primaryKey = 'id';

    public function bulletins():BelongsToMany{
        return $this->belongsToMany(Bulletin::class, 'bulletin_skill');
    }
}
