@extends('layouts.app')

@section('title', 'Badminton Asia Athletes - Asia\'s Best Badminton Players')

@section('content')
<!-- Hero Section -->
<section class="relative py-20" style="background: linear-gradient(135deg, var(--bwf-red) 0%, #c41e3a 100%);">
    <div class="mx-auto max-w-7xl px-4">
        <div class="text-center text-white">
            <h1 class="text-5xl font-black mb-4">Asia's Elite Athletes</h1>
            <p class="text-xl text-white/90 max-w-2xl mx-auto">
                Discover the extraordinary athletes who dominate Asian badminton. From Asia Championships winners to Olympic medalists, meet the players who continue Asia's legacy as the powerhouse of world badminton. <mcreference link="https://badmintonasia.org/" index="1">1</mcreference>
            </p>
        </div>
    </div>
</section>

<!-- Player Categories -->
<section class="bg-white border-b border-gray-200 sticky top-16 z-40">
    <div class="mx-auto max-w-7xl px-4">
        <nav class="flex space-x-8 overflow-x-auto py-4" id="athlete-nav">
            <button class="athlete-tab-btn active whitespace-nowrap rounded-full px-6 py-3 text-sm font-semibold transition-all" data-tab="all">
                All Athletes
            </button>
            <button class="athlete-tab-btn whitespace-nowrap rounded-full px-6 py-3 text-sm font-semibold transition-all" data-tab="mens-singles">
                Men's Singles
            </button>
            <button class="athlete-tab-btn whitespace-nowrap rounded-full px-6 py-3 text-sm font-semibold transition-all" data-tab="womens-singles">
                Women's Singles
            </button>
            <button class="athlete-tab-btn whitespace-nowrap rounded-full px-6 py-3 text-sm font-semibold transition-all" data-tab="mens-doubles">
                Men's Doubles
            </button>
            <button class="athlete-tab-btn whitespace-nowrap rounded-full px-6 py-3 text-sm font-semibold transition-all" data-tab="womens-doubles">
                Women's Doubles
            </button>
            <button class="athlete-tab-btn whitespace-nowrap rounded-full px-6 py-3 text-sm font-semibold transition-all" data-tab="mixed-doubles">
                Mixed Doubles
            </button>
        </nav>
    </div>
</section>

