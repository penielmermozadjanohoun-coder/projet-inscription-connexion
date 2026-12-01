
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
</head>
<body>

    <h1>Créer un compte</h1>

    <form method="POST" action="{{ route('inscription.store') }}">
        @csrf

        <!-- Nom -->
        <div>
            <label for="name">Nom :</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                required
                autofocus
            >

            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <!-- Adresse e-mail -->
        <div>
            <label for="email">Adresse e-mail :</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                required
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

        <!-- Confirmation du mot de passe -->
        <div>
            <label for="password_confirmation">Confirmer le mot de passe :</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                required
            >
        </div>

        <!-- Bouton d'inscription -->
        <div>
            <button type="submit">S'inscrire</button>
        </div>

    </form>

    <p>
        Déjà inscrit ?
        <a href="{{ route('connexion') }}">Se connecter</a>
    </p>

</body>
</html>
