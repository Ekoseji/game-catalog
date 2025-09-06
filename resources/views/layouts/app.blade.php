<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Game Catalog</title>
    @vite('resources/css/app.css')
</head>
<body>
@include('layouts.navbar') <!-- Подключаем navbar -->

<div class="container" style="display: flex; flex-direction: column; align-items: center; gap: 1rem; padding: 1rem;">
    @yield('content')
</div>
</body>
</html>
