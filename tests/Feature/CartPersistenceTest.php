<?php

use App\Livewire\PublicOrderPage;
use App\Models\Product;
use App\Models\Shop;
use Livewire\Livewire;

it('persists cart items in session when adding products', function () {
    $shop = Shop::factory()->create(['is_active' => true]);
    $product = Product::factory()->create(['shop_id' => $shop->id, 'is_active' => true]);

    Livewire::test(PublicOrderPage::class, ['shop' => $shop])
        ->call('addToCart', $product->id)
        ->assertSet('cart', [$product->id => ['quantity' => 1]]);

    // Verify session has the cart
    expect(session()->get('cart_'.$shop->id))->toBe([$product->id => ['quantity' => 1]]);
});

it('loads cart from session when component mounts', function () {
    $shop = Shop::factory()->create(['is_active' => true]);
    $product = Product::factory()->create(['shop_id' => $shop->id, 'is_active' => true]);

    // Pre-populate session
    session()->put('cart_'.$shop->id, [$product->id => ['quantity' => 3]]);

    Livewire::test(PublicOrderPage::class, ['shop' => $shop])
        ->assertSet('cart', [$product->id => ['quantity' => 3]])
        ->assertSee('3'); // Should see quantity in cart
});

it('calculates cart count correctly', function () {
    $shop = Shop::factory()->create(['is_active' => true]);
    $product1 = Product::factory()->create(['shop_id' => $shop->id, 'is_active' => true]);
    $product2 = Product::factory()->create(['shop_id' => $shop->id, 'is_active' => true]);

    $component = Livewire::test(PublicOrderPage::class, ['shop' => $shop])
        ->call('addToCart', $product1->id)
        ->call('addToCart', $product1->id)
        ->call('addToCart', $product2->id);

    expect($component->get('cartCount'))->toBe(3);
});

it('updates session when removing items from cart', function () {
    $shop = Shop::factory()->create(['is_active' => true]);
    $product = Product::factory()->create(['shop_id' => $shop->id, 'is_active' => true]);

    Livewire::test(PublicOrderPage::class, ['shop' => $shop])
        ->call('addToCart', $product->id)
        ->call('addToCart', $product->id)
        ->call('removeFromCart', $product->id)
        ->assertSet('cart', [$product->id => ['quantity' => 1]]);

    expect(session()->get('cart_'.$shop->id))->toBe([$product->id => ['quantity' => 1]]);
});

it('updates session when updating quantity', function () {
    $shop = Shop::factory()->create(['is_active' => true]);
    $product = Product::factory()->create(['shop_id' => $shop->id, 'is_active' => true]);

    Livewire::test(PublicOrderPage::class, ['shop' => $shop])
        ->call('addToCart', $product->id)
        ->call('updateQuantity', $product->id, 5)
        ->assertSet('cart', [$product->id => ['quantity' => 5]]);

    expect(session()->get('cart_'.$shop->id))->toBe([$product->id => ['quantity' => 5]]);
});

it('clears session when clearing cart', function () {
    $shop = Shop::factory()->create(['is_active' => true]);
    $product = Product::factory()->create(['shop_id' => $shop->id, 'is_active' => true]);

    Livewire::test(PublicOrderPage::class, ['shop' => $shop])
        ->call('addToCart', $product->id)
        ->call('clearCart')
        ->assertSet('cart', []);

    expect(session()->get('cart_'.$shop->id))->toBe([]);
});

it('maintains separate carts for different shops', function () {
    $shop1 = Shop::factory()->create(['is_active' => true]);
    $shop2 = Shop::factory()->create(['is_active' => true]);
    $product1 = Product::factory()->create(['shop_id' => $shop1->id, 'is_active' => true]);
    $product2 = Product::factory()->create(['shop_id' => $shop2->id, 'is_active' => true]);

    // Add to shop1 cart
    Livewire::test(PublicOrderPage::class, ['shop' => $shop1])
        ->call('addToCart', $product1->id);

    // Add to shop2 cart
    Livewire::test(PublicOrderPage::class, ['shop' => $shop2])
        ->call('addToCart', $product2->id);

    // Verify both carts are separate
    expect(session()->get('cart_'.$shop1->id))->toBe([$product1->id => ['quantity' => 1]])
        ->and(session()->get('cart_'.$shop2->id))->toBe([$product2->id => ['quantity' => 1]]);
});
