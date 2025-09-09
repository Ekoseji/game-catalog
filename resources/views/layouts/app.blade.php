<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Game Catalog</title>

    <!-- Fonts (Breeze) -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- CSS / JS через Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
@include('layouts.navbar') <!-- твой navbar -->

<div class="container" style="display: flex; flex-direction: column; align-items: center; gap: 1rem; padding: 1rem;">
    @yield('content') <!-- тут будут страницы -->
</div>
</body>
</html>
