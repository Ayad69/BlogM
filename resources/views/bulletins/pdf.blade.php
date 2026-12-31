@php
    // « Not assessed » n'apparaît pas dans le PDF : ni colonne, ni ligne pour la compétence concernée.
    $niveaux = \Illuminate\Support\Arr::except(\App\Models\Skill::NIVEAUX, 'not_assessed');
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Observations of the {{ $bulletin->trimestre->libTrimestre }}</title>
    <style>
        @page { margin: 12mm 10mm; }
        body { margin: 0; font-family: Helvetica, "DejaVu Sans", sans-serif; font-size: 10pt; color: #000; }
        table { width: 100%; border-collapse: collapse; }
        .entete { margin-bottom: 4mm; }
        .entete td { vertical-align: middle; }
        .logo { width: 55mm; }
        .titre { text-align: center; font-size: 17pt; font-weight: bold; color: #666; }
        .grille { border: 1.5px solid #000; }
        .grille th, .grille td { border: 1.5px solid #000; padding: 2mm; }
        .grille .infos { padding: 1.5mm 2mm; font-size: 13pt; line-height: 1.35; }
        .infos strong { color: #444; }
        .grille th { text-align: left; vertical-align: top; font-size: 13pt; }
        .grille th.niveau { width: 11%; padding: 2mm 0.5mm; text-align: center; font-size: 10.5pt; }
        .grille .competence { height: 14mm; padding: 2mm 1mm; text-align: center; vertical-align: middle; }
        /* Lignes moins hautes quand il y a plus de 6 compétences, pour tenir sur une page. */
        .grille.serree .competence { height: 9mm; }
        .grille .critere { vertical-align: middle; }
        .grille .coche { text-align: center; vertical-align: middle; font-family: "DejaVu Sans"; font-size: 14pt; }
        .commentaire { margin-top: 5mm; padding: 3mm; border: 1.5px solid #000; page-break-inside: avoid; }
        .commentaire strong { font-size: 13pt; }
        .commentaire p { margin: 2mm 0 0; font-size: 11pt; line-height: 1.4; word-wrap: break-word; }
        /* Un long commentaire est écrit plus petit pour tenir sur la même page. */
        .commentaire .long { font-size: 9pt; line-height: 1.3; }
    </style>
</head>
<body>
<table class="entete">
    <tr>
        <td style="width: 60mm"><img class="logo" src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('images/logo-ecole.png'))) }}" alt="La petite école de Leicester"></td>
        <td class="titre">Observations of the {{ $bulletin->trimestre->libTrimestre }}</td>
    </tr>
</table>

<table class="grille {{ $bulletin->skills->where('pivot.status', '!==', 'not_assessed')->count() > 6 ? 'serree' : '' }}">
    <tr>
        <td class="infos" colspan="{{ 2 + count($niveaux) }}">
            <strong>Student name :</strong> {{ $bulletin->eleve->prenomEleve }}<br>
            <strong>Teacher :</strong> {{ $enseignant->name }}<br>
            <strong>Class :</strong> {{ $bulletin->eleve->classe->nameClasse }}
        </td>
    </tr>
    <tr>
        <th style="width: 20%">Skills</th>
        <th style="width: 47%">Criteria</th>
        @foreach ($niveaux as $libelle)
            <th class="niveau">{{ $libelle }}</th>
        @endforeach
    </tr>
    @foreach ($bulletin->skills as $skill)
        @if ($skill->pivot->status !== 'not_assessed')
            <tr>
                <td class="competence">{{ $skill->libSkill }}</td>
                <td class="critere">{{ $skill->criteria }}</td>
                @foreach (array_keys($niveaux) as $niveau)
                    <td class="coche">{{ $skill->pivot->status === $niveau ? '✔' : '' }}</td>
                @endforeach
            </tr>
        @endif
    @endforeach
</table>

<div class="commentaire">
    <strong>Comments</strong>
    <p class="{{ mb_strlen($bulletin->commentaire) > 700 ? 'long' : '' }}">{!! nl2br(e($bulletin->commentaire)) !!}</p>
</div>
</body>
</html>
