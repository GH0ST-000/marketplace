<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} - Order Management for Instagram Sellers</title>
            @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
<body class="bg-neutral-950 text-white antialiased">
    <!-- Gradient Background -->
    <div class="fixed inset-0 -z-10">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-purple-900/20 via-neutral-950 to-neutral-950"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_bottom_left,_var(--tw-gradient-stops))] from-blue-900/20 via-transparent to-transparent"></div>
    </div>

    <!-- Nav -->
    <nav class="fixed top-0 left-0 right-0 z-50 backdrop-blur-xl bg-neutral-950/70 border-b border-white/5">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-purple-500 to-blue-500"></div>
                    <span class="text-lg font-semibold">{{ config('app.name') }}</span>
                </div>
                <div class="flex items-center gap-6">
                    @auth
                        <a href="{{ url('/admin') }}" class="text-sm text-neutral-400 hover:text-white transition-colors">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm px-4 py-2 rounded-full bg-white/10 hover:bg-white/20 transition-all">Sign in</a>
                    @endauth
                </div>
            </div>
        </div>
                </nav>

    <!-- Hero -->
    <section class="pt-32 pb-20 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="max-w-3xl mx-auto text-center">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/5 border border-white/10 text-xs text-neutral-400 mb-8">
                    <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                    Built for Instagram sellers
                </div>
                <h1 class="text-6xl md:text-7xl font-bold tracking-tight mb-6">
                    Orders without
                    <span class="block bg-gradient-to-r from-purple-400 via-pink-400 to-blue-400 bg-clip-text text-transparent">the chaos</span>
                </h1>
                <p class="text-xl text-neutral-400 mb-10 leading-relaxed">
                    Stop losing orders in DMs. Professional order management designed for modern sellers.
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="{{ route('login') }}" class="group px-8 py-4 rounded-full bg-white text-neutral-950 font-medium hover:bg-neutral-100 transition-all inline-flex items-center gap-2">
                        Get started free
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                    </svg>
                                </a>
                    <a href="{{ route('demo') }}" class="px-8 py-4 rounded-full bg-white/5 hover:bg-white/10 font-medium transition-all">
                        View demo
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Bento Grid Features -->
    <section class="py-20 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Large feature -->
                <div class="md:col-span-2 md:row-span-2 p-8 rounded-3xl bg-gradient-to-br from-white/5 to-white/[0.02] border border-white/10 backdrop-blur-xl relative overflow-hidden group hover:border-white/20 transition-colors">
                    <div class="absolute inset-0 bg-gradient-to-br from-purple-500/10 via-transparent to-blue-500/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="relative">
                        <div class="w-12 h-12 rounded-2xl bg-white/10 flex items-center justify-center mb-6">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72m-13.5 8.65h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.75c0 .415.336.75.75.75z"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-semibold mb-3">Beautiful order pages</h3>
                        <p class="text-neutral-400 leading-relaxed">Share a link in your bio. Customers browse, add to cart, and order — all in one flow.</p>
                        <div class="mt-8 h-48 rounded-2xl bg-gradient-to-br from-purple-500/20 to-blue-500/20 border border-white/5"></div>
                    </div>
                </div>

                <!-- Small features -->
                <div class="p-6 rounded-3xl bg-white/[0.02] border border-white/10 backdrop-blur-xl hover:border-white/20 transition-colors">
                    <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3m0 0l.5 1.5m-.5-1.5h-9.5m0 0l-.5 1.5m.75-9l3-3 2.148 2.148A12.061 12.061 0 0116.5 7.605"/>
                                    </svg>
                    </div>
                    <h4 class="font-semibold mb-2">Dashboard</h4>
                    <p class="text-sm text-neutral-400">Manage orders in real-time</p>
                </div>

                <div class="p-6 rounded-3xl bg-white/[0.02] border border-white/10 backdrop-blur-xl hover:border-white/20 transition-colors">
                    <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                    </svg>
                    </div>
                    <h4 class="font-semibold mb-2">Notifications</h4>
                    <p class="text-sm text-neutral-400">Never miss an order</p>
                </div>

                <div class="md:col-span-3 p-8 rounded-3xl bg-gradient-to-br from-white/5 to-white/[0.02] border border-white/10 backdrop-blur-xl hover:border-white/20 transition-colors">
                    <div class="flex flex-col md:flex-row items-center gap-8">
                        <div class="flex-1">
                            <div class="w-12 h-12 rounded-2xl bg-white/10 flex items-center justify-center mb-6">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z"/>
                    </svg>
                            </div>
                            <h3 class="text-2xl font-semibold mb-3">Magic link authentication</h3>
                            <p class="text-neutral-400">No passwords. Just click a link in your email to sign in.</p>
                        </div>
                        <div class="w-full md:w-80 h-40 rounded-2xl bg-gradient-to-br from-green-500/20 to-emerald-500/20 border border-white/5"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats -->
    <section class="py-20 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="text-4xl font-bold mb-2">10+</div>
                    <div class="text-sm text-neutral-400">Active sellers</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold mb-2">200+</div>
                    <div class="text-sm text-neutral-400">Orders processed</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold mb-2">99%</div>
                    <div class="text-sm text-neutral-400">Uptime</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold mb-2">0</div>
                    <div class="text-sm text-neutral-400">Lost orders</div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-20 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-purple-500/10 via-transparent to-blue-500/10 border border-white/10 p-12 md:p-20 text-center">
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-purple-500/20 via-transparent to-transparent"></div>
                <div class="relative">
                    <h2 class="text-4xl md:text-5xl font-bold mb-6">Ready to start?</h2>
                    <p class="text-xl text-neutral-400 mb-10 max-w-2xl mx-auto">Join sellers who are growing their business with professional order management.</p>
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-8 py-4 rounded-full bg-white text-neutral-950 font-medium hover:bg-neutral-100 transition-all">
                        Get started free
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-white/5 py-12 px-6">
        <div class="max-w-7xl mx-auto text-center">
            <p class="text-sm text-neutral-500">&copy; {{ date('Y') }} {{ config('app.name') }}. Built with Laravel.</p>
        </div>
    </footer>
    </body>
</html>
