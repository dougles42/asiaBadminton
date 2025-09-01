@extends('layouts.app')

@section('title', 'BWF Events & Tournaments - Official Badminton Calendar')

@section('content')
<!-- Hero Section -->
<section class="relative py-20" style="background: linear-gradient(135deg, var(--bwf-red) 0%, #c41e3a 100%);">
    <div class="mx-auto max-w-7xl px-4">
        <div class="text-center text-white">
            <h1 class="text-5xl font-black mb-4">Events & Tournaments</h1>
            <p class="text-xl text-white/90 max-w-2xl mx-auto">
                Follow the global badminton circuit with live scores, schedules, and results from BWF tournaments worldwide.
            </p>
        </div>
    </div>
</section>

<!-- Filter Section -->
<section class="bg-white border-b border-gray-200 sticky top-16 z-40">
    <div class="mx-auto max-w-7xl px-4">
        <div class="flex flex-wrap items-center justify-between gap-4 py-4">
            <div class="flex flex-wrap items-center gap-4">
                <div class="flex items-center gap-2">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                    </svg>
                    <span class="text-sm font-medium text-gray-700">Filter by:</span>
                </div>
                <select class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-red-500 focus:ring-red-500">
                    <option>All Tournaments</option>
                    <option>Super 1000</option>
                    <option>Super 750</option>
                    <option>Super 500</option>
                    <option>Super 300</option>
                    <option>World Championships</option>
                </select>
                <select class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-red-500 focus:ring-red-500">
                    <option>All Regions</option>
                    <option>Asia</option>
                    <option>Europe</option>
                    <option>Americas</option>
                    <option>Oceania</option>
                </select>
                <select class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-red-500 focus:ring-red-500">
                    <option>2025</option>
                    <option>2024</option>
                    <option>2023</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button class="flex items-center gap-2 rounded-lg bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200 transition-colors">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    Calendar View
                </button>
                <button class="flex items-center gap-2 rounded-lg px-4 py-2 text-sm font-medium text-white transition-colors" style="background: var(--bwf-red);">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                    </svg>
                    List View
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Live Events Section -->
<section class="bg-gradient-to-r from-green-50 to-emerald-50 py-8">
    <div class="mx-auto max-w-7xl px-4">
        <div class="flex items-center gap-3 mb-6">
            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-green-500">
                <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="3"/>
                </svg>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Live Now</h2>
                <p class="text-sm text-gray-600">Currently ongoing tournaments</p>
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            <div class="group overflow-hidden rounded-2xl bg-white p-6 shadow-sm border border-gray-100 hover:shadow-lg transition-all">
                <div class="flex items-center justify-between mb-4">
                    <div class="inline-flex items-center gap-2 rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-800">
                        <div class="h-2 w-2 rounded-full bg-red-500 animate-pulse"></div>
                        LIVE
                    </div>
                    <div class="inline-flex items-center gap-2 rounded-full bg-yellow-100 px-3 py-1 text-xs font-medium text-yellow-800">
                        <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                        Super 1000
                    </div>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Malaysia Open 2025</h3>
                <p class="text-sm text-gray-600 mb-4">Jan 10–15, 2025 • Kuala Lumpur</p>

                <div class="space-y-3">
                    <div class="flex items-center justify-between rounded-lg bg-gray-50 p-3">
                        <div class="text-sm">
                            <div class="font-medium">Axelsen vs Ginting</div>
                            <div class="text-gray-500">Men's Singles - Final</div>
                        </div>
                        <div class="text-right text-sm">
                            <div class="font-mono">21-18, 12-14</div>
                            <div class="text-red-500 font-medium">Set 2</div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between rounded-lg bg-gray-50 p-3">
                        <div class="text-sm">
                            <div class="font-medium">An Se Young vs Chen Yufei</div>
                            <div class="text-gray-500">Women's Singles - Final</div>
                        </div>
                        <div class="text-right text-sm">
                            <div class="font-mono">11-21, 21-19, 6-4</div>
                            <div class="text-green-500 font-medium">Set 3</div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-4 border-t border-gray-100">
                    <a href="#" class="inline-flex items-center gap-2 text-sm font-medium hover:underline" style="color: var(--bwf-red);">
                        View Live Scores
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
            </div>

            <div class="group overflow-hidden rounded-2xl bg-white p-6 shadow-sm border border-gray-100 hover:shadow-lg transition-all">
                <div class="flex items-center justify-between mb-4">
                    <div class="inline-flex items-center gap-2 rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-800">
                        <div class="h-2 w-2 rounded-full bg-red-500 animate-pulse"></div>
                        LIVE
                    </div>
                    <div class="inline-flex items-center gap-2 rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-800">
                        <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                        Super 750
                    </div>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">India Open 2025</h3>
                <p class="text-sm text-gray-600 mb-4">Jan 14–19, 2025 • New Delhi</p>

                <div class="space-y-3">
                    <div class="flex items-center justify-between rounded-lg bg-gray-50 p-3">
                        <div class="text-sm">
                            <div class="font-medium">Liang/Wang vs Alfian/Ardianto</div>
                            <div class="text-gray-500">Men's Doubles - SF</div>
                        </div>
                        <div class="text-right text-sm">
                            <div class="font-mono">18-21</div>
                            <div class="text-yellow-500 font-medium">Set 1</div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-4 border-t border-gray-100">
                    <a href="#" class="inline-flex items-center gap-2 text-sm font-medium hover:underline" style="color: var(--bwf-red);">
                        View Live Scores
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Upcoming Events -->
<section class="bg-white py-12">
    <div class="mx-auto max-w-7xl px-4">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-3xl font-bold text-gray-900">Upcoming Events</h2>
            <div class="flex items-center gap-2">
                <span class="text-sm text-gray-500">Next 30 days</span>
            </div>
        </div>

        <div class="space-y-6">
            <!-- Event Card 1 -->
            <div class="group overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm hover:shadow-lg transition-all">
                <div class="flex flex-col lg:flex-row">
                    <div class="relative lg:w-80">
                        <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?q=80&w=800&auto=format&fit=crop"
                             alt="All England Open"
                             class="h-48 lg:h-full w-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                        <div class="absolute bottom-4 left-4">
                            <div class="inline-flex items-center gap-2 rounded-full bg-white/20 backdrop-blur px-3 py-1 text-xs font-medium text-white">
                                <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                </svg>
                                Super 1000
                            </div>
                        </div>
                    </div>

                    <div class="flex-1 p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900 mb-2">All England Open Badminton Championships</h3>
                                <div class="flex items-center gap-4 text-sm text-gray-600">
                                    <div class="flex items-center gap-2">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        March 12–17, 2025
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                        Birmingham, England
                                    </div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-2xl font-bold" style="color: var(--bwf-red);">$1,000,000</div>
                                <div class="text-sm text-gray-500">Prize Money</div>
                            </div>
                        </div>

                        <p class="text-gray-600 mb-6">
                            The most prestigious badminton tournament outside of the Olympics and World Championships.
                            Known as the "Wimbledon of Badminton," this historic event attracts the world's best players.
                        </p>

                        <div class="flex flex-wrap items-center gap-4">
                            <div class="flex items-center gap-2">
                                <div class="h-2 w-2 rounded-full bg-green-500"></div>
                                <span class="text-sm font-medium text-gray-700">Registration Open</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                <span class="text-sm text-gray-600">128 Players Expected</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                </svg>
                                <span class="text-sm text-gray-600">Live Streaming Available</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 mt-6">
                            <a href="#" class="inline-flex items-center gap-2 rounded-full px-6 py-3 text-sm font-semibold text-white transition-all hover:scale-105" style="background: var(--bwf-red);">
                                View Details
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                            </a>
                            <button class="inline-flex items-center gap-2 rounded-full border border-gray-300 bg-white px-6 py-3 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                Add to Calendar
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Event Card 2 -->
            <div class="group overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm hover:shadow-lg transition-all">
                <div class="flex flex-col lg:flex-row">
                    <div class="relative lg:w-80">
                        <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?q=80&w=800&auto=format&fit=crop"
                             alt="Indonesia Open"
                             class="h-48 lg:h-full w-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                        <div class="absolute bottom-4 left-4">
                            <div class="inline-flex items-center gap-2 rounded-full bg-white/20 backdrop-blur px-3 py-1 text-xs font-medium text-white">
                                <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                </svg>
                                Super 1000
                            </div>
                        </div>
                    </div>

                    <div class="flex-1 p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900 mb-2">Indonesia Open</h3>
                                <div class="flex items-center gap-4 text-sm text-gray-600">
                                    <div class="flex items-center gap-2">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        June 4–9, 2025
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                        Jakarta, Indonesia
                                    </div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-2xl font-bold" style="color: var(--bwf-red);">$1,000,000</div>
                                <div class="text-sm text-gray-500">Prize Money</div>
                            </div>
                        </div>

                        <p class="text-gray-600 mb-6">
                            One of the most popular tournaments on the BWF World Tour, held in the badminton-crazy nation of Indonesia.
                            Known for its passionate crowds and electric atmosphere.
                        </p>

                        <div class="flex flex-wrap items-center gap-4">
                            <div class="flex items-center gap-2">
                                <div class="h-2 w-2 rounded-full bg-yellow-500"></div>
                                <span class="text-sm font-medium text-gray-700">Registration Closes Soon</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                <span class="text-sm text-gray-600">128 Players Expected</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                </svg>
                                <span class="text-sm text-gray-600">Live Streaming Available</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 mt-6">
                            <a href="#" class="inline-flex items-center gap-2 rounded-full px-6 py-3 text-sm font-semibold text-white transition-all hover:scale-105" style="background: var(--bwf-red);">
                                View Details
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                            </a>
                            <button class="inline-flex items-center gap-2 rounded-full border border-gray-300 bg-white px-6 py-3 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                Add to Calendar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-12 text-center">
            <button class="rounded-full border border-gray-300 bg-white px-8 py-4 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                Load More Events
            </button>
        </div>
    </div>
