@extends('frontend.layouts.master')

@section('content')
@php
    use Illuminate\Support\Str;
@endphp

<section class="relative overflow-hidden bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 py-24 text-white">
    <div class="absolute inset-0 opacity-40" style="background: radial-gradient(circle at 20% 20%, rgba(255,153,0,0.25), transparent 60%), radial-gradient(circle at 80% 30%, rgba(255,153,0,0.2), transparent 55%), radial-gradient(circle at 50% 80%, rgba(255,153,0,0.25), transparent 60%);"></div>
    <div class="relative mx-auto flex max-w-6xl flex-col gap-16 px-6 lg:flex-row lg:items-center lg:px-12">
        <div class="flex-1 space-y-6">
            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-1 text-sm font-semibold uppercase tracking-[0.3em] text-slate-200">
                <i class="fas fa-flask"></i>
                Research & Innovation
            </span>
            <h1 class="text-4xl font-bold leading-tight sm:text-5xl lg:text-6xl">
                Advanced laboratories for <span class="bg-gradient-to-r from-cyan-400 to-orange-300 bg-clip-text text-transparent">cutting-edge research</span>
            </h1>
            <p class="max-w-xl text-lg text-slate-200">
                Discover our state-of-the-art research facilities equipped with advanced technology and led by expert faculty. Our labs drive innovation across multiple disciplines.
            </p>
            <div class="flex flex-wrap gap-3">
                <a href="#labs" class="inline-flex items-center gap-2 rounded-full px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-slate-900/20 transition hover:-translate-y-0.5 active:scale-95" style="background-color: #ff9900; hover:background-color: #e68a00;">
                    Explore Labs
                    <i class="fas fa-arrow-right text-xs"></i>
                </a>
                <a href="#departments" class="inline-flex items-center gap-2 rounded-full border border-white/40 px-6 py-3 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:border-white">
                    Academic Departments
                    <i class="fas fa-compass text-xs"></i>
                </a>
            </div>
        </div>
        <div class="flex-1">
            <div class="grid gap-4 sm:grid-cols-2">
                @foreach ($stats as $stat)
                    <div class="rounded-2xl border border-white/10 bg-white/10 p-6 backdrop-blur shadow-lg shadow-slate-900/20">
                        <div class="flex items-center justify-between">
                            <span class="inline-flex size-11 items-center justify-center rounded-full text-white shadow-lg shadow-black/20" style="background-color: #ff9900;">
                                <i class="fas {{ $stat['icon'] }}"></i>
                            </span>
                            <span class="text-sm font-semibold uppercase tracking-[0.2em] text-white/70">{{ $stat['label'] }}</span>
                        </div>
                        <p class="mt-4 text-3xl font-bold">{{ number_format($stat['value']) }}</p>
                        <p class="mt-1 text-sm text-white/70">Active {{ Str::lower($stat['label']) }} across campus</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- Enhanced Labs Section with Search & Suggestions -->
