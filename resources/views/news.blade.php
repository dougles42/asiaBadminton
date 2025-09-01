@extends('layouts.app')

@section('title', 'BWF News - Latest Badminton News & Updates')

@section('content')
<!-- Hero Section -->
<section class="relative py-20" style="background: linear-gradient(135deg, var(--bwf-red) 0%, #c41e3a 100%);">
    <div class="mx-auto max-w-7xl px-4">
        <div class="text-center text-white">
            <h1 class="text-5xl font-black mb-4">Latest News</h1>
            <p class="text-xl text-white/90 max-w-2xl mx-auto">
                Stay updated with the latest badminton news, player interviews, tournament updates, and behind-the-scenes stories from the BWF circuit.
            </p>
        </div>
    </div>
</section>

<!-- News Categories -->
<section class="bg-white border-b border-gray-200 sticky top-16 z-40">
    <div class="mx-auto max-w-7xl px-4">
        <nav class="flex space-x-8 overflow-x-auto py-4" id="news-nav">
            <button class="news-tab-btn active whitespace-nowrap rounded-full px-6 py-3 text-sm font-semibold transition-all" data-tab="all">
                All News
            </button>
            <button class="news-tab-btn whitespace-nowrap rounded-full px-6 py-3 text-sm font-semibold transition-all" data-tab="tournaments">
                Tournaments
            </button>
            <button class="news-tab-btn whitespace-nowrap rounded-full px-6 py-3 text-sm font-semibold transition-all" data-tab="players">
                Players
            </button>
            <button class="news-tab-btn whitespace-nowrap rounded-full px-6 py-3 text-sm font-semibold transition-all" data-tab="rankings">
                Rankings
            </button>
            <button class="news-tab-btn whitespace-nowrap rounded-full px-6 py-3 text-sm font-semibold transition-all" data-tab="development">
                Development
            </button>
        </nav>
    </div>
</section>

<!-- Featured News -->
<section class="bg-gray-50 py-12">
    <div class="mx-auto max-w-7xl px-4">
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Featured Stories</h2>
            <p class="text-gray-600">The biggest stories from the world of badminton</p>
        </div>

        <div class="grid gap-8 lg:grid-cols-2">
            <!-- Main Featured Article -->
            <article class="group overflow-hidden rounded-2xl bg-white shadow-lg hover:shadow-xl transition-all">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?q=80&w=1200&auto=format&fit=crop"
                         alt="Featured news"
                         class="h-64 w-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                    <div class="absolute top-4 left-4">
                        <span class="inline-flex items-center gap-2 rounded-full bg-white/20 backdrop-blur px-3 py-1 text-xs font-medium text-white">
                            <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                            Breaking News
                        </span>
                    </div>
                    <div class="absolute bottom-4 left-4 right-4">
                        <h3 class="text-2xl font-bold text-white mb-2 line-clamp-2">
                            World Championships 2025 Venue Announced: Tokyo to Host Historic Event
                        </h3>
                        <p class="text-white/90 text-sm line-clamp-2">
                            The BWF has officially announced that Tokyo will host the 2025 World Championships, marking the first time Japan has hosted the prestigious event since 2014.
                        </p>
                    </div>
                </div>

                <div class="p-6">
                    <div class="flex items-center gap-4 text-sm text-gray-600 mb-4">
                        <div class="flex items-center gap-2">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            January 8, 2025
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            BWF Communications
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            2.5k views
                        </div>
                    </div>

                    <p class="text-gray-600 mb-4">
                        The announcement comes as part of BWF's commitment to expanding the global reach of badminton. Tokyo's state-of-the-art facilities and passionate badminton community make it an ideal host city...
                    </p>

                    <a href="#" class="inline-flex items-center gap-2 font-medium hover:underline" style="color: var(--bwf-red);">
                        Read Full Story
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
            </article>

            <!-- Secondary Featured Articles -->
            <div class="space-y-6">
                <article class="group flex gap-4 overflow-hidden rounded-xl bg-white p-4 shadow-sm hover:shadow-md transition-all">
                    <img src="https://images.unsplash.com/photo-1521417531039-7bf0d6f2d0f0?q=80&w=300&auto=format&fit=crop"
                         alt="News thumbnail"
                         class="h-20 w-20 flex-shrink-0 rounded-lg object-cover group-hover:scale-105 transition-transform">
                    <div class="flex-1">
                        <div class="mb-2">
                            <span class="inline-flex items-center rounded-full bg-blue-100 px-2 py-1 text-xs font-medium text-blue-800">
                                Player News
                            </span>
                        </div>
                        <h3 class="font-semibold text-gray-900 mb-1 line-clamp-2">
                            An Se Young Extends World No. 1 Lead with Malaysia Open Victory
                        </h3>
                        <p class="text-sm text-gray-600 mb-2 line-clamp-2">
                            The Korean star's dominant performance in Kuala Lumpur strengthens her position at the top of the women's singles rankings.
                        </p>
                        <div class="flex items-center gap-2 text-xs text-gray-500">
                            <span>January 7, 2025</span>
                            <span>•</span>
                            <span>1.2k views</span>
                        </div>
                    </div>
                </article>

                <article class="group flex gap-4 overflow-hidden rounded-xl bg-white p-4 shadow-sm hover:shadow-md transition-all">
                    <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?q=80&w=300&auto=format&fit=crop"
                         alt="News thumbnail"
                         class="h-20 w-20 flex-shrink-0 rounded-lg object-cover group-hover:scale-105 transition-transform">
                    <div class="flex-1">
                        <div class="mb-2">
                            <span class="inline-flex items-center rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-800">
                                Development
                            </span>
                        </div>
                        <h3 class="font-semibold text-gray-900 mb-1 line-clamp-2">
                            BWF Launches New Grassroots Program in Africa
                        </h3>
                        <p class="text-sm text-gray-600 mb-2 line-clamp-2">
                            Initiative aims to develop badminton infrastructure and coaching programs across 15 African nations.
                        </p>
                        <div class="flex items-center gap-2 text-xs text-gray-500">
                            <span>January 6, 2025</span>
                            <span>•</span>
                            <span>890 views</span>
                        </div>
                    </div>
                </article>

                <article class="group flex gap-4 overflow-hidden rounded-xl bg-white p-4 shadow-sm hover:shadow-md transition-all">
                    <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?q=80&w=300&auto=format&fit=crop"
                         alt="News thumbnail"
                         class="h-20 w-20 flex-shrink-0 rounded-lg object-cover group-hover:scale-105 transition-transform">
                    <div class="flex-1">
                        <div class="mb-2">
                            <span class="inline-flex items-center rounded-full bg-yellow-100 px-2 py-1 text-xs font-medium text-yellow-800">
                                Tournament
                            </span>
                        </div>
                        <h3 class="font-semibold text-gray-900 mb-1 line-clamp-2">
                            All England Open 2025: Record Prize Money Announced
                        </h3>
                        <p class="text-sm text-gray-600 mb-2 line-clamp-2">
                            The prestigious tournament will offer the highest prize pool in its 115-year history.
                        </p>
                        <div class="flex items-center gap-2 text-xs text-gray-500">
                            <span>January 5, 2025</span>
                            <span>•</span>
                            <span>1.8k views</span>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>

