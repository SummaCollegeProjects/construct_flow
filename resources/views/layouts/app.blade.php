<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Construct Flow</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav>
        <a href="{{ url('/') }}">Home</a>
        <a href="{{ route('projects.index') }}">Projecten</a>
        <a href="{{ route('cities.index') }}">Steden</a>
    </nav>
    <main>
        @yield('content')
    </main>
</body>
</html>