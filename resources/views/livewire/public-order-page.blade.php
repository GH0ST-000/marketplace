<div class="min-h-screen bg-neutral-950 text-white">
    <!-- Background -->
    <div class="fixed inset-0 -z-10">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,_var(--tw-gradient-stops))] from-purple-900/20 via-neutral-950 to-neutral-950"></div>
    </div>

    <!-- Header -->
    <header class="border-b border-white/5 backdrop-blur-xl bg-neutral-950/80 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3 sm:py-6">
            <div class="flex items-center gap-3 sm:gap-6">
                <!-- Logo -->
                @if($shop->logo)
                    <div class="flex-shrink-0 w-12 h-12 sm:w-16 sm:h-16 lg:w-20 lg:h-20 rounded-xl sm:rounded-2xl overflow-hidden bg-white/5 border border-white/10">
                        <img src="{{ Storage::url($shop->logo) }}" alt="{{ $shop->name }}" class="w-full h-full object-cover">
                    </div>
                @endif

                <div class="flex-1 min-w-0">
                    <h1 class="text-lg sm:text-2xl lg:text-3xl font-bold truncate">{{ $shop->name }}</h1>
                    @if($shop->description)
                        <p class="text-neutral-400 mt-0.5 sm:mt-1 text-xs sm:text-sm line-clamp-1">{{ $shop->description }}</p>
                    @endif
                    
                    <!-- Shop Info - Hidden on mobile -->
                    <div class="hidden sm:flex flex-wrap gap-4 mt-2 lg:mt-3 text-sm text-neutral-400">
                        @if($shop->city)
                            <div class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                {{ $shop->city }}
                            </div>
                        @endif
                        @if($shop->phone)
                            <a href="tel:{{ $shop->phone }}" class="flex items-center gap-1 hover:text-white transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                {{ $shop->phone }}
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Social Links -->
                <div class="flex gap-1.5 sm:gap-2">
                    @if($shop->instagram_handle)
                        <a href="https://instagram.com/{{ ltrim($shop->instagram_handle, '@') }}" target="_blank" 
                           class="flex items-center gap-1.5 px-2 sm:px-4 py-1.5 sm:py-2 rounded-lg sm:rounded-xl bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 transition-all text-xs sm:text-sm font-medium">
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                            <span class="hidden sm:inline">{{ $shop->instagram_handle }}</span>
                        </a>
                    @endif
                    @if($shop->whatsapp)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $shop->whatsapp) }}" target="_blank" 
                           class="p-1.5 sm:p-2 rounded-lg sm:rounded-xl bg-green-600 hover:bg-green-500 transition-colors">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L0 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                        </a>
                    @endif
                    @if($shop->facebook)
                        <a href="{{ $shop->facebook }}" target="_blank" 
                           class="p-1.5 sm:p-2 rounded-lg sm:rounded-xl bg-blue-600 hover:bg-blue-500 transition-colors">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </header>

    @if($orderSubmitted)
        <!-- Success State -->
        <div class="max-w-2xl mx-auto px-4 sm:px-6 py-12 sm:py-20">
            <div class="text-center p-6 sm:p-12 rounded-2xl sm:rounded-3xl bg-white/[0.03] border border-white/10 backdrop-blur-xl">
                <div class="w-16 h-16 sm:w-20 sm:h-20 mx-auto mb-4 sm:mb-6 rounded-full bg-green-500/20 flex items-center justify-center">
                    <svg class="w-8 h-8 sm:w-10 sm:h-10 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <h2 class="text-2xl sm:text-3xl font-bold mb-2 sm:mb-3">Order placed!</h2>
                <p class="text-neutral-400 mb-1 sm:mb-2 text-sm sm:text-base">Order number</p>
                <p class="text-xl sm:text-2xl font-mono font-semibold text-purple-400 mb-4 sm:mb-6">{{ $orderNumber }}</p>
                <p class="text-xs sm:text-sm text-neutral-500 mb-6 sm:mb-8">We'll contact you at {{ $customerPhone }}</p>
                <button wire:click="$set('orderSubmitted', false)" 
                        class="px-4 sm:px-6 py-2.5 sm:py-3 text-sm sm:text-base rounded-full bg-white text-neutral-950 font-medium hover:bg-neutral-100 transition-all">
                    Place another order
                </button>
            </div>
        </div>
    @else
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-12">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 lg:gap-8">
                <!-- Shop Info Sidebar -->
                <div class="lg:col-span-1 order-2 lg:order-1">
                    <div class="lg:sticky lg:top-28 space-y-4 sm:space-y-6">
                        <!-- Shop Card -->
                        <div class="rounded-2xl lg:rounded-3xl bg-white/[0.03] border border-white/10 backdrop-blur-xl p-4 sm:p-6 space-y-4 sm:space-y-6">
                            @if($shop->logo)
                                <div class="aspect-square rounded-2xl overflow-hidden bg-white/5 border border-white/10">
                                    <img src="{{ Storage::url($shop->logo) }}" alt="{{ $shop->name }}" class="w-full h-full object-cover">
                                </div>
                            @endif
                            
                            <div>
                                <h2 class="text-2xl font-bold mb-2">{{ $shop->name }}</h2>
                                @if($shop->description)
                                    <p class="text-sm text-neutral-400 mb-4">{{ $shop->description }}</p>
                                @endif
                            </div>

                            <!-- Contact Info -->
                            @if($shop->phone || $shop->email || $shop->address)
                                <div class="space-y-3 pt-4 border-t border-white/10">
                                    <h3 class="text-sm font-semibold text-neutral-300">Contact</h3>
                                    
                                    @if($shop->phone)
                                        <a href="tel:{{ $shop->phone }}" class="flex items-center gap-2 text-sm text-neutral-400 hover:text-white transition-colors">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                            </svg>
                                            <span>{{ $shop->phone }}</span>
                                        </a>
                                    @endif
                                    
                                    @if($shop->email)
                                        <a href="mailto:{{ $shop->email }}" class="flex items-center gap-2 text-sm text-neutral-400 hover:text-white transition-colors">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                            <span>{{ $shop->email }}</span>
                                        </a>
                                    @endif
                                    
                                    @if($shop->address)
                                        <div class="flex items-start gap-2 text-sm text-neutral-400">
                                            <svg class="w-4 h-4 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                            <span>{{ $shop->address }}@if($shop->city), {{ $shop->city }}@endif</span>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <!-- Business Hours -->
                            @if($shop->business_hours)
                                <div class="space-y-2 pt-4 border-t border-white/10">
                                    <h3 class="text-sm font-semibold text-neutral-300">Hours</h3>
                                    <p class="text-sm text-neutral-400 whitespace-pre-line">{{ $shop->business_hours }}</p>
                                </div>
                            @endif

                            <!-- Social Media -->
                            @if($shop->instagram_handle || $shop->facebook || $shop->whatsapp)
                                <div class="flex gap-2 pt-4 border-t border-white/10">
                                    @if($shop->instagram_handle)
                                        <a href="https://instagram.com/{{ ltrim($shop->instagram_handle, '@') }}" target="_blank" 
                                           class="flex-1 flex items-center justify-center gap-2 px-3 py-2 rounded-xl bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 transition-all text-sm font-medium">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                            </svg>
                                        </a>
                                    @endif
                                    
                                    @if($shop->whatsapp)
                                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $shop->whatsapp) }}" target="_blank" 
                                           class="flex-1 flex items-center justify-center p-2 rounded-xl bg-green-600 hover:bg-green-500 transition-colors">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L0 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                            </svg>
                                        </a>
                                    @endif
                                    
                                    @if($shop->facebook)
                                        <a href="{{ $shop->facebook }}" target="_blank" 
                                           class="flex-1 flex items-center justify-center p-2 rounded-xl bg-blue-600 hover:bg-blue-500 transition-colors">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                            </svg>
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Products -->
                <div class="lg:col-span-3 space-y-4 sm:space-y-6 order-1 lg:order-2">
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold mb-4 sm:mb-6">Products</h1>
                        
                        <!-- Search and Filter Bar -->
                        <div class="mb-6 space-y-3">
                            <div class="flex flex-col sm:flex-row gap-3">
                                <!-- Search Input -->
                                <div class="flex-1 relative">
                                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-neutral-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                    <input type="text" 
                                           wire:model.live.debounce.300ms="search" 
                                           placeholder="Search products..." 
                                           class="w-full pl-10 pr-4 py-2.5 sm:py-3 text-sm sm:text-base bg-white/5 border border-white/10 rounded-xl sm:rounded-2xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all placeholder-neutral-500">
                                </div>

                                <!-- Category Filter -->
                                @if($categories->isNotEmpty())
                                    <select wire:model.live="categoryFilter" 
                                            class="px-4 py-2.5 sm:py-3 text-sm sm:text-base bg-white/5 border border-white/10 rounded-xl sm:rounded-2xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all">
                                        <option value="">All Categories</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category }}">{{ $category }}</option>
                                        @endforeach
                                    </select>
                                @endif

                                <!-- Clear Filters Button -->
                                @if($search || $categoryFilter)
                                    <button wire:click="clearFilters" 
                                            class="px-4 py-2.5 sm:py-3 text-sm sm:text-base rounded-xl sm:rounded-2xl bg-white/5 hover:bg-white/10 border border-white/10 hover:border-white/20 transition-all flex items-center justify-center gap-2">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                        <span class="hidden sm:inline">Clear</span>
                                    </button>
                                @endif
                            </div>

                            <!-- Active Filters Display -->
                            @if($search || $categoryFilter)
                                <div class="flex flex-wrap gap-2 text-xs sm:text-sm">
                                    @if($search)
                                        <span class="px-3 py-1.5 rounded-full bg-purple-500/20 text-purple-300 border border-purple-500/30 flex items-center gap-1.5">
                                            Search: "{{ $search }}"
                                            <button wire:click="$set('search', '')" class="hover:text-white">
                                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                            </button>
                                        </span>
                                    @endif
                                    @if($categoryFilter)
                                        <span class="px-3 py-1.5 rounded-full bg-purple-500/20 text-purple-300 border border-purple-500/30 flex items-center gap-1.5">
                                            Category: {{ $categoryFilter }}
                                            <button wire:click="$set('categoryFilter', '')" class="hover:text-white">
                                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                            </button>
                                        </span>
                                    @endif
                                </div>
                            @endif
                        </div>
                        
                        @if($products->isEmpty())
                            <div class="text-center py-12 sm:py-20 rounded-2xl sm:rounded-3xl bg-white/[0.03] border border-white/10">
                                <p class="text-neutral-400 text-sm sm:text-base">No products available</p>
                            </div>
                        @else
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                            @foreach($products as $product)
                                <div class="group rounded-2xl sm:rounded-3xl bg-white/[0.03] border border-white/10 hover:border-white/20 overflow-hidden transition-all backdrop-blur-xl">
                                    @if($product->images && count($product->images) > 0)
                                        <div class="aspect-square overflow-hidden bg-neutral-900">
                                            <img src="{{ Storage::url($product->images[0]) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                        </div>
                                    @else
                                        <div class="aspect-square bg-gradient-to-br from-purple-500/10 to-blue-500/10 flex items-center justify-center">
                                            <svg class="w-12 h-12 sm:w-16 sm:h-16 text-neutral-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                    @endif
                                    <div class="p-4 sm:p-6">
                                        <h3 class="font-semibold text-lg sm:text-xl mb-1.5 sm:mb-2">{{ $product->name }}</h3>
                                        @if($product->description)
                                            <p class="text-xs sm:text-sm text-neutral-400 mb-3 sm:mb-4 line-clamp-2">{{ $product->description }}</p>
                                        @endif
                                        <div class="mb-3 sm:mb-4">
                                            <span class="text-2xl sm:text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-400">
                                                ${{ number_format($product->price, 2) }}
                                            </span>
                                        </div>
                                        <div class="flex gap-2">
                                            <button wire:click="addToCart({{ $product->id }})" 
                                                    class="flex-1 flex items-center justify-center gap-1.5 px-3 sm:px-4 py-2.5 sm:py-3 rounded-lg sm:rounded-xl bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-500 hover:to-pink-500 text-xs sm:text-sm font-semibold transition-all">
                                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                                </svg>
                                                Add to Cart
                                            </button>
                                            <a href="{{ route('public.product', ['shop' => $shop->slug, 'product' => $product->slug]) }}" 
                                               class="px-3 sm:px-4 py-2.5 sm:py-3 rounded-lg sm:rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 hover:border-white/20 transition-all flex items-center justify-center">
                                                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        @if($products->hasPages())
                            <div class="mt-8">
                                {{ $products->links() }}
                            </div>
                        @endif
                        @endif
                    </div>

                    <!-- Shopping Cart -->
                    @if(!empty($cart))
                        <div class="mt-6 sm:mt-8 rounded-2xl sm:rounded-3xl bg-white/[0.03] border border-white/10 backdrop-blur-xl p-4 sm:p-8">
                            <div class="flex items-center justify-between mb-4 sm:mb-6">
                                <h2 class="text-xl sm:text-2xl font-bold">Shopping Cart</h2>
                                <button wire:click="clearCart" class="text-xs sm:text-sm text-neutral-400 hover:text-white transition-colors">
                                    Clear Cart
                                </button>
                            </div>
                            
                            @if(empty($cart))
                            <div class="text-center py-12">
                                <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-white/5 flex items-center justify-center">
                                    <svg class="w-8 h-8 text-neutral-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                    </svg>
                                </div>
                                <p class="text-sm text-neutral-500">Empty cart</p>
                            </div>
                        @else
                            <div class="space-y-4 mb-6">
                                @foreach($cartItems as $item)
                                    <div class="flex items-start gap-3 pb-4 border-b border-white/5">
                                        <div class="flex-1 min-w-0">
                                            <p class="font-medium truncate">{{ $item->name }}</p>
                                            <p class="text-sm text-neutral-400">${{ number_format($item->price, 2) }}</p>
                                        </div>
                                        <div class="flex items-center gap-2 bg-white/5 rounded-full p-1">
                                            <button wire:click="removeFromCart({{ $item->id }})" class="p-1.5 hover:bg-white/10 rounded-full transition-colors">
                                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                                                </svg>
                                            </button>
                                            <span class="text-sm font-medium px-2">{{ $cart[$item->id]['quantity'] }}</span>
                                            <button wire:click="addToCart({{ $item->id }})" class="p-1.5 hover:bg-white/10 rounded-full transition-colors">
                                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="mb-6 pt-4 border-t border-white/10">
                                <div class="flex justify-between text-lg font-semibold">
                                    <span>Total</span>
                                    <span>${{ number_format($cartTotal, 2) }}</span>
                                </div>
                            </div>

                            <form wire:submit="submitOrder" class="space-y-3 sm:space-y-4">
                                <div>
                                    <input type="text" wire:model="customerName" placeholder="Full name" 
                                           class="w-full px-3 sm:px-4 py-2.5 sm:py-3 text-sm sm:text-base bg-white/5 border border-white/10 rounded-xl sm:rounded-2xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all placeholder-neutral-500 @error('customerName') border-red-500/50 @enderror">
                                    @error('customerName')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                                </div>

                                <div>
                                    <input type="tel" wire:model="customerPhone" placeholder="Phone number" 
                                           class="w-full px-3 sm:px-4 py-2.5 sm:py-3 text-sm sm:text-base bg-white/5 border border-white/10 rounded-xl sm:rounded-2xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all placeholder-neutral-500 @error('customerPhone') border-red-500/50 @enderror">
                                    @error('customerPhone')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                                </div>

                                <div>
                                    <textarea wire:model="customerAddress" placeholder="Delivery address" rows="3" 
                                              class="w-full px-3 sm:px-4 py-2.5 sm:py-3 text-sm sm:text-base bg-white/5 border border-white/10 rounded-xl sm:rounded-2xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all placeholder-neutral-500 resize-none @error('customerAddress') border-red-500/50 @enderror"></textarea>
                                    @error('customerAddress')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                                </div>

                                <div>
                                    <textarea wire:model="notes" placeholder="Notes (optional)" rows="2" 
                                              class="w-full px-3 sm:px-4 py-2.5 sm:py-3 text-sm sm:text-base bg-white/5 border border-white/10 rounded-xl sm:rounded-2xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all placeholder-neutral-500 resize-none"></textarea>
                                </div>

                                <button type="submit" 
                                        class="w-full px-3 sm:px-4 py-2.5 sm:py-3 text-sm sm:text-base bg-white text-neutral-950 font-medium rounded-xl sm:rounded-2xl hover:bg-neutral-100 transition-all flex items-center justify-center gap-2 group">
                                    Place order
                                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                    </svg>
                                </button>
                            </form>
                        @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
