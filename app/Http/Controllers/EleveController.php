<?php

namespace App\Http\Controllers;

use App\Http\Requests\EleveRequest;
use App\Models\Eleve;
use App\Models\Enseignant;

class EleveController extends Controller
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
    public function store(EleveRequest $request, int $classe)
    {
        $enseignant = Enseignant::findOrFail($request->user()->id);

        // Erreur 404 si la classe n'appartient pas à l'enseignant connecté.
        $classe = $enseignant->classes()->findOrFail($classe);

        $data = $request->validated();
        $enseignant->ajouterEleve([$data], $classe);

        return redirect()->route('home', ['classe' => $classe->id])
            ->with('success', "{$data['prenomEleve']} ajouté à la classe « {$classe->nameClasse} ».");
    }

    /**
     * Display the specified resource.
     */
    public function show(Eleve $eleve)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Eleve $eleve)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EleveRequest $request, int $eleve)
    {
        $enseignant = Enseignant::findOrFail($request->user()->id);

        // Erreur 404 si l'élève n'est pas dans une classe de l'enseignant connecté.
        $eleve = Eleve::whereIn('classe_id', $enseignant->classes()->pluck('classes.id'))->findOrFail($eleve);

        $ancienPrenom = $eleve->prenomEleve;
        $enseignant->modifierEleve($eleve, $request->validated('prenomEleve'));

        return redirect()->route('home', ['classe' => $eleve->classe_id])
            ->with('success', "Prénom modifié : « {$ancienPrenom} » devient « {$eleve->prenomEleve} ».");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Eleve $eleve)
    {
        //
    }
}
