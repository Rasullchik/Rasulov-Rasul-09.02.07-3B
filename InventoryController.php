<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(): View
    {
        $heroStatus = 'alive';

        $hero = [
            'name' => 'Артём, охотник на драконов',
            'level' => 25,
            'health' => 850,
            'maxHealth' => 1000,
            'gold' => 1250,
        ];

        $items = [
            ['id' => 1, 'name' => 'Меч Короля Лича', 'type' => 'Оружие', 'price' => 5000, 'rarity' => 'legendary', 'equipped' => true, 'image' => 'sword.png'],
            ['id' => 2, 'name' => 'Стальной шлем', 'type' => 'Броня', 'price' => 200, 'rarity' => 'common', 'equipped' => false, 'image' => 'helmet.png'],
            ['id' => 3, 'name' => 'Эликсир силы', 'type' => 'Зелье', 'price' => 50, 'rarity' => 'rare', 'equipped' => false, 'image' => 'potion.png'],
            ['id' => 4, 'name' => 'Плащ Тени', 'type' => 'Броня', 'price' => 1500, 'rarity' => 'epic', 'equipped' => true, 'image' => 'cloak.png'],
        ];

        $shopItems = [
            ['name' => 'Зелье лечения', 'description' => 'Восстанавливает здоровье', 'price' => 100],
            ['name' => 'Малое зелье маны', 'description' => 'Восстанавливает ману', 'price' => 75],
            ['name' => 'Камень усиления', 'description' => 'Усиливает оружие', 'price' => 350],
        ];

        return view('inventory', compact('hero', 'heroStatus', 'items', 'shopItems'));
    }
}
