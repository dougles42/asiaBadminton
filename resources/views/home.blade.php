@extends('layouts.app')

@section('title', 'World Badminton Federation - Official Home of Badminton')

@section('content')
<!-- Hero Section -->
<section class="relative min-h-[600px] flex items-center">
    <!-- Background Image -->
    <div class="absolute inset-0" aria-hidden="true">
        <img src="https://images.unsplash.com/photo-1521417531039-7bf0d6f2d0f0?q=80&w=2400&auto=format&fit=crop"
             alt="Badminton hero"
             class="h-full w-full object-cover">
        <div class="absolute inset-0 hero-gradient"></div>
    </div>

    <!-- Hero Content -->
    <div class="relative mx-auto max-w-7xl px-4 py-24">
        <div class="grid gap-8 md:grid-cols-2 items-center">
            <!-- Hero Text -->
            <div class="text-white">
                <div class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-sm font-medium mb-6">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2L2 7v10c0 5.55 3.84 9.74 9 11 5.16-1.26 9-5.45 9-11V7l-10-5z"/>
                    </svg>
                    Official BWF Site
                </div>

                <h1 class="text-5xl md:text-7xl font-black tracking-tight mb-6">
                    The Home of
                    <span class="block" style="color: var(--bwf-red);">World Badminton</span>
                </h1>

                <p class="text-xl text-white/90 mb-8 max-w-xl leading-relaxed">
                    Experience the fastest racquet sport in the world. Follow live scores, world rankings, and tournament highlights from the global badminton circuit.
                </p>

                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('rankings') }}" class="inline-flex items-center gap-2 rounded-full px-8 py-4 text-lg font-semibold text-white transition-all hover:scale-105" style="background: var(--bwf-red);">
                        Explore Rankings
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                    <a href="{{ route('videos') }}" class="inline-flex items-center gap-2 rounded-full border-2 border-white/30 bg-white/10 px-8 py-4 text-lg font-semibold text-white backdrop-blur transition-all hover:bg-white/20">
                        Watch Highlights
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M8 5v14l11-7z"/>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Live Scores Card -->
            <div class="mt-8 md:mt-0">
                <div class="rounded-3xl border border-white/20 bg-white/10 p-6 shadow-2xl backdrop-blur">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full" style="background: var(--bwf-red);">
                                <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-white">Live Scores</h3>
                        </div>
                        <a href="{{ route('events') }}" class="rounded-full bg-white px-4 py-2 text-sm font-medium text-black hover:bg-white/90 transition-colors">
                            All Matches
                        </a>
                    </div>

                    <!-- Live Ticker -->
                    <div class="space-y-4">
                        <div class="flex items-center justify-between rounded-xl bg-white/10 p-4">
                            <div>
                                <div class="text-sm font-medium text-white/80">World Tour Super 1000</div>
                                <div class="font-semibold text-white">Axelsen vs Ginting</div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm font-mono text-white">21-18, 12-14</div>
                                <div class="text-xs text-red-400 font-medium">LIVE</div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between rounded-xl bg-white/10 p-4">
                            <div>
                                <div class="text-sm font-medium text-white/80">World Championships</div>
                                <div class="font-semibold text-white">An Se Young vs Chen Yufei</div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm font-mono text-white">11-21, 21-19, 6-4</div>
                                <div class="text-xs text-green-400 font-medium">FINAL</div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between rounded-xl bg-white/10 p-4">
                            <div>
                                <div class="text-sm font-medium text-white/80">World Tour Finals</div>
                                <div class="font-semibold text-white">Ahsan/Setiawan vs Lee/Wang</div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm font-mono text-white">Game 1: 18-21</div>
                                <div class="text-xs text-yellow-400 font-medium">ONGOING</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick Stats Section -->
