@props(['title' => 'Склад RPG-героя'])
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="container">
    <nav class="nav">
        <a class="brand" href="{{ route('items.index') }}">⚔️ Склад RPG-героя</a>
        <div class="nav-links">
            <a href="{{ route('items.index') }}">Инвентарь</a>
            <a href="{{ route('items.create') }}">➕ Добавить предмет</a>
        </div>
    </nav>

    @if (session('success'))
        <div class="alert-success">✅ {{ session('success') }}</div>
    @endif

    {{ $slot }}
    <footer>RPG Inventory · Данные хранятся в сессии браузера · Без базы данных</footer>
</div>
</body>
</html>
