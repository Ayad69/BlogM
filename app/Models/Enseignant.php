<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Enseignant extends User
{
    protected $table = 'users';

    protected $primaryKey = 'id';

    public function classes(): BelongsToMany
    {
        return $this->belongsToMany(Classe::class, 'user_classe', 'user_id', 'classe_id')->withTimestamps();
    }

    public function ajouterUneClasse($nomClasse)
    {
        $classe = new Classe;
        $classe->nameClasse = $nomClasse;
        $classe->save();
        $id = $this->id;
        $classe->enseignants()->syncWithoutDetaching([$id]);

        return $classe;
    }

    public function ajouterEleve($array, Classe $classe)
    {
        foreach ($array as $data) {
            $eleve = new Eleve;
            $eleve->prenomEleve = $data['prenomEleve'];
            $eleve->classe_id = $classe->id;
            $eleve->save();
        }

        return $classe->eleves;

    }

    public function modifierEleve(Eleve $eleve, $prenomEleve)
    {
        $eleve->prenomEleve = $prenomEleve;
        $eleve->save();

        return $eleve;
    }

    /**
     * @param  array<int, string>  $statuts  un statut par compétence : [id de la compétence => statut]
     */
    public function creerBulletin(Eleve $eleve, Trimestre $trimestre, $skills, $commentaire, $statuts)
    {
        $bulletin = new Bulletin;
        $bulletin->commentaire = $commentaire;
        $bulletin->trimestre_id = $trimestre->id;
        $bulletin->eleve_id = $eleve->id;
        $bulletin->save();

        foreach ($skills as $skill) {
            $bulletin->skills()->attach($skill->id, ['status' => $statuts[$skill->id]]);
        }

        return $bulletin;
    }

    /**
     * @param  array<int, string>  $statuts  un statut par compétence : [id de la compétence => statut]
     */
    public function modifierBulletin(Bulletin $bulletin, Trimestre $trimestre, $skills, $commentaire, $statuts)
    {
        $bulletin->commentaire = $commentaire;
        $bulletin->trimestre_id = $trimestre->id;
        $bulletin->save();

        foreach ($skills as $skill) {
            $bulletin->skills()->syncWithoutDetaching([$skill->id => ['status' => $statuts[$skill->id]]]);
        }

        return $bulletin;
    }
}
