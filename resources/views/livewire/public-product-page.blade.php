<div class="min-h-screen bg-gradient-to-br from-slate-950 via-neutral-900 to-slate-950 text-white relative">
    <!-- Animated Background -->
    <div class="fixed inset-0 -z-10 overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-purple-900/30 via-transparent to-transparent"></div>
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_bottom_left,_var(--tw-gradient-stops))] from-pink-900/20 via-transparent to-transparent"></div>
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-purple-500/10 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-pink-500/10 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s;"></div>
    </div>

    <!-- Premium Header -->
    <header class="border-b border-white/10 backdrop-blur-2xl bg-black/30 sticky top-0 z-50 shadow-xl shadow-black/20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-5">
            <div class="flex items-center gap-4">
                @if($shop->logo)
                    <div class="relative group flex-shrink-0">
                        <div class="absolute -inset-1 bg-gradient-to-r from-purple-600 to-pink-600 rounded-xl blur opacity-25 group-hover:opacity-50 transition duration-300"></div>
                        <div class="relative w-12 h-12 sm:w-14 sm:h-14 rounded-lg sm:rounded-xl overflow-hidden ring-2 ring-white/20">
                            <img src="{{ Storage::url($shop->logo) }}" alt="{{ $shop->name }}" class="w-full h-full object-cover">
                        </div>
                    </div>
                @endif
                <div class="flex-1 min-w-0">
                    <h2 class="font-bold text-base sm:text-lg truncate bg-gradient-to-r from-white to-neutral-300 bg-clip-text text-transparent">{{ $shop->name }}</h2>
                    @if($shop->city)
                        <p class="text-xs sm:text-sm text-neutral-400">{{ $shop->city }}</p>
                    @endif
                </div>
            </div>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10">
        <!-- Back Button -->
        <a href="{{ route('public.shop', $shop->slug) }}" class="group inline-flex items-center gap-2 text-sm sm:text-base text-neutral-400 hover:text-white transition-all mb-8 sm:mb-10 px-4 py-2 rounded-lg hover:bg-white/5">
            <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span class="font-semibold">Back to all products</span>
        </a>

        @if($orderSubmitted)
            <!-- Success Message -->
            <div class="max-w-2xl mx-auto">
                <div class="relative rounded-3xl bg-gradient-to-br from-white/10 to-white/5 border border-white/10 p-10 sm:p-14 text-center backdrop-blur-2xl shadow-2xl overflow-hidden">
                    <!-- Success Animation Background -->
                    <div class="absolute inset-0 bg-gradient-to-br from-green-500/10 via-emerald-500/5 to-transparent"></div>
                    <div class="absolute top-0 right-0 w-64 h-64 bg-green-500/10 rounded-full blur-3xl"></div>
                    <div class="absolute bottom-0 left-0 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl"></div>
                    
                    <div class="relative z-10">
                        <div class="w-24 h-24 sm:w-28 sm:h-28 mx-auto mb-6 sm:mb-8 rounded-full bg-gradient-to-br from-green-500/30 to-emerald-500/30 flex items-center justify-center relative">
                            <div class="absolute inset-0 rounded-full bg-gradient-to-br from-green-500 to-emerald-500 opacity-20 animate-ping"></div>
                            <svg class="w-12 h-12 sm:w-14 sm:h-14 text-green-400 relative z-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        
                        <h2 class="text-3xl sm:text-4xl font-black mb-3 bg-gradient-to-r from-green-400 to-emerald-400 bg-clip-text text-transparent">
                            Order Placed Successfully!
                        </h2>
                        
                        <p class="text-neutral-400 mb-3 text-sm sm:text-base font-medium">Your order number is</p>
                        
                        <div class="inline-block px-6 py-3 rounded-2xl bg-gradient-to-br from-purple-500/20 to-pink-500/20 border border-purple-500/30 mb-6">
                            <p class="text-2xl sm:text-3xl font-mono font-black text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-400">
                                {{ $orderNumber }}
                            </p>
                        </div>
                        
                        <p class="text-sm sm:text-base text-neutral-400 mb-8 max-w-md mx-auto leading-relaxed">
                            The seller will contact you soon to confirm your order.
                        </p>
                        
                        <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center">
                            <button wire:click="$set('orderSubmitted', false)" 
                                    class="group/btn relative overflow-hidden px-6 py-3 rounded-xl font-bold transition-all duration-300 hover:scale-105 active:scale-95">
                                <div class="absolute inset-0 bg-gradient-to-br from-white/10 to-white/5 border border-white/20"></div>
                                <div class="relative">Order Another</div>
                            </button>
                            <a href="{{ route('public.shop', $shop->slug) }}" 
                               class="group/btn relative overflow-hidden px-6 py-3 rounded-xl font-bold transition-all duration-300 hover:scale-105 active:scale-95 shadow-lg">
                                <div class="absolute inset-0 bg-gradient-to-r from-purple-600 to-pink-600 bg-size-200 bg-pos-0 group-hover/btn:bg-pos-100 transition-all duration-500"></div>
                                <div class="relative">View All Products</div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- Product Details -->
            <div class="grid lg:grid-cols-2 gap-8 sm:gap-12 lg:gap-16">
                <!-- Product Images -->
                <div class="space-y-4 sm:space-y-5">
                    @if($product->images && count($product->images) > 0)
                        <!-- Main Image with Navigation -->
                        <div class="relative aspect-square rounded-3xl overflow-hidden bg-neutral-900 border border-white/10 group shadow-2xl">
                            <img src="{{ Storage::url($product->images[$selectedImageIndex]) }}" 
                                 alt="{{ $product->name }}" 
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            
                            <!-- Gradient Overlay on Hover -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            
                            @if(count($product->images) > 1)
                                <!-- Previous Button -->
                                <button wire:click="previousImage" 
                                        class="absolute left-3 sm:left-5 top-1/2 -translate-y-1/2 w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-black/60 hover:bg-black/80 backdrop-blur-md border border-white/20 flex items-center justify-center transition-all opacity-100 sm:opacity-0 sm:group-hover:opacity-100 hover:scale-110 active:scale-95 z-10">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                                    </svg>
                                </button>
                                
                                <!-- Next Button -->
                                <button wire:click="nextImage" 
                                        class="absolute right-3 sm:right-5 top-1/2 -translate-y-1/2 w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-black/60 hover:bg-black/80 backdrop-blur-md border border-white/20 flex items-center justify-center transition-all opacity-100 sm:opacity-0 sm:group-hover:opacity-100 hover:scale-110 active:scale-95 z-10">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </button>
                                
                                <!-- Image Counter -->
                                <div class="absolute bottom-4 sm:bottom-6 right-4 sm:right-6 px-4 py-2 rounded-full bg-black/60 backdrop-blur-md border border-white/20 text-sm font-bold z-10">
                                    {{ $selectedImageIndex + 1 }} / {{ count($product->images) }}
                                </div>
                            @endif
                        </div>
                        
                        <!-- Thumbnails -->
                        @if(count($product->images) > 1)
                            <div class="grid grid-cols-4 sm:grid-cols-5 gap-3">
                                @foreach($product->images as $index => $image)
                                    <button wire:click="selectImage({{ $index }})" 
                                            class="group/thumb relative aspect-square rounded-xl overflow-hidden bg-neutral-900 border-2 transition-all hover:scale-110 active:scale-95
                                                   {{ $selectedImageIndex === $index ? 'border-purple-500 ring-2 ring-purple-500/50 scale-105' : 'border-white/10 hover:border-white/30' }}">
                                        <img src="{{ Storage::url($image) }}" 
                                             alt="{{ $product->name }}" 
                                             class="w-full h-full object-cover">
                                        @if($selectedImageIndex === $index)
                                            <div class="absolute inset-0 bg-gradient-to-br from-purple-500/20 to-pink-500/20"></div>
                                        @endif
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    @else
                        <div class="aspect-square rounded-3xl bg-gradient-to-br from-purple-900/30 via-neutral-900 to-pink-900/30 flex items-center justify-center border border-white/10 relative overflow-hidden shadow-2xl">
                            <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-purple-500/10 via-transparent to-transparent"></div>
                            <svg class="w-32 h-32 sm:w-40 sm:h-40 text-neutral-700 relative z-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    @endif
                </div>

                <!-- Order Form -->
                <div class="space-y-6 sm:space-y-8">
                    <!-- Product Info -->
                    <div class="space-y-4">
                        @if($product->category)
                            <div>
                                <span class="inline-block px-4 py-1.5 text-sm font-bold rounded-full bg-gradient-to-r from-purple-500/20 to-pink-500/20 text-purple-300 border border-purple-500/30">
                                    {{ $product->category }}
                                </span>
                            </div>
                        @endif
                        
                        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black bg-gradient-to-r from-white via-white to-neutral-300 bg-clip-text text-transparent leading-tight">
                            {{ $product->name }}
                        </h1>
                        
                        @if($product->description)
                            <p class="text-base sm:text-lg text-neutral-300 leading-relaxed">{{ $product->description }}</p>
                        @endif
                        
                        <div class="inline-block p-6 rounded-2xl bg-gradient-to-br from-purple-500/10 to-pink-500/10 border border-purple-500/20">
                            <div class="text-4xl sm:text-5xl lg:text-6xl font-black text-transparent bg-clip-text bg-gradient-to-r from-purple-400 via-pink-400 to-purple-400">
                                ${{ number_format($product->price, 2) }}
                            </div>
                        </div>
                    </div>

                    <div class="h-px bg-gradient-to-r from-transparent via-white/20 to-transparent"></div>

                    <form wire:submit="submitOrder" class="space-y-6">
                        <!-- Quantity -->
                        <div class="p-6 rounded-2xl bg-gradient-to-br from-white/10 to-white/5 border border-white/10">
                            <label class="block text-sm font-bold text-neutral-300 mb-4 uppercase tracking-wider">Select Quantity</label>
                            <div class="flex items-center gap-4">
                                <button type="button" wire:click="decrementQuantity" 
                                        class="w-14 h-14 rounded-xl bg-gradient-to-br from-white/10 to-white/5 hover:from-white/15 hover:to-white/10 border border-white/10 hover:border-white/20 transition-all flex items-center justify-center group hover:scale-110 active:scale-95">
                                    <svg class="w-6 h-6 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"/>
                                    </svg>
                                </button>
                                <input type="number" wire:model="quantity" min="1" 
                                       class="w-28 text-center text-3xl font-black bg-gradient-to-br from-white/10 to-white/5 border border-white/10 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all">
                                <button type="button" wire:click="incrementQuantity" 
                                        class="w-14 h-14 rounded-xl bg-gradient-to-br from-white/10 to-white/5 hover:from-white/15 hover:to-white/10 border border-white/10 hover:border-white/20 transition-all flex items-center justify-center group hover:scale-110 active:scale-95">
                                    <svg class="w-6 h-6 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                                    </svg>
                                </button>
                                <div class="ml-auto text-right pl-4 border-l border-white/10">
                                    <div class="text-xs font-semibold text-neutral-400 uppercase tracking-wider mb-1">Total Price</div>
                                    <div class="text-3xl font-black text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-400">
                                        ${{ number_format($product->price * $quantity, 2) }}
                                    </div>
                                </div>
                            </div>
                            @error('quantity')
                                <p class="mt-3 text-sm text-red-400 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="h-px bg-gradient-to-r from-transparent via-white/20 to-transparent"></div>

                        <!-- Customer Name -->
                        <div>
                            <label for="customerName" class="block text-sm font-bold text-neutral-300 mb-2 uppercase tracking-wider">Full Name *</label>
                            <input type="text" id="customerName" wire:model="customerName" 
                                   class="w-full bg-gradient-to-br from-white/10 to-white/5 border border-white/10 rounded-xl px-4 py-4 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all placeholder-neutral-500 hover:border-white/20 text-base @error('customerName') border-red-500/50 ring-2 ring-red-500/50 @enderror" 
                                   placeholder="Enter your full name">
                            @error('customerName')
                                <p class="mt-2 text-sm text-red-400 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Customer Phone -->
                        <div>
                            <label for="customerPhone" class="block text-sm font-bold text-neutral-300 mb-2 uppercase tracking-wider">Phone Number *</label>
                            <input type="tel" id="customerPhone" wire:model="customerPhone" 
                                   class="w-full bg-gradient-to-br from-white/10 to-white/5 border border-white/10 rounded-xl px-4 py-4 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all placeholder-neutral-500 hover:border-white/20 text-base @error('customerPhone') border-red-500/50 ring-2 ring-red-500/50 @enderror" 
                                   placeholder="Enter your phone number">
                            @error('customerPhone')
                                <p class="mt-2 text-sm text-red-400 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Customer Address -->
                        <div>
                            <label for="customerAddress" class="block text-sm font-bold text-neutral-300 mb-2 uppercase tracking-wider">Delivery Address *</label>
                            <textarea id="customerAddress" wire:model="customerAddress" rows="3" 
                                      class="w-full bg-gradient-to-br from-white/10 to-white/5 border border-white/10 rounded-xl px-4 py-4 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all placeholder-neutral-500 resize-none hover:border-white/20 text-base @error('customerAddress') border-red-500/50 ring-2 ring-red-500/50 @enderror" 
                                      placeholder="Enter your full delivery address"></textarea>
                            @error('customerAddress')
                                <p class="mt-2 text-sm text-red-400 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Notes -->
                        <div>
                            <label for="notes" class="block text-sm font-bold text-neutral-300 mb-2 uppercase tracking-wider">Special Instructions (Optional)</label>
                            <textarea id="notes" wire:model="notes" rows="2" 
                                      class="w-full bg-gradient-to-br from-white/10 to-white/5 border border-white/10 rounded-xl px-4 py-4 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all placeholder-neutral-500 resize-none hover:border-white/20 text-base" 
                                      placeholder="Any special requests or delivery instructions?"></textarea>
                            @error('notes')
                                <p class="mt-2 text-sm text-red-400 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" 
                                class="w-full group relative overflow-hidden py-5 rounded-xl font-black text-lg transition-all duration-300 hover:scale-105 active:scale-95 shadow-2xl hover:shadow-purple-500/50">
                            <div class="absolute inset-0 bg-gradient-to-r from-purple-600 via-pink-600 to-purple-600 bg-size-200 bg-pos-0 group-hover:bg-pos-100 transition-all duration-500"></div>
                            <div class="relative flex items-center justify-center gap-3">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span>Place Order Now</span>
                                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                </svg>
                            </div>
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>
