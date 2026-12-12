<x-layout title="Инвентарь героя">
    <div class="page-heading">
        <div><p class="eyebrow">ВАШИ ПРИПАСЫ И СОКРОВИЩА</p><h1>⚔️ Инвентарь</h1></div>
        <a href="{{ route('items.create') }}" class="btn btn-green">＋ Новый предмет</a>
    </div>

    {{-- Задание 1: суммарная статистика --}}
    <section class="stats-grid">
        <div class="stat-card"><span>Предметов в хранилище</span><strong>{{ count(session('items', [])) }}</strong></div>
        <div class="stat-card"><span>Общее количество единиц</span><strong>{{ $totalQuantity }}</strong></div>
        <div class="stat-card"><span>Общая стоимость</span><strong>{{ number_format($totalValue, 0, ',', ' ') }} 💰</strong></div>
    </section>

    {{-- Задание 7: статистика по редкости --}}
    <section class="rarity-stats">
        <span class="rarity rarity-legendary">Легендарных: {{ $rarityCounts['legendary'] }}</span>
        <span class="rarity rarity-epic">Эпических: {{ $rarityCounts['epic'] }}</span>
        <span class="rarity rarity-rare">Редких: {{ $rarityCounts['rare'] }}</span>
        <span class="rarity rarity-common">Обычных: {{ $rarityCounts['common'] }}</span>
    </section>

    <section class="toolbar">
        {{-- Задание 6: поиск --}}
        <form action="{{ route('items.index') }}" method="GET" class="search-form">
            <input type="text" name="search" value="{{ $search }}" placeholder="Поиск по названию...">
            @if($expensiveOnly)<input type="hidden" name="expensive" value="1">@endif
            @if($sort)<input type="hidden" name="sort" value="{{ $sort }}">@endif
            <button class="btn" type="submit">Найти</button>
            @if($search)<a class="btn btn-muted" href="{{ route('items.index', array_filter(['expensive' => $expensiveOnly ? 1 : null, 'sort' => $sort])) }}">Сбросить</a>@endif
        </form>
        <div class="toolbar-actions">
            {{-- Задания 2 и 4: сортировка и фильтр --}}
            <a class="btn btn-muted" href="{{ route('items.index', array_filter(['sort' => 'asc', 'search' => $search, 'expensive' => $expensiveOnly ? 1 : null])) }}">Цена ↑</a>
            <a class="btn btn-muted" href="{{ route('items.index', array_filter(['sort' => 'desc', 'search' => $search, 'expensive' => $expensiveOnly ? 1 : null])) }}">Цена ↓</a>
            <a class="btn {{ $expensiveOnly ? 'btn-active' : 'btn-muted' }}" href="{{ route('items.index', array_filter(['expensive' => $expensiveOnly ? null : 1, 'search' => $search, 'sort' => $sort])) }}">💎 Дороже 1000</a>
        </div>
    </section>

    @if (empty($items))
        <div class="empty-state"><div class="empty-icon">🎒</div><h2>{{ empty(session('items', [])) ? 'Склад пока пуст' : 'Ничего не найдено' }}</h2><p>{{ empty(session('items', [])) ? 'Добавьте первый предмет в инвентарь героя.' : 'Измените запрос или сбросьте фильтры.' }}</p>
            @if(empty(session('items', [])))<a href="{{ route('items.create') }}" class="btn btn-green">Добавить первый предмет</a>@else<a href="{{ route('items.index') }}" class="btn">Сбросить фильтры</a>@endif
        </div>
    @else
        <div class="table-wrap"><table>
            <thead><tr><th>#</th><th>Название</th><th>Тип</th><th>Редкость</th><th>Цена</th><th>Кол-во</th><th>Действия</th></tr></thead>
            <tbody>
            @foreach ($items as $item)
                {{-- Задание 3: фон строки по редкости --}}
                <tr class="row-{{ $item['rarity'] }}">
                    <td>{{ $loop->iteration }}</td><td class="item-name">{{ $item['name'] }}</td><td>{{ $item['type'] }}</td>
                    <td><span class="rarity rarity-{{ $item['rarity'] }}">{{ ['common'=>'Обычный','rare'=>'Редкий','epic'=>'Эпический','legendary'=>'Легендарный'][$item['rarity']] }}</span></td>
                    <td>{{ number_format($item['price'], 0, ',', ' ') }} 💰</td>
                    {{-- Задание 5: кнопки + и - --}}
                    <td><div class="quantity-control">
                        <form action="{{ route('items.quantity', [$item['id'], 'decrease']) }}" method="POST">@csrf<button class="quantity-btn" type="submit" title="Уменьшить">−</button></form>
                        <strong>{{ $item['quantity'] }}</strong>
                        <form action="{{ route('items.quantity', [$item['id'], 'increase']) }}" method="POST">@csrf<button class="quantity-btn" type="submit" title="Увеличить">＋</button></form>
                    </div></td>
                    <td><div class="actions">
                        <a class="icon-btn" href="{{ route('items.show', $item['id']) }}" title="Просмотр">👁</a>
                        <a class="icon-btn" href="{{ route('items.edit', $item['id']) }}" title="Редактировать">✏️</a>
                        {{-- Задание 10: копирование --}}
                        <form action="{{ route('items.duplicate', $item['id']) }}" method="POST">@csrf<button class="icon-btn" title="Копировать">📋</button></form>
                        {{-- Задание 9: продажа --}}
                        <form action="{{ route('items.sell', $item['id']) }}" method="POST" onsubmit="return confirm('Продать предмет за 50% стоимости?')">@csrf<button class="icon-btn" title="Продать">💰</button></form>
                        <form action="{{ route('items.destroy', $item['id']) }}" method="POST" onsubmit="return confirm('Удалить этот предмет?')">@csrf @method('DELETE')<button class="icon-btn danger" title="Удалить">🗑</button></form>
                    </div></td>
                </tr>
            @endforeach
            </tbody>
        </table></div>
        <p class="result-note">Показано предметов: {{ count($items) }}</p>
    @endif

    {{-- Задание 8: очистить склад --}}
    @if(!empty(session('items', [])))
        <form class="clear-form" action="{{ route('items.clear') }}" method="POST" onsubmit="return confirm('Вы уверены, что хотите удалить ВСЕ предметы со склада?')">
            @csrf<button type="submit" class="btn btn-red">Очистить склад</button>
        </form>
    @endif
</x-layout>
