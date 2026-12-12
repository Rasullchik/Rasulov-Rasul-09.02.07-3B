<x-layout title="Добавить предмет">
    <div class="form-card">
        <p class="eyebrow">НОВОЕ ПРИОБРЕТЕНИЕ</p><h1>➕ Добавить предмет</h1>
        @if ($errors->any())<div class="alert-error"><strong>Исправьте ошибки:</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form action="{{ route('items.store') }}" method="POST">@csrf
            <div class="form-group"><label for="name">Название *</label><input id="name" type="text" name="name" value="{{ old('name') }}" required minlength="3" maxlength="100" placeholder="Например, Меч дракона"></div>
            <div class="form-group"><label for="type">Тип *</label><input id="type" type="text" name="type" value="{{ old('type') }}" required maxlength="50" placeholder="Оружие, броня, зелье..."></div>
            <div class="form-group"><label for="rarity">Редкость *</label><select id="rarity" name="rarity" required><option value="">Выберите редкость</option>@foreach(['common'=>'Обычный','rare'=>'Редкий','epic'=>'Эпический','legendary'=>'Легендарный'] as $value=>$label)<option value="{{ $value }}" @selected(old('rarity')===$value)>{{ $label }}</option>@endforeach</select></div>
            <div class="form-grid"><div class="form-group"><label for="price">Цена *</label><input id="price" type="number" name="price" value="{{ old('price', 0) }}" required min="0"></div><div class="form-group"><label for="quantity">Количество *</label><input id="quantity" type="number" name="quantity" value="{{ old('quantity', 1) }}" required min="1"></div></div>
            <div class="form-buttons"><button type="submit" class="btn btn-green">💾 Сохранить</button><a href="{{ route('items.index') }}" class="btn btn-muted">Отмена</a></div>
        </form>
    </div>
</x-layout>