<!-- Latest News Grid -->
<section class="bg-white py-12">
    <div class="mx-auto max-w-7xl px-4">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-3xl font-bold text-gray-900">Latest Updates</h2>
            <div class="flex items-center gap-2">
                <span class="text-sm text-gray-500">Updated every hour</span>
                <div class="h-2 w-2 rounded-full bg-green-500 animate-pulse"></div>
            </div>
        </div>

        <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
            <!-- News Article 1 -->
            <article class="group overflow-hidden rounded-xl bg-white shadow-sm border border-gray-100 hover:shadow-lg transition-all">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1521417531039-7bf0d6f2d0f0?q=80&w=600&auto=format&fit=crop"
                         alt="News image"
                         class="h-48 w-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute top-3 left-3">
                        <span class="inline-flex items-center rounded-full bg-red-500 px-2 py-1 text-xs font-medium text-white">
                            Live
                        </span>
                    </div>
                </div>

                <div class="p-6">
                    <div class="mb-3">
                        <span class="inline-flex items-center rounded-full bg-blue-100 px-2 py-1 text-xs font-medium text-blue-800">
                            Tournament Update
                        </span>
                    </div>

                    <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">
                        Malaysia Open Finals: Axelsen vs Ginting in Epic Showdown
                    </h3>

                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                        Two of badminton's biggest stars clash in what promises to be a thrilling final at the Malaysia Open. Both players are in exceptional form...
                    </p>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-xs text-gray-500">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            2 hours ago
                        </div>
                        <a href="#" class="text-xs font-medium hover:underline" style="color: var(--bwf-red);">
                            Read More →
                        </a>
                    </div>
                </div>
            </article>

            <!-- News Article 2 -->
            <article class="group overflow-hidden rounded-xl bg-white shadow-sm border border-gray-100 hover:shadow-lg transition-all">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?q=80&w=600&auto=format&fit=crop"
                         alt="News image"
                         class="h-48 w-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>

                <div class="p-6">
                    <div class="mb-3">
                        <span class="inline-flex items-center rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-800">
                            Player Interview
                        </span>
                    </div>

                    <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">
                        Chen Yufei Opens Up About Olympic Preparation
                    </h3>

                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                        The Chinese star discusses her training regimen and mental preparation for the upcoming Olympic Games in an exclusive interview...
                    </p>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-xs text-gray-500">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            4 hours ago
                        </div>
                        <a href="#" class="text-xs font-medium hover:underline" style="color: var(--bwf-red);">
                            Read More →
                        </a>
                    </div>
                </div>
            </article>

            <!-- News Article 3 -->
            <article class="group overflow-hidden rounded-xl bg-white shadow-sm border border-gray-100 hover:shadow-lg transition-all">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?q=80&w=600&auto=format&fit=crop"
                         alt="News image"
                         class="h-48 w-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>

                <div class="p-6">
                    <div class="mb-3">
                        <span class="inline-flex items-center rounded-full bg-purple-100 px-2 py-1 text-xs font-medium text-purple-800">
                            Rankings
                        </span>
                    </div>

                    <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">
                        Weekly Rankings Update: Major Shifts in Top 10
                    </h3>

                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                        This week's BWF World Rankings see significant changes following the Malaysia Open results, with several players making notable moves...
                    </p>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-xs text-gray-500">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            6 hours ago
                        </div>
                        <a href="#" class="text-xs font-medium hover:underline" style="color: var(--bwf-red);">
                            Read More →
                        </a>
                    </div>
                </div>
            </article>

            <!-- News Article 4 -->
            <article class="group overflow-hidden rounded-xl bg-white shadow-sm border border-gray-100 hover:shadow-lg transition-all">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1521417531039-7bf0d6f2d0f0?q=80&w=600&auto=format&fit=crop"
                         alt="News image"
                         class="h-48 w-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>

                <div class="p-6">
                    <div class="mb-3">
                        <span class="inline-flex items-center rounded-full bg-orange-100 px-2 py-1 text-xs font-medium text-orange-800">
                            Technology
                        </span>
                    </div>

                    <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">
                        BWF Introduces AI-Powered Line Calling System
                    </h3>

                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                        Revolutionary technology promises to eliminate controversial line calls and improve the accuracy of officiating in professional tournaments...
                    </p>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-xs text-gray-500">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            1 day ago
                        </div>
                        <a href="#" class="text-xs font-medium hover:underline" style="color: var(--bwf-red);">
                            Read More →
                        </a>
                    </div>
                </div>
            </article>

            <!-- News Article 5 -->
            <article class="group overflow-hidden rounded-xl bg-white shadow-sm border border-gray-100 hover:shadow-lg transition-all">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?q=80&w=600&auto=format&fit=crop"
                         alt="News image"
                         class="h-48 w-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>

                <div class="p-6">
                    <div class="mb-3">
                        <span class="inline-flex items-center rounded-full bg-indigo-100 px-2 py-1 text-xs font-medium text-indigo-800">
                            Youth Development
                        </span>
                    </div>

                    <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">
                        Junior World Championships 2025 Entries Open
                    </h3>

                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                        Young talents from around the world can now register for the prestigious junior tournament, set to take place in September...
                    </p>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-xs text-gray-500">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            2 days ago
                        </div>
                        <a href="#" class="text-xs font-medium hover:underline" style="color: var(--bwf-red);">
                            Read More →
                        </a>
                    </div>
                </div>
            </article>

            <!-- News Article 6 -->
            <article class="group overflow-hidden rounded-xl bg-white shadow-sm border border-gray-100 hover:shadow-lg transition-all">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?q=80&w=600&auto=format&fit=crop"
                         alt="News image"
                         class="h-48 w-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>

                <div class="p-6">
                    <div class="mb-3">
                        <span class="inline-flex items-center rounded-full bg-pink-100 px-2 py-1 text-xs font-medium text-pink-800">
                            Sustainability
                        </span>
                    </div>

                    <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">
                        BWF Commits to Carbon-Neutral Tournaments by 2030
                    </h3>

                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                        Ambitious environmental initiative aims to make all BWF-sanctioned tournaments carbon neutral within the next six years...
                    </p>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-xs text-gray-500">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            3 days ago
                        </div>
                        <a href="#" class="text-xs font-medium hover:underline" style="color: var(--bwf-red);">
                            Read More →
                        </a>
                    </div>
                </div>
            </article>
        </div>

        <div class="mt-12 text-center">
            <button class="rounded-full border border-gray-300 bg-white px-8 py-4 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                Load More Articles
            </button>
        </div>
    </div>