<section id="labs" class="relative overflow-hidden bg-slate-50 py-20 dark:bg-slate-900/60">
    <div class="absolute inset-0 opacity-70" style="background: radial-gradient(circle at 25% 25%, rgba(255,153,0,0.12), transparent 60%), radial-gradient(circle at 80% 70%, rgba(255,153,0,0.12), transparent 55%);"></div>
    <div class="relative mx-auto max-w-7xl px-6 lg:px-12">
        <div class="mb-12 flex flex-col gap-6 text-center">
            <span class="inline-flex w-fit items-center gap-2 self-center rounded-full px-4 py-1 text-xs font-semibold text-white dark:text-orange-200" style="background-color: #ff9900;">
                <i class="fas fa-microscope"></i>
                Research Facilities
            </span>
            <h2 class="text-3xl font-bold text-slate-900 dark:text-white sm:text-4xl">
                Advanced Research Laboratories
            </h2>
            <p class="max-w-3xl self-center text-base text-slate-600 dark:text-slate-300">
                State-of-the-art laboratories equipped with cutting-edge technology for innovative research and hands-on learning experiences.
            </p>

            <!-- Enhanced Search Bar with Suggestions -->
            <div class="mx-auto mt-6 w-full max-w-2xl">
                <div class="relative">
                    <input
                        type="text"
                        id="labSearch"
                        placeholder="Search laboratories by name, department, equipment, or research area..."
                        class="w-full rounded-2xl border border-slate-300 bg-white/80 py-4 pl-12 pr-6 text-slate-700 shadow-lg shadow-slate-200/50 backdrop-blur-sm placeholder:text-slate-400 focus:border-orange-300 focus:ring-2 focus:ring-orange-200/50 dark:border-slate-600 dark:bg-slate-800/80 dark:text-white dark:shadow-slate-900/50 dark:placeholder:text-slate-500 dark:focus:border-orange-500 dark:focus:ring-orange-500/20"
                        autocomplete="off"
                    >
                    <div class="absolute left-4 top-1/2 -translate-y-1/2">
                        <i class="fas fa-search text-slate-400"></i>
                    </div>
                    <button
                        id="searchButton"
                        class="absolute right-2 top-1/2 -translate-y-1/2 rounded-xl px-4 py-2 text-sm font-semibold text-white transition-all hover:bg-orange-600 active:scale-95"
                        style="background-color: #ff9900;"
                    >
                        Search
                    </button>

                    <!-- Suggestions Dropdown -->
                    <div id="searchSuggestions" class="absolute top-full left-0 right-0 mt-2 bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-700 overflow-hidden z-50 hidden">
                        <div class="max-h-80 overflow-y-auto">
                            <!-- Suggestions will be populated here -->
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Labs Grid -->
        <div id="labsContainer" class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($recentLabs as $lab)
                <article class="lab-card group relative flex h-full flex-col overflow-hidden rounded-3xl border border-slate-200 bg-white p-6 shadow-xl transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl dark:border-slate-700 dark:bg-slate-800">
                    <!-- Status Badge -->
                    <div class="absolute right-6 top-6">
                        <span class="inline-flex items-center gap-1 rounded-full px-3 py-1 text-xs font-semibold text-white" style="background-color: #ff9900;">
                            <i class="fas fa-circle text-[8px]"></i>
                            Active
                        </span>
                    </div>

                    <!-- Lab Icon -->
                    <div class="mb-4 inline-flex size-14 items-center justify-center rounded-2xl text-white shadow-lg" style="background-color: #ff9900;">
                        <i class="fas fa-flask text-lg"></i>
                    </div>

                    <!-- Lab Info -->
                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-slate-900 dark:text-white">{{ $lab->name }}</h3>
                        <p class="mt-2 text-sm font-medium" style="color: #ff9900;">
                            {{ $lab->department->name ?? 'Interdisciplinary Lab' }}
                        </p>
                        <p class="mt-3 text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                            {{ Str::limit($lab->description, 120) ?? 'Advanced research facility equipped with modern instrumentation and technology.' }}
                        </p>
                    </div>

                    <!-- Lab Details -->
                    <div class="mt-6 space-y-4">
                        <!-- Lab Head -->
                        <div class="flex items-center gap-3">
                            <div class="flex size-10 items-center justify-center rounded-full bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300">
                                <i class="fas fa-user-tie text-sm"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-slate-800 dark:text-slate-200 truncate">
                                    {{ $lab->headTeacher->name ?? 'Professor In Charge' }}
                                </p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Lab Director</p>
                            </div>
                        </div>

                        <!-- Location & Capacity -->
                        <div class="grid grid-cols-2 gap-3 text-xs">
                            <div class="flex items-center gap-2 text-slate-600 dark:text-slate-400">
                                <i class="fas fa-map-marker-alt" style="color: #ff9900;"></i>
                                <span>{{ $lab->location ?? 'Main Campus' }}</span>
                            </div>
                            <div class="flex items-center gap-2 text-slate-600 dark:text-slate-400">
                                <i class="fas fa-users text-cyan-500"></i>
                                <span>Capacity: {{ $lab->capacity ?? '20' }} students</span>
                            </div>
                        </div>

                        <!-- Equipment Tags -->
                        <div class="flex flex-wrap gap-1">
                            @php
                                $equipment = $lab->equipment ? explode(',', $lab->equipment) : ['Microscopy', 'Spectroscopy', 'Computing'];
                            @endphp
                            @foreach (array_slice($equipment, 0, 3) as $eq)
                                <span class="inline-flex items-center rounded-full bg-slate-100 px-2 py-1 text-[10px] font-medium text-slate-700 dark:bg-slate-700 dark:text-slate-300">
                                    {{ trim($eq) }}
                                </span>
                            @endforeach
                            @if(count($equipment) > 3)
                                <span class="inline-flex items-center rounded-full bg-slate-100 px-2 py-1 text-[10px] font-medium text-slate-700 dark:bg-slate-700 dark:text-slate-300">
                                    +{{ count($equipment) - 3 }} more
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Action Button -->
                    <div class="mt-6 pt-4 border-t border-slate-200 dark:border-slate-700">
                        <a href="{{ route('labs.show', $lab->id) }}" class="group/lab-btn block w-full rounded-xl py-3 text-center text-sm font-semibold text-white transition-all hover:bg-orange-600 dark:hover:bg-orange-600" style="background-color: #ff9900;">
                            <span class="flex items-center justify-center gap-2">
                                View Lab Details
                                <i class="fas fa-arrow-right text-xs transition-transform group-hover/lab-btn:translate-x-1"></i>
                            </span>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <!-- View All Labs Button -->
        <div class="mt-12 text-center">
            <a href="{{ route('labs.index') }}" class="inline-flex items-center gap-3 rounded-2xl px-8 py-4 text-sm font-semibold text-white shadow-lg shadow-orange-200/50 transition-all hover:-translate-y-0.5 hover:shadow-xl hover:shadow-orange-300/50 dark:shadow-orange-900/50 dark:hover:shadow-orange-900" style="background-color: #ff9900;">
                <i class="fas fa-list"></i>
                View All Laboratories
                <i class="fas fa-arrow-right text-xs transition-transform group-hover:translate-x-1"></i>
            </a>
        </div>
    </div>
