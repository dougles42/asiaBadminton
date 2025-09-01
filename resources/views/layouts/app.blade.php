<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'World Badminton Federation - Official Site')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --bwf-red: #D71920;
            --bwf-dark: #111111;
            --bwf-charcoal: #1A1A1A;
            --bwf-gray: #6B7280;
            --bwf-light: #F5F7FA;
            --bwf-white: #FFFFFF;
        }

        body {
            font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
        }

        .bwf-gradient {
            background: linear-gradient(135deg, var(--bwf-red) 0%, #B91C1C 100%);
        }

        .hero-gradient {
            background: linear-gradient(to bottom, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.4) 50%, rgba(0,0,0,0.8) 100%);
        }

        .animate-scroll {
            animation: scroll 30s linear infinite;
        }

        @keyframes scroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        .glass-effect {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-900">
    <!-- Navigation -->
    <header class="sticky top-0 z-50 border-b border-white/10 backdrop-blur supports-[backdrop-filter]:bg-black/50" style="background: rgba(0,0,0,0.9);">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3">
            <!-- Logo -->
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 rounded-tr-2xl rounded-bl-2xl bwf-gradient flex items-center justify-center">
                    <svg class="h-6 w-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2L2 7v10c0 5.55 3.84 9.74 9 11 5.16-1.26 9-5.45 9-11V7l-10-5z"/>
                    </svg>
                </div>
                <div>
                    <div class="font-bold text-lg text-white tracking-wide">WorldBadminton</div>
                    <div class="text-xs text-gray-300">Official Federation Site</div>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="hidden gap-8 md:flex">
                <a href="{{ route('home') }}" class="text-sm font-medium text-white/90 hover:text-white transition-colors">Home</a>
                <a href="{{ route('rankings') }}" class="text-sm font-medium text-white/90 hover:text-white transition-colors">Rankings</a>
                <a href="{{ route('events') }}" class="text-sm font-medium text-white/90 hover:text-white transition-colors">Events</a>
                <a href="{{ route('news') }}" class="text-sm font-medium text-white/90 hover:text-white transition-colors">News</a>
                <a href="{{ route('athletes') }}" class="text-sm font-medium text-white/90 hover:text-white transition-colors">Athletes</a>
                <a href="{{ route('videos') }}" class="text-sm font-medium text-white/90 hover:text-white transition-colors">Videos</a>
            </nav>

            <!-- Search & Actions -->
            <div class="flex items-center gap-3">
                <div class="hidden items-center gap-2 rounded-full bg-white/10 px-4 py-2 md:flex">
                    <svg class="h-4 w-4 text-white/70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <input class="w-40 bg-transparent text-sm text-white placeholder-white/50 focus:outline-none" placeholder="Search players, events">
                </div>
                <button class="rounded-full bg-white px-4 py-2 text-sm font-medium text-black hover:bg-white/90 transition-colors">Sign In</button>
                <button class="text-white md:hidden">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-black py-16 text-white">
        <div class="mx-auto max-w-7xl px-4">
            <div class="grid gap-8 md:grid-cols-4">
                <!-- Logo & Info -->
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="h-8 w-8 rounded-tr-2xl rounded-bl-2xl bwf-gradient"></div>
                        <span class="font-bold text-lg tracking-wide">WorldBadminton</span>
                    </div>
                    <p class="text-sm text-white/70 mb-4">The official governing body for world badminton, promoting excellence and inspiring the next generation of players.</p>
                    <p class="text-xs text-white/50">© {{ date('Y') }} World Badminton Federation. All rights reserved.</p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="mb-4 font-semibold text-white">Explore</h4>
                    <ul class="space-y-2 text-sm text-white/80">
                        <li><a href="{{ route('rankings') }}" class="hover:text-white transition-colors">World Rankings</a></li>
                        <li><a href="{{ route('events') }}" class="hover:text-white transition-colors">Tournament Calendar</a></li>
                        <li><a href="{{ route('news') }}" class="hover:text-white transition-colors">Latest News</a></li>
                        <li><a href="{{ route('athletes') }}" class="hover:text-white transition-colors">Player Profiles</a></li>
                        <li><a href="{{ route('videos') }}" class="hover:text-white transition-colors">Video Highlights</a></li>
                    </ul>
                </div>

                <!-- About -->
                <div>
                    <h4 class="mb-4 font-semibold text-white">Organization</h4>
                    <ul class="space-y-2 text-sm text-white/80">
                        <li><a href="#" class="hover:text-white transition-colors">About BWF</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Governance</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Anti-Doping</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Development</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Contact Us</a></li>
                    </ul>
                </div>

                <!-- Social & Newsletter -->
                <div>
                    <h4 class="mb-4 font-semibold text-white">Stay Connected</h4>
                    <div class="flex gap-3 mb-4">
                        <a href="#" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 hover:bg-white/20 transition-colors">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                        </a>
                        <a href="#" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 hover:bg-white/20 transition-colors">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.174-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.663.967-2.911 2.168-2.911 1.024 0 1.518.769 1.518 1.688 0 1.029-.653 2.567-.992 3.992-.285 1.193.6 2.165 1.775 2.165 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-4.869-5.008-4.869-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.741.099.12.112.225.085.345-.09.375-.293 1.199-.334 1.363-.053.225-.172.271-.402.165-1.495-.69-2.433-2.878-2.433-4.646 0-3.776 2.748-7.252 7.92-7.252 4.158 0 7.392 2.967 7.392 6.923 0 4.135-2.607 7.462-6.233 7.462-1.214 0-2.357-.629-2.75-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146C9.57 23.812 10.763 24.009 12.017 24.009c6.624 0 11.99-5.367 11.99-11.988C24.007 5.367 18.641.001.012.017 0z"/></svg>
                        </a>
                        <a href="#" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 hover:bg-white/20 transition-colors">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        </a>
                    </div>
                    <p class="text-xs text-white/70">Follow us for live updates, highlights, and behind-the-scenes content from the world of badminton.</p>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
