<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma Page</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header>
        <h1>Bienvenue sur ma page</h1>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>Site</p>
    </footer>
</body>
</html>