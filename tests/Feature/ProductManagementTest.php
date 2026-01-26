<?php

use App\Models\Product;
use App\Models\Shop;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->shop = Shop::factory()->create(['user_id' => $this->user->id]);

    actingAs($this->user);
});

it('can create a product', function () {
    $productData = [
        'name' => 'New Product',
        'description' => 'A great product',
        'price' => 29.99,
        'is_active' => true,
        'sort_order' => 0,
    ];

    $product = Product::create([
        'shop_id' => $this->shop->id,
        ...$productData,
    ]);

    assertDatabaseHas('products', [
        'shop_id' => $this->shop->id,
        'name' => 'New Product',
        'price' => 29.99,
    ]);

    expect($product->shop_id)->toBe($this->shop->id);
});

it('can update a product', function () {
    $product = Product::factory()->create([
        'shop_id' => $this->shop->id,
        'name' => 'Original Name',
        'price' => 10.00,
    ]);

    $product->update([
        'name' => 'Updated Name',
        'price' => 15.00,
    ]);

    assertDatabaseHas('products', [
        'id' => $product->id,
        'name' => 'Updated Name',
        'price' => 15.00,
    ]);
});

it('can delete a product', function () {
    $product = Product::factory()->create([
        'shop_id' => $this->shop->id,
    ]);

    $productId = $product->id;
    $product->delete();

    assertDatabaseMissing('products', [
        'id' => $productId,
    ]);
});

it('can toggle product active status', function () {
    $product = Product::factory()->create([
        'shop_id' => $this->shop->id,
        'is_active' => true,
    ]);

    $product->update(['is_active' => false]);

    assertDatabaseHas('products', [
        'id' => $product->id,
        'is_active' => false,
    ]);
});

it('only shows products for the authenticated users shop', function () {
    $otherShop = Shop::factory()->create();

    Product::factory()->create([
        'shop_id' => $this->shop->id,
        'name' => 'My Product',
    ]);

    Product::factory()->create([
        'shop_id' => $otherShop->id,
        'name' => 'Other Product',
    ]);

    $myProducts = Product::query()
        ->where('shop_id', $this->shop->id)
        ->get();

    expect($myProducts)->toHaveCount(1);
    expect($myProducts->first()->name)->toBe('My Product');
});
