<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Skill extends Model
{
    /**
     * Les niveaux possibles pour une compétence : [valeur dans la base => texte affiché].
     */
    public const NIVEAUX = [
        'working' => 'Working towards',
        'progress' => 'In progress',
        'acquired' => 'Acquired',
        'not_assessed' => 'Not assessed',
    ];

    protected $table = 'skills';
    protected $primaryKey = 'id';

    public function bulletins():BelongsToMany{
        return $this->belongsToMany(Bulletin::class, 'bulletin_skill');
    }
}