<section class="bg-white py-16">
    <div class="mx-auto max-w-7xl px-4">
        <div class="grid gap-8 md:grid-cols-4">
            <div class="text-center">
                <div class="text-4xl font-black mb-2" style="color: var(--bwf-red);">203</div>
                <div class="text-sm font-medium text-gray-600">Member Associations</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-black mb-2" style="color: var(--bwf-red);">1,000+</div>
                <div class="text-sm font-medium text-gray-600">Active Players</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-black mb-2" style="color: var(--bwf-red);">50+</div>
                <div class="text-sm font-medium text-gray-600">Annual Tournaments</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-black mb-2" style="color: var(--bwf-red);">5</div>
                <div class="text-sm font-medium text-gray-600">Olympic Disciplines</div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Rankings Preview -->
<section class="bg-gray-50 py-16">
    <div class="mx-auto max-w-7xl px-4">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-3xl font-bold text-gray-900">World Rankings</h2>
            <a href="{{ route('rankings') }}" class="inline-flex items-center gap-2 rounded-full bg-black px-6 py-3 text-sm font-medium text-white hover:bg-gray-800 transition-colors">
                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>
                </svg>
                Full Rankings
            </a>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            <!-- Men's Singles -->
            <div class="rounded-2xl bg-white p-6 shadow-sm border border-gray-100">
                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <div class="h-2 w-2 rounded-full" style="background: var(--bwf-red);"></div>
                    Men's Singles
                </h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-yellow-100 text-sm font-bold text-yellow-800">1</div>
                            <div>
                                <div class="font-medium">SHI Yu Qi</div>
                                <div class="text-xs text-gray-500">CHN</div>
                            </div>
                        </div>
                        <div class="text-sm font-mono text-gray-600">98,765</div>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 text-sm font-bold text-gray-800">2</div>
                            <div>
                                <div class="font-medium">Anders ANTONSEN</div>
                                <div class="text-xs text-gray-500">DEN</div>
                            </div>
                        </div>
                        <div class="text-sm font-mono text-gray-600">95,123</div>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-orange-100 text-sm font-bold text-orange-800">3</div>
                            <div>
                                <div class="font-medium">Kunlavut VITIDSARN</div>
                                <div class="text-xs text-gray-500">THA</div>
                            </div>
                        </div>
                        <div class="text-sm font-mono text-gray-600">93,450</div>
                    </div>
                </div>
            </div>

            <!-- Women's Singles -->
            <div class="rounded-2xl bg-white p-6 shadow-sm border border-gray-100">
                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <div class="h-2 w-2 rounded-full" style="background: var(--bwf-red);"></div>
                    Women's Singles
                </h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-yellow-100 text-sm font-bold text-yellow-800">1</div>
                            <div>
                                <div class="font-medium">An Se Young</div>
                                <div class="text-xs text-gray-500">KOR</div>
                            </div>
                        </div>
                        <div class="text-sm font-mono text-gray-600">100,120</div>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 text-sm font-bold text-gray-800">2</div>
                            <div>
                                <div class="font-medium">Chen Yufei</div>
                                <div class="text-xs text-gray-500">CHN</div>
                            </div>
                        </div>
                        <div class="text-sm font-mono text-gray-600">97,330</div>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-orange-100 text-sm font-bold text-orange-800">3</div>
                            <div>
                                <div class="font-medium">Akane Yamaguchi</div>
                                <div class="text-xs text-gray-500">JPN</div>
                            </div>
                        </div>
                        <div class="text-sm font-mono text-gray-600">95,200</div>
                    </div>
                </div>
            </div>

            <!-- Men's Doubles -->
            <div class="rounded-2xl bg-white p-6 shadow-sm border border-gray-100">
                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <div class="h-2 w-2 rounded-full" style="background: var(--bwf-red);"></div>
                    Men's Doubles
                </h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-yellow-100 text-sm font-bold text-yellow-800">1</div>
                            <div>
                                <div class="font-medium">Liang/Wang</div>
                                <div class="text-xs text-gray-500">CHN</div>
                            </div>
                        </div>
                        <div class="text-sm font-mono text-gray-600">100,010</div>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 text-sm font-bold text-gray-800">2</div>
                            <div>
                                <div class="font-medium">Alfian/Ardianto</div>
                                <div class="text-xs text-gray-500">INA</div>
                            </div>
                        </div>
                        <div class="text-sm font-mono text-gray-600">99,010</div>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-orange-100 text-sm font-bold text-orange-800">3</div>
                            <div>
                                <div class="font-medium">Astrup/Rasmussen</div>
                                <div class="text-xs text-gray-500">DEN</div>
                            </div>
                        </div>
                        <div class="text-sm font-mono text-gray-600">96,000</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Upcoming Events -->
