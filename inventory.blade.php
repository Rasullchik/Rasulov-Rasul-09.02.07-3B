<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RPG — Инвентарь героя</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <main class="container">
        <header class="page-header">
            <p class="eyebrow">МИР ПРИКЛЮЧЕНИЙ</p>
            <h1>Инвентарь героя</h1>
            <p class="subtitle">Снаряжение, сокровища и товары для путешествия</p>
        </header>

        <section class="hero-card">
            <div>
                <p class="eyebrow">ПЕРСОНАЖ</p>
                <h2>{{ $hero['name'] }}</h2>
                <p>Уровень: <strong>{{ $hero['level'] }}</strong></p>
                <p>Здоровье: <strong>{{ $hero['health'] }} / {{ $hero['maxHealth'] }}</strong></p>
                <div class="health-track">
                    <div class="health-fill" style="width: {{ ($hero['health'] / $hero['maxHealth']) * 100 }}%"></div>
                </div>
                <p>Золото: <strong class="price">{{ $hero['gold'] }} 🪙</strong></p>
            </div>
            <span class="status {{ $heroStatus === 'alive' ? 'status-alive' : 'status-dead' }}">
                {{ $heroStatus === 'alive' ? 'Герой жив' : 'Герой повержен' }}
            </span>
        </section>

        <section>
            <div class="section-heading">
                <div>
                    <p class="eyebrow">СНАРЯЖЕНИЕ</p>
                    <h2>Мой инвентарь</h2>
                </div>
                <span class="counter">{{ count($items) }} предмета</span>
            </div>

            <div class="inventory">
                @foreach ($items as $item)
                    <article class="item {{ $item['rarity'] }}">
                        <div class="item-info">
                            <img
                                src="{{ asset('images/' . $item['image']) }}"
                                alt="{{ $item['name'] }}"
                                class="item-icon"
                            >
                            <div>
                                <strong>{{ $loop->iteration }}. {{ $item['name'] }}</strong>
                                @if ($item['equipped'])
                                    <span class="badge">Надето</span>
                                @endif
                                <p class="muted">Тип: {{ $item['type'] }}</p>
                            </div>
                        </div>
                        <span class="price">{{ $item['price'] }} 🪙</span>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="shop">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">ТОРГОВЕЦ</p>
                    <h2>Магазин</h2>
                </div>
                <span class="counter">Куплено: <strong id="purchase-count">0</strong></span>
            </div>

            @foreach ($shopItems as $shopItem)
                <article class="shop-item">
                    <div>
                        <strong>{{ $shopItem['name'] }}</strong>
                        <p class="muted">{{ $shopItem['description'] }}</p>
                    </div>
                    <div class="shop-actions">
                        <span class="price">{{ $shopItem['price'] }} 🪙</span>
                        <button type="button" class="btn-buy">Купить</button>
                    </div>
                </article>
            @endforeach
        </section>

        <footer>RPG Inventory · Лабораторная работа №12</footer>
    </main>

    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
