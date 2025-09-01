@extends('layouts.app')

@section('title', 'BWF World Rankings - Official Badminton Rankings')

@section('content')
<!-- Hero Section -->
<section class="relative py-20" style="background: linear-gradient(135deg, var(--bwf-red) 0%, #c41e3a 100%);">
    <div class="mx-auto max-w-7xl px-4">
        <div class="text-center text-white">
            <h1 class="text-5xl font-black mb-4">World Rankings</h1>
            <p class="text-xl text-white/90 max-w-2xl mx-auto">
                Official BWF World Rankings updated weekly. Track the world's best badminton players across all disciplines.
            </p>
        </div>
    </div>
</section>

<!-- Rankings Navigation -->
<section class="bg-white border-b border-gray-200 sticky top-16 z-40">
    <div class="mx-auto max-w-7xl px-4">
        <nav class="flex space-x-8 overflow-x-auto py-4" id="rankings-nav">
            <button class="ranking-tab-btn active whitespace-nowrap rounded-full px-6 py-3 text-sm font-semibold transition-all" data-tab="mens-singles">
                Men's Singles
            </button>
            <button class="ranking-tab-btn whitespace-nowrap rounded-full px-6 py-3 text-sm font-semibold transition-all" data-tab="womens-singles">
                Women's Singles
            </button>
            <button class="ranking-tab-btn whitespace-nowrap rounded-full px-6 py-3 text-sm font-semibold transition-all" data-tab="mens-doubles">
                Men's Doubles
            </button>
            <button class="ranking-tab-btn whitespace-nowrap rounded-full px-6 py-3 text-sm font-semibold transition-all" data-tab="womens-doubles">
                Women's Doubles
            </button>
            <button class="ranking-tab-btn whitespace-nowrap rounded-full px-6 py-3 text-sm font-semibold transition-all" data-tab="mixed-doubles">
                Mixed Doubles
            </button>
        </nav>
    </div>
</section>