<!-- Featured Athletes -->
<section class="bg-gray-50 py-12">
    <div class="mx-auto max-w-7xl px-4">
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Featured Asian Athletes</h2>
            <p class="text-gray-600">Asia Championships winners and regional champions leading the world rankings <mcreference link="https://en.wikipedia.org/wiki/Badminton_Asia_Championships" index="3">3</mcreference></p>
        </div>

        <div class="grid gap-8 lg:grid-cols-3">
            <!-- Featured Athlete 1 -->
            <div class="group relative overflow-hidden rounded-2xl bg-white shadow-lg hover:shadow-xl transition-all">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?q=80&w=600&auto=format&fit=crop"
                         alt="Viktor Axelsen"
                         class="h-80 w-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>

                    <!-- Ranking Badge -->
                    <div class="absolute top-4 left-4">
                        <div class="flex items-center gap-2 rounded-full bg-yellow-500 px-3 py-1 text-sm font-bold text-black">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                            #1 World
                        </div>
                    </div>

                    <!-- Country Flag -->
                    <div class="absolute top-4 right-4">
                        <div class="rounded-full bg-white/20 backdrop-blur p-2">
                            <span class="text-2xl">🇯🇵</span>
                        </div>
                    </div>

                    <!-- Player Info -->
                    <div class="absolute bottom-0 left-0 right-0 p-6">
                        <h3 class="text-2xl font-bold text-white mb-1">Kento Momota</h3>
                        <p class="text-white/90 text-sm mb-3">Men's Singles • Japan</p>

                        <div class="flex items-center gap-4 text-white/80 text-sm mb-4">
                            <div class="flex items-center gap-1">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                </svg>
                                <span>Asia Champion</span>
                            </div>
                            <div class="flex items-center gap-1">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                </svg>
                                <span>Former World #1</span>
                            </div>
                        </div>

                        <button class="w-full rounded-full bg-white/20 backdrop-blur border border-white/30 py-3 text-white font-semibold hover:bg-white/30 transition-all">
                            View Profile
                        </button>
                    </div>
                </div>
            </div>

            <!-- Featured Athlete 2 -->
            <div class="group relative overflow-hidden rounded-2xl bg-white shadow-lg hover:shadow-xl transition-all">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1521417531039-7bf0d6f2d0f0?q=80&w=600&auto=format&fit=crop"
                         alt="An Se Young"
                         class="h-80 w-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>

                    <!-- Ranking Badge -->
                    <div class="absolute top-4 left-4">
                        <div class="flex items-center gap-2 rounded-full bg-yellow-500 px-3 py-1 text-sm font-bold text-black">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                            #1 World
                        </div>
                    </div>

                    <!-- Country Flag -->
                    <div class="absolute top-4 right-4">
                        <div class="rounded-full bg-white/20 backdrop-blur p-2">
                            <span class="text-2xl">🇰🇷</span>
                        </div>
                    </div>

                    <!-- Player Info -->
                    <div class="absolute bottom-0 left-0 right-0 p-6">
                        <h3 class="text-2xl font-bold text-white mb-1">An Se Young</h3>
                        <p class="text-white/90 text-sm mb-3">Women's Singles • South Korea</p>

                        <div class="flex items-center gap-4 text-white/80 text-sm mb-4">
                            <div class="flex items-center gap-1">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                </svg>
                                <span>Asia Champion</span>
                            </div>
                            <div class="flex items-center gap-1">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                </svg>
                                <span>World #1</span>
                            </div>
                        </div>

                        <button class="w-full rounded-full bg-white/20 backdrop-blur border border-white/30 py-3 text-white font-semibold hover:bg-white/30 transition-all">
                            View Profile
                        </button>
                    </div>
                </div>
            </div>

            <!-- Featured Athlete 3 -->
            <div class="group relative overflow-hidden rounded-2xl bg-white shadow-lg hover:shadow-xl transition-all">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?q=80&w=600&auto=format&fit=crop"
                         alt="Fajar Alfian / Muhammad Rian Ardianto"
                         class="h-80 w-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>

                    <!-- Ranking Badge -->
                    <div class="absolute top-4 left-4">
                        <div class="flex items-center gap-2 rounded-full bg-yellow-500 px-3 py-1 text-sm font-bold text-black">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                            #1 World
                        </div>
                    </div>

                    <!-- Country Flag -->
                    <div class="absolute top-4 right-4">
                        <div class="rounded-full bg-white/20 backdrop-blur p-2">
                            <span class="text-2xl">🇮🇩</span>
                        </div>
                    </div>

                    <!-- Player Info -->
                    <div class="absolute bottom-0 left-0 right-0 p-6">
                        <h3 class="text-2xl font-bold text-white mb-1">Fajar / Rian</h3>
                        <p class="text-white/90 text-sm mb-3">Men's Doubles • Indonesia</p>

                        <div class="flex items-center gap-4 text-white/80 text-sm mb-4">
                            <div class="flex items-center gap-1">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                </svg>
                                <span>Asia Champions</span>
                            </div>
                            <div class="flex items-center gap-1">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                </svg>
                                <span>World #1 Pair</span>
                            </div>
                        </div>

                        <button class="w-full rounded-full bg-white/20 backdrop-blur border border-white/30 py-3 text-white font-semibold hover:bg-white/30 transition-all">
                            View Profile
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Athletes Grid -->
<section class="bg-white py-12">
    <div class="mx-auto max-w-7xl px-4">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-3xl font-bold text-gray-900">All Athletes</h2>
            <div class="flex items-center gap-4">
                <select class="rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-red-500 focus:ring-red-500">
                    <option>Sort by Ranking</option>
                    <option>Sort by Name</option>
                    <option>Sort by Country</option>
                    <option>Sort by Age</option>
                </select>
                <div class="flex items-center gap-2">
                    <button class="rounded-lg border border-gray-300 p-2 hover:bg-gray-50">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                        </svg>
                    </button>
                    <button class="rounded-lg border border-gray-300 p-2 hover:bg-gray-50">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            <!-- Athlete Card 1 -->
            <div class="group overflow-hidden rounded-xl bg-white shadow-sm border border-gray-100 hover:shadow-lg transition-all">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?q=80&w=400&auto=format&fit=crop"
                         alt="Kento Momota"
                         class="h-48 w-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute top-3 left-3">
                        <span class="inline-flex items-center rounded-full bg-blue-500 px-2 py-1 text-xs font-medium text-white">
                            #2
                        </span>
                    </div>
                    <div class="absolute top-3 right-3">
                        <span class="text-lg">🇯🇵</span>
                    </div>
                </div>

                <div class="p-4">
                    <h3 class="font-semibold text-gray-900 mb-1">Kento Momota</h3>
                    <p class="text-sm text-gray-600 mb-3">Men's Singles • Japan</p>

                    <div class="space-y-2 mb-4">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">World Ranking</span>
                            <span class="font-medium">#2</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Age</span>
                            <span class="font-medium">30</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Titles</span>
                            <span class="font-medium">11</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 mb-3">
                        <div class="flex items-center gap-1 text-xs text-yellow-600">
                            <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                            <span>Asia Champion</span>
                        </div>
                    </div>

                    <button class="w-full rounded-lg border border-gray-300 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        View Profile
                    </button>
                </div>
            </div>

            <!-- Athlete Card 2 -->
            <div class="group overflow-hidden rounded-xl bg-white shadow-sm border border-gray-100 hover:shadow-lg transition-all">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1521417531039-7bf0d6f2d0f0?q=80&w=400&auto=format&fit=crop"
                         alt="Chen Yufei"
                         class="h-48 w-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute top-3 left-3">
                        <span class="inline-flex items-center rounded-full bg-blue-500 px-2 py-1 text-xs font-medium text-white">
                            #2
                        </span>
                    </div>
                    <div class="absolute top-3 right-3">
                        <span class="text-lg">🇨🇳</span>
                    </div>
                </div>

                <div class="p-4">
                    <h3 class="font-semibold text-gray-900 mb-1">Chen Yufei</h3>
                    <p class="text-sm text-gray-600 mb-3">Women's Singles • China</p>

                    <div class="space-y-2 mb-4">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">World Ranking</span>
                            <span class="font-medium">#2</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Age</span>
                            <span class="font-medium">27</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Titles</span>
                            <span class="font-medium">8</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 mb-3">
                        <div class="flex items-center gap-1 text-xs text-yellow-600">
                            <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                            </svg>
                            <span>Asia Champion</span>
                        </div>
                    </div>

                    <button class="w-full rounded-lg border border-gray-300 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        View Profile
                    </button>
                </div>
            </div>

            <!-- Athlete Card 3 -->
            <div class="group overflow-hidden rounded-xl bg-white shadow-sm border border-gray-100 hover:shadow-lg transition-all">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?q=80&w=400&auto=format&fit=crop"
                         alt="Anthony Ginting"
                         class="h-48 w-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute top-3 left-3">
                        <span class="inline-flex items-center rounded-full bg-green-500 px-2 py-1 text-xs font-medium text-white">
                            #3
                        </span>
                    </div>
                    <div class="absolute top-3 right-3">
                        <span class="text-lg">🇮🇩</span>
                    </div>
                </div>

                <div class="p-4">
                    <h3 class="font-semibold text-gray-900 mb-1">Anthony Ginting</h3>
                    <p class="text-sm text-gray-600 mb-3">Men's Singles • Indonesia</p>

                    <div class="space-y-2 mb-4">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">World Ranking</span>
                            <span class="font-medium">#3</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Age</span>
                            <span class="font-medium">28</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Titles</span>
                            <span class="font-medium">6</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 mb-3">
                        <div class="flex items-center gap-1 text-xs text-orange-600">
                            <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                            </svg>
                            <span>Olympic Bronze</span>
                        </div>
                    </div>

                    <button class="w-full rounded-lg border border-gray-300 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        View Profile
                    </button>
                </div>
            </div>

            <!-- Athlete Card 4 -->
            <div class="group overflow-hidden rounded-xl bg-white shadow-sm border border-gray-100 hover:shadow-lg transition-all">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?q=80&w=400&auto=format&fit=crop"
                         alt="Carolina Marin"
                         class="h-48 w-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute top-3 left-3">
                        <span class="inline-flex items-center rounded-full bg-green-500 px-2 py-1 text-xs font-medium text-white">
                            #3
                        </span>
                    </div>
                    <div class="absolute top-3 right-3">
                        <span class="text-lg">🇹🇼</span>
                    </div>
                </div>

                <div class="p-4">
                    <h3 class="font-semibold text-gray-900 mb-1">Tai Tzu-ying</h3>
                    <p class="text-sm text-gray-600 mb-3">Women's Singles • Taiwan</p>

                    <div class="space-y-2 mb-4">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">World Ranking</span>
                            <span class="font-medium">#3</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Age</span>
                            <span class="font-medium">31</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Titles</span>
                            <span class="font-medium">9</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 mb-3">
                        <div class="flex items-center gap-1 text-xs text-yellow-600">
                            <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                            </svg>
                            <span>Asia Champion</span>
                        </div>
                    </div>

                    <button class="w-full rounded-lg border border-gray-300 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        View Profile
                    </button>
                </div>
            </div>

            <!-- Athlete Card 5 -->
            <div class="group overflow-hidden rounded-xl bg-white shadow-sm border border-gray-100 hover:shadow-lg transition-all">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1521417531039-7bf0d6f2d0f0?q=80&w=400&auto=format&fit=crop"
                         alt="Greysia Polii / Apriyani Rahayu"
                         class="h-48 w-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute top-3 left-3">
                        <span class="inline-flex items-center rounded-full bg-yellow-500 px-2 py-1 text-xs font-medium text-black">
                            #1
                        </span>
                    </div>
                    <div class="absolute top-3 right-3">
                        <span class="text-lg">🇮🇩</span>
                    </div>
                </div>

                <div class="p-4">
                    <h3 class="font-semibold text-gray-900 mb-1">Greysia / Apriyani</h3>
                    <p class="text-sm text-gray-600 mb-3">Women's Doubles • Indonesia</p>

                    <div class="space-y-2 mb-4">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">World Ranking</span>
                            <span class="font-medium">#1</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Partnership</span>
                            <span class="font-medium">5 years</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Titles</span>
                            <span class="font-medium">12</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 mb-3">
                        <div class="flex items-center gap-1 text-xs text-yellow-600">
                            <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                            </svg>
                            <span>Asia Champions</span>
                        </div>
                    </div>

                    <button class="w-full rounded-lg border border-gray-300 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        View Profile
                    </button>
                </div>
            </div>

            <!-- Athlete Card 6 -->
            <div class="group overflow-hidden rounded-xl bg-white shadow-sm border border-gray-100 hover:shadow-lg transition-all">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?q=80&w=400&auto=format&fit=crop"
                         alt="Dechapol Puavaranukroh / Sapsiree Taerattanachai"
                         class="h-48 w-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute top-3 left-3">
                        <span class="inline-flex items-center rounded-full bg-yellow-500 px-2 py-1 text-xs font-medium text-black">
                            #1
                        </span>
                    </div>
                    <div class="absolute top-3 right-3">
                        <span class="text-lg">🇹🇭</span>
                    </div>
                </div>

                <div class="p-4">
                    <h3 class="font-semibold text-gray-900 mb-1">Dechapol / Sapsiree</h3>
                    <p class="text-sm text-gray-600 mb-3">Mixed Doubles • Thailand</p>

                    <div class="space-y-2 mb-4">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">World Ranking</span>
                            <span class="font-medium">#1</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Partnership</span>
                            <span class="font-medium">6 years</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Titles</span>
                            <span class="font-medium">15</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 mb-3">
                        <div class="flex items-center gap-1 text-xs text-yellow-600">
                            <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                            <span>Asia Champions</span>
                        </div>
                    </div>

                    <button class="w-full rounded-lg border border-gray-300 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        View Profile
                    </button>
                </div>
            </div>

            <!-- Athlete Card 7 -->
            <div class="group overflow-hidden rounded-xl bg-white shadow-sm border border-gray-100 hover:shadow-lg transition-all">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?q=80&w=400&auto=format&fit=crop"
                         alt="Loh Kean Yew"
                         class="h-48 w-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute top-3 left-3">
                        <span class="inline-flex items-center rounded-full bg-purple-500 px-2 py-1 text-xs font-medium text-white">
                            #4
                        </span>
                    </div>
                    <div class="absolute top-3 right-3">
                        <span class="text-lg">🇸🇬</span>
                    </div>
                </div>

                <div class="p-4">
                    <h3 class="font-semibold text-gray-900 mb-1">Loh Kean Yew</h3>
                    <p class="text-sm text-gray-600 mb-3">Men's Singles • Singapore</p>

                    <div class="space-y-2 mb-4">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">World Ranking</span>
                            <span class="font-medium">#4</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Age</span>
                            <span class="font-medium">27</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Titles</span>
                            <span class="font-medium">4</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 mb-3">
                        <div class="flex items-center gap-1 text-xs text-yellow-600">
                            <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                            <span>World Champion</span>
                        </div>
                    </div>

                    <button class="w-full rounded-lg border border-gray-300 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        View Profile
                    </button>
                </div>
            </div>

            <!-- Athlete Card 8 -->
            <div class="group overflow-hidden rounded-xl bg-white shadow-sm border border-gray-100 hover:shadow-lg transition-all">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1521417531039-7bf0d6f2d0f0?q=80&w=400&auto=format&fit=crop"
                         alt="Tai Tzu Ying"
                         class="h-48 w-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute top-3 left-3">
                        <span class="inline-flex items-center rounded-full bg-purple-500 px-2 py-1 text-xs font-medium text-white">
                            #4
                        </span>
                    </div>
                    <div class="absolute top-3 right-3">
                        <span class="text-lg">🇹🇼</span>
                    </div>
                </div>

                <div class="p-4">
                    <h3 class="font-semibold text-gray-900 mb-1">Tai Tzu Ying</h3>
                    <p class="text-sm text-gray-600 mb-3">Women's Singles • Chinese Taipei</p>

                    <div class="space-y-2 mb-4">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">World Ranking</span>
                            <span class="font-medium">#4</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Age</span>
                            <span class="font-medium">30</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Titles</span>
                            <span class="font-medium">13</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 mb-3">
                        <div class="flex items-center gap-1 text-xs text-gray-600">
                            <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                            </svg>
                            <span>Asia Champion</span>
                        </div>
                    </div>

                    <button class="w-full rounded-lg border border-gray-300 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        View Profile
                    </button>
                </div>
            </div>
        </div>

        <div class="mt-12 text-center">
            <button class="rounded-full border border-gray-300 bg-white px-8 py-4 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                Load More Athletes
            </button>
        </div>
    </div>
