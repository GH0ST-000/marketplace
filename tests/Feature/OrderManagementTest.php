<?php

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Shop;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->shop = Shop::factory()->create(['user_id' => $this->user->id]);

    actingAs($this->user);
});

it('automatically generates order number when creating order', function () {
    $order = Order::factory()->create([
        'shop_id' => $this->shop->id,
        'order_number' => null,
    ]);

    expect($order->order_number)->not->toBeNull();
    expect($order->order_number)->toStartWith('ORD-');
});

it('can update order status', function () {
    $order = Order::factory()->statusNew()->create([
        'shop_id' => $this->shop->id,
    ]);

    expect($order->status)->toBe('NEW');

    $order->update(['status' => 'PROCESSING']);

    assertDatabaseHas('orders', [
        'id' => $order->id,
        'status' => 'PROCESSING',
    ]);

    $order->update(['status' => 'SENT']);

    assertDatabaseHas('orders', [
        'id' => $order->id,
        'status' => 'SENT',
    ]);
});

it('calculates order total from order items', function () {
    $product1 = Product::factory()->create([
        'shop_id' => $this->shop->id,
        'price' => 20.00,
    ]);

    $product2 = Product::factory()->create([
        'shop_id' => $this->shop->id,
        'price' => 15.00,
    ]);

    $order = Order::factory()->create([
        'shop_id' => $this->shop->id,
        'total_amount' => 0,
    ]);

    OrderItem::create([
        'order_id' => $order->id,
        'product_id' => $product1->id,
        'product_name' => $product1->name,
        'product_price' => $product1->price,
        'quantity' => 2,
        'subtotal' => $product1->price * 2,
    ]);

    OrderItem::create([
        'order_id' => $order->id,
        'product_id' => $product2->id,
        'product_name' => $product2->name,
        'product_price' => $product2->price,
        'quantity' => 1,
        'subtotal' => $product2->price,
    ]);

    $totalAmount = $order->items->sum('subtotal');

    $order->update(['total_amount' => $totalAmount]);

    expect($order->fresh()->total_amount)->toBe('55.00');
});

it('only shows orders for the authenticated users shop', function () {
    $otherShop = Shop::factory()->create();

    Order::factory()->create([
        'shop_id' => $this->shop->id,
        'customer_name' => 'My Customer',
    ]);

    Order::factory()->create([
        'shop_id' => $otherShop->id,
        'customer_name' => 'Other Customer',
    ]);

    $myOrders = Order::query()
        ->where('shop_id', $this->shop->id)
        ->get();

    expect($myOrders)->toHaveCount(1);
    expect($myOrders->first()->customer_name)->toBe('My Customer');
});

it('cascades delete order items when order is deleted', function () {
    $order = Order::factory()->create([
        'shop_id' => $this->shop->id,
    ]);

    $product = Product::factory()->create([
        'shop_id' => $this->shop->id,
    ]);

    $orderItem = OrderItem::create([
        'order_id' => $order->id,
        'product_id' => $product->id,
        'product_name' => $product->name,
        'product_price' => $product->price,
        'quantity' => 1,
        'subtotal' => $product->price,
    ]);

    $orderItemId = $orderItem->id;
    $order->delete();

    expect(OrderItem::find($orderItemId))->toBeNull();
});

it('stores snapshot of product name and price in order item', function () {
    $product = Product::factory()->create([
        'shop_id' => $this->shop->id,
        'name' => 'Original Product',
        'price' => 25.00,
    ]);

    $order = Order::factory()->create([
        'shop_id' => $this->shop->id,
    ]);

    $orderItem = OrderItem::create([
        'order_id' => $order->id,
        'product_id' => $product->id,
        'product_name' => $product->name,
        'product_price' => $product->price,
        'quantity' => 1,
        'subtotal' => $product->price,
    ]);

    // Change the product
    $product->update([
        'name' => 'Updated Product',
        'price' => 30.00,
    ]);

    // Order item should still have original values
    $orderItem->refresh();

    expect($orderItem->product_name)->toBe('Original Product');
    expect($orderItem->product_price)->toBe('25.00');
});
