<?php

namespace App\Http\Controllers;

use App\Http\Requests\BulletinRequest;
use App\Models\Bulletin;
use App\Models\Eleve;
use App\Models\Enseignant;
use App\Models\Skill;
use App\Models\Trimestre;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BulletinController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BulletinRequest $request, int $eleve)
    {
        $enseignant = Enseignant::findOrFail($request->user()->id);

        // Erreur 404 si l'élève n'est pas dans une classe de l'enseignant connecté.
        $eleve = Eleve::whereIn('classe_id', $enseignant->classes()->pluck('classes.id'))->findOrFail($eleve);

        $data = $request->validated();
        $trimestre = Trimestre::findOrFail($data['trimestre_id']);

        // Le bulletin et ses compétences sont enregistrés ensemble, ou pas du tout.
        DB::transaction(fn () => $enseignant->creerBulletin(
            $eleve, $trimestre, Skill::all(), $data['commentaire'], $data['statuts']
        ));

        return redirect()->route('home', ['classe' => $eleve->classe_id])
            ->with('success', "Bulletin de {$eleve->prenomEleve} {$eleve->nomEleve} créé pour « {$trimestre->libTrimestre} ».");
    }

    /**
     * Retrouver un bulletin. Erreur 404 si l'élève n'est pas dans une classe de l'enseignant.
     */
    private function trouverBulletin(Enseignant $enseignant, int $id): Bulletin
    {
        return Bulletin::with(['eleve.classe', 'trimestre', 'skills'])
            ->whereHas('eleve', fn ($eleve) => $eleve->whereIn('classe_id', $enseignant->classes()->pluck('classes.id')))
            ->findOrFail($id);
    }

    /**
     * Ouvrir le bulletin en PDF.
     */
    public function pdf(Request $request, int $bulletin)
    {
        $enseignant = Enseignant::findOrFail($request->user()->id);

        $bulletin = $this->trouverBulletin($enseignant, $bulletin);

        $nom = Str::slug("bulletin {$bulletin->eleve->prenomEleve} {$bulletin->eleve->nomEleve} {$bulletin->trimestre->libTrimestre}");

        return Pdf::loadView('bulletins.pdf', compact('bulletin', 'enseignant'))->stream("$nom.pdf");
    }

    /**
     * Display the specified resource.
     */
    public function show(Bulletin $bulletin)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Bulletin $bulletin)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BulletinRequest $request, int $bulletin)
    {
        $enseignant = Enseignant::findOrFail($request->user()->id);
        $bulletin = $this->trouverBulletin($enseignant, $bulletin);

        $data = $request->validated();
        $trimestre = Trimestre::findOrFail($data['trimestre_id']);

        DB::transaction(fn () => $enseignant->modifierBulletin(
            $bulletin, $trimestre, Skill::all(), $data['commentaire'], $data['statuts']
        ));

        $eleve = $bulletin->eleve;

        return redirect()->route('home', ['classe' => $eleve->classe_id])
            ->with('success', "Bulletin de {$eleve->prenomEleve} {$eleve->nomEleve} modifié pour « {$trimestre->libTrimestre} ».");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Bulletin $bulletin)
    {
        //
    }
}
