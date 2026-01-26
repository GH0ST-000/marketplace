<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Shop;
use App\Notifications\NewOrderNotification;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class PublicOrderPage extends Component
{
    use WithPagination;

    public Shop $shop;

    public array $cart = [];

    public string $search = '';

    public string $categoryFilter = '';

    public string $customerName = '';

    public string $customerPhone = '';

    public string $customerAddress = '';

    public string $notes = '';

    public bool $orderSubmitted = false;

    public ?string $orderNumber = null;

    protected function rules(): array
    {
        return [
            'customerName' => ['required', 'string', 'max:255'],
            'customerPhone' => ['required', 'string', 'max:255'],
            'customerAddress' => ['required', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'cart' => ['required', 'array', 'min:1'],
            'cart.*.quantity' => ['required', 'integer', 'min:1'],
        ];
    }

    public function mount(Shop $shop): void
    {
        $this->shop = $shop;

        if (! $shop->is_active) {
            abort(404);
        }
    }

    public function addToCart(int $productId): void
    {
        if (! isset($this->cart[$productId])) {
            $this->cart[$productId] = ['quantity' => 0];
        }

        $this->cart[$productId]['quantity']++;
    }

    public function removeFromCart(int $productId): void
    {
        if (isset($this->cart[$productId])) {
            $this->cart[$productId]['quantity']--;

            if ($this->cart[$productId]['quantity'] <= 0) {
                unset($this->cart[$productId]);
            }
        }
    }

    public function updateQuantity(int $productId, int $quantity): void
    {
        if ($quantity <= 0) {
            unset($this->cart[$productId]);
        } else {
            $this->cart[$productId]['quantity'] = $quantity;
        }
    }

    public function clearCart(): void
    {
        $this->cart = [];
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedCategoryFilter(): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->search = '';
        $this->categoryFilter = '';
        $this->resetPage();
    }

    public function submitOrder(): void
    {
        $this->validate();

        DB::transaction(function () {
            $products = $this->shop->products()
                ->whereIn('id', array_keys($this->cart))
                ->where('is_active', true)
                ->get();

            $totalAmount = 0;

            $order = Order::create([
                'shop_id' => $this->shop->id,
                'customer_name' => $this->customerName,
                'customer_phone' => $this->customerPhone,
                'customer_address' => $this->customerAddress,
                'notes' => $this->notes,
                'total_amount' => 0,
                'status' => 'NEW',
            ]);

            foreach ($products as $product) {
                $quantity = $this->cart[$product->id]['quantity'];
                $subtotal = $product->price * $quantity;
                $totalAmount += $subtotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_price' => $product->price,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ]);
            }

            $order->update(['total_amount' => $totalAmount]);

            $this->orderNumber = $order->order_number;
            $this->orderSubmitted = true;

            // Send notification to shop owner
            $this->shop->user->notify(new NewOrderNotification($order));

            // Clear the form
            $this->cart = [];
            $this->customerName = '';
            $this->customerPhone = '';
            $this->customerAddress = '';
            $this->notes = '';
        });
    }

    public function getCartTotalProperty(): float
    {
        $allProducts = $this->shop->activeProducts;
        $cartItems = $allProducts->filter(fn ($product) => isset($this->cart[$product->id]));

        return $cartItems->sum(function ($product) {
            return $product->price * $this->cart[$product->id]['quantity'];
        });
    }

    public function render()
    {
        // Get all available categories for the shop
        $categories = $this->shop->products()
            ->where('is_active', true)
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category')
            ->sort()
            ->values();

        // Build query with filters
        $query = $this->shop->products()
            ->where('is_active', true);

        if (! empty($this->search)) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('description', 'like', '%'.$this->search.'%');
            });
        }

        if (! empty($this->categoryFilter)) {
            $query->where('category', $this->categoryFilter);
        }

        $products = $query->orderBy('sort_order')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        // Get cart items for display
        $allProducts = $this->shop->activeProducts;
        $cartItems = $allProducts->filter(fn ($product) => isset($this->cart[$product->id]));

        return view('livewire.public-order-page', [
            'products' => $products,
            'categories' => $categories,
            'cartItems' => $cartItems,
            'cartTotal' => $this->cartTotal,
        ])->layout('components.layouts.public');
    }
}
