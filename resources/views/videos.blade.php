@extends('layouts.app')

@section('title', 'BWF Videos - Badminton Highlights & Match Footage')

@section('content')
<!-- Hero Section -->
<section class="relative py-20" style="background: linear-gradient(135deg, var(--bwf-red) 0%, #c41e3a 100%);">
    <div class="mx-auto max-w-7xl px-4">
        <div class="text-center text-white">
            <h1 class="text-5xl font-black mb-4">Video Highlights</h1>
            <p class="text-xl text-white/90 max-w-2xl mx-auto">
                Experience the best moments in badminton. From championship finals to incredible rallies, watch the sport's most exciting content.
            </p>
        </div>
    </div>
</section>

<!-- Video Categories -->
<section class="bg-white border-b border-gray-200 sticky top-16 z-40">
    <div class="mx-auto max-w-7xl px-4">
        <nav class="flex space-x-8 overflow-x-auto py-4" id="video-nav">
            <button class="video-tab-btn active whitespace-nowrap rounded-full px-6 py-3 text-sm font-semibold transition-all" data-tab="all">
                All Videos
            </button>
            <button class="video-tab-btn whitespace-nowrap rounded-full px-6 py-3 text-sm font-semibold transition-all" data-tab="highlights">
                Match Highlights
            </button>
            <button class="video-tab-btn whitespace-nowrap rounded-full px-6 py-3 text-sm font-semibold transition-all" data-tab="live">
                Live Matches
            </button>
            <button class="video-tab-btn whitespace-nowrap rounded-full px-6 py-3 text-sm font-semibold transition-all" data-tab="interviews">
                Interviews
            </button>
            <button class="video-tab-btn whitespace-nowrap rounded-full px-6 py-3 text-sm font-semibold transition-all" data-tab="training">
                Training & Tips
            </button>
            <button class="video-tab-btn whitespace-nowrap rounded-full px-6 py-3 text-sm font-semibold transition-all" data-tab="documentaries">
                Documentaries
            </button>
        </nav>
    </div>
</section>

<!-- Featured Video -->
<section class="bg-gray-50 py-12">
    <div class="mx-auto max-w-7xl px-4">
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Featured Video</h2>
            <p class="text-gray-600">Don't miss this incredible badminton content</p>
        </div>

        <div class="relative overflow-hidden rounded-2xl bg-black shadow-2xl">
            <!-- Video Player Placeholder -->
            <div class="relative aspect-video bg-gradient-to-br from-gray-900 to-black">
                <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?q=80&w=1200&auto=format&fit=crop"
                     alt="Featured video thumbnail"
                     class="h-full w-full object-cover opacity-60">

                <!-- Play Button -->
                <div class="absolute inset-0 flex items-center justify-center">
                    <button class="group flex h-20 w-20 items-center justify-center rounded-full bg-white/20 backdrop-blur border-2 border-white/30 hover:bg-white/30 hover:scale-110 transition-all duration-300">
                        <svg class="h-8 w-8 text-white ml-1" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M8 5v14l11-7z"/>
                        </svg>
                    </button>
                </div>

                <!-- Video Info Overlay -->
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-8">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="inline-flex items-center gap-2 rounded-full bg-red-600 px-3 py-1 text-sm font-medium text-white">
                            <div class="h-2 w-2 rounded-full bg-white animate-pulse"></div>
                            LIVE
                        </span>
                        <span class="inline-flex items-center rounded-full bg-white/20 backdrop-blur px-3 py-1 text-sm font-medium text-white">
                            Championship Final
                        </span>
                    </div>

                    <h3 class="text-3xl font-bold text-white mb-2">
                        Malaysia Open 2025 Final: Axelsen vs Ginting - Epic 3-Set Thriller
                    </h3>

                    <p class="text-white/90 text-lg mb-4 max-w-3xl">
                        Witness one of the greatest badminton matches ever played as Viktor Axelsen and Anthony Ginting battle for the Malaysia Open title in this incredible 3-set final that had fans on the edge of their seats.
                    </p>

                    <div class="flex items-center gap-6 text-white/80">
                        <div class="flex items-center gap-2">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            <span>2.1M views</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>1h 45m</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <span>2 hours ago</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Video Grid -->
