<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Mes classes</title>
    <style>
        .carte { max-width: 640px; margin: 40px auto; padding: 24px; border: 1px solid #d5dae1; border-radius: 8px; font-family: system-ui, sans-serif; color: #1f2933; }
        .carte h1 { margin-top: 0; font-size: 24px; }
        .carte h2 { margin: 28px 0 10px; font-size: 18px; }
        .carte label { display: block; margin-bottom: 4px; font-size: 14px; font-weight: 600; }
        .carte input { width: 100%; box-sizing: border-box; padding: 9px; border: 1px solid #7b8794; border-radius: 4px; font: inherit; }
        .carte button { padding: 9px 14px; border: 1px solid #1d5fa8; border-radius: 4px; background: #1d5fa8; color: #fff; font: inherit; cursor: pointer; }
        .ligne { display: flex; flex-wrap: wrap; gap: 12px; align-items: flex-end; }
        .ligne div { flex: 1 1 180px; }
        .classes { display: flex; flex-wrap: wrap; gap: 8px; margin: 0; padding: 0; list-style: none; }
        .classes a { display: block; padding: 9px 14px; border: 1px solid #7b8794; border-radius: 4px; color: inherit; text-decoration: none; overflow-wrap: anywhere; }
        .classes a:hover { background: #eef2f6; }
        .classes a[aria-current] { border-color: #1d5fa8; background: #e4eef9; color: #174a83; font-weight: 600; }
        .panneau { margin-top: 16px; padding: 18px; border: 1px solid #1d5fa8; border-radius: 6px; }
        .panneau h2 { margin-top: 0; overflow-wrap: anywhere; }
        .eleves { margin: 0 0 20px; padding: 0; list-style: none; }
        .eleves li { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; padding: 8px 0; border-bottom: 1px solid #e4e8ed; overflow-wrap: anywhere; }
        .eleves li > div { flex: 1; min-width: 0; }
        .modifier { margin-left: 8px; color: #1d5fa8; font-size: 14px; }
        .archive { margin-top: 6px; font-size: 14px; }
        .archive summary { width: fit-content; color: #1d5fa8; cursor: pointer; }
        .archive h3 { margin: 10px 0 2px; font-size: 14px; }
        .archive a { color: #1d5fa8; }
        .archive.vide { color: #52606d; }
        .carte .secondaire { flex: none; padding: 7px 12px; border: 1px solid #1d5fa8; border-radius: 4px; background: #fff; color: #1d5fa8; text-decoration: none; }
        .popup { width: min(600px, calc(100vw - 32px)); max-height: calc(100vh - 48px); box-sizing: border-box; padding: 24px; border: 0; border-radius: 8px; color: inherit; }
        .popup::backdrop { background: rgb(0 0 0 / 50%); }
        .popup h2 { margin-top: 0; overflow-wrap: anywhere; }
        .popup select, .popup textarea { width: 100%; box-sizing: border-box; padding: 9px; border: 1px solid #7b8794; border-radius: 4px; background: #fff; font: inherit; }
        .popup fieldset { margin: 16px 0 0; padding: 0; border: 0; }
        .popup legend { padding: 0; font-weight: 600; }
        .popup .critere { margin: 2px 0 6px; font-size: 14px; color: #52606d; }
        .popup .niveaux { display: flex; flex-wrap: wrap; gap: 6px 20px; }
        .popup .niveaux label { display: flex; align-items: center; gap: 6px; margin: 0; font-weight: 400; }
        .popup .niveaux input { width: auto; margin: 0; }
        .popup .erreur { margin: 0 0 12px; }
        .popup .commentaire { margin: 20px 0; }
        .popup .actions { display: flex; justify-content: flex-end; gap: 12px; margin-top: 16px; }
        .succes { padding: 10px; background: #e3f6e8; color: #14532d; }
        .erreur { margin: 8px 0 0; color: #a11c1c; }
    </style>
</head>
<body>
<main class="carte">
    <h1>Mes classes</h1>

    @if (session('success'))
        <p class="succes" role="status">{{ session('success') }}</p>
    @endif

    @auth
        @php
            $enseignant = \App\Models\Enseignant::find(auth()->id());
            $classes = $enseignant->classes()->orderBy('nameClasse')->get();
            // La classe cliquée arrive dans l'adresse : /?classe=1
            $classeOuverte = $classes->firstWhere('id', (int) request()->query('classe'));
            $classeOuverte?->load('eleves.bulletins.trimestre');
            // L'élève dont on modifie le prénom : /?classe=1&eleve=3
            $eleveModifie = $classeOuverte?->eleves->firstWhere('id', (int) request()->query('eleve'));
            // L'élève dont on crée le bulletin : /?classe=1&bulletin=3
            $eleveBulletin = $classeOuverte?->eleves->firstWhere('id', (int) request()->query('bulletin'));
            // Le bulletin à modifier : /?classe=1&bulletin=3&modifier=5
            $bulletinModifie = $eleveBulletin?->bulletins->firstWhere('id', (int) request()->query('modifier'));
        @endphp

        <form action="{{ route('classes.store') }}" method="post">
            @csrf
            <label for="nameClasse">Nom de la nouvelle classe</label>
            <div class="ligne">
                <div>
                    <input type="text" id="nameClasse" name="nameClasse" value="{{ old('nameClasse') }}" maxlength="255" required>
                </div>
                <button type="submit">Ajouter la classe</button>
            </div>
            @foreach ($errors->classe->all() as $erreur)
                <p class="erreur" role="alert">{{ $erreur }}</p>
            @endforeach
        </form>

        <h2>Liste des classes</h2>
        @if ($classes->isEmpty())
            <p>Vous n'avez pas encore de classe.</p>
        @else
            <ul class="classes">
                @foreach ($classes as $classe)
                    <li>
                        <a href="{{ route('home', ['classe' => $classe->id]) }}" @if ($classe->is($classeOuverte)) aria-current="true" @endif>{{ $classe->nameClasse }}</a>
                    </li>
                @endforeach
            </ul>
        @endif

        @if ($classeOuverte)
            <section class="panneau">
                <h2>Élèves de {{ $classeOuverte->nameClasse }}</h2>

                @if ($classeOuverte->eleves->isEmpty())
                    <p>Aucun élève pour le moment.</p>
                @else
                    <ul class="eleves">
                        @foreach ($classeOuverte->eleves as $eleve)
                            <li>
                                <div>
                                    @if ($eleve->is($eleveModifie))
                                        <form action="{{ route('eleves.update', $eleve->id) }}" method="post">
                                            @csrf
                                            @method('PUT')
                                            <label for="nouveauPrenom">Prénom de l'élève</label>
                                            <div class="ligne">
                                                <div>
                                                    <input type="text" id="nouveauPrenom" name="prenomEleve" value="{{ old('prenomEleve', $eleve->prenomEleve) }}" maxlength="255" required autofocus>
                                                </div>
                                                <button type="submit">Enregistrer</button>
                                                <a class="secondaire" href="{{ route('home', ['classe' => $classeOuverte->id]) }}">Annuler</a>
                                            </div>
                                            @foreach ($errors->eleve->all() as $erreur)
                                                <p class="erreur" role="alert">{{ $erreur }}</p>
                                            @endforeach
                                        </form>
                                    @else
                                        {{ $eleve->prenomEleve }}
                                        <a class="modifier" href="{{ route('home', ['classe' => $classeOuverte->id, 'eleve' => $eleve->id]) }}" aria-label="Modifier le prénom de {{ $eleve->prenomEleve }}">Modifier</a>
                                    @endif
                                    @if ($eleve->bulletins->isEmpty())
                                        <div class="archive vide">Archive : aucun bulletin</div>
                                    @else
                                        <details class="archive">
                                            <summary>Archive ({{ $eleve->bulletins->count() }})</summary>
                                            @foreach ($eleve->bulletins->sortBy('trimestre_id')->groupBy('trimestre_id') as $bulletins)
                                                <h3>{{ $bulletins->first()->trimestre->libTrimestre }}</h3>
                                                @foreach ($bulletins as $bulletin)
                                                    <a href="{{ route('bulletins.pdf', $bulletin->id) }}" target="_blank" aria-label="Bulletin PDF de {{ $eleve->prenomEleve }}, {{ $bulletin->trimestre->libTrimestre }}">Bulletin du {{ $bulletin->created_at->format('d/m/Y') }} (PDF)</a>
                                                    · <a href="{{ route('home', ['classe' => $classeOuverte->id, 'bulletin' => $eleve->id, 'modifier' => $bulletin->id]) }}" role="button" aria-label="Modifier le bulletin de {{ $eleve->prenomEleve }}, {{ $bulletin->trimestre->libTrimestre }}">Modifier</a><br>
                                                @endforeach
                                            @endforeach
                                        </details>
                                    @endif
                                </div>
                                @unless ($eleve->is($eleveModifie))
                                    <a class="secondaire" role="button" href="{{ route('home', ['classe' => $classeOuverte->id, 'bulletin' => $eleve->id]) }}" aria-label="Créer un bulletin pour {{ $eleve->prenomEleve }}">Créer un bulletin</a>
                                @endunless
                            </li>
                        @endforeach
                    </ul>
                @endif

                <form action="{{ route('eleves.store', $classeOuverte->id) }}" method="post">
                    @csrf
                    <div class="ligne">
                        <div>
                            <label for="prenomEleve">Prénom</label>
                            <input type="text" id="prenomEleve" name="prenomEleve" value="{{ $eleveModifie ? '' : old('prenomEleve') }}" maxlength="255" required>
                        </div>
                        <button type="submit">Ajouter l'élève</button>
                    </div>
                    @unless ($eleveModifie)
                        @foreach ($errors->eleve->all() as $erreur)
                            <p class="erreur" role="alert">{{ $erreur }}</p>
                        @endforeach
                    @endunless
                </form>
            </section>
        @endif

        @if ($eleveBulletin)
            @php
                $competences = \App\Models\Skill::all();
                $listeTrimestres = \App\Models\Trimestre::all();
                $statutsActuels = $bulletinModifie?->skills->pluck('pivot.status', 'id') ?? collect();
                // Une compétence ajoutée après la création du bulletin est « Not assessed » par défaut.
                $statutParDefaut = $bulletinModifie ? 'not_assessed' : null;
                $niveaux = \App\Models\Skill::NIVEAUX;
            @endphp
            <dialog class="popup" id="popupBulletin" aria-labelledby="titreBulletin">
                <h2 id="titreBulletin">{{ $bulletinModifie ? 'Modifier le bulletin' : 'Bulletin' }} de {{ $eleveBulletin->prenomEleve }}</h2>

                @if ($competences->isEmpty() || $listeTrimestres->isEmpty())
                    <p>Il manque les compétences ou les trimestres dans la base. Lancez ces deux commandes, puis rechargez la page :</p>
                    <pre>php artisan db:seed --class=SkillSeeder
php artisan db:seed --class=TrimestreSeeder</pre>
                    <div class="actions">
                        <button type="button" class="secondaire fermer">Fermer</button>
                    </div>
                @else
                    <form action="{{ $bulletinModifie ? route('bulletins.update', $bulletinModifie->id) : route('bulletins.store', $eleveBulletin->id) }}" method="post">
                        @csrf
                        @if ($bulletinModifie)
                            @method('PUT')
                        @endif
                        @foreach (array_unique($errors->bulletin->all()) as $erreur)
                            <p class="erreur" role="alert">{{ $erreur }}</p>
                        @endforeach

                        <label for="trimestre_id">Trimestre</label>
                        <select id="trimestre_id" name="trimestre_id" required>
                            <option value="">Choisir un trimestre</option>
                            @foreach ($listeTrimestres as $trimestre)
                                <option value="{{ $trimestre->id }}" @selected(old('trimestre_id', $bulletinModifie?->trimestre_id) == $trimestre->id)>{{ $trimestre->libTrimestre }}</option>
                            @endforeach
                        </select>

                        @foreach ($competences as $competence)
                            <fieldset>
                                <legend>{{ $competence->libSkill }}</legend>
                                <p class="critere">{{ $competence->criteria }}</p>
                                <div class="niveaux">
                                    @foreach ($niveaux as $valeur => $libelle)
                                        <label>
                                            <input type="radio" name="statuts[{{ $competence->id }}]" value="{{ $valeur }}" @checked(old("statuts.{$competence->id}", $statutsActuels->get($competence->id, $statutParDefaut)) === $valeur) required>
                                            {{ $libelle }}
                                        </label>
                                    @endforeach
                                </div>
                            </fieldset>
                        @endforeach

                        <div class="commentaire">
                            <label for="commentaire">Commentaire (2 000 caractères maximum)</label>
                            <textarea id="commentaire" name="commentaire" rows="6" maxlength="2000" required>{{ old('commentaire', $bulletinModifie?->commentaire) }}</textarea>
                        </div>

                        <div class="actions">
                            <button type="button" class="secondaire fermer">Annuler</button>
                            <button type="submit">{{ $bulletinModifie ? 'Enregistrer les modifications' : 'Créer le bulletin' }}</button>
                        </div>
                    </form>
                @endif
            </dialog>
            <script>
                const popup = document.getElementById('popupBulletin');
                popup.querySelector('.fermer').addEventListener('click', () => popup.close());
                // À la fermeture, l'adresse redevient celle de la classe : recharger ne rouvre pas la pop-up.
                popup.addEventListener('close', () => history.replaceState(null, '', @json(route('home', ['classe' => $classeOuverte->id]))));
                popup.showModal();
            </script>
        @endif
    @else
        <p>Connectez-vous pour voir et ajouter vos classes.</p>
        <a href="{{ route('login') }}">Se connecter</a>
    @endauth
</main>
</body>
</html>
