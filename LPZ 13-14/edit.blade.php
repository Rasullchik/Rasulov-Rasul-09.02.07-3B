<x-layout title="Редактировать предмет">
    <div class="form-card">
        <p class="eyebrow">ИЗМЕНЕНИЕ СНАРЯЖЕНИЯ</p><h1>✏️ {{ $item['name'] }}</h1>
        @if ($errors->any())<div class="alert-error"><strong>Исправьте ошибки:</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form action="{{ route('items.update', $item['id']) }}" method="POST">@csrf @method('PUT')
            <div class="form-group"><label for="name">Название *</label><input id="name" type="text" name="name" value="{{ old('name', $item['name']) }}" required minlength="3" maxlength="100"></div>
            <div class="form-group"><label for="type">Тип *</label><input id="type" type="text" name="type" value="{{ old('type', $item['type']) }}" required maxlength="50"></div>
            <div class="form-group"><label for="rarity">Редкость *</label><select id="rarity" name="rarity" required>@foreach(['common'=>'Обычный','rare'=>'Редкий','epic'=>'Эпический','legendary'=>'Легендарный'] as $value=>$label)<option value="{{ $value }}" @selected(old('rarity', $item['rarity'])===$value)>{{ $label }}</option>@endforeach</select></div>
            <div class="form-grid"><div class="form-group"><label for="price">Цена *</label><input id="price" type="number" name="price" value="{{ old('price', $item['price']) }}" required min="0"></div><div class="form-group"><label for="quantity">Количество *</label><input id="quantity" type="number" name="quantity" value="{{ old('quantity', $item['quantity']) }}" required min="1"></div></div>
            <div class="form-buttons"><button type="submit" class="btn btn-green">💾 Обновить</button><a href="{{ route('items.index') }}" class="btn btn-muted">Отмена</a></div>
        </form>
    </div>
</x-layout>
