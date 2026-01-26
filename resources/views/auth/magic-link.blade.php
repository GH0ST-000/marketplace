<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-neutral-950 text-white antialiased">
    <!-- Background -->
    <div class="fixed inset-0 -z-10">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-purple-900/20 via-neutral-950 to-neutral-950"></div>
    </div>

    <div class="flex min-h-full flex-col justify-center py-12 px-6 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <!-- Logo -->
            <div class="flex justify-center mb-8">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-purple-500 to-blue-500"></div>
            </div>
            
            <h2 class="text-center text-3xl font-bold tracking-tight mb-2">
                Sign in to your account
            </h2>
            <p class="text-center text-neutral-400">
                Enter your email to receive a magic link
            </p>
        </div>

        <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-md">
            <div class="bg-white/[0.03] backdrop-blur-xl border border-white/10 rounded-3xl px-8 py-10">
                @if (session('magic_link'))
                    <div class="mb-6 p-6 rounded-2xl bg-purple-500/10 border border-purple-500/20">
                        <div class="flex gap-3 mb-4">
                            <div class="flex-shrink-0">
                                <svg class="w-5 h-5 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm text-purple-300 font-semibold mb-2">Magic Link Generated (Testing Mode)</p>
                                <p class="text-xs text-purple-400 mb-3">Click the link below to sign in:</p>
                                <a href="{{ session('magic_link') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white text-neutral-950 text-sm font-medium hover:bg-neutral-100 transition-all">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                    </svg>
                                    Click here to sign in
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

                @if (session('status'))
                    <div class="mb-6 p-4 rounded-2xl bg-green-500/10 border border-green-500/20">
                        <div class="flex gap-3">
                            <div class="flex-shrink-0">
                                <svg class="w-5 h-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <p class="text-sm text-green-300">{{ session('status') }}</p>
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 p-4 rounded-2xl bg-red-500/10 border border-red-500/20">
                        <div class="flex gap-3">
                            <div class="flex-shrink-0">
                                <svg class="w-5 h-5 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <p class="text-sm text-red-300">{{ session('error') }}</p>
                        </div>
                    </div>
                @endif

                <form class="space-y-6" action="{{ route('magic-link.send') }}" method="POST">
                    @csrf
                    <div>
                        <label for="email" class="block text-sm font-medium mb-2">Email address</label>
                        <input 
                            id="email" 
                            name="email" 
                            type="email" 
                            autocomplete="email" 
                            required
                            class="block w-full px-4 py-3 bg-white/5 border border-white/10 rounded-2xl text-white placeholder-neutral-500 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all @error('email') border-red-500/50 @enderror"
                            value="{{ old('email') }}"
                            placeholder="you@example.com">
                        @error('email')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <button 
                        type="submit"
                        class="w-full px-4 py-3 bg-white text-neutral-950 font-medium rounded-2xl hover:bg-neutral-100 transition-all flex items-center justify-center gap-2 group">
                        Send magic link
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </button>
                </form>
            </div>

            <p class="mt-8 text-center text-sm text-neutral-500">
                No password required. We'll email you a secure login link.
            </p>
        </div>
    </div>
</body>
</html>