</section>

<!-- Tournament Calendar Widget -->
<section class="bg-gray-50 py-12">
    <div class="mx-auto max-w-7xl px-4">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Tournament Calendar</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">
                Stay up to date with the complete BWF tournament schedule. Never miss a match from your favorite players.
            </p>
        </div>

        <div class="rounded-2xl bg-white p-8 shadow-sm border border-gray-100">
            <div class="grid gap-8 lg:grid-cols-3">
                <div class="lg:col-span-2">
                    <div class="mb-6 flex items-center justify-between">
                        <h3 class="text-xl font-bold text-gray-900">January 2025</h3>
                        <div class="flex items-center gap-2">
                            <button class="rounded-lg border border-gray-300 p-2 hover:bg-gray-50">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </button>
                            <button class="rounded-lg border border-gray-300 p-2 hover:bg-gray-50">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Calendar Grid -->
                    <div class="grid grid-cols-7 gap-1 text-center text-sm">
                        <div class="p-2 font-medium text-gray-500">Sun</div>
                        <div class="p-2 font-medium text-gray-500">Mon</div>
                        <div class="p-2 font-medium text-gray-500">Tue</div>
                        <div class="p-2 font-medium text-gray-500">Wed</div>
                        <div class="p-2 font-medium text-gray-500">Thu</div>
                        <div class="p-2 font-medium text-gray-500">Fri</div>
                        <div class="p-2 font-medium text-gray-500">Sat</div>

                        <!-- Calendar Days -->
                        <div class="p-2 text-gray-400">29</div>
                        <div class="p-2 text-gray-400">30</div>
                        <div class="p-2 text-gray-400">31</div>
                        <div class="p-2">1</div>
                        <div class="p-2">2</div>
                        <div class="p-2">3</div>
                        <div class="p-2">4</div>

                        <div class="p-2">5</div>
                        <div class="p-2">6</div>
                        <div class="p-2">7</div>
                        <div class="p-2">8</div>
                        <div class="p-2">9</div>
                        <div class="relative p-2">
                            <div class="text-gray-900">10</div>
                            <div class="absolute -bottom-1 left-1/2 h-1 w-1 -translate-x-1/2 rounded-full" style="background: var(--bwf-red);"></div>
                        </div>
                        <div class="p-2">11</div>

                        <div class="p-2">12</div>
                        <div class="p-2">13</div>
                        <div class="relative p-2">
                            <div class="text-gray-900">14</div>
                            <div class="absolute -bottom-1 left-1/2 h-1 w-1 -translate-x-1/2 rounded-full bg-blue-500"></div>
                        </div>
                        <div class="relative p-2">
                            <div class="text-gray-900">15</div>
                            <div class="absolute -bottom-1 left-1/2 h-1 w-1 -translate-x-1/2 rounded-full" style="background: var(--bwf-red);"></div>
                        </div>
                        <div class="p-2">16</div>
                        <div class="p-2">17</div>
                        <div class="p-2">18</div>

                        <div class="p-2">19</div>
                        <div class="p-2">20</div>
                        <div class="p-2">21</div>
                        <div class="p-2">22</div>
                        <div class="p-2">23</div>
                        <div class="p-2">24</div>
                        <div class="p-2">25</div>

                        <div class="p-2">26</div>
                        <div class="p-2">27</div>
                        <div class="p-2">28</div>
                        <div class="p-2">29</div>
                        <div class="p-2">30</div>
                        <div class="p-2">31</div>
                        <div class="p-2 text-gray-400">1</div>
                    </div>
                </div>

                <div>
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Upcoming This Month</h4>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <div class="flex h-8 w-8 items-center justify-center rounded-full text-xs font-bold text-white" style="background: var(--bwf-red);">
                                10
                            </div>
                            <div class="flex-1">
                                <div class="font-medium text-gray-900">Malaysia Open</div>
                                <div class="text-sm text-gray-600">Jan 10-15 • Kuala Lumpur</div>
                                <div class="text-xs text-yellow-600 font-medium">Super 1000</div>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-500 text-xs font-bold text-white">
                                14
                            </div>
                            <div class="flex-1">
                                <div class="font-medium text-gray-900">India Open</div>
                                <div class="text-sm text-gray-600">Jan 14-19 • New Delhi</div>
                                <div class="text-xs text-blue-600 font-medium">Super 750</div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6">
                        <a href="#" class="inline-flex items-center gap-2 text-sm font-medium hover:underline" style="color: var(--bwf-red);">
                            View Full Calendar
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
