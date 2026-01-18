<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Welcome | {{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:300,400,600,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            .bg-warm-mesh {
                background-color: #fff7ed;
                background-image: 
                    radial-gradient(at 0% 0%, rgba(251, 146, 60, 0.15) 0px, transparent 50%),
                    radial-gradient(at 100% 100%, rgba(255, 237, 213, 1) 0px, transparent 50%),
                    radial-gradient(at 100% 0%, rgba(251, 146, 60, 0.1) 0px, transparent 50%);
            }
            .glass-card {
                background: rgba(255, 255, 255, 0.7);
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
                border: 1px solid rgba(255, 255, 255, 0.3);
            }
            .floating {
                animation: floating 3s ease-in-out infinite;
            }
            @keyframes floating {
                0% { transform: translateY(0px); }
                50% { transform: translateY(-10px); }
                100% { transform: translateY(0px); }
            }
        </style>
    </head>
    <body class="antialiased font-sans bg-warm-mesh min-h-screen selection:bg-orange-500 selection:text-white">
        
        <nav class="fixed top-0 w-full z-50 px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <x-application-logo class="w-10 h-10 fill-current text-orange-600" />
                <span class="font-extrabold text-xl tracking-tight text-gray-800 uppercase">Brand</span>
            </div>

            <div class="flex items-center gap-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-5 py-2 rounded-full bg-orange-600 text-white font-semibold hover:bg-orange-700 transition shadow-lg shadow-orange-200">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 font-medium hover:text-orange-600 transition">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-5 py-2 rounded-full bg-white text-orange-600 border border-orange-100 font-semibold hover:bg-orange-50 transition shadow-sm">Get Started</a>
                        @endif
                    @endauth
                @endif
                
                <a href="{{ url('/') }}" class="ml-2 p-2 text-gray-400 hover:text-orange-600 transition" title="Close">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </a>
            </div>
        </nav>

        <main class="relative pt-32 pb-16 px-6 flex flex-col items-center justify-center text-center">
            <div class="floating mb-8">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-orange-100 text-orange-700 text-xs font-bold uppercase tracking-wider">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-orange-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-orange-500"></span>
                    </span>
                    New Version Available
                </div>
            </div>

            <h1 class="text-5xl md:text-7xl font-extrabold text-gray-900 leading-tight">
                Build something <br/> 
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-600 to-amber-500">extraordinary.</span>
            </h1>
            
            <p class="mt-6 max-w-2xl text-lg text-gray-600 leading-relaxed">
                Welcome to your new Laravel application. A sophisticated orange-themed interface designed for clarity, speed, and modern aesthetics.
            </p>

            <div class="mt-10 flex flex-col sm:flex-row gap-4">
                <a href="#explore" class="px-8 py-4 bg-orange-600 text-white rounded-2xl font-bold text-lg hover:bg-orange-700 transition transform hover:-translate-y-1 shadow-xl shadow-orange-200">
                    Explore Platform
                </a>
                <a href="https://laravel.com" class="px-8 py-4 bg-white text-gray-700 rounded-2xl font-bold text-lg hover:bg-gray-50 transition border border-orange-100 shadow-sm">
                    Documentation
                </a>
            </div>

            <div id="explore" class="mt-24 w-full max-w-5xl grid grid-cols-1 md:grid-cols-3 gap-8 text-left">
                <div class="glass-card p-8 rounded-3xl group hover:bg-white transition-colors">
                    <div class="w-12 h-12 bg-orange-500 text-white flex items-center justify-center rounded-2xl mb-6 shadow-lg shadow-orange-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Lightning Fast</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Optimized for performance with high-speed rendering and minimal latency.</p>
                </div>

                <div class="glass-card p-8 rounded-3xl group hover:bg-white transition-colors">
                    <div class="w-12 h-12 bg-orange-500 text-white flex items-center justify-center rounded-2xl mb-6 shadow-lg shadow-orange-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Secure by Default</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Built with enterprise-grade security protocols to keep your data safe.</p>
                </div>

                <div class="glass-card p-8 rounded-3xl group hover:bg-white transition-colors">
                    <div class="w-12 h-12 bg-orange-500 text-white flex items-center justify-center rounded-2xl mb-6 shadow-lg shadow-orange-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Modern UI</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">A stunning orange interface that provides an elite user experience.</p>
                </div>
            </div>
        </main>

        <footer class="mt-20 py-10 text-center border-t border-orange-100">
            <p class="text-gray-400 text-sm">
                &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </p>
        </footer>
    </body>
</html>