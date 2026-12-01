
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
</head>
<body>

    <h1>Se connecter</h1>

@if (session('erreur'))
    <p>{{ session('erreur') }}</p>
@endif

    <form method="POST" action="{{ route('connexion.store') }}">
        @csrf

        <!-- Adresse e-mail -->
        <div>
            <label for="email">Adresse e-mail :</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
            >

            @error('email')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <!-- Mot de passe -->
        <div>
            <label for="password">Mot de passe :</label>
            <input
                type="password"
                id="password"
                name="password"
                required
            >

            @error('password')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <!-- Se souvenir de moi -->
        <div>
            <label for="remember">
                <input
                    type="checkbox"
                    id="remember"
                    name="remember"
                    value="1"
                >
                Se souvenir de moi
            </label>
        </div>

        <!-- Bouton de connexion -->
        <div>
            <button type="submit">Se connecter</button>
        </div>

    </form>

    <p>
        Vous n'avez pas encore de compte ?
        <a href="{{ route('inscription') }}">Créer un compte</a>
    </p>

</body>
</html>
