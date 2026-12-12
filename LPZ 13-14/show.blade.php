<x-layout :title="$item['name']">
    <div class="detail-card">
        <p class="eyebrow">КАРТОЧКА ПРЕДМЕТА #{{ $item['id'] }}</p><h1>👁️ {{ $item['name'] }}</h1>
        <div class="detail-row"><span>Тип</span><strong>{{ $item['type'] }}</strong></div>
        <div class="detail-row"><span>Редкость</span><strong><span class="rarity rarity-{{ $item['rarity'] }}">{{ ['common'=>'Обычный','rare'=>'Редкий','epic'=>'Эпический','legendary'=>'Легендарный'][$item['rarity']] }}</span></strong></div>
        <div class="detail-row"><span>Цена за единицу</span><strong>{{ number_format($item['price'], 0, ',', ' ') }} 💰</strong></div>
        <div class="detail-row"><span>Количество</span><strong>{{ $item['quantity'] }} шт.</strong></div>
        <div class="detail-row total-row"><span>Общая стоимость</span><strong>{{ number_format($item['price'] * $item['quantity'], 0, ',', ' ') }} 💰</strong></div>
        <div class="form-buttons"><a href="{{ route('items.edit', $item['id']) }}" class="btn btn-green">✏️ Редактировать</a><a href="{{ route('items.index') }}" class="btn btn-muted">← Назад к списку</a></div>
    </div>
</x-layout>
