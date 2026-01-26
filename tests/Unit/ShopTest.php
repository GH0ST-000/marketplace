<?php

use App\Models\Order;
use App\Models\Product;
use App\Models\Shop;
use App\Models\User;

it('belongs to a user', function () {
    $user = User::factory()->create();
    $shop = Shop::factory()->create(['user_id' => $user->id]);

    expect($shop->user)->toBeInstanceOf(User::class);
    expect($shop->user->id)->toBe($user->id);
});

it('has many products', function () {
    $shop = Shop::factory()->create();
    Product::factory()->count(3)->create(['shop_id' => $shop->id]);

    expect($shop->products)->toHaveCount(3);
    expect($shop->products->first())->toBeInstanceOf(Product::class);
});

it('has many orders', function () {
    $shop = Shop::factory()->create();
    Order::factory()->count(5)->create(['shop_id' => $shop->id]);

    expect($shop->orders)->toHaveCount(5);
    expect($shop->orders->first())->toBeInstanceOf(Order::class);
});

it('only returns active products', function () {
    $shop = Shop::factory()->create();

    Product::factory()->count(2)->create([
        'shop_id' => $shop->id,
        'is_active' => true,
    ]);

    Product::factory()->create([
        'shop_id' => $shop->id,
        'is_active' => false,
    ]);

    expect($shop->activeProducts)->toHaveCount(2);
});

it('casts is_active to boolean', function () {
    $shop = Shop::factory()->create(['is_active' => true]);

    expect($shop->is_active)->toBeTrue();
    expect($shop->is_active)->toBeBool();
});
