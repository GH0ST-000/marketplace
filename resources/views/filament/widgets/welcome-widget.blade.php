@php
    $shop = $this->getShop();
@endphp

<x-filament-widgets::widget>
    <x-filament::section>
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                @if($shop->logo)
                    <div class="w-16 h-16 rounded-xl overflow-hidden bg-gray-100 dark:bg-gray-800">
                        <img src="{{ Storage::url($shop->logo) }}" alt="{{ $shop->name }}" class="w-full h-full object-cover">
                    </div>
                @else
                    <div class="w-16 h-16 rounded-xl bg-primary-100 dark:bg-primary-900 flex items-center justify-center">
                        <span class="text-2xl font-bold text-primary-600 dark:text-primary-400">
                            {{ substr($shop->name, 0, 2) }}
                        </span>
                    </div>
                @endif
                
                <div>
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Welcome</h2>
                    <p class="text-lg text-gray-600 dark:text-gray-400">{{ $shop->name }}</p>
                </div>
            </div>
            
            <a href="{{ route('filament.admin.auth.logout') }}" 
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
               class="flex items-center gap-2 px-4 py-2 text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                <span>Sign out</span>
            </a>
            
            <form id="logout-form" action="{{ route('filament.admin.auth.logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>

