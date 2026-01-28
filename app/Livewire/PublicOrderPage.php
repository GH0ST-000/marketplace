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

    public array $categoryFilter = [];

    public ?float $minPrice = null;

    public ?float $maxPrice = null;

    public string $sortBy = 'newest';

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

        // Load cart from session if exists
        $sessionCart = session()->get('cart_'.$shop->id, []);
        if (! empty($sessionCart)) {
            $this->cart = $sessionCart;
        }
    }

    public function addToCart(int $productId): void
    {
        if (! isset($this->cart[$productId])) {
            $this->cart[$productId] = ['quantity' => 0];
        }

        $this->cart[$productId]['quantity']++;
        $this->syncCart();
    }

    public function removeFromCart(int $productId): void
    {
        if (isset($this->cart[$productId])) {
            $this->cart[$productId]['quantity']--;

            if ($this->cart[$productId]['quantity'] <= 0) {
                unset($this->cart[$productId]);
            }
            $this->syncCart();
        }
    }

    public function updateQuantity(int $productId, int $quantity): void
    {
        if ($quantity <= 0) {
            unset($this->cart[$productId]);
        } else {
            $this->cart[$productId]['quantity'] = $quantity;
        }
        $this->syncCart();
    }

    public function clearCart(): void
    {
        $this->cart = [];
        $this->syncCart();
    }

    protected function syncCart(): void
    {
        session()->put('cart_'.$this->shop->id, $this->cart);
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedCategoryFilter(): void
    {
        $this->resetPage();
    }

    public function updatedMinPrice(): void
    {
        $this->resetPage();
    }

    public function updatedMaxPrice(): void
    {
        $this->resetPage();
    }

    public function updatedSortBy(): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->search = '';
        $this->categoryFilter = [];
        $this->minPrice = null;
        $this->maxPrice = null;
        $this->sortBy = 'newest';
        $this->resetPage();
    }

    public function toggleCategory(string $category): void
    {
        if (in_array($category, $this->categoryFilter)) {
            $this->categoryFilter = array_values(array_diff($this->categoryFilter, [$category]));
        } else {
            $this->categoryFilter[] = $category;
        }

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
            $this->syncCart();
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

    public function getCartCountProperty(): int
    {
        return collect($this->cart)->sum('quantity');
    }

    public function getPriceRangeProperty(): array
    {
        $prices = $this->shop->products()
            ->where('is_active', true)
            ->pluck('price');

        return [
            'min' => $prices->min() ?? 0,
            'max' => $prices->max() ?? 100,
        ];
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
            $query->whereIn('category', $this->categoryFilter);
        }

        if ($this->minPrice !== null) {
            $query->where('price', '>=', $this->minPrice);
        }

        if ($this->maxPrice !== null) {
            $query->where('price', '<=', $this->maxPrice);
        }

        // Apply sorting
        match ($this->sortBy) {
            'price_low' => $query->orderBy('price', 'asc'),
            'price_high' => $query->orderBy('price', 'desc'),
            'name' => $query->orderBy('name', 'asc'),
            'oldest' => $query->orderBy('created_at', 'asc'),
            default => $query->orderBy('sort_order')->orderBy('created_at', 'desc'),
        };

        $products = $query->paginate(12);

        // Get cart items for display
        $allProducts = $this->shop->activeProducts;
        $cartItems = $allProducts->filter(fn ($product) => isset($this->cart[$product->id]));

        return view('livewire.public-order-page', [
            'products' => $products,
            'categories' => $categories,
            'cartItems' => $cartItems,
            'cartTotal' => $this->cartTotal,
            'priceRange' => $this->priceRange,
        ])->layout('components.layouts.public');
    }
}
