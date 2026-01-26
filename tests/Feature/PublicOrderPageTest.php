<?php

use App\Models\Product;
use App\Models\Shop;
use App\Models\User;
use App\Notifications\NewOrderNotification;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\get;

it('displays shop information on public order page', function () {
    $shop = Shop::factory()->create([
        'name' => 'Test Shop',
        'slug' => 'test-shop',
        'description' => 'A test shop description',
    ]);

    get("/public/{$shop->slug}")
        ->assertSuccessful()
        ->assertSee('Test Shop')
        ->assertSee('A test shop description');
});

it('returns 404 for inactive shop', function () {
    $shop = Shop::factory()->inactive()->create([
        'slug' => 'inactive-shop',
    ]);

    get("/public/{$shop->slug}")
        ->assertNotFound();
});

it('displays active products', function () {
    $shop = Shop::factory()->create(['slug' => 'test-shop']);

    Product::factory()->create([
        'shop_id' => $shop->id,
        'name' => 'Active Product',
        'is_active' => true,
    ]);

    Product::factory()->inactive()->create([
        'shop_id' => $shop->id,
        'name' => 'Inactive Product',
    ]);

    get("/public/{$shop->slug}")
        ->assertSee('Active Product')
        ->assertDontSee('Inactive Product');
});

it('can add products to cart', function () {
    $shop = Shop::factory()->create(['slug' => 'test-shop']);
    $product = Product::factory()->create([
        'shop_id' => $shop->id,
        'price' => 10.00,
    ]);

    Livewire::test('public-order-page', ['shop' => $shop])
        ->call('addToCart', $product->id)
        ->assertSet('cart', [$product->id => ['quantity' => 1]]);
});

it('can remove products from cart', function () {
    $shop = Shop::factory()->create(['slug' => 'test-shop']);
    $product = Product::factory()->create([
        'shop_id' => $shop->id,
    ]);

    Livewire::test('public-order-page', ['shop' => $shop])
        ->set('cart', [$product->id => ['quantity' => 2]])
        ->call('removeFromCart', $product->id)
        ->assertSet('cart', [$product->id => ['quantity' => 1]]);
});

it('removes product from cart when quantity reaches zero', function () {
    $shop = Shop::factory()->create(['slug' => 'test-shop']);
    $product = Product::factory()->create([
        'shop_id' => $shop->id,
    ]);

    Livewire::test('public-order-page', ['shop' => $shop])
        ->set('cart', [$product->id => ['quantity' => 1]])
        ->call('removeFromCart', $product->id)
        ->assertSet('cart', []);
});

it('can submit an order', function () {
    Notification::fake();

    $user = User::factory()->create();
    $shop = Shop::factory()->create(['user_id' => $user->id, 'slug' => 'test-shop']);
    $product = Product::factory()->create([
        'shop_id' => $shop->id,
        'price' => 25.00,
    ]);

    Livewire::test('public-order-page', ['shop' => $shop])
        ->set('cart', [$product->id => ['quantity' => 2]])
        ->set('customerName', 'John Doe')
        ->set('customerPhone', '+1234567890')
        ->set('customerAddress', '123 Main St')
        ->set('notes', 'Please ring doorbell')
        ->call('submitOrder')
        ->assertSet('orderSubmitted', true);

    assertDatabaseHas('orders', [
        'shop_id' => $shop->id,
        'customer_name' => 'John Doe',
        'customer_phone' => '+1234567890',
        'customer_address' => '123 Main St',
        'notes' => 'Please ring doorbell',
        'total_amount' => 50.00,
        'status' => 'NEW',
    ]);

    assertDatabaseHas('order_items', [
        'product_id' => $product->id,
        'quantity' => 2,
        'product_price' => 25.00,
        'subtotal' => 50.00,
    ]);

    Notification::assertSentTo($user, NewOrderNotification::class);
});

it('validates customer information is required', function () {
    $shop = Shop::factory()->create(['slug' => 'test-shop']);
    $product = Product::factory()->create(['shop_id' => $shop->id]);

    Livewire::test('public-order-page', ['shop' => $shop])
        ->set('cart', [$product->id => ['quantity' => 1]])
        ->set('customerName', '')
        ->set('customerPhone', '')
        ->set('customerAddress', '')
        ->call('submitOrder')
        ->assertHasErrors(['customerName', 'customerPhone', 'customerAddress']);
});

it('validates cart is not empty when submitting order', function () {
    $shop = Shop::factory()->create(['slug' => 'test-shop']);

    Livewire::test('public-order-page', ['shop' => $shop])
        ->set('customerName', 'John Doe')
        ->set('customerPhone', '+1234567890')
        ->set('customerAddress', '123 Main St')
        ->call('submitOrder')
        ->assertHasErrors(['cart']);
});

it('calculates cart total correctly', function () {
    $shop = Shop::factory()->create(['slug' => 'test-shop']);
    $product1 = Product::factory()->create([
        'shop_id' => $shop->id,
        'price' => 10.00,
    ]);
    $product2 = Product::factory()->create([
        'shop_id' => $shop->id,
        'price' => 15.00,
    ]);

    $component = Livewire::test('public-order-page', ['shop' => $shop])
        ->set('cart', [
            $product1->id => ['quantity' => 2],
            $product2->id => ['quantity' => 3],
        ]);

    expect($component->get('cartTotal'))->toBe(65.0);
});
