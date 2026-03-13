<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Mon Application Laravel')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>
    @include('partials.header')
    @yield('header-section')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')
</body>

</html>