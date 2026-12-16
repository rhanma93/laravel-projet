@props(['title' => 'GameZone'])

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <meta name="description" content="Les actualités du jeu vidéo.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<header>
    <div class="container">
        <a class="logo" href="{{ route('home') }}">GameZone</a>
        <nav>
            <x-nav-link :href="route('home')" :active="request()->routeIs('home')">
                Accueil
            </x-nav-link>
            <x-nav-link :href="route('articles.index')" :active="request()->routeIs('articles.index')">
                Actualités
            </x-nav-link>
            <x-nav-link :href="route('presentation')" :active="request()->routeIs('presentation')">
                Présentation
            </x-nav-link>
        </nav>
    </div>
</header>

<main class="container">
    {{ $slot }}
</main>

<footer>
    <div class="container">
        <p>© {{ date('Y') }} GameZone</p>
    </div>
</footer>

</body>
</html>