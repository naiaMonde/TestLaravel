<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Covoit Application')</title>
    </head>
<body>
    @include('partials.header')
    
    <nav>
        @yield('breadcrumb')
    </nav>

    <main>
        @yield('content')
    </main>

    @include('partials.footer')
</body>
</html>
