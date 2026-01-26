<div class="min-h-screen bg-gradient-to-br from-neutral-950 via-neutral-900 to-neutral-950 text-white">
    <!-- Shop Header -->
    <header class="border-b border-white/5 backdrop-blur-xl bg-neutral-950/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3 sm:py-4">
            <div class="flex items-center gap-3 sm:gap-4">
                @if($shop->logo)
                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl overflow-hidden bg-white/5 border border-white/10">
                        <img src="{{ Storage::url($shop->logo) }}" alt="{{ $shop->name }}" class="w-full h-full object-cover">
                    </div>
                @endif
                <div>
                    <h2 class="font-semibold text-sm sm:text-base">{{ $shop->name }}</h2>
                    @if($shop->city)
                        <p class="text-xs sm:text-sm text-neutral-400">{{ $shop->city }}</p>
                    @endif
                </div>
            </div>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-8">
        <!-- Back Button -->
        <a href="{{ route('public.shop', $shop->slug) }}" class="inline-flex items-center gap-2 text-sm sm:text-base text-neutral-400 hover:text-white transition-colors mb-6 sm:mb-8">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to all products
        </a>

        @if($orderSubmitted)
            <!-- Success Message -->
            <div class="max-w-2xl mx-auto">
                <div class="rounded-3xl bg-gradient-to-br from-green-500/10 to-emerald-500/10 border border-green-500/20 p-12 text-center backdrop-blur-xl">
                    <div class="w-20 h-20 rounded-full bg-green-500/20 flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <h2 class="text-3xl font-bold mb-3">Order Placed Successfully!</h2>
                    <p class="text-neutral-300 mb-2">Your order number is:</p>
                    <p class="text-2xl font-mono font-bold text-green-400 mb-6">{{ $orderNumber }}</p>
                    <p class="text-neutral-400 mb-8">The seller will contact you soon to confirm your order.</p>
                    <div class="flex gap-4 justify-center">
                        <button wire:click="$set('orderSubmitted', false)" class="px-6 py-3 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 hover:border-white/20 transition-all">
                            Order Another
                        </button>
                        <a href="{{ route('public.shop', $shop->slug) }}" class="px-6 py-3 rounded-xl bg-purple-600 hover:bg-purple-500 transition-colors">
                            View All Products
                        </a>
                    </div>
                </div>
            </div>
        @else
            <!-- Product Details -->
            <div class="grid lg:grid-cols-2 gap-6 sm:gap-12">
                <!-- Product Images -->
                <div class="space-y-3 sm:space-y-4">
                    @if($product->images && count($product->images) > 0)
                        <!-- Main Image with Navigation -->
                        <div class="relative aspect-square rounded-2xl sm:rounded-3xl overflow-hidden bg-neutral-900 border border-white/10 group">
                            <img src="{{ Storage::url($product->images[$selectedImageIndex]) }}" 
                                 alt="{{ $product->name }}" 
                                 class="w-full h-full object-cover transition-opacity duration-300">
                            
                            @if(count($product->images) > 1)
                                <!-- Previous Button -->
                                <button wire:click="previousImage" 
                                        class="absolute left-2 sm:left-4 top-1/2 -translate-y-1/2 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-black/50 hover:bg-black/70 backdrop-blur-sm border border-white/10 flex items-center justify-center transition-all opacity-100 sm:opacity-0 sm:group-hover:opacity-100">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                    </svg>
                                </button>
                                
                                <!-- Next Button -->
                                <button wire:click="nextImage" 
                                        class="absolute right-2 sm:right-4 top-1/2 -translate-y-1/2 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-black/50 hover:bg-black/70 backdrop-blur-sm border border-white/10 flex items-center justify-center transition-all opacity-100 sm:opacity-0 sm:group-hover:opacity-100">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </button>
                                
                                <!-- Image Counter -->
                                <div class="absolute bottom-3 sm:bottom-4 right-3 sm:right-4 px-2.5 sm:px-3 py-1 sm:py-1.5 rounded-full bg-black/50 backdrop-blur-sm border border-white/10 text-xs sm:text-sm font-medium">
                                    {{ $selectedImageIndex + 1 }} / {{ count($product->images) }}
                                </div>
                            @endif
                        </div>
                        
                        <!-- Thumbnails -->
                        @if(count($product->images) > 1)
                            <div class="grid grid-cols-4 sm:grid-cols-5 gap-2 sm:gap-3">
                                @foreach($product->images as $index => $image)
                                    <button wire:click="selectImage({{ $index }})" 
                                            class="aspect-square rounded-lg sm:rounded-xl overflow-hidden bg-neutral-900 border-2 transition-all hover:scale-105
                                                   {{ $selectedImageIndex === $index ? 'border-purple-500 ring-2 ring-purple-500/50' : 'border-white/10 hover:border-white/30' }}">
                                        <img src="{{ Storage::url($image) }}" 
                                             alt="{{ $product->name }}" 
                                             class="w-full h-full object-cover">
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    @else
                        <div class="aspect-square rounded-3xl bg-gradient-to-br from-purple-500/10 to-blue-500/10 flex items-center justify-center border border-white/10">
                            <svg class="w-32 h-32 text-neutral-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    @endif
                </div>

                <!-- Order Form -->
                <div class="space-y-6 sm:space-y-8">
                    <div>
                        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold mb-3 sm:mb-4">{{ $product->name }}</h1>
                        @if($product->description)
                            <p class="text-base sm:text-lg text-neutral-300 mb-4 sm:mb-6">{{ $product->description }}</p>
                        @endif
                        <div class="text-3xl sm:text-4xl lg:text-5xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-400">
                            ${{ number_format($product->price, 2) }}
                        </div>
                    </div>

                    <div class="h-px bg-gradient-to-r from-transparent via-white/20 to-transparent"></div>

                    <form wire:submit="submitOrder" class="space-y-6">
                        <!-- Quantity -->
                        <div>
                            <label class="block text-sm font-medium text-neutral-300 mb-3">Quantity</label>
                            <div class="flex items-center gap-4">
                                <button type="button" wire:click="decrementQuantity" class="w-12 h-12 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 hover:border-white/20 transition-all flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                                    </svg>
                                </button>
                                <input type="number" wire:model="quantity" min="1" class="w-24 text-center text-2xl font-bold bg-white/5 border border-white/10 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500/50 focus:border-purple-500/50">
                                <button type="button" wire:click="incrementQuantity" class="w-12 h-12 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 hover:border-white/20 transition-all flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                </button>
                                <div class="ml-auto text-right">
                                    <div class="text-sm text-neutral-400">Total</div>
                                    <div class="text-2xl font-bold">${{ number_format($product->price * $quantity, 2) }}</div>
                                </div>
                            </div>
                            @error('quantity')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="h-px bg-gradient-to-r from-transparent via-white/20 to-transparent"></div>

                        <!-- Customer Name -->
                        <div>
                            <label for="customerName" class="block text-sm font-medium text-neutral-300 mb-2">Full Name *</label>
                            <input type="text" id="customerName" wire:model="customerName" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500/50 focus:border-purple-500/50 placeholder-neutral-500" placeholder="Enter your full name">
                            @error('customerName')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Customer Phone -->
                        <div>
                            <label for="customerPhone" class="block text-sm font-medium text-neutral-300 mb-2">Phone Number *</label>
                            <input type="tel" id="customerPhone" wire:model="customerPhone" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500/50 focus:border-purple-500/50 placeholder-neutral-500" placeholder="Enter your phone number">
                            @error('customerPhone')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Customer Address -->
                        <div>
                            <label for="customerAddress" class="block text-sm font-medium text-neutral-300 mb-2">Delivery Address *</label>
                            <textarea id="customerAddress" wire:model="customerAddress" rows="3" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500/50 focus:border-purple-500/50 placeholder-neutral-500 resize-none" placeholder="Enter your full delivery address"></textarea>
                            @error('customerAddress')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Notes -->
                        <div>
                            <label for="notes" class="block text-sm font-medium text-neutral-300 mb-2">Special Instructions (Optional)</label>
                            <textarea id="notes" wire:model="notes" rows="2" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500/50 focus:border-purple-500/50 placeholder-neutral-500 resize-none" placeholder="Any special requests or delivery instructions?"></textarea>
                            @error('notes')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="w-full py-4 rounded-xl bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-500 hover:to-pink-500 font-semibold text-lg transition-all transform hover:scale-[1.02] active:scale-[0.98] shadow-lg shadow-purple-500/25">
                            Place Order
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>
