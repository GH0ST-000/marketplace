<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Shop;
use App\Notifications\NewOrderNotification;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class PublicProductPage extends Component
{
    public Shop $shop;

    public Product $product;

    public int $quantity = 1;

    public int $selectedImageIndex = 0;

    public string $customerName = '';

    public string $customerPhone = '';

    public string $customerAddress = '';

    public string $notes = '';

    public bool $orderSubmitted = false;

    public ?string $orderNumber = null;

    protected function rules(): array
    {
        return [
            'quantity' => ['required', 'integer', 'min:1'],
            'customerName' => ['required', 'string', 'max:255'],
            'customerPhone' => ['required', 'string', 'max:255'],
            'customerAddress' => ['required', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function mount(Shop $shop, Product $product): void
    {
        $this->shop = $shop;
        $this->product = $product;

        if (! $shop->is_active || ! $product->is_active || $product->shop_id !== $shop->id) {
            abort(404);
        }
    }

    public function incrementQuantity(): void
    {
        $this->quantity++;
    }

    public function decrementQuantity(): void
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }

    public function selectImage(int $index): void
    {
        $this->selectedImageIndex = $index;
    }

    public function nextImage(): void
    {
        $totalImages = count($this->product->images ?? []);
        if ($totalImages > 0) {
            $this->selectedImageIndex = ($this->selectedImageIndex + 1) % $totalImages;
        }
    }

    public function previousImage(): void
    {
        $totalImages = count($this->product->images ?? []);
        if ($totalImages > 0) {
            $this->selectedImageIndex = ($this->selectedImageIndex - 1 + $totalImages) % $totalImages;
        }
    }

    public function submitOrder(): void
    {
        $this->validate();

        DB::transaction(function () {
            $subtotal = $this->product->price * $this->quantity;

            $order = Order::create([
                'shop_id' => $this->shop->id,
                'customer_name' => $this->customerName,
                'customer_phone' => $this->customerPhone,
                'customer_address' => $this->customerAddress,
                'notes' => $this->notes,
                'total_amount' => $subtotal,
                'status' => 'NEW',
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $this->product->id,
                'product_name' => $this->product->name,
                'product_price' => $this->product->price,
                'quantity' => $this->quantity,
                'subtotal' => $subtotal,
            ]);

            $this->orderNumber = $order->order_number;
            $this->orderSubmitted = true;

            // Send notification to shop owner
            $this->shop->user->notify(new NewOrderNotification($order));

            // Clear the form
            $this->quantity = 1;
            $this->customerName = '';
            $this->customerPhone = '';
            $this->customerAddress = '';
            $this->notes = '';
        });
    }

    public function render()
    {
        return view('livewire.public-product-page')->layout('components.layouts.public');
    }
}