</section>

<!-- Newsletter Signup -->
<section class="py-16" style="background: var(--bwf-red);">
    <div class="mx-auto max-w-7xl px-4">
        <div class="text-center">
            <h2 class="text-3xl font-bold text-white mb-4">Never Miss a Story</h2>
            <p class="text-white/90 text-lg mb-8 max-w-2xl mx-auto">
                Subscribe to our newsletter and get the latest badminton news, exclusive interviews, and behind-the-scenes content delivered to your inbox.
            </p>

            <form class="flex flex-col sm:flex-row gap-3 max-w-md mx-auto">
                <input type="email" placeholder="Enter your email address" class="flex-1 rounded-full border-0 px-6 py-4 text-gray-900 placeholder-gray-500 focus:ring-2 focus:ring-white">
                <button type="submit" class="rounded-full bg-black px-8 py-4 font-semibold text-white hover:bg-gray-800 transition-colors whitespace-nowrap">
                    Subscribe Now
                </button>
            </form>

            <p class="text-white/70 text-sm mt-4">
                Join 50,000+ badminton fans who stay updated with BWF news
            </p>
        </div>
    </div>
</section>

<script>
// Tab functionality for news categories
document.addEventListener('DOMContentLoaded', function() {
    const tabButtons = document.querySelectorAll('.news-tab-btn');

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

            // Here you would typically filter the news articles
            // For now, we'll just show all articles
            console.log('Filtering news by:', targetTab);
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
