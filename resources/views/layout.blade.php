<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Imaginární divadlo</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <header>
        <a href="/" class="logo">Imaginární divadlo</a>
        <nav>
            <a href="/">Domů</a>
            <a href="/program">Program</a>
            <a href="/predstaveni">Představení</a>
            <a href="/o-divadle">O divadle</a>
            <a href="/herci">Herci</a>
            <a href="/kontakt">Kontakt</a>
        </nav>
    </header>

    <main>
        @if (session('message'))
            <p class="message">{{ session('message') }}</p>
        @endif
        @yield('content')
    </main>

    <footer>
        <p>Imaginární divadlo, školní projekt 2026.</p>
        <a href="/objednavky">Přijaté objednávky</a>
    </footer>
</body>
</html>