<section class="bg-white py-12">
    <div class="mx-auto max-w-7xl px-4">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-3xl font-bold text-gray-900">Latest Videos</h2>
            <div class="flex items-center gap-4">
                <select class="rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-red-500 focus:ring-red-500">
                    <option>Most Recent</option>
                    <option>Most Viewed</option>
                    <option>Longest</option>
                    <option>Shortest</option>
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
            <!-- Video Card 1 -->
            <div class="group overflow-hidden rounded-xl bg-white shadow-sm border border-gray-100 hover:shadow-lg transition-all">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?q=80&w=600&auto=format&fit=crop"
                         alt="Video thumbnail"
                         class="h-48 w-full object-cover group-hover:scale-105 transition-transform duration-300">

                    <!-- Play Button Overlay -->
                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity bg-black/20">
                        <button class="flex h-12 w-12 items-center justify-center rounded-full bg-white/90 hover:bg-white transition-colors">
                            <svg class="h-5 w-5 text-gray-900 ml-0.5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Duration Badge -->
                    <div class="absolute bottom-3 right-3">
                        <span class="inline-flex items-center rounded bg-black/80 px-2 py-1 text-xs font-medium text-white">
                            15:32
                        </span>
                    </div>

                    <!-- Category Badge -->
                    <div class="absolute top-3 left-3">
                        <span class="inline-flex items-center rounded-full bg-blue-500 px-2 py-1 text-xs font-medium text-white">
                            Highlights
                        </span>
                    </div>
                </div>

                <div class="p-4">
                    <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2">
                        Best Rallies of 2024: Incredible Badminton Moments
                    </h3>

                    <p class="text-sm text-gray-600 mb-3 line-clamp-2">
                        Watch the most spectacular rallies from the 2024 BWF circuit, featuring amazing shots and incredible athleticism from the world's best players.
                    </p>

                    <div class="flex items-center justify-between text-xs text-gray-500 mb-3">
                        <div class="flex items-center gap-2">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            <span>1.2M views</span>
                        </div>
                        <span>3 days ago</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <button class="flex-1 rounded-lg py-2 text-xs font-medium text-white transition-colors" style="background: var(--bwf-red);">
                            Watch Now
                        </button>
                        <button class="rounded-lg border border-gray-300 p-2 hover:bg-gray-50 transition-colors">
                            <svg class="h-4 w-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                        </button>
                        <button class="rounded-lg border border-gray-300 p-2 hover:bg-gray-50 transition-colors">
                            <svg class="h-4 w-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Video Card 2 -->
            <div class="group overflow-hidden rounded-xl bg-white shadow-sm border border-gray-100 hover:shadow-lg transition-all">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1521417531039-7bf0d6f2d0f0?q=80&w=600&auto=format&fit=crop"
                         alt="Video thumbnail"
                         class="h-48 w-full object-cover group-hover:scale-105 transition-transform duration-300">

                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity bg-black/20">
                        <button class="flex h-12 w-12 items-center justify-center rounded-full bg-white/90 hover:bg-white transition-colors">
                            <svg class="h-5 w-5 text-gray-900 ml-0.5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z"/>
                            </svg>
                        </button>
                    </div>

                    <div class="absolute bottom-3 right-3">
                        <span class="inline-flex items-center rounded bg-black/80 px-2 py-1 text-xs font-medium text-white">
                            28:45
                        </span>
                    </div>

                    <div class="absolute top-3 left-3">
                        <span class="inline-flex items-center rounded-full bg-green-500 px-2 py-1 text-xs font-medium text-white">
                            Interview
                        </span>
                    </div>
                </div>

                <div class="p-4">
                    <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2">
                        An Se Young: Road to Olympic Gold - Exclusive Interview
                    </h3>

                    <p class="text-sm text-gray-600 mb-3 line-clamp-2">
                        The Korean superstar opens up about her journey to Olympic glory, training secrets, and what drives her to be the world's best.
                    </p>

                    <div class="flex items-center justify-between text-xs text-gray-500 mb-3">
                        <div class="flex items-center gap-2">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            <span>850K views</span>
                        </div>
                        <span>1 week ago</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <button class="flex-1 rounded-lg py-2 text-xs font-medium text-white transition-colors" style="background: var(--bwf-red);">
                            Watch Now
                        </button>
                        <button class="rounded-lg border border-gray-300 p-2 hover:bg-gray-50 transition-colors">
                            <svg class="h-4 w-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                        </button>
                        <button class="rounded-lg border border-gray-300 p-2 hover:bg-gray-50 transition-colors">
                            <svg class="h-4 w-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Video Card 3 -->
            <div class="group overflow-hidden rounded-xl bg-white shadow-sm border border-gray-100 hover:shadow-lg transition-all">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?q=80&w=600&auto=format&fit=crop"
                         alt="Video thumbnail"
                         class="h-48 w-full object-cover group-hover:scale-105 transition-transform duration-300">

                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity bg-black/20">
                        <button class="flex h-12 w-12 items-center justify-center rounded-full bg-white/90 hover:bg-white transition-colors">
                            <svg class="h-5 w-5 text-gray-900 ml-0.5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z"/>
                            </svg>
                        </button>
                    </div>

                    <div class="absolute bottom-3 right-3">
                        <span class="inline-flex items-center rounded bg-black/80 px-2 py-1 text-xs font-medium text-white">
                            12:18
                        </span>
                    </div>

                    <div class="absolute top-3 left-3">
                        <span class="inline-flex items-center rounded-full bg-purple-500 px-2 py-1 text-xs font-medium text-white">
                            Training
                        </span>
                    </div>
                </div>

                <div class="p-4">
                    <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2">
                        Master the Smash: Pro Training Tips with Viktor Axelsen
                    </h3>

                    <p class="text-sm text-gray-600 mb-3 line-clamp-2">
                        Learn the secrets behind the perfect badminton smash from Olympic champion Viktor Axelsen in this detailed training session.
                    </p>

                    <div class="flex items-center justify-between text-xs text-gray-500 mb-3">
                        <div class="flex items-center gap-2">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            <span>650K views</span>
                        </div>
                        <span>2 weeks ago</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <button class="flex-1 rounded-lg py-2 text-xs font-medium text-white transition-colors" style="background: var(--bwf-red);">
                            Watch Now
                        </button>
                        <button class="rounded-lg border border-gray-300 p-2 hover:bg-gray-50 transition-colors">
                            <svg class="h-4 w-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                        </button>
                        <button class="rounded-lg border border-gray-300 p-2 hover:bg-gray-50 transition-colors">
                            <svg class="h-4 w-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Video Card 4 -->
            <div class="group overflow-hidden rounded-xl bg-white shadow-sm border border-gray-100 hover:shadow-lg transition-all">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?q=80&w=600&auto=format&fit=crop"
                         alt="Video thumbnail"
                         class="h-48 w-full object-cover group-hover:scale-105 transition-transform duration-300">

                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity bg-black/20">
                        <button class="flex h-12 w-12 items-center justify-center rounded-full bg-white/90 hover:bg-white transition-colors">
                            <svg class="h-5 w-5 text-gray-900 ml-0.5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z"/>
                            </svg>
                        </button>
                    </div>

                    <div class="absolute bottom-3 right-3">
                        <span class="inline-flex items-center rounded bg-black/80 px-2 py-1 text-xs font-medium text-white">
                            45:22
                        </span>
                    </div>

                    <div class="absolute top-3 left-3">
                        <span class="inline-flex items-center rounded-full bg-orange-500 px-2 py-1 text-xs font-medium text-white">
                            Documentary
                        </span>
                    </div>
                </div>

                <div class="p-4">
                    <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2">
                        The Rise of Asian Badminton: A Century of Excellence
                    </h3>

                    <p class="text-sm text-gray-600 mb-3 line-clamp-2">
                        Explore the incredible journey of badminton in Asia, from its early days to becoming the dominant force in world badminton.
                    </p>

                    <div class="flex items-center justify-between text-xs text-gray-500 mb-3">
                        <div class="flex items-center gap-2">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            <span>420K views</span>
                        </div>
                        <span>1 month ago</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <button class="flex-1 rounded-lg py-2 text-xs font-medium text-white transition-colors" style="background: var(--bwf-red);">
                            Watch Now
                        </button>
                        <button class="rounded-lg border border-gray-300 p-2 hover:bg-gray-50 transition-colors">
                            <svg class="h-4 w-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                        </button>
                        <button class="rounded-lg border border-gray-300 p-2 hover:bg-gray-50 transition-colors">
                            <svg class="h-4 w-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Additional Video Cards (5-8) -->
            <div class="group overflow-hidden rounded-xl bg-white shadow-sm border border-gray-100 hover:shadow-lg transition-all">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1521417531039-7bf0d6f2d0f0?q=80&w=600&auto=format&fit=crop"
                         alt="Video thumbnail"
                         class="h-48 w-full object-cover group-hover:scale-105 transition-transform duration-300">

                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity bg-black/20">
                        <button class="flex h-12 w-12 items-center justify-center rounded-full bg-white/90 hover:bg-white transition-colors">
                            <svg class="h-5 w-5 text-gray-900 ml-0.5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z"/>
                            </svg>
                        </button>
                    </div>

                    <div class="absolute bottom-3 right-3">
                        <span class="inline-flex items-center rounded bg-black/80 px-2 py-1 text-xs font-medium text-white">
                            8:45
                        </span>
                    </div>

                    <div class="absolute top-3 left-3">
                        <span class="inline-flex items-center rounded-full bg-blue-500 px-2 py-1 text-xs font-medium text-white">
                            Highlights
                        </span>
                    </div>
                </div>

                <div class="p-4">
                    <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2">
                        Indonesia Open 2024: Top 10 Moments
                    </h3>

                    <p class="text-sm text-gray-600 mb-3 line-clamp-2">
                        Relive the most exciting moments from the Indonesia Open 2024, featuring incredible shots and dramatic victories.
                    </p>

                    <div class="flex items-center justify-between text-xs text-gray-500 mb-3">
                        <div class="flex items-center gap-2">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            <span>980K views</span>
                        </div>
                        <span>3 weeks ago</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <button class="flex-1 rounded-lg py-2 text-xs font-medium text-white transition-colors" style="background: var(--bwf-red);">
                            Watch Now
                        </button>
                        <button class="rounded-lg border border-gray-300 p-2 hover:bg-gray-50 transition-colors">
                            <svg class="h-4 w-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                        </button>
                        <button class="rounded-lg border border-gray-300 p-2 hover:bg-gray-50 transition-colors">
                            <svg class="h-4 w-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Continue with more video cards... -->
            <div class="group overflow-hidden rounded-xl bg-white shadow-sm border border-gray-100 hover:shadow-lg transition-all">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?q=80&w=600&auto=format&fit=crop"
                         alt="Video thumbnail"
                         class="h-48 w-full object-cover group-hover:scale-105 transition-transform duration-300">

                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity bg-black/20">
                        <button class="flex h-12 w-12 items-center justify-center rounded-full bg-white/90 hover:bg-white transition-colors">
                            <svg class="h-5 w-5 text-gray-900 ml-0.5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z"/>
                            </svg>
                        </button>
                    </div>

                    <div class="absolute bottom-3 right-3">
                        <span class="inline-flex items-center rounded bg-black/80 px-2 py-1 text-xs font-medium text-white">
                            22:15
                        </span>
                    </div>

                    <div class="absolute top-3 left-3">
                        <span class="inline-flex items-center rounded-full bg-green-500 px-2 py-1 text-xs font-medium text-white">
                            Interview
                        </span>
                    </div>
                </div>

                <div class="p-4">
                    <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2">
                        Behind the Scenes: BWF World Championships Preparation
                    </h3>

                    <p class="text-sm text-gray-600 mb-3 line-clamp-2">
                        Go behind the scenes to see how the world's best badminton players prepare for the most important tournament of the year.
                    </p>

                    <div class="flex items-center justify-between text-xs text-gray-500 mb-3">
                        <div class="flex items-center gap-2">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            <span>320K views</span>
                        </div>
                        <span>1 month ago</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <button class="flex-1 rounded-lg py-2 text-xs font-medium text-white transition-colors" style="background: var(--bwf-red);">
                            Watch Now
                        </button>
                        <button class="rounded-lg border border-gray-300 p-2 hover:bg-gray-50 transition-colors">
                            <svg class="h-4 w-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                        </button>
                        <button class="rounded-lg border border-gray-300 p-2 hover:bg-gray-50 transition-colors">
                            <svg class="h-4 w-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- More video cards... -->
            <div class="group overflow-hidden rounded-xl bg-white shadow-sm border border-gray-100 hover:shadow-lg transition-all">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?q=80&w=600&auto=format&fit=crop"
                         alt="Video thumbnail"
                         class="h-48 w-full object-cover group-hover:scale-105 transition-transform duration-300">

                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity bg-black/20">
                        <button class="flex h-12 w-12 items-center justify-center rounded-full bg-white/90 hover:bg-white transition-colors">
                            <svg class="h-5 w-5 text-gray-900 ml-0.5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z"/>
                            </svg>
                        </button>
                    </div>

                    <div class="absolute bottom-3 right-3">
                        <span class="inline-flex items-center rounded bg-black/80 px-2 py-1 text-xs font-medium text-white">
                            18:30
                        </span>
                    </div>

                    <div class="absolute top-3 left-3">
                        <span class="inline-flex items-center rounded-full bg-purple-500 px-2 py-1 text-xs font-medium text-white">
                            Training
                        </span>
                    </div>
                </div>

                <div class="p-4">
                    <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2">
                        Footwork Fundamentals: Essential Badminton Movement
                    </h3>

                    <p class="text-sm text-gray-600 mb-3 line-clamp-2">
                        Master the art of badminton footwork with this comprehensive guide covering all the essential movement patterns and techniques.
                    </p>

                    <div class="flex items-center justify-between text-xs text-gray-500 mb-3">
                        <div class="flex items-center gap-2">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            <span>750K views</span>
                        </div>
                        <span>2 months ago</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <button class="flex-1 rounded-lg py-2 text-xs font-medium text-white transition-colors" style="background: var(--bwf-red);">
                            Watch Now
                        </button>
                        <button class="rounded-lg border border-gray-300 p-2 hover:bg-gray-50 transition-colors">
                            <svg class="h-4 w-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                        </button>
                        <button class="rounded-lg border border-gray-300 p-2 hover:bg-gray-50 transition-colors">
                            <svg class="h-4 w-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <div class="group overflow-hidden rounded-xl bg-white shadow-sm border border-gray-100 hover:shadow-lg transition-all">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1521417531039-7bf0d6f2d0f0?q=80&w=600&auto=format&fit=crop"
                         alt="Video thumbnail"
                         class="h-48 w-full object-cover group-hover:scale-105 transition-transform duration-300">

                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity bg-black/20">
                        <button class="flex h-12 w-12 items-center justify-center rounded-full bg-white/90 hover:bg-white transition-colors">
                            <svg class="h-5 w-5 text-gray-900 ml-0.5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z"/>
                            </svg>
                        </button>
                    </div>

                    <div class="absolute bottom-3 right-3">
                        <span class="inline-flex items-center rounded bg-black/80 px-2 py-1 text-xs font-medium text-white">
                            35:12
                        </span>
                    </div>

                    <div class="absolute top-3 left-3">
                        <span class="inline-flex items-center rounded-full bg-orange-500 px-2 py-1 text-xs font-medium text-white">
                            Documentary
                        </span>
                    </div>
                </div>

                <div class="p-4">
                    <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2">
                        Legends of Badminton: The Golden Era
                    </h3>

                    <p class="text-sm text-gray-600 mb-3 line-clamp-2">
                        A tribute to the legendary players who shaped modern badminton, featuring rare footage and exclusive interviews with the sport's greatest champions.
                    </p>

                    <div class="flex items-center justify-between text-xs text-gray-500 mb-3">
                        <div class="flex items-center gap-2">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            <span>1.5M views</span>
                        </div>
                        <span>3 months ago</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <button class="flex-1 rounded-lg py-2 text-xs font-medium text-white transition-colors" style="background: var(--bwf-red);">
                            Watch Now
                        </button>
                        <button class="rounded-lg border border-gray-300 p-2 hover:bg-gray-50 transition-colors">
                            <svg class="h-4 w-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                        </button>
                        <button class="rounded-lg border border-gray-300 p-2 hover:bg-gray-50 transition-colors">
                            <svg class="h-4 w-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-12 text-center">
            <button class="rounded-full border border-gray-300 bg-white px-8 py-4 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                Load More Videos
            </button>
        </div>
    </div>
</section>

<!-- Live Stream Section -->
<section class="py-16" style="background: var(--bwf-red);">
    <div class="mx-auto max-w-7xl px-4">
        <div class="text-center">
            <h2 class="text-3xl font-bold text-white mb-4">Watch Live Badminton</h2>
            <p class="text-white/90 text-lg mb-8 max-w-2xl mx-auto">
                Never miss a match! Subscribe to our live stream notifications and watch the world's best badminton players compete in real-time.
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <button class="rounded-full bg-black px-8 py-4 font-semibold text-white hover:bg-gray-800 transition-colors">
                    Subscribe to Live Streams
                </button>
                <button class="rounded-full border-2 border-white px-8 py-4 font-semibold text-white hover:bg-white hover:text-red-600 transition-colors">
                    View Schedule
                </button>
            </div>

            <p class="text-white/70 text-sm mt-4">
                Join 2M+ fans watching BWF tournaments live
            </p>
        </div>
    </div>
</section>

<script>
// Tab functionality for video categories
document.addEventListener('DOMContentLoaded', function() {
    const tabButtons = document.querySelectorAll('.video-tab-btn');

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

            // Here you would typically filter the video cards
            // For now, we'll just show all videos
            console.log('Filtering videos by:', targetTab);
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
