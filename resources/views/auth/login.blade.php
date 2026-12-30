<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - La petite école de Leicester</title>
    <style>
        body { margin: 0; }
        .carte { box-sizing: border-box; width: min(420px, calc(100% - 32px)); margin: 64px auto; padding: 32px; border: 1px solid #d5dae1; border-radius: 8px; font-family: system-ui, sans-serif; color: #1f2933; }
        .carte .logo { display: block; width: 260px; max-width: 100%; height: auto; margin: 0 auto 28px; }
        .carte h1 { margin: 0 0 20px; font-size: 24px; }
        .carte label { display: block; margin-bottom: 4px; font-size: 14px; font-weight: 600; }
        .carte input { width: 100%; box-sizing: border-box; padding: 10px; border: 1px solid #7b8794; border-radius: 4px; font: inherit; }
        .carte input[aria-invalid="true"] { border-color: #a11c1c; }
        .carte button { padding: 10px 14px; border: 1px solid #1d5fa8; border-radius: 4px; background: #1d5fa8; color: #fff; font: inherit; cursor: pointer; }
        .carte button:hover { background: #174a83; }
        .carte :is(input, button):focus-visible { outline: 2px solid #1d5fa8; outline-offset: 2px; }
        .champ { margin-bottom: 18px; }
        .motdepasse { display: flex; gap: 8px; }
        .motdepasse input { flex: 1; min-width: 0; }
        .carte .secondaire { background: #fff; color: #1d5fa8; }
        .carte .secondaire:hover { background: #eef2f6; }
        .carte .envoyer { width: 100%; margin-top: 6px; font-weight: 600; }
        .erreur { margin: 6px 0 0; font-size: 14px; color: #a11c1c; }
        @media (max-width: 480px) {
            .carte { margin: 16px auto; padding: 24px 20px; }
        }
    </style>
</head>
<body>
<main class="carte">
    <img class="logo" src="{{ asset('images/logo-ecole.png') }}" alt="La petite école de Leicester" width="411" height="151">
    <h1>Connexion</h1>

    <form action="{{ route('login') }}" method="post">
        @csrf
        <div class="champ">
            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="username" required
                   @error('email') aria-invalid="true" aria-describedby="erreurEmail" @enderror
                   @if (! old('email')) autofocus @endif>
            @error('email')
                <p class="erreur" id="erreurEmail" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="champ">
            <label for="password">Mot de passe</label>
            <div class="motdepasse">
                <input type="password" id="password" name="password" autocomplete="current-password" required
                       @error('password') aria-invalid="true" aria-describedby="erreurPassword" @enderror
                       @if (old('email')) autofocus @endif>
                <button type="button" class="secondaire" id="voirMotDePasse" aria-controls="password" aria-label="Afficher le mot de passe">Afficher</button>
            </div>
            @error('password')
                <p class="erreur" id="erreurPassword" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="envoyer">Se connecter</button>
    </form>
</main>
<script>
    const motDePasse = document.getElementById('password');
    const bouton = document.getElementById('voirMotDePasse');
    bouton.addEventListener('click', () => {
        const visible = motDePasse.type === 'password';
        motDePasse.type = visible ? 'text' : 'password';
        bouton.textContent = visible ? 'Masquer' : 'Afficher';
        bouton.setAttribute('aria-label', visible ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
    });
</script>
</body>
</html>
