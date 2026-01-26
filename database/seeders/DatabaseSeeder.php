<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create a demo seller account
        $user = User::factory()->create([
            'name' => 'Demo Seller',
            'email' => 'seller@example.com',
        ]);

        // Create a shop for the seller
        $shop = Shop::factory()->create([
            'user_id' => $user->id,
            'name' => 'Sweet Delights Bakery',
            'slug' => 'sweet-delights',
            'description' => 'Homemade cakes, cookies, and pastries made with love!',
            'phone' => '+1234567890',
            'instagram_handle' => '@sweetdelights',
        ]);

        // Create products for the shop
        $products = [
            [
                'name' => 'Chocolate Chip Cookies',
                'description' => 'Fresh homemade chocolate chip cookies (12 pieces)',
                'price' => 15.00,
            ],
            [
                'name' => 'Vanilla Birthday Cake',
                'description' => 'Custom vanilla birthday cake with buttercream frosting',
                'price' => 45.00,
            ],
            [
                'name' => 'Brownies Box',
                'description' => 'Rich chocolate brownies (6 pieces)',
                'price' => 20.00,
            ],
            [
                'name' => 'Cupcakes Dozen',
                'description' => 'Assorted flavored cupcakes (12 pieces)',
                'price' => 30.00,
            ],
            [
                'name' => 'Strawberry Cheesecake',
                'description' => 'Creamy cheesecake with fresh strawberry topping',
                'price' => 35.00,
            ],
            [
                'name' => 'Macarons Box',
                'description' => 'French macarons in various flavors (12 pieces)',
                'price' => 25.00,
            ],
        ];

        foreach ($products as $index => $productData) {
            Product::factory()->create([
                'shop_id' => $shop->id,
                'name' => $productData['name'],
                'description' => $productData['description'],
                'price' => $productData['price'],
                'is_active' => true,
                'sort_order' => $index,
            ]);
        }

        // Create some demo orders
        $allProducts = $shop->products;

        // Order 1 - NEW
        $order1 = Order::factory()->create([
            'shop_id' => $shop->id,
            'customer_name' => 'John Doe',
            'customer_phone' => '+1234567891',
            'customer_address' => '123 Main St, Apt 4B, New York, NY 10001',
            'notes' => 'Please deliver after 5 PM',
            'status' => 'NEW',
            'total_amount' => 0,
        ]);

        $item1 = $allProducts->get(0);
        $item2 = $allProducts->get(2);

        OrderItem::factory()->create([
            'order_id' => $order1->id,
            'product_id' => $item1->id,
            'product_name' => $item1->name,
            'product_price' => $item1->price,
            'quantity' => 2,
            'subtotal' => $item1->price * 2,
        ]);

        OrderItem::factory()->create([
            'order_id' => $order1->id,
            'product_id' => $item2->id,
            'product_name' => $item2->name,
            'product_price' => $item2->price,
            'quantity' => 1,
            'subtotal' => $item2->price,
        ]);

        $order1->update(['total_amount' => ($item1->price * 2) + $item2->price]);

        // Order 2 - PROCESSING
        $order2 = Order::factory()->create([
            'shop_id' => $shop->id,
            'customer_name' => 'Jane Smith',
            'customer_phone' => '+1234567892',
            'customer_address' => '456 Oak Ave, Brooklyn, NY 11201',
            'status' => 'PROCESSING',
            'total_amount' => 0,
        ]);

        $item3 = $allProducts->get(1);

        OrderItem::factory()->create([
            'order_id' => $order2->id,
            'product_id' => $item3->id,
            'product_name' => $item3->name,
            'product_price' => $item3->price,
            'quantity' => 1,
            'subtotal' => $item3->price,
        ]);

        $order2->update(['total_amount' => $item3->price]);

        // Order 3 - SENT
        $order3 = Order::factory()->create([
            'shop_id' => $shop->id,
            'customer_name' => 'Bob Johnson',
            'customer_phone' => '+1234567893',
            'customer_address' => '789 Elm St, Queens, NY 11354',
            'notes' => 'Ring the doorbell twice',
            'status' => 'SENT',
            'total_amount' => 0,
        ]);

        $item4 = $allProducts->get(3);
        $item5 = $allProducts->get(5);

        OrderItem::factory()->create([
            'order_id' => $order3->id,
            'product_id' => $item4->id,
            'product_name' => $item4->name,
            'product_price' => $item4->price,
            'quantity' => 1,
            'subtotal' => $item4->price,
        ]);

        OrderItem::factory()->create([
            'order_id' => $order3->id,
            'product_id' => $item5->id,
            'product_name' => $item5->name,
            'product_price' => $item5->price,
            'quantity' => 2,
            'subtotal' => $item5->price * 2,
        ]);

        $order3->update(['total_amount' => $item4->price + ($item5->price * 2)]);
    }
}