</section>

<!-- Rising Stars -->
<section class="bg-gray-50 py-12">
    <div class="mx-auto max-w-7xl px-4">
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Asian Rising Stars</h2>
            <p class="text-gray-600">The next generation of Asian badminton champions making their mark on the world stage <mcreference link="https://en.wikipedia.org/wiki/Badminton_Asia" index="4">4</mcreference></p>
        </div>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
            <!-- Rising Star 1 -->
            <div class="group overflow-hidden rounded-xl bg-white shadow-sm border border-gray-100 hover:shadow-lg transition-all">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?q=80&w=400&auto=format&fit=crop"
                         alt="Kunlavut Vitidsarn"
                         class="h-40 w-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute top-3 left-3">
                        <span class="inline-flex items-center rounded-full bg-gradient-to-r from-pink-500 to-purple-500 px-2 py-1 text-xs font-medium text-white">
                            Rising Star
                        </span>
                    </div>
                    <div class="absolute top-3 right-3">
                        <span class="text-lg">🇹🇭</span>
                    </div>
                </div>

                <div class="p-4">
                    <h3 class="font-semibold text-gray-900 mb-1">Kunlavut Vitidsarn</h3>
                    <p class="text-sm text-gray-600 mb-2">Men's Singles • Thailand</p>
                    <p class="text-xs text-gray-500 mb-3">Age: 22 • Ranking: #6</p>

                    <div class="flex items-center gap-1 text-xs text-green-600 mb-3">
                        <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M7 14l3-3 3 3 5-5-1.41-1.41L12 12.17 9 9.17 4.59 13.59 7 14z"/>
                        </svg>
                        <span>↑ 4 positions this year</span>
                    </div>

                    <button class="w-full rounded-lg py-2 text-xs font-medium text-white transition-colors" style="background: var(--bwf-red);">
                        Follow Journey
                    </button>
                </div>
            </div>

            <!-- Rising Star 2 -->
            <div class="group overflow-hidden rounded-xl bg-white shadow-sm border border-gray-100 hover:shadow-lg transition-all">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1521417531039-7bf0d6f2d0f0?q=80&w=400&auto=format&fit=crop"
                         alt="Akane Yamaguchi"
                         class="h-40 w-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute top-3 left-3">
                        <span class="inline-flex items-center rounded-full bg-gradient-to-r from-pink-500 to-purple-500 px-2 py-1 text-xs font-medium text-white">
                            Rising Star
                        </span>
                    </div>
                    <div class="absolute top-3 right-3">
                        <span class="text-lg">🇯🇵</span>
                    </div>
                </div>

                <div class="p-4">
                    <h3 class="font-semibold text-gray-900 mb-1">Akane Yamaguchi</h3>
                    <p class="text-sm text-gray-600 mb-2">Women's Singles • Japan</p>
                    <p class="text-xs text-gray-500 mb-3">Age: 27 • Ranking: #5</p>

                    <div class="flex items-center gap-1 text-xs text-green-600 mb-3">
                        <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M7 14l3-3 3 3 5-5-1.41-1.41L12 12.17 9 9.17 4.59 13.59 7 14z"/>
                        </svg>
                        <span>↑ 2 positions this year</span>
                    </div>

                    <button class="w-full rounded-lg py-2 text-xs font-medium text-white transition-colors" style="background: var(--bwf-red);">
                        Follow Journey
                    </button>
                </div>
            </div>

            <!-- Rising Star 3 -->
            <div class="group overflow-hidden rounded-xl bg-white shadow-sm border border-gray-100 hover:shadow-lg transition-all">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?q=80&w=400&auto=format&fit=crop"
                         alt="Lakshya Sen"
                         class="h-40 w-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute top-3 left-3">
                        <span class="inline-flex items-center rounded-full bg-gradient-to-r from-pink-500 to-purple-500 px-2 py-1 text-xs font-medium text-white">
                            Rising Star
                        </span>
                    </div>
                    <div class="absolute top-3 right-3">
                        <span class="text-lg">🇮🇳</span>
                    </div>
                </div>

                <div class="p-4">
                    <h3 class="font-semibold text-gray-900 mb-1">Lakshya Sen</h3>
                    <p class="text-sm text-gray-600 mb-2">Men's Singles • India</p>
                    <p class="text-xs text-gray-500 mb-3">Age: 23 • Ranking: #12</p>

                    <div class="flex items-center gap-1 text-xs text-green-600 mb-3">
                        <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M7 14l3-3 3 3 5-5-1.41-1.41L12 12.17 9 9.17 4.59 13.59 7 14z"/>
                        </svg>
                        <span>↑ 8 positions this year</span>
                    </div>

                    <button class="w-full rounded-lg py-2 text-xs font-medium text-white transition-colors" style="background: var(--bwf-red);">
                        Follow Journey
                    </button>
                </div>
            </div>

            <!-- Rising Star 4 -->
            <div class="group overflow-hidden rounded-xl bg-white shadow-sm border border-gray-100 hover:shadow-lg transition-all">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?q=80&w=400&auto=format&fit=crop"
                         alt="Carolina Marin"
                         class="h-40 w-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute top-3 left-3">
                        <span class="inline-flex items-center rounded-full bg-gradient-to-r from-pink-500 to-purple-500 px-2 py-1 text-xs font-medium text-white">
                            Rising Star
                        </span>
                    </div>
                    <div class="absolute top-3 right-3">
                        <span class="text-lg">🇲🇾</span>
                    </div>
                </div>

                <div class="p-4">
                    <h3 class="font-semibold text-gray-900 mb-1">Lee Zii Jia</h3>
                    <p class="text-sm text-gray-600 mb-2">Men's Singles • Malaysia</p>
                    <p class="text-xs text-gray-500 mb-3">Age: 26 • Ranking: #7</p>

                    <div class="flex items-center gap-1 text-xs text-green-600 mb-3">
                        <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M7 14l3-3 3 3 5-5-1.41-1.41L12 12.17 9 9.17 4.59 13.59 7 14z"/>
                        </svg>
                        <span>↑ 3 positions this year</span>
                    </div>

                    <button class="w-full rounded-lg py-2 text-xs font-medium text-white transition-colors" style="background: var(--bwf-red);">
                        Follow Journey
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Tab functionality for athlete categories
document.addEventListener('DOMContentLoaded', function() {
    const tabButtons = document.querySelectorAll('.athlete-tab-btn');

    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const targetTab = this.getAttribute('data-tab');

            // Remove active class from all buttons
            tabButtons.forEach(btn => {
                btn.classList.remove('active');
                btn.style.background = 'transparent';
                btn.style.color = '#6b7280';
            });

            // Add active class to clicked button
            this.classList.add('active');
            this.style.background = 'var(--bwf-red)';
            this.style.color = 'white';

            // Here you would typically filter the athlete cards
            // For now, we'll just show all athletes
            console.log('Filtering athletes by:', targetTab);
        });
    });

    // Initialize first tab as active
    if (tabButtons.length > 0) {
        tabButtons[0].style.background = 'var(--bwf-red)';
        tabButtons[0].style.color = 'white';
    }
});
</script>
@endsection