<section class="bg-white py-16">
    <div class="mx-auto max-w-7xl px-4">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-3xl font-bold text-gray-900">Upcoming Events</h2>
            <a href="{{ route('events') }}" class="text-sm font-medium hover:underline" style="color: var(--bwf-red);">View All Events →</a>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            <div class="group overflow-hidden rounded-2xl bg-gradient-to-br from-red-500 to-red-600 p-6 text-white shadow-lg transition-transform hover:scale-105">
                <div class="mb-4">
                    <div class="inline-flex items-center gap-2 rounded-full bg-white/20 px-3 py-1 text-xs font-medium">
                        <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                        Super 1000
                    </div>
                </div>
                <h3 class="text-xl font-bold mb-2">Malaysia Open</h3>
                <p class="text-white/90 text-sm mb-4">Jan 10–15, 2026 • Kuala Lumpur</p>
                <div class="flex items-center gap-2 text-sm">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    Axiata Arena
                </div>
            </div>

            <div class="group overflow-hidden rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 p-6 text-white shadow-lg transition-transform hover:scale-105">
                <div class="mb-4">
                    <div class="inline-flex items-center gap-2 rounded-full bg-white/20 px-3 py-1 text-xs font-medium">
                        <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                        Super 1000
                    </div>
                </div>
                <h3 class="text-xl font-bold mb-2">All England Open</h3>
                <p class="text-white/90 text-sm mb-4">Mar 12–17, 2026 • Birmingham</p>
                <div class="flex items-center gap-2 text-sm">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    Utilita Arena
                </div>
            </div>

            <div class="group overflow-hidden rounded-2xl bg-gradient-to-br from-green-500 to-green-600 p-6 text-white shadow-lg transition-transform hover:scale-105">
                <div class="mb-4">
                    <div class="inline-flex items-center gap-2 rounded-full bg-white/20 px-3 py-1 text-xs font-medium">
                        <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                        Super 1000
                    </div>
                </div>
                <h3 class="text-xl font-bold mb-2">Indonesia Open</h3>
                <p class="text-white/90 text-sm mb-4">Jun 4–9, 2026 • Jakarta</p>
                <div class="flex items-center gap-2 text-sm">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    Istora Senayan
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter CTA -->
<section class="py-16" style="background: var(--bwf-red);">
    <div class="mx-auto max-w-7xl px-4">
        <div class="grid items-center gap-8 md:grid-cols-2">
            <div class="text-white">
                <h2 class="text-3xl font-bold mb-4">Stay in the Game</h2>
                <p class="text-white/90 text-lg">Get the latest badminton news, rankings updates, and exclusive content delivered to your inbox.</p>
            </div>
            <form class="flex gap-3">
                <input type="email" placeholder="Enter your email address" class="flex-1 rounded-full border-0 px-6 py-4 text-gray-900 placeholder-gray-500 focus:ring-2 focus:ring-white">
                <button type="submit" class="rounded-full bg-black px-8 py-4 font-semibold text-white hover:bg-gray-800 transition-colors">
                    Subscribe
                </button>
            </form>
        </div>
    </div>
</section>
@endsection
