<!-- View stored in resources/views/greeting.blade.php -->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord</title>
</head>
<body>
    <h1>
        Bonjour {{ auth()->user()->name }}.
        Merci de vous être connecté !
    </h1>

    <p>Bienvenue sur votre tableau de bord.</p>

    <form method="POST" action="{{ route('deconnexion') }}">
        @csrf
        <button type="submit">Se déconnecter</button>
    </form>
</body>
</html>