<!-- Rankings Content -->
<section class="bg-gray-50 py-12">
    <div class="mx-auto max-w-7xl px-4">
        <!-- Last Updated Info -->
        <div class="mb-8 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full" style="background: var(--bwf-red);">
                    <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Current Rankings</h2>
                    <p class="text-sm text-gray-600">Last updated: January 9, 2025</p>
                </div>
            </div>
            <div class="flex items-center gap-2 rounded-full bg-white px-4 py-2 shadow-sm">
                <svg class="h-4 w-4 text-green-500" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
                <span class="text-sm font-medium text-gray-700">Live Rankings</span>
            </div>
        </div>

        <!-- Men's Singles Rankings -->
        <div id="mens-singles" class="ranking-content">
            <div class="rounded-2xl bg-white p-6 shadow-sm border border-gray-100">
                <div class="mb-6 flex items-center justify-between">
                    <h3 class="text-xl font-bold text-gray-900">Men's Singles</h3>
                    <div class="text-sm text-gray-500">Top 20 Players</div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="pb-3 text-left text-sm font-semibold text-gray-600">Rank</th>
                                <th class="pb-3 text-left text-sm font-semibold text-gray-600">Player</th>
                                <th class="pb-3 text-left text-sm font-semibold text-gray-600">Country</th>
                                <th class="pb-3 text-right text-sm font-semibold text-gray-600">Points</th>
                                <th class="pb-3 text-center text-sm font-semibold text-gray-600">Change</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr class="group hover:bg-gray-50">
                                <td class="py-4">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-yellow-100 text-sm font-bold text-yellow-800">1</div>
                                </td>
                                <td class="py-4">
                                    <div class="font-semibold text-gray-900">SHI Yu Qi</div>
                                </td>
                                <td class="py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="h-5 w-7 rounded bg-red-500 flex items-center justify-center">
                                            <span class="text-xs font-bold text-white">CHN</span>
                                        </div>
                                        <span class="text-sm text-gray-600">China</span>
                                    </div>
                                </td>
                                <td class="py-4 text-right font-mono text-sm">98,765</td>
                                <td class="py-4 text-center">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-800">
                                        <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M7 14l5-5 5 5z"/>
                                        </svg>
                                        +1
                                    </span>
                                </td>
                            </tr>
                            <tr class="group hover:bg-gray-50">
                                <td class="py-4">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 text-sm font-bold text-gray-800">2</div>
                                </td>
                                <td class="py-4">
                                    <div class="font-semibold text-gray-900">Anders ANTONSEN</div>
                                </td>
                                <td class="py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="h-5 w-7 rounded bg-red-600 flex items-center justify-center">
                                            <span class="text-xs font-bold text-white">DEN</span>
                                        </div>
                                        <span class="text-sm text-gray-600">Denmark</span>
                                    </div>
                                </td>
                                <td class="py-4 text-right font-mono text-sm">95,123</td>
                                <td class="py-4 text-center">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-red-100 px-2 py-1 text-xs font-medium text-red-800">
                                        <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M17 10l-5 5-5-5z"/>
                                        </svg>
                                        -1
                                    </span>
                                </td>
                            </tr>
                            <tr class="group hover:bg-gray-50">
                                <td class="py-4">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-orange-100 text-sm font-bold text-orange-800">3</div>
                                </td>
                                <td class="py-4">
                                    <div class="font-semibold text-gray-900">Kunlavut VITIDSARN</div>
                                </td>
                                <td class="py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="h-5 w-7 rounded bg-blue-600 flex items-center justify-center">
                                            <span class="text-xs font-bold text-white">THA</span>
                                        </div>
                                        <span class="text-sm text-gray-600">Thailand</span>
                                    </div>
                                </td>
                                <td class="py-4 text-right font-mono text-sm">93,450</td>
                                <td class="py-4 text-center">
                                    <span class="inline-flex items-center rounded-full bg-gray-100 px-2 py-1 text-xs font-medium text-gray-800">
                                        —
                                    </span>
                                </td>
                            </tr>
                            <tr class="group hover:bg-gray-50">
                                <td class="py-4">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 text-sm font-bold text-gray-800">4</div>
                                </td>
                                <td class="py-4">
                                    <div class="font-semibold text-gray-900">Viktor AXELSEN</div>
                                </td>
                                <td class="py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="h-5 w-7 rounded bg-red-600 flex items-center justify-center">
                                            <span class="text-xs font-bold text-white">DEN</span>
                                        </div>
                                        <span class="text-sm text-gray-600">Denmark</span>
                                    </div>
                                </td>
                                <td class="py-4 text-right font-mono text-sm">91,200</td>
                                <td class="py-4 text-center">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-800">
                                        <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M7 14l5-5 5 5z"/>
                                        </svg>
                                        +2
                                    </span>
                                </td>
                            </tr>
                            <tr class="group hover:bg-gray-50">
                                <td class="py-4">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 text-sm font-bold text-gray-800">5</div>
                                </td>
                                <td class="py-4">
                                    <div class="font-semibold text-gray-900">Anthony Sinisuka GINTING</div>
                                </td>
                                <td class="py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="h-5 w-7 rounded bg-red-500 flex items-center justify-center">
                                            <span class="text-xs font-bold text-white">INA</span>
                                        </div>
                                        <span class="text-sm text-gray-600">Indonesia</span>
                                    </div>
                                </td>
                                <td class="py-4 text-right font-mono text-sm">89,750</td>
                                <td class="py-4 text-center">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-red-100 px-2 py-1 text-xs font-medium text-red-800">
                                        <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M17 10l-5 5-5-5z"/>
                                        </svg>
                                        -2
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="mt-6 text-center">
                    <button class="rounded-full border border-gray-300 bg-white px-6 py-3 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        View Full Rankings
                    </button>
                </div>
            </div>
        </div>

        <!-- Women's Singles Rankings -->
        <div id="womens-singles" class="ranking-content hidden">
            <div class="rounded-2xl bg-white p-6 shadow-sm border border-gray-100">
                <div class="mb-6 flex items-center justify-between">
                    <h3 class="text-xl font-bold text-gray-900">Women's Singles</h3>
                    <div class="text-sm text-gray-500">Top 20 Players</div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="pb-3 text-left text-sm font-semibold text-gray-600">Rank</th>
                                <th class="pb-3 text-left text-sm font-semibold text-gray-600">Player</th>
                                <th class="pb-3 text-left text-sm font-semibold text-gray-600">Country</th>
                                <th class="pb-3 text-right text-sm font-semibold text-gray-600">Points</th>
                                <th class="pb-3 text-center text-sm font-semibold text-gray-600">Change</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr class="group hover:bg-gray-50">
                                <td class="py-4">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-yellow-100 text-sm font-bold text-yellow-800">1</div>
                                </td>
                                <td class="py-4">
                                    <div class="font-semibold text-gray-900">An Se Young</div>
                                </td>
                                <td class="py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="h-5 w-7 rounded bg-blue-600 flex items-center justify-center">
                                            <span class="text-xs font-bold text-white">KOR</span>
                                        </div>
                                        <span class="text-sm text-gray-600">Korea</span>
                                    </div>
                                </td>
                                <td class="py-4 text-right font-mono text-sm">100,120</td>
                                <td class="py-4 text-center">
                                    <span class="inline-flex items-center rounded-full bg-gray-100 px-2 py-1 text-xs font-medium text-gray-800">
                                        —
                                    </span>
                                </td>
                            </tr>
                            <tr class="group hover:bg-gray-50">
                                <td class="py-4">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 text-sm font-bold text-gray-800">2</div>
                                </td>
                                <td class="py-4">
                                    <div class="font-semibold text-gray-900">Chen Yufei</div>
                                </td>
                                <td class="py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="h-5 w-7 rounded bg-red-500 flex items-center justify-center">
                                            <span class="text-xs font-bold text-white">CHN</span>
                                        </div>
                                        <span class="text-sm text-gray-600">China</span>
                                    </div>
                                </td>
                                <td class="py-4 text-right font-mono text-sm">97,330</td>
                                <td class="py-4 text-center">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-800">
                                        <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M7 14l5-5 5 5z"/>
                                        </svg>
                                        +1
                                    </span>
                                </td>
                            </tr>
                            <tr class="group hover:bg-gray-50">
                                <td class="py-4">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-orange-100 text-sm font-bold text-orange-800">3</div>
                                </td>
                                <td class="py-4">
                                    <div class="font-semibold text-gray-900">Akane Yamaguchi</div>
                                </td>
                                <td class="py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="h-5 w-7 rounded bg-red-600 flex items-center justify-center">
                                            <span class="text-xs font-bold text-white">JPN</span>
                                        </div>
                                        <span class="text-sm text-gray-600">Japan</span>
                                    </div>
                                </td>
                                <td class="py-4 text-right font-mono text-sm">95,200</td>
                                <td class="py-4 text-center">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-red-100 px-2 py-1 text-xs font-medium text-red-800">
                                        <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M17 10l-5 5-5-5z"/>
                                        </svg>
                                        -1
                                    </span>
                                </td>
                            </tr>
                            <tr class="group hover:bg-gray-50">
                                <td class="py-4">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 text-sm font-bold text-gray-800">4</div>
                                </td>
                                <td class="py-4">
                                    <div class="font-semibold text-gray-900">Carolina MARIN</div>
                                </td>
                                <td class="py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="h-5 w-7 rounded bg-yellow-500 flex items-center justify-center">
                                            <span class="text-xs font-bold text-white">ESP</span>
                                        </div>
                                        <span class="text-sm text-gray-600">Spain</span>
                                    </div>
                                </td>
                                <td class="py-4 text-right font-mono text-sm">92,800</td>
                                <td class="py-4 text-center">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-800">
                                        <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M7 14l5-5 5 5z"/>
                                        </svg>
                                        +3
                                    </span>
                                </td>
                            </tr>
                            <tr class="group hover:bg-gray-50">
                                <td class="py-4">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 text-sm font-bold text-gray-800">5</div>
                                </td>
                                <td class="py-4">
                                    <div class="font-semibold text-gray-900">Tai Tzu Ying</div>
                                </td>
                                <td class="py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="h-5 w-7 rounded bg-blue-500 flex items-center justify-center">
                                            <span class="text-xs font-bold text-white">TPE</span>
                                        </div>
                                        <span class="text-sm text-gray-600">Chinese Taipei</span>
                                    </div>
                                </td>
                                <td class="py-4 text-right font-mono text-sm">90,150</td>
                                <td class="py-4 text-center">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-red-100 px-2 py-1 text-xs font-medium text-red-800">
                                        <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M17 10l-5 5-5-5z"/>
                                        </svg>
                                        -2
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="mt-6 text-center">
                    <button class="rounded-full border border-gray-300 bg-white px-6 py-3 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        View Full Rankings
                    </button>
                </div>
            </div>
        </div>

        <!-- Men's Doubles Rankings -->
        <div id="mens-doubles" class="ranking-content hidden">
            <div class="rounded-2xl bg-white p-6 shadow-sm border border-gray-100">
                <div class="mb-6 flex items-center justify-between">
                    <h3 class="text-xl font-bold text-gray-900">Men's Doubles</h3>
                    <div class="text-sm text-gray-500">Top 20 Pairs</div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="pb-3 text-left text-sm font-semibold text-gray-600">Rank</th>
                                <th class="pb-3 text-left text-sm font-semibold text-gray-600">Players</th>
                                <th class="pb-3 text-left text-sm font-semibold text-gray-600">Country</th>
                                <th class="pb-3 text-right text-sm font-semibold text-gray-600">Points</th>
                                <th class="pb-3 text-center text-sm font-semibold text-gray-600">Change</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr class="group hover:bg-gray-50">
                                <td class="py-4">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-yellow-100 text-sm font-bold text-yellow-800">1</div>
                                </td>
                                <td class="py-4">
                                    <div class="font-semibold text-gray-900">Liang Weikeng / Wang Chang</div>
                                </td>
                                <td class="py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="h-5 w-7 rounded bg-red-500 flex items-center justify-center">
                                            <span class="text-xs font-bold text-white">CHN</span>
                                        </div>
                                        <span class="text-sm text-gray-600">China</span>
                                    </div>
                                </td>
                                <td class="py-4 text-right font-mono text-sm">100,010</td>
                                <td class="py-4 text-center">
                                    <span class="inline-flex items-center rounded-full bg-gray-100 px-2 py-1 text-xs font-medium text-gray-800">
                                        —
                                    </span>
                                </td>
                            </tr>
                            <tr class="group hover:bg-gray-50">
                                <td class="py-4">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 text-sm font-bold text-gray-800">2</div>
                                </td>
                                <td class="py-4">
                                    <div class="font-semibold text-gray-900">Fajar Alfian / Muhammad Rian Ardianto</div>
                                </td>
                                <td class="py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="h-5 w-7 rounded bg-red-500 flex items-center justify-center">
                                            <span class="text-xs font-bold text-white">INA</span>
                                        </div>
                                        <span class="text-sm text-gray-600">Indonesia</span>
                                    </div>
                                </td>
                                <td class="py-4 text-right font-mono text-sm">99,010</td>
                                <td class="py-4 text-center">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-800">
                                        <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M7 14l5-5 5 5z"/>
                                        </svg>
                                        +1
                                    </span>
                                </td>
                            </tr>
                            <tr class="group hover:bg-gray-50">
                                <td class="py-4">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-orange-100 text-sm font-bold text-orange-800">3</div>
                                </td>
                                <td class="py-4">
                                    <div class="font-semibold text-gray-900">Kim Astrup / Anders Skaarup Rasmussen</div>
                                </td>
                                <td class="py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="h-5 w-7 rounded bg-red-600 flex items-center justify-center">
                                            <span class="text-xs font-bold text-white">DEN</span>
                                        </div>
                                        <span class="text-sm text-gray-600">Denmark</span>
                                    </div>
                                </td>
                                <td class="py-4 text-right font-mono text-sm">96,000</td>
                                <td class="py-4 text-center">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-red-100 px-2 py-1 text-xs font-medium text-red-800">
                                        <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M17 10l-5 5-5-5z"/>
                                        </svg>
                                        -1
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="mt-6 text-center">
                    <button class="rounded-full border border-gray-300 bg-white px-6 py-3 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        View Full Rankings
                    </button>
                </div>
            </div>
        </div>

        <!-- Women's Doubles Rankings -->
        <div id="womens-doubles" class="ranking-content hidden">
            <div class="rounded-2xl bg-white p-6 shadow-sm border border-gray-100">
                <div class="mb-6 flex items-center justify-between">
                    <h3 class="text-xl font-bold text-gray-900">Women's Doubles</h3>
                    <div class="text-sm text-gray-500">Top 20 Pairs</div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="pb-3 text-left text-sm font-semibold text-gray-600">Rank</th>
                                <th class="pb-3 text-left text-sm font-semibold text-gray-600">Players</th>
                                <th class="pb-3 text-left text-sm font-semibold text-gray-600">Country</th>
                                <th class="pb-3 text-right text-sm font-semibold text-gray-600">Points</th>
                                <th class="pb-3 text-center text-sm font-semibold text-gray-600">Change</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr class="group hover:bg-gray-50">
                                <td class="py-4">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-yellow-100 text-sm font-bold text-yellow-800">1</div>
                                </td>
                                <td class="py-4">
                                    <div class="font-semibold text-gray-900">Chen Qingchen / Jia Yifan</div>
                                </td>
                                <td class="py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="h-5 w-7 rounded bg-red-500 flex items-center justify-center">
                                            <span class="text-xs font-bold text-white">CHN</span>
                                        </div>
                                        <span class="text-sm text-gray-600">China</span>
                                    </div>
                                </td>
                                <td class="py-4 text-right font-mono text-sm">98,500</td>
                                <td class="py-4 text-center">
                                    <span class="inline-flex items-center rounded-full bg-gray-100 px-2 py-1 text-xs font-medium text-gray-800">
                                        —
                                    </span>
                                </td>
                            </tr>
                            <tr class="group hover:bg-gray-50">
                                <td class="py-4">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 text-sm font-bold text-gray-800">2</div>
                                </td>
                                <td class="py-4">
                                    <div class="font-semibold text-gray-900">Baek Ha Na / Lee So Hee</div>
                                </td>
                                <td class="py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="h-5 w-7 rounded bg-blue-600 flex items-center justify-center">
                                            <span class="text-xs font-bold text-white">KOR</span>
                                        </div>
                                        <span class="text-sm text-gray-600">Korea</span>
                                    </div>
                                </td>
                                <td class="py-4 text-right font-mono text-sm">95,200</td>
                                <td class="py-4 text-center">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-800">
                                        <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M7 14l5-5 5 5z"/>
                                        </svg>
                                        +2
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="mt-6 text-center">
                    <button class="rounded-full border border-gray-300 bg-white px-6 py-3 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        View Full Rankings
                    </button>
                </div>
            </div>
        </div>

        <!-- Mixed Doubles Rankings -->
        <div id="mixed-doubles" class="ranking-content hidden">
            <div class="rounded-2xl bg-white p-6 shadow-sm border border-gray-100">
                <div class="mb-6 flex items-center justify-between">
                    <h3 class="text-xl font-bold text-gray-900">Mixed Doubles</h3>
                    <div class="text-sm text-gray-500">Top 20 Pairs</div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="pb-3 text-left text-sm font-semibold text-gray-600">Rank</th>
                                <th class="pb-3 text-left text-sm font-semibold text-gray-600">Players</th>
                                <th class="pb-3 text-left text-sm font-semibold text-gray-600">Country</th>
                                <th class="pb-3 text-right text-sm font-semibold text-gray-600">Points</th>
                                <th class="pb-3 text-center text-sm font-semibold text-gray-600">Change</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr class="group hover:bg-gray-50">
                                <td class="py-4">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-yellow-100 text-sm font-bold text-yellow-800">1</div>
                                </td>
                                <td class="py-4">
                                    <div class="font-semibold text-gray-900">Zheng Siwei / Huang Yaqiong</div>
                                </td>
                                <td class="py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="h-5 w-7 rounded bg-red-500 flex items-center justify-center">
                                            <span class="text-xs font-bold text-white">CHN</span>
                                        </div>
                                        <span class="text-sm text-gray-600">China</span>
                                    </div>
                                </td>
                                <td class="py-4 text-right font-mono text-sm">105,320</td>
                                <td class="py-4 text-center">
                                    <span class="inline-flex items-center rounded-full bg-gray-100 px-2 py-1 text-xs font-medium text-gray-800">
                                        —
                                    </span>
                                </td>
                            </tr>
                            <tr class="group hover:bg-gray-50">
                                <td class="py-4">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 text-sm font-bold text-gray-800">2</div>
                                </td>
                                <td class="py-4">
                                    <div class="font-semibold text-gray-900">Kim Won Ho / Jeong Na Eun</div>
                                </td>
                                <td class="py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="h-5 w-7 rounded bg-blue-600 flex items-center justify-center">
                                            <span class="text-xs font-bold text-white">KOR</span>
                                        </div>
                                        <span class="text-sm text-gray-600">Korea</span>
                                    </div>
                                </td>
                                <td class="py-4 text-right font-mono text-sm">89,450</td>
                                <td class="py-4 text-center">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-800">
                                        <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M7 14l5-5 5 5z"/>
                                        </svg>
                                        +1
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="mt-6 text-center">
                    <button class="rounded-full border border-gray-300 bg-white px-6 py-3 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        View Full Rankings
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Tab functionality for rankings
document.addEventListener('DOMContentLoaded', function() {
    const tabButtons = document.querySelectorAll('.ranking-tab-btn');
    const tabContents = document.querySelectorAll('.ranking-content');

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

            // Hide all tab contents
            tabContents.forEach(content => {
                content.classList.add('hidden');
            });

            // Show target tab content
            const targetContent = document.getElementById(targetTab);
            if (targetContent) {
                targetContent.classList.remove('hidden');
            }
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