</section>

<!-- Mosque Section -->
<section id="mosque" class="relative overflow-hidden bg-gradient-to-br from-orange-50 to-amber-50 py-20 dark:from-slate-800 dark:to-slate-900">
    <div class="absolute inset-0 opacity-30" style="background: radial-gradient(circle at 20% 80%, rgba(255,153,0,0.15), transparent 50%), radial-gradient(circle at 80% 20%, rgba(255,153,0,0.1), transparent 50%);"></div>

    <div class="relative mx-auto max-w-7xl px-6 lg:px-12">
        <div class="flex flex-col lg:flex-row gap-12 items-center">
            <!-- Image Section -->
            <div class="lg:w-1/2">
                <div class="relative rounded-3xl overflow-hidden shadow-2xl">
                    <img
                        src="https://images.unsplash.com/photo-1565688486637-32b4b4130d08?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80"
                        alt="University Mosque"
                        class="w-full h-96 object-cover transition-transform duration-700 hover:scale-105"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                    <div class="absolute bottom-6 left-6 text-white">
                        <span class="inline-flex items-center gap-2 rounded-full bg-white/20 px-4 py-2 text-sm font-semibold backdrop-blur-sm">
                            <i class="fas fa-mosque"></i>
                            Spiritual Center
                        </span>
                    </div>
                </div>
            </div>

            <!-- Text Content -->
            <div class="lg:w-1/2 space-y-6">
                <span class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold text-white" style="background-color: #ff9900;">
                    <i class="fas fa-star-and-crescent"></i>
                    Campus Mosque
                </span>

                <h2 class="text-4xl font-bold text-slate-900 dark:text-white">
                    University <span style="color: #ff9900;">Mosque</span>
                </h2>

                <p class="text-lg text-slate-600 dark:text-slate-300 leading-relaxed">
                    Our beautiful campus mosque serves as a spiritual sanctuary for students, faculty, and staff. It provides a peaceful environment for prayer, reflection, and community gatherings.
                </p>

                <div class="space-y-4">
                    <div class="flex items-center gap-4">
                        <div class="flex size-12 items-center justify-center rounded-xl text-white" style="background-color: #ff9900;">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-slate-900 dark:text-white">Prayer Times</h4>
                            <p class="text-sm text-slate-600 dark:text-slate-400">Daily prayers with jumu'ah congregation every Friday</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="flex size-12 items-center justify-center rounded-xl text-white" style="background-color: #ff9900;">
                            <i class="fas fa-users"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-slate-900 dark:text-white">Capacity</h4>
                            <p class="text-sm text-slate-600 dark:text-slate-400">Accommodates up to 500 worshippers</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="flex size-12 items-center justify-center rounded-xl text-white" style="background-color: #ff9900;">
                            <i class="fas fa-book"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-slate-900 dark:text-white">Quran Classes</h4>
                            <p class="text-sm text-slate-600 dark:text-slate-400">Regular Islamic studies and Quran memorization programs</p>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap gap-3 pt-4">
                    <a href="#" class="inline-flex items-center gap-2 rounded-xl px-6 py-3 text-sm font-semibold text-white transition-all hover:bg-orange-600 hover:-translate-y-0.5" style="background-color: #ff9900;">
                        <i class="fas fa-calendar-alt"></i>
                        Prayer Schedule
                    </a>
                    <a href="#" class="inline-flex items-center gap-2 rounded-xl border px-6 py-3 text-sm font-semibold transition-all hover:bg-orange-50 dark:hover:bg-orange-500/10" style="border-color: #ff9900; color: #ff9900;">
                        <i class="fas fa-info-circle"></i>
                        Learn More
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Park Section -->
<section id="park" class="relative overflow-hidden bg-gradient-to-br from-orange-50 to-amber-50 py-20 dark:from-slate-800 dark:to-slate-900">
    <div class="absolute inset-0 opacity-40" style="background: radial-gradient(circle at 10% 20%, rgba(255,153,0,0.1), transparent 40%), radial-gradient(circle at 90% 80%, rgba(255,153,0,0.15), transparent 40%);"></div>

    <div class="relative mx-auto max-w-7xl px-6 lg:px-12">
        <div class="text-center mb-16">
            <span class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold text-white" style="background-color: #ff9900;">
                <i class="fas fa-tree"></i>
                Natural Beauty
            </span>
            <h2 class="text-4xl font-bold text-slate-900 dark:text-white mt-4">
                University <span style="color: #ff9900;">Botanical Park</span>
            </h2>
            <p class="max-w-2xl mx-auto text-lg text-slate-600 dark:text-slate-300 mt-4">
                A serene oasis in the heart of our campus, perfect for relaxation, study sessions, and connecting with nature.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Park Features -->
            <div class="space-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="bg-white/80 dark:bg-slate-800/80 rounded-2xl p-6 shadow-lg backdrop-blur-sm border border-white/20 dark:border-slate-700/50">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="flex size-12 items-center justify-center rounded-xl text-white" style="background-color: #ff9900;">
                                <i class="fas fa-walking"></i>
                            </div>
                            <h4 class="font-semibold text-slate-900 dark:text-white">Walking Trails</h4>
                        </div>
                        <p class="text-sm text-slate-600 dark:text-slate-400">2.5 km of scenic walking paths through diverse botanical gardens</p>
                    </div>

                    <div class="bg-white/80 dark:bg-slate-800/80 rounded-2xl p-6 shadow-lg backdrop-blur-sm border border-white/20 dark:border-slate-700/50">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="flex size-12 items-center justify-center rounded-xl text-white" style="background-color: #ff9900;">
                                <i class="fas fa-water"></i>
                            </div>
                            <h4 class="font-semibold text-slate-900 dark:text-white">Fountain Plaza</h4>
                        </div>
                        <p class="text-sm text-slate-600 dark:text-slate-400">Central fountain with seating areas for relaxation and socializing</p>
                    </div>

                    <div class="bg-white/80 dark:bg-slate-800/80 rounded-2xl p-6 shadow-lg backdrop-blur-sm border border-white/20 dark:border-slate-700/50">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="flex size-12 items-center justify-center rounded-xl text-white" style="background-color: #ff9900;">
                                <i class="fas fa-utensils"></i>
                            </div>
                            <h4 class="font-semibold text-slate-900 dark:text-white">Picnic Areas</h4>
                        </div>
                        <p class="text-sm text-slate-600 dark:text-slate-400">Designated picnic spots with tables and beautiful natural scenery</p>
                    </div>

                    <div class="bg-white/80 dark:bg-slate-800/80 rounded-2xl p-6 shadow-lg backdrop-blur-sm border border-white/20 dark:border-slate-700/50">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="flex size-12 items-center justify-center rounded-xl text-white" style="background-color: #ff9900;">
                                <i class="fas fa-feather"></i>
                            </div>
                            <h4 class="font-semibold text-slate-900 dark:text-white">Wildlife</h4>
                        </div>
                        <p class="text-sm text-slate-600 dark:text-slate-400">Home to various bird species and small wildlife in natural habitats</p>
                    </div>
                </div>

                <div class="rounded-2xl p-8 text-white shadow-xl" style="background-color: #ff9900;">
                    <div class="flex items-center gap-4">
                        <div class="flex size-16 items-center justify-center rounded-xl bg-white/20 backdrop-blur-sm">
                            <i class="fas fa-clock text-2xl"></i>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold">Open Daily</h4>
                            <p class="text-orange-100">6:00 AM - 10:00 PM</p>
                            <p class="text-sm text-orange-200 mt-1">Free access for all students and staff</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Park Image Gallery -->
            <div class="relative">
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-4">
                        <div class="rounded-2xl overflow-hidden shadow-lg">
                            <img
                                src="https://images.unsplash.com/photo-1519832979-6fa011b87667?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80"
                                alt="Park walking trail"
                                class="w-full h-48 object-cover transition-transform duration-500 hover:scale-110"
                            >
                        </div>
                        <div class="rounded-2xl overflow-hidden shadow-lg">
                            <img
                                src="https://images.unsplash.com/photo-1571775300222-72d21c5df699?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80"
                                alt="Park fountain"
                                class="w-full h-32 object-cover transition-transform duration-500 hover:scale-110"
                            >
                        </div>
                    </div>
                    <div class="space-y-4 pt-8">
                        <div class="rounded-2xl overflow-hidden shadow-lg">
                            <img
                                src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80"
                                alt="Park seating area"
                                class="w-full h-32 object-cover transition-transform duration-500 hover:scale-110"
                            >
                        </div>
                        <div class="rounded-2xl overflow-hidden shadow-lg">
                            <img
                                src="https://images.unsplash.com/photo-1469474968028-56623f02e42e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80"
                                alt="Park natural scenery"
                                class="w-full h-48 object-cover transition-transform duration-500 hover:scale-110"
                            >
                        </div>
                    </div>
                </div>

                <div class="absolute -bottom-6 -left-6 bg-white dark:bg-slate-800 rounded-2xl p-6 shadow-2xl border border-slate-200 dark:border-slate-700">
                    <div class="flex items-center gap-3">
                        <div class="flex size-14 items-center justify-center rounded-xl text-white" style="background-color: #ff9900;">
                            <i class="fas fa-heart text-xl"></i>
                        </div>
                        <div>
                            <p class="font-bold text-slate-900 dark:text-white text-lg">Student Favorite</p>
                            <p class="text-sm text-slate-600 dark:text-slate-400">Rated 4.8/5 by students</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('labSearch');
    const searchButton = document.getElementById('searchButton');
    const suggestionsContainer = document.getElementById('searchSuggestions');
    const labCards = document.querySelectorAll('.lab-card');
    let currentSuggestions = [];

    // Debounce function to limit API calls
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    // Fetch search suggestions
    async function fetchSuggestions(query) {
        if (query.length < 2) {
            hideSuggestions();
            return;
        }

        try {
            const response = await fetch(`/api/labs/suggestions?q=${encodeURIComponent(query)}`);
            const suggestions = await response.json();
            displaySuggestions(suggestions);
        } catch (error) {
            console.error('Error fetching suggestions:', error);
        }
    }

    // Display suggestions in dropdown
    function displaySuggestions(suggestions) {
        if (!suggestions || suggestions.length === 0) {
            hideSuggestions();
            return;
        }

        currentSuggestions = suggestions;
        const suggestionsHTML = suggestions.map(suggestion => `
            <div class="suggestion-item p-3 border-b border-slate-100 dark:border-slate-700 cursor-pointer hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors" data-lab-id="${suggestion.id}">
                <div class="flex items-center gap-3">
                    <div class="flex size-10 items-center justify-center rounded-xl text-white" style="background-color: #ff9900;">
                        <i class="fas fa-flask text-sm"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-slate-800 dark:text-slate-200 truncate">${suggestion.name}</p>
                        <p class="text-sm text-slate-500 dark:text-slate-400 truncate">${suggestion.department}</p>
                    </div>
                </div>
            </div>
        `).join('');

        suggestionsContainer.innerHTML = suggestionsHTML;
        suggestionsContainer.classList.remove('hidden');

        // Add click event listeners to suggestions
        document.querySelectorAll('.suggestion-item').forEach(item => {
            item.addEventListener('click', function() {
                const labId = this.getAttribute('data-lab-id');
                const suggestion = suggestions.find(s => s.id == labId);
                if (suggestion) {
                    searchInput.value = suggestion.name;
                    hideSuggestions();
                    performSearch(suggestion.name);
                }
            });
        });
    }

    function hideSuggestions() {
        suggestionsContainer.classList.add('hidden');
        currentSuggestions = [];
    }

    function performSearch(searchTerm = null) {
        const term = searchTerm || searchInput.value.toLowerCase().trim();

        if (term.length === 0) {
            // Show all labs if search is empty
            labCards.forEach(card => {
                card.style.display = 'flex';
            });
            return;
        }

        labCards.forEach(card => {
            const labName = card.querySelector('h3').textContent.toLowerCase();
            const department = card.querySelector('p').textContent.toLowerCase();
            const description = card.querySelector('p.leading-relaxed').textContent.toLowerCase();
            const equipment = Array.from(card.querySelectorAll('.flex-wrap span')).map(span => span.textContent.toLowerCase());

            const matches = labName.includes(term) ||
                           department.includes(term) ||
                           description.includes(term) ||
                           equipment.some(eq => eq.includes(term));

            card.style.display = matches ? 'flex' : 'none';
        });
    }

    // Event listeners
    const debouncedFetchSuggestions = debounce(fetchSuggestions, 300);

    searchInput.addEventListener('input', function(e) {
        const query = e.target.value.trim();
        if (query.length >= 2) {
            debouncedFetchSuggestions(query);
        } else {
            hideSuggestions();
        }
    });

    searchButton.addEventListener('click', () => {
        hideSuggestions();
        performSearch();
    });

    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            hideSuggestions();
            performSearch();
        }
    });

    // Hide suggestions when clicking outside
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !suggestionsContainer.contains(e.target)) {
            hideSuggestions();
        }
    });

    // Clear search on escape
    searchInput.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            searchInput.value = '';
            hideSuggestions();
            labCards.forEach(card => card.style.display = 'flex');
        }
    });
});
</script>
@endpush
