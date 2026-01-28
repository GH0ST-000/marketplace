<div x-data="{
        darkMode: localStorage.getItem('theme') === 'light' ? false : true,
        cartModalOpen: false,
        init() {
            this.$watch('darkMode', val => {
                localStorage.setItem('theme', val ? 'dark' : 'light');
            });
        }
     }"
     :class="darkMode ? 'bg-gradient-to-br from-slate-950 via-neutral-900 to-slate-950 text-white' : 'bg-gradient-to-br from-gray-50 via-white to-gray-100 text-gray-900'"
     class="min-h-screen relative transition-colors duration-300">
    <!-- Animated Background -->
    <div class="fixed inset-0 -z-10 overflow-hidden">
        <div x-show="darkMode" x-cloak>
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-purple-900/30 via-transparent to-transparent"></div>
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_bottom_left,_var(--tw-gradient-stops))] from-pink-900/20 via-transparent to-transparent"></div>
            <div class="absolute top-0 left-1/4 w-96 h-96 bg-purple-500/10 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-pink-500/10 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s;"></div>
        </div>
        <div x-show="!darkMode" x-cloak>
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-purple-200/40 via-transparent to-transparent"></div>
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_bottom_left,_var(--tw-gradient-stops))] from-pink-200/30 via-transparent to-transparent"></div>
            <div class="absolute top-0 left-1/4 w-96 h-96 bg-purple-300/20 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-pink-300/20 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s;"></div>
        </div>
    </div>

    <!-- Premium Header -->
    <header :class="darkMode ? 'border-white/10 bg-black/30 shadow-black/20' : 'border-gray-200 bg-white/80 shadow-gray-200/50'"
            class="border-b backdrop-blur-2xl sticky top-0 z-50 shadow-xl transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Main Header Content -->
            <div class="py-4 sm:py-6">
                <div class="flex items-center justify-between gap-4">
                    <!-- Logo & Shop Info -->
                    <div class="flex items-center gap-4 sm:gap-6 flex-1 min-w-0">
                @if($shop->logo)
                            <div class="relative group flex-shrink-0">
                                <div class="absolute -inset-1 bg-gradient-to-r from-purple-600 to-pink-600 rounded-2xl blur opacity-25 group-hover:opacity-50 transition duration-300"></div>
                                <div class="relative w-14 h-14 sm:w-20 sm:h-20 rounded-xl sm:rounded-2xl overflow-hidden ring-2 ring-white/20">
                        <img src="{{ Storage::url($shop->logo) }}" alt="{{ $shop->name }}" class="w-full h-full object-cover">
                                </div>
                    </div>
                @endif

                <div class="flex-1 min-w-0">
                            <h1 class="text-xl sm:text-3xl lg:text-4xl font-bold truncate bg-gradient-to-r from-white via-white to-neutral-300 bg-clip-text text-transparent">
                                {{ $shop->name }}
                            </h1>
                    @if($shop->description)
                                <p class="text-neutral-400 mt-1 text-sm sm:text-base line-clamp-1">{{ $shop->description }}</p>
                    @endif

                            <!-- Shop Quick Info -->
                            <div class="hidden sm:flex flex-wrap gap-3 sm:gap-4 mt-2 text-xs sm:text-sm">
                        @if($shop->city)
                                    <div class="flex items-center gap-1.5 text-neutral-400 hover:text-white transition-colors">
                                        <svg class="w-4 h-4 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                        <span class="font-medium">{{ $shop->city }}</span>
                            </div>
                        @endif
                        @if($shop->phone)
                                    <a href="tel:{{ $shop->phone }}" class="flex items-center gap-1.5 text-neutral-400 hover:text-white transition-colors group">
                                        <svg class="w-4 h-4 text-green-400 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                        <span class="font-medium">{{ $shop->phone }}</span>
                            </a>
                        @endif
                            </div>
                    </div>
                </div>

                <!-- Cart Button & Social Links -->
                <div class="flex gap-2 sm:gap-3 flex-shrink-0 items-center">
                    <!-- Cart Button -->
                    <button @click="cartModalOpen = true"
                            type="button"
                            class="relative p-2 sm:p-2.5 rounded-xl bg-gradient-to-br from-purple-600 to-pink-600 hover:from-purple-500 hover:to-pink-500 transition-all duration-300 hover:scale-110 active:scale-95 shadow-lg hover:shadow-purple-500/50">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        @if($this->cartCount > 0)
                            <span class="absolute -top-1 -right-1 w-5 h-5 sm:w-6 sm:h-6 bg-red-500 text-white text-xs font-bold rounded-full flex items-center justify-center animate-pulse ring-2 ring-white">
                                {{ $this->cartCount }}
                            </span>
                        @endif
                    </button>

                    @if($shop->instagram_handle)
                        <a href="https://instagram.com/{{ ltrim($shop->instagram_handle, '@') }}" target="_blank"
                               class="group relative overflow-hidden px-3 sm:px-5 py-2 sm:py-2.5 rounded-xl font-semibold text-xs sm:text-sm transition-all duration-300 hover:scale-105 active:scale-95">
                                <div class="absolute inset-0 bg-gradient-to-r from-pink-500 via-purple-500 to-pink-500 bg-size-200 bg-pos-0 group-hover:bg-pos-100 transition-all duration-500"></div>
                                <div class="relative flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                            <span class="hidden sm:inline">{{ $shop->instagram_handle }}</span>
                                </div>
                        </a>
                    @endif
                    @if($shop->whatsapp)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $shop->whatsapp) }}" target="_blank"
                               class="p-2 sm:p-2.5 rounded-xl bg-green-600 hover:bg-green-500 transition-all duration-300 hover:scale-110 active:scale-95 shadow-lg hover:shadow-green-500/50">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L0 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                        </a>
                    @endif
                    @if($shop->facebook)
                        <a href="{{ $shop->facebook }}" target="_blank"
                               class="p-2 sm:p-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 transition-all duration-300 hover:scale-110 active:scale-95 shadow-lg hover:shadow-blue-500/50">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                        </a>
                    @endif
                </div>
                </div>
            </div>

            <!-- Mobile Contact Info -->
            <div class="sm:hidden pb-3 flex gap-3 text-xs overflow-x-auto">
                @if($shop->city)
                    <div class="flex items-center gap-1.5 text-neutral-400 whitespace-nowrap">
                        <svg class="w-3.5 h-3.5 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>{{ $shop->city }}</span>
                    </div>
                @endif
                @if($shop->phone)
                    <a href="tel:{{ $shop->phone }}" class="flex items-center gap-1.5 text-neutral-400 hover:text-white transition-colors whitespace-nowrap">
                        <svg class="w-3.5 h-3.5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <span>{{ $shop->phone }}</span>
                    </a>
                @endif
            </div>
        </div>
    </header>

    @if($orderSubmitted)
        <!-- Success State -->
        <div class="max-w-2xl mx-auto px-4 sm:px-6 py-16 sm:py-24">
            <div class="relative text-center p-8 sm:p-12 rounded-3xl bg-gradient-to-br from-white/10 to-white/5 border border-white/10 backdrop-blur-2xl shadow-2xl overflow-hidden">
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
                        შეკვეთა წარმატებით გაფორმდა!
                    </h2>

                    <p class="text-neutral-400 mb-3 text-sm sm:text-base font-medium">თქვენი შეკვეთის ნომერია</p>

                    <div class="inline-block px-6 py-3 rounded-2xl bg-gradient-to-br from-purple-500/20 to-pink-500/20 border border-purple-500/30 mb-6">
                        <p class="text-2xl sm:text-3xl font-mono font-black text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-400">
                            {{ $orderNumber }}
                        </p>
                    </div>

                    <p class="text-sm sm:text-base text-neutral-400 mb-8 max-w-md mx-auto leading-relaxed">
                        გმადლობთ შეკვეთისთვის! დაგიკავშირდებით ნომერზე <span class="font-semibold text-white">{{ $customerPhone }}</span> დეტალების დასადასტურებლად.
                    </p>

                    <button wire:click="$set('orderSubmitted', false)"
                            class="group relative overflow-hidden px-8 py-4 rounded-xl font-bold text-base transition-all duration-300 hover:scale-105 active:scale-95 shadow-lg">
                        <div class="absolute inset-0 bg-gradient-to-r from-purple-600 to-pink-600 bg-size-200 bg-pos-0 group-hover:bg-pos-100 transition-all duration-500"></div>
                        <div class="relative flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                            <span>სხვა შეკვეთის გაფორმება</span>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    @else
        <div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8">
                <!-- Filters Sidebar -->
                <div class="lg:col-span-3">
                    <div class="lg:sticky lg:top-28 space-y-5">
                        <!-- Dark/Light Mode Toggle -->
                        <div :class="darkMode ? 'bg-gradient-to-br from-white/10 to-white/5 border-white/10' : 'bg-gradient-to-br from-gray-100 to-gray-50 border-gray-200'"
                             class="rounded-2xl border backdrop-blur-xl p-4 transition-colors duration-300">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <template x-if="darkMode">
                                        <svg class="w-5 h-5 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                                        </svg>
                                    </template>
                                    <template x-if="!darkMode">
                                        <svg class="w-5 h-5 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                                        </svg>
                                    </template>
                                    <span :class="darkMode ? 'text-white' : 'text-gray-900'" class="font-bold text-sm transition-colors" x-text="darkMode ? 'მუქი რეჟიმი' : 'ღია რეჟიმი'"></span>
                                </div>
                                <button @click="darkMode = !darkMode" type="button"
                                        class="relative inline-flex h-7 w-12 items-center rounded-full transition-colors"
                                        :class="darkMode ? 'bg-purple-600' : 'bg-yellow-400'">
                                    <span class="inline-block h-5 w-5 transform rounded-full bg-white transition-transform shadow-lg"
                                          :class="darkMode ? 'translate-x-6' : 'translate-x-1'"></span>
                                </button>
                            </div>
                        </div>

                        <!-- Filters Card -->
                        <div :class="darkMode ? 'bg-gradient-to-br from-white/10 to-white/5 border-white/10' : 'bg-gradient-to-br from-gray-100 to-gray-50 border-gray-200'"
                             class="rounded-2xl border backdrop-blur-xl p-5 space-y-6 transition-colors duration-300">
                            <div class="flex items-center justify-between">
                                <h3 :class="darkMode ? 'text-white' : 'text-gray-900'" class="text-lg font-black flex items-center gap-2 transition-colors">
                                    <svg class="w-5 h-5 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                                    </svg>
                                    ფილტრები
                                </h3>
                                @if($search || count($categoryFilter) > 0 || $minPrice || $maxPrice || $sortBy !== 'newest')
                                    <button wire:click="clearFilters"
                                            class="text-xs font-semibold text-purple-400 hover:text-purple-300 transition-colors">
                                        გასუფთავება
                                    </button>
                                @endif
                            </div>

                            <!-- Price Range Filter -->
                            <div class="space-y-3">
                                <label :class="darkMode ? 'text-neutral-300' : 'text-gray-700'" class="block text-sm font-bold uppercase tracking-wider transition-colors">ფასის დიაპაზონი</label>
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label :class="darkMode ? 'text-neutral-400' : 'text-gray-600'" class="block text-xs mb-1 transition-colors">მინ ($)</label>
                                        <input type="number" wire:model.live.debounce.500ms="minPrice"
                                               placeholder="{{ number_format($priceRange['min'], 0) }}"
                                               min="{{ $priceRange['min'] }}"
                                               max="{{ $priceRange['max'] }}"
                                               :class="darkMode ? 'bg-white/5 border-white/10 text-white placeholder-neutral-600' : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400'"
                                               class="w-full px-3 py-2 text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all">
                                    </div>
                                    <div>
                                        <label :class="darkMode ? 'text-neutral-400' : 'text-gray-600'" class="block text-xs mb-1 transition-colors">მაქს ($)</label>
                                        <input type="number" wire:model.live.debounce.500ms="maxPrice"
                                               placeholder="{{ number_format($priceRange['max'], 0) }}"
                                               min="{{ $priceRange['min'] }}"
                                               max="{{ $priceRange['max'] }}"
                                               :class="darkMode ? 'bg-white/5 border-white/10 text-white placeholder-neutral-600' : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400'"
                                               class="w-full px-3 py-2 text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all">
                                        </div>
                                </div>
                                @if($minPrice || $maxPrice)
                                    <div class="text-xs text-purple-400 flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        დიაპაზონი: ${{ $minPrice ?? $priceRange['min'] }} - ${{ $maxPrice ?? $priceRange['max'] }}
                                </div>
                            @endif
                            </div>

                            <div class="h-px bg-gradient-to-r from-transparent via-white/20 to-transparent"></div>

                            <!-- Sort By -->
                            <div class="space-y-3">
                                <label :class="darkMode ? 'text-neutral-300' : 'text-gray-700'" class="block text-sm font-bold uppercase tracking-wider transition-colors">დალაგება</label>
                                <select wire:model.live="sortBy"
                                        :class="darkMode ? 'bg-white/5 border-white/10 text-white' : 'bg-white border-gray-300 text-gray-900'"
                                        class="w-full px-3 py-2.5 text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all font-medium">
                                    <option value="newest">ახალი პროდუქტები</option>
                                    <option value="oldest">ძველი პროდუქტები</option>
                                    <option value="price_low">ფასი: დაბალიდან მაღლამდე</option>
                                    <option value="price_high">ფასი: მაღლიდან დაბლამდე</option>
                                    <option value="name">სახელი: ა-დან ჰ-მდე</option>
                                </select>
                            </div>

                            @if($categories->isNotEmpty())
                                <div class="h-px bg-gradient-to-r from-transparent via-white/20 to-transparent"></div>

                                <!-- Categories -->
                                <div class="space-y-3">
                                    <label :class="darkMode ? 'text-neutral-300' : 'text-gray-700'" class="block text-sm font-bold uppercase tracking-wider transition-colors">კატეგორიები</label>
                                    <div class="space-y-2 max-h-48 overflow-y-auto">
                                        @foreach($categories as $category)
                                            <button wire:click="toggleCategory('{{ $category }}')" type="button"
                                                    :class="darkMode ? 'hover:bg-white/5' : 'hover:bg-gray-100'"
                                                    class="w-full flex items-center gap-3 px-3 py-2 rounded-lg transition-all group text-left">
                                                <div class="relative flex-shrink-0">
                                                    <div class="w-4 h-4 rounded border-2 transition-all
                                                                {{ in_array($category, $categoryFilter) ? 'bg-gradient-to-br from-purple-500 to-pink-500 border-purple-500' : '' }}"
                                                         :class="!{{ in_array($category, $categoryFilter) ? 'true' : 'false' }} && (darkMode ? 'border-white/20 group-hover:border-white/40' : 'border-gray-300 group-hover:border-gray-400')">
                                                        @if(in_array($category, $categoryFilter))
                                                            <svg class="w-full h-full text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                            </svg>
                                    @endif
                                                    </div>
                                                </div>
                                                <span :class="darkMode ? '{{ in_array($category, $categoryFilter) ? 'text-white' : 'text-neutral-300' }}' : '{{ in_array($category, $categoryFilter) ? 'text-gray-900' : 'text-gray-600' }}'"
                                                      class="flex-1 text-sm font-medium transition-colors">
                                                    {{ $category }}
                                                </span>
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Products -->
                <div class="lg:col-span-9 space-y-6">
                    <!-- Header -->
                    <div class="flex items-center justify-between">
                        <h1 :class="darkMode ? 'bg-gradient-to-r from-white via-white to-neutral-400' : 'bg-gradient-to-r from-gray-900 via-gray-800 to-gray-600'"
                            class="text-3xl sm:text-4xl font-black bg-clip-text text-transparent transition-all">
                            ჩვენი პროდუქტები
                        </h1>
                    </div>

                        <!-- Search and Filter Bar -->
                    <div class="space-y-4">
                            <div class="flex flex-col sm:flex-row gap-3">
                                <!-- Search Input -->
                            <div class="flex-1 relative group">
                                <svg :class="darkMode ? 'text-neutral-400' : 'text-gray-400'"
                                     class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 group-focus-within:text-purple-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                    <input type="text"
                                           wire:model.live.debounce.300ms="search"
                                       placeholder="მოძებნეთ პროდუქტები..."
                                       :class="darkMode ? 'bg-gradient-to-br from-white/10 to-white/5 border-white/10 text-white placeholder-neutral-500 hover:border-white/20' : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400 hover:border-gray-400'"
                                       class="w-full pl-12 pr-4 py-4 text-base border rounded-2xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all backdrop-blur-xl">
                                </div>

                            <!-- Category Multiselect Filter -->
                                @if($categories->isNotEmpty())
                                <div x-data="{ open: false }" @click.away="open = false" class="sm:w-72 relative">
                                    <button @click="open = !open" type="button"
                                            :class="darkMode ? 'bg-gradient-to-br from-white/10 to-white/5 border-white/10 text-white hover:border-white/20' : 'bg-white border-gray-300 text-gray-900 hover:border-gray-400'"
                                            class="w-full px-4 py-4 text-base border rounded-2xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all backdrop-blur-xl font-medium flex items-center justify-between gap-2">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-5 h-5 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                            </svg>
                                            <span>
                                                @if(count($categoryFilter) === 0)
                                                    ყველა კატეგორია
                                                @elseif(count($categoryFilter) === 1)
                                                    {{ $categoryFilter[0] }}
                                                @else
                                                    {{ count($categoryFilter) }} არჩეული
                                                @endif
                                            </span>
                                        </div>
                                        <svg class="w-5 h-5 transition-transform" :class="{ 'rotate-180': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </button>

                                    <!-- Dropdown Menu -->
                                    <div x-show="open"
                                         x-transition:enter="transition ease-out duration-200"
                                         x-transition:enter-start="opacity-0 scale-95"
                                         x-transition:enter-end="opacity-100 scale-100"
                                         x-transition:leave="transition ease-in duration-150"
                                         x-transition:leave-start="opacity-100 scale-100"
                                         x-transition:leave-end="opacity-0 scale-95"
                                         class="absolute z-50 w-full mt-2 rounded-2xl bg-gradient-to-br from-neutral-900 to-neutral-950 border border-white/10 backdrop-blur-2xl shadow-2xl shadow-black/50 overflow-hidden">
                                        <div class="max-h-64 overflow-y-auto p-2">
                                        @foreach($categories as $category)
                                                <button wire:click="toggleCategory('{{ $category }}')" type="button"
                                                        class="w-full flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 transition-all group">
                                                    <div class="relative flex-shrink-0">
                                                        <div class="w-5 h-5 rounded border-2 transition-all
                                                                    {{ in_array($category, $categoryFilter) ? 'bg-gradient-to-br from-purple-500 to-pink-500 border-purple-500' : 'border-white/20 group-hover:border-white/40' }}">
                                                            @if(in_array($category, $categoryFilter))
                                                                <svg class="w-full h-full text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                                                </svg>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <span class="flex-1 text-left font-medium {{ in_array($category, $categoryFilter) ? 'text-white' : 'text-neutral-300' }}">
                                                        {{ $category }}
                                                    </span>
                                                </button>
                                        @endforeach
                                        </div>
                                    </div>
                                </div>
                                @endif

                                <!-- Clear Filters Button -->
                            @if($search || count($categoryFilter) > 0)
                                    <button wire:click="clearFilters"
                                        class="sm:w-auto px-6 py-4 text-base rounded-2xl bg-gradient-to-br from-white/10 to-white/5 hover:from-white/15 hover:to-white/10 border border-white/10 hover:border-white/20 transition-all flex items-center justify-center gap-2 font-semibold backdrop-blur-xl group">
                                    <svg class="w-5 h-5 group-hover:rotate-90 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    <span>ფილტრების გასუფთავება</span>
                                    </button>
                                @endif
                            </div>

                            <!-- Active Filters Display -->
                        @if($search || count($categoryFilter) > 0)
                            <div class="flex flex-wrap gap-2">
                                    @if($search)
                                    <span class="group px-4 py-2 rounded-xl bg-gradient-to-r from-purple-500/20 to-pink-500/20 text-purple-300 border border-purple-500/30 flex items-center gap-2 text-sm font-semibold backdrop-blur-xl">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                        </svg>
                                        "{{ $search }}"
                                        <button wire:click="$set('search', '')" class="hover:text-white transition-colors hover:scale-110 active:scale-95">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                            </button>
                                        </span>
                                    @endif
                                @foreach($categoryFilter as $selectedCategory)
                                    <span class="group px-4 py-2 rounded-xl bg-gradient-to-r from-purple-500/20 to-pink-500/20 text-purple-300 border border-purple-500/30 flex items-center gap-2 text-sm font-semibold backdrop-blur-xl">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                        </svg>
                                        {{ $selectedCategory }}
                                        <button wire:click="toggleCategory('{{ $selectedCategory }}')" class="hover:text-white transition-all hover:scale-110 active:scale-95">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                            </button>
                                        </span>
                                @endforeach
                                </div>
                            @endif
                        </div>

                        @if($products->isEmpty())
                            <div class="text-center py-16 sm:py-24 rounded-3xl bg-gradient-to-br from-white/5 to-white/[0.02] border border-white/10 backdrop-blur-xl">
                                <div class="w-20 h-20 mx-auto mb-6 rounded-full bg-gradient-to-br from-purple-500/20 to-pink-500/20 flex items-center justify-center">
                                    <svg class="w-10 h-10 text-neutral-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                    </svg>
                                </div>
                                <p class="text-neutral-400 text-base sm:text-lg font-medium">პროდუქტები არ არის ხელმისაწვდომი</p>
                            </div>
                        @else
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
                            @foreach($products as $product)
                                <div :class="darkMode ? 'bg-gradient-to-br from-white/10 to-white/5 border-white/10 hover:border-white/20' : 'bg-white border-gray-200 hover:border-gray-300'"
                                     class="group relative rounded-2xl border overflow-hidden transition-all duration-300 hover:shadow-2xl hover:shadow-purple-500/10 hover:-translate-y-1 backdrop-blur-xl">
                                    <!-- Product Badge -->
                                    @if($product->category)
                                        <div class="absolute top-3 left-3 z-10">
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-black/60 backdrop-blur-md border border-white/20 text-white">
                                                {{ $product->category }}
                                            </span>
                                        </div>
                                    @endif

                                    <!-- Product Image -->
                                    @if($product->images && count($product->images) > 0)
                                        <div class="relative aspect-square overflow-hidden bg-neutral-900">
                                            <img src="{{ Storage::url($product->images[0]) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                        </div>
                                    @else
                                        <div class="aspect-square bg-gradient-to-br from-purple-900/30 via-neutral-900 to-pink-900/30 flex items-center justify-center relative overflow-hidden">
                                            <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-purple-500/10 via-transparent to-transparent"></div>
                                            <svg class="w-16 h-16 sm:w-20 sm:h-20 text-neutral-700 relative z-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                    @endif

                                    <!-- Product Info -->
                                    <div class="p-5">
                                        <h3 :class="darkMode ? 'text-white' : 'text-gray-900'"
                                            class="font-bold text-lg mb-2 line-clamp-1 group-hover:text-transparent group-hover:bg-clip-text group-hover:bg-gradient-to-r group-hover:from-purple-400 group-hover:to-pink-400 transition-all">
                                            {{ $product->name }}
                                        </h3>
                                        @if($product->description)
                                            <p :class="darkMode ? 'text-neutral-400' : 'text-gray-600'"
                                               class="text-sm mb-4 line-clamp-2 leading-relaxed transition-colors">{{ $product->description }}</p>
                                        @endif

                                        <!-- Price -->
                                        <div class="mb-4 flex items-baseline gap-2">
                                            <span class="text-3xl font-black text-transparent bg-clip-text bg-gradient-to-r from-purple-400 via-pink-400 to-purple-400">
                                                ${{ number_format($product->price, 2) }}
                                            </span>
                                        </div>

                                        <!-- Actions -->
                                        <div class="flex gap-2">
                                            <button wire:click="addToCart({{ $product->id }})"
                                                    class="flex-1 group/btn relative overflow-hidden px-4 py-3 rounded-xl font-bold text-sm transition-all duration-300 hover:scale-105 active:scale-95 shadow-lg hover:shadow-purple-500/50">
                                                <div class="absolute inset-0 bg-gradient-to-r from-purple-600 via-pink-600 to-purple-600 bg-size-200 bg-pos-0 group-hover/btn:bg-pos-100 transition-all duration-500"></div>
                                                <div class="relative flex items-center justify-center gap-2">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                                </svg>
                                                    <span>კალათში დამატება</span>
                                                </div>
                                            </button>
                                            <a href="{{ route('public.product', ['shop' => $shop->slug, 'product' => $product->slug]) }}"
                                               class="p-3 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 hover:border-white/30 transition-all duration-300 flex items-center justify-center hover:scale-110 active:scale-95 group/view">
                                                <svg class="w-5 h-5 group-hover/view:text-purple-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>

                                    <!-- Hover Effect Border -->
                                    <div class="absolute inset-0 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none">
                                        <div class="absolute inset-0 rounded-2xl bg-gradient-to-r from-purple-500/20 to-pink-500/20 blur"></div>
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
                </div>
            </div>
        </div>

        <!-- Cart Modal -->
        <div x-show="cartModalOpen"
             x-cloak
             @keydown.escape.window="cartModalOpen = false"
             class="fixed inset-0 z-[100] overflow-y-auto"
             style="display: none;">

            <!-- Backdrop -->
            <div x-show="cartModalOpen"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="cartModalOpen = false"
                 class="fixed inset-0 bg-black/90 backdrop-blur-md z-[100]">
            </div>

            <!-- Modal Content -->
            <div class="relative flex  items-center justify-center p-4 sm:p-6 lg:p-8 z-[101]">
                <div x-show="cartModalOpen"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 scale-90"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-90"
                     @click.stop
                     :class="darkMode ? 'bg-gradient-to-br from-slate-900 via-neutral-900 to-slate-900' : 'bg-gradient-to-br from-white via-gray-50 to-white'"
                     class="relative w-full max-w-5xl rounded-3xl shadow-2xl border backdrop-blur-xl overflow-hidden mx-4"
                     :class="darkMode ? 'border-white/10' : 'border-gray-200'">

                    <!-- Header -->
                    <div class="flex items-center justify-between p-6 sm:p-8 border-b"
                         :class="darkMode ? 'border-white/10' : 'border-gray-200'">
                        <div class="flex items-center gap-4">
                            <div class="p-3 rounded-xl bg-gradient-to-br from-purple-500/20 to-pink-500/20">
                                <svg class="w-7 h-7 sm:w-8 sm:h-8" :class="darkMode ? 'text-purple-400' : 'text-purple-600'" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                            </div>
                            <h3 class="text-2xl sm:text-3xl font-black bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">
                                საყიდლების კალათა
                            </h3>
                        </div>
                        <button @click="cartModalOpen = false"
                                type="button"
                                class="p-2 sm:p-3 rounded-xl transition-all duration-200 hover:scale-110 active:scale-95"
                                :class="darkMode ? 'hover:bg-white/10 text-neutral-400 hover:text-white' : 'hover:bg-gray-100 text-gray-600 hover:text-gray-900'">
                            <svg class="w-7 h-7 sm:w-8 sm:h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Cart Items -->
                    <div class="max-h-[60vh] overflow-y-auto p-6 sm:p-10">
                        @if(empty($cart))
                            <div class="text-center py-16 sm:py-20">
                                <div class="inline-flex p-6 rounded-full bg-gradient-to-br from-purple-500/10 to-pink-500/10 mb-6">
                                    <svg class="w-20 h-20 sm:w-24 sm:h-24" :class="darkMode ? 'text-neutral-600' : 'text-gray-400'" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                    </svg>
                                </div>
                                <p class="text-xl sm:text-2xl font-medium mb-3" :class="darkMode ? 'text-neutral-400' : 'text-gray-600'">თქვენი კალათა ცარიელია</p>
                                <p class="text-base sm:text-lg" :class="darkMode ? 'text-neutral-500' : 'text-gray-500'">დაამატეთ პროდუქტები კალათაში შესყიდვის დასაწყებად</p>
                            </div>
                        @else
                            <div class="space-y-6">
                                @php
                                    $allProducts = $shop->activeProducts;
                                    $cartItems = $allProducts->filter(fn($product) => isset($cart[$product->id]));
                                @endphp

                                @foreach($cartItems as $product)
                                    <div class="rounded-2xl p-6 transition-all duration-200 border"
                                         :class="darkMode ? 'bg-white/5 hover:bg-white/10 border-white/10' : 'bg-gray-50 hover:bg-gray-100 border-gray-200'">

                                        <!-- Product Image & Info Grid -->
                                        <div class="grid grid-cols-1 md:grid-cols-[auto_1fr] gap-6 mb-6">
                                            <!-- Product Image -->
                                            <div class="flex justify-center md:justify-start">
                                                @php
                                                    $images = is_string($product->images) ? json_decode($product->images, true) : $product->images;
                                                    $firstImage = is_array($images) && !empty($images) ? $images[0] : null;
                                                @endphp
                                                @if($firstImage)
                                                    <img src="{{ Storage::url($firstImage) }}"
                                                         alt="{{ $product->name }}"
                                                         class="w-32 h-32 md:w-40 md:h-40 object-cover rounded-2xl shadow-lg">
                                                @else
                                                    <div class="w-32 h-32 md:w-40 md:h-40 rounded-2xl flex items-center justify-center shadow-lg"
                                                         :class="darkMode ? 'bg-white/5' : 'bg-gray-200'">
                                                        <svg class="w-16 h-16" :class="darkMode ? 'text-neutral-600' : 'text-gray-400'" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                        </svg>
                                                    </div>
                                                @endif
                                            </div>

                                            <!-- Product Info -->
                                            <div class="flex flex-col justify-center">
                                                <div class="flex items-start justify-between mb-4">
                                                    <h4 class="font-bold text-2xl md:text-3xl"
                                                        :class="darkMode ? 'text-white' : 'text-gray-900'">
                                                        {{ $product->name }}
                                                    </h4>
                                                    <button wire:click="updateQuantity({{ $product->id }}, 0)"
                                                            type="button"
                                                            class="ml-4 p-2.5 rounded-xl transition-all duration-200 hover:scale-110 active:scale-95"
                                                            :class="darkMode ? 'hover:bg-red-500/20 text-red-400' : 'hover:bg-red-50 text-red-600'">
                                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                        </svg>
                                                    </button>
                                                </div>

                                                <p class="text-lg md:text-xl mb-4" :class="darkMode ? 'text-neutral-400' : 'text-gray-600'">
                                                    ფასი: <span class="font-semibold">${{ number_format($product->price, 2) }}</span>
                                                </p>

                                                <!-- Quantity Controls -->
                                                <div class="flex items-center gap-4">
                                                    <span class="text-base font-medium" :class="darkMode ? 'text-neutral-400' : 'text-gray-600'">რაოდენობა:</span>
                                                    <div class="flex items-center gap-3 p-2 rounded-xl" :class="darkMode ? 'bg-white/5' : 'bg-white shadow-sm'">
                                                        <button wire:click="removeFromCart({{ $product->id }})"
                                                                type="button"
                                                                class="w-12 h-12 rounded-lg flex items-center justify-center transition-all duration-200 hover:scale-110 active:scale-95"
                                                                :class="darkMode ? 'bg-white/10 hover:bg-white/20 text-white' : 'bg-gray-200 hover:bg-gray-300 text-gray-900'">
                                                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"/>
                                                            </svg>
                                                        </button>

                                                        <span class="w-16 text-center font-bold text-2xl"
                                                              :class="darkMode ? 'text-white' : 'text-gray-900'">
                                                            {{ $cart[$product->id]['quantity'] }}
                                                        </span>

                                                        <button wire:click="addToCart({{ $product->id }})"
                                                                type="button"
                                                                class="w-12 h-12 rounded-lg flex items-center justify-center transition-all duration-200 hover:scale-110 active:scale-95"
                                                                :class="darkMode ? 'bg-white/10 hover:bg-white/20 text-white' : 'bg-gray-200 hover:bg-gray-300 text-gray-900'">
                                                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Item Total -->
                                        <div class="pt-6 border-t flex items-center justify-between"
                                             :class="darkMode ? 'border-white/10' : 'border-gray-200'">
                                            <span class="text-lg font-medium" :class="darkMode ? 'text-neutral-400' : 'text-gray-600'">პროდუქტის ჯამი:</span>
                                            <p class="text-3xl font-black bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">
                                                ${{ number_format($product->price * $cart[$product->id]['quantity'], 2) }}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Checkout Form -->
                    @if(!empty($cart))
                        <div class="border-t p-8 sm:p-10" :class="darkMode ? 'border-white/10 bg-white/5' : 'border-gray-200 bg-gray-50'">
                            <!-- Total Amount -->
                            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mb-8 p-6 rounded-2xl"
                                 :class="darkMode ? 'bg-white/5' : 'bg-white shadow-sm'">
                                <span class="text-2xl sm:text-3xl font-bold" :class="darkMode ? 'text-neutral-300' : 'text-gray-700'">სრული თანხა:</span>
                                <span class="text-5xl sm:text-6xl font-black bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">
                                    ${{ number_format($this->cartTotal, 2) }}
                                </span>
                            </div>

                            <!-- Clear Cart Button -->
                            <div class="mb-6">
                                <button wire:click="clearCart" 
                                        type="button"
                                        class="w-full px-8 py-4 rounded-2xl font-bold text-base sm:text-lg transition-all duration-200 hover:scale-105 active:scale-95 shadow-lg"
                                        :class="darkMode ? 'bg-red-500/20 hover:bg-red-500/30 text-red-400 hover:shadow-red-500/20' : 'bg-red-50 hover:bg-red-100 text-red-600 hover:shadow-red-200'">
                                    🗑️ კალათის გასუფთავება
                                </button>
                            </div>

                            <!-- Checkout Form -->
                            <form wire:submit="submitOrder" class="space-y-6">
                                <div class="mb-6">
                                    <h3 class="text-2xl font-black bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent mb-6">
                                        მიწოდების ინფორმაცია
                                    </h3>
                                </div>

                                <div>
                                    <label class="block text-base sm:text-lg font-bold mb-3" :class="darkMode ? 'text-neutral-300' : 'text-gray-700'">სრული სახელი *</label>
                                    <input type="text" wire:model="customerName" placeholder="შეიყვანეთ თქვენი სრული სახელი" 
                                           class="w-full px-5 sm:px-6 py-4 sm:py-5 text-lg sm:text-xl border-2 rounded-2xl focus:outline-none focus:ring-4 focus:ring-purple-500/50 focus:border-purple-500 transition-all placeholder-neutral-500 backdrop-blur-xl font-medium @error('customerName') border-red-500/50 ring-4 ring-red-500/50 @enderror"
                                           :class="darkMode ? 'bg-white/10 border-white/10 hover:border-white/20 text-white' : 'bg-white border-gray-200 hover:border-gray-300 text-gray-900'">
                                    @error('customerName')<p class="mt-3 text-base text-red-400 flex items-center gap-2"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>{{ $message }}</p>@enderror
                                </div>

                                <div>
                                    <label class="block text-base sm:text-lg font-bold mb-3" :class="darkMode ? 'text-neutral-300' : 'text-gray-700'">ტელეფონის ნომერი *</label>
                                    <input type="tel" wire:model="customerPhone" placeholder="შეიყვანეთ ტელეფონის ნომერი" 
                                           class="w-full px-5 sm:px-6 py-4 sm:py-5 text-lg sm:text-xl border-2 rounded-2xl focus:outline-none focus:ring-4 focus:ring-purple-500/50 focus:border-purple-500 transition-all placeholder-neutral-500 backdrop-blur-xl font-medium @error('customerPhone') border-red-500/50 ring-4 ring-red-500/50 @enderror"
                                           :class="darkMode ? 'bg-white/10 border-white/10 hover:border-white/20 text-white' : 'bg-white border-gray-200 hover:border-gray-300 text-gray-900'">
                                    @error('customerPhone')<p class="mt-3 text-base text-red-400 flex items-center gap-2"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>{{ $message }}</p>@enderror
                                </div>

                                <div>
                                    <label class="block text-base sm:text-lg font-bold mb-3" :class="darkMode ? 'text-neutral-300' : 'text-gray-700'">მიწოდების მისამართი *</label>
                                    <textarea wire:model="customerAddress" placeholder="შეიყვანეთ მიწოდების სრული მისამართი" rows="4" 
                                              class="w-full px-5 sm:px-6 py-4 sm:py-5 text-lg sm:text-xl border-2 rounded-2xl focus:outline-none focus:ring-4 focus:ring-purple-500/50 focus:border-purple-500 transition-all placeholder-neutral-500 resize-none backdrop-blur-xl font-medium @error('customerAddress') border-red-500/50 ring-4 ring-red-500/50 @enderror"
                                              :class="darkMode ? 'bg-white/10 border-white/10 hover:border-white/20 text-white' : 'bg-white border-gray-200 hover:border-gray-300 text-gray-900'"></textarea>
                                    @error('customerAddress')<p class="mt-3 text-base text-red-400 flex items-center gap-2"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>{{ $message }}</p>@enderror
                                </div>

                                <div>
                                    <label class="block text-base sm:text-lg font-bold mb-3" :class="darkMode ? 'text-neutral-300' : 'text-gray-700'">დამატებითი ინსტრუქციები (არასავალდებულო)</label>
                                    <textarea wire:model="notes" placeholder="ნებისმიერი სპეციალური მოთხოვნა..." rows="3" 
                                              class="w-full px-5 sm:px-6 py-4 sm:py-5 text-lg sm:text-xl border-2 rounded-2xl focus:outline-none focus:ring-4 focus:ring-purple-500/50 focus:border-purple-500 transition-all placeholder-neutral-500 resize-none backdrop-blur-xl font-medium"
                                              :class="darkMode ? 'bg-white/10 border-white/10 hover:border-white/20 text-white' : 'bg-white border-gray-200 hover:border-gray-300 text-gray-900'"></textarea>
                                </div>

                                <button type="submit" 
                                        class="w-full group/submit relative overflow-hidden px-6 sm:px-8 py-5 sm:py-6 rounded-2xl font-bold text-xl sm:text-2xl transition-all duration-300 hover:scale-105 active:scale-95 shadow-2xl hover:shadow-purple-500/50 mt-8">
                                    <div class="absolute inset-0 bg-gradient-to-r from-purple-600 via-pink-600 to-purple-600 bg-size-200 bg-pos-0 group-hover/submit:bg-pos-100 transition-all duration-500"></div>
                                    <div class="relative flex items-center justify-center gap-3 sm:gap-4 text-white">
                                        <svg class="w-7 h-7 sm:w-8 sm:h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        <span>შეკვეთის გაფორმება</span>
                                        <svg class="w-6 h-6 sm:w-7 sm:h-7 group-hover/submit:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                        </svg>
                                    </div>
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
                </div>
            </div>
        </div>
    @endif
</div>
