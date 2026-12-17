@extends('frontend.layouts.master')

@section('title','Academic Departments')
@section('content')

<style>
    .department-card {
        transition: all 0.3s ease;
    }

    .department-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }

    .stats-counter {
        font-size: 2.5rem;
        font-weight: bold;
        color: #3498db;
    }

    .dark .department-card {
        background-color: #1f2937;
    }

    .dark .department-card:hover {
        box-shadow: 0 10px 25px rgba(0,0,0,0.3);
    }

    .dark .stats-counter {
        color: #60a5fa;
    }

    .faculty-card {
        transition: all 0.3s ease;
    }

    .faculty-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .dark .faculty-card:hover {
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }

    .program-item {
        border-left: 3px solid #3498db;
        padding-left: 1rem;
        margin-bottom: 1.5rem;
    }

    .search-box {
        transition: all 0.3s ease;
    }

    .search-box:focus {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .filter-btn {
        transition: all 0.3s ease;
    }

    .filter-btn.active {
        background-color: #3498db;
        color: white;
    }

    .research-badge {
        font-size: 0.75rem;
        padding: 0.25rem 0.75rem;
    }

    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .transition-colors {
        transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
    }

    .department-hidden {
        display: none;
    }
</style>

<!-- Scroll Progress Bar -->
<div id="progressBar" class="fixed top-0 left-0 h-1 bg-secondary z-50 transition-all duration-300" style="width: 0%"></div>

<!-- Hero Section -->
<section class="hero min-h-[60vh] bg-gradient-to-r from-primary/80 to-primary/90 bg-cover bg-center flex items-center justify-center text-center text-white relative overflow-hidden" style="background-image: url('https://images.unsplash.com/photo-1562774053-701939374585?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2066&q=80')">
    <div class="absolute inset-0 bg-black/40 z-10"></div>
    <div class="floating-shapes absolute top-0 left-0 w-full h-full overflow-hidden z-10">
        <div class="shape absolute rounded-full bg-secondary/10 w-20 h-20 top-1/5 left-1/10 animate-float"></div>
        <div class="shape absolute rounded-full bg-secondary/10 w-32 h-32 top-3/5 left-4/5 animate-float" style="animation-delay: 2s"></div>
        <div class="shape absolute rounded-full bg-secondary/10 w-16 h-16 top-4/5 left-1/5 animate-float" style="animation-delay: 4s"></div>
        <div class="shape absolute rounded-full bg-secondary/10 w-24 h-24 top-1/3 left-3/4 animate-float" style="animation-delay: 6s"></div>
    </div>
    <div class="hero-content max-w-4xl px-4 z-20">
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif font-bold mb-6 opacity-0 translate-y-8 animate-fade-up" style="animation-delay: 0.5s">Academic Departments</h1>
        <p class="text-xl md:text-2xl mb-8 opacity-0 translate-y-8 animate-fade-up" style="animation-delay: 0.8s">Excellence in education across diverse disciplines</p>
        <a href="#departments" class="inline-block px-8 py-3 bg-secondary text-white rounded-full font-semibold transition-all duration-300 hover:bg-blue-600 hover:-translate-y-1 hover:shadow-lg relative overflow-hidden opacity-0 translate-y-8 animate-fade-up" style="animation-delay: 1.1s">
            <span class="relative z-10">Explore Departments</span>
        </a>
    </div>
</section>

<!-- Department Stats Section -->
<section class="py-16 bg-white dark:bg-gray-800 transition-colors duration-300">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div class="stat-item opacity-0 translate-y-8">
                <div id="counter1" class="stats-counter">{{ $departments->count() }}</div>
                <p class="text-gray-600 dark:text-gray-300 mt-2">Academic Departments</p>
            </div>
            <div class="stat-item opacity-0 translate-y-8" style="animation-delay: 0.2s">
                <div id="counter2" class="stats-counter">{{ $totalTeachers }}</div>
                <p class="text-gray-600 dark:text-gray-300 mt-2">Faculty Members</p>
            </div>
            <div class="stat-item opacity-0 translate-y-8" style="animation-delay: 0.4s">
                <div id="counter3" class="stats-counter">{{ $totalStudents }}</div>
                <p class="text-gray-600 dark:text-gray-300 mt-2">Students Enrolled</p>
            </div>
            <div class="stat-item opacity-0 translate-y-8" style="animation-delay: 0.6s">
                <div id="counter4" class="stats-counter">{{ $totalLabs }}</div>
                <p class="text-gray-600 dark:text-gray-300 mt-2">Research Centers</p>
            </div>
        </div>
    </div>
</section>

<!-- Search and Filter Section -->
<section class="py-8 bg-gray-50 dark:bg-gray-900 transition-colors duration-300">
    <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto">
            <!-- Search Box -->
            <div class="mb-6">
                <div class="relative">
                    <input type="text"
                           id="departmentSearch"
                           placeholder="Search departments, faculty, or research areas..."
                           class="w-full px-6 py-4 pl-12 rounded-full border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-800 dark:text-white search-box focus:outline-none focus:ring-2 focus:ring-secondary focus:border-transparent transition-colors duration-300">
                    <div class="absolute left-4 top-1/2 transform -translate-y-1/2">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                </div>
            </div>

            <!-- Filter Buttons -->
            <div class="flex flex-wrap gap-3 justify-center">
                <button class="filter-btn active px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-full text-sm font-medium transition-all duration-300 hover:bg-secondary hover:text-white hover:border-secondary dark:hover:bg-secondary dark:hover:text-white" data-filter="all">
                    All Departments
                </button>
                @foreach($departmentCategories as $category)
                <button class="filter-btn px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-full text-sm font-medium transition-all duration-300 hover:bg-secondary hover:text-white hover:border-secondary dark:hover:bg-secondary dark:hover:text-white" data-filter="{{ $category['key'] }}">
                    {{ $category['label'] }}
                </button>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- Departments Section -->
<section id="departments" class="py-20 bg-white dark:bg-gray-800 transition-colors duration-300">
    <div class="container mx-auto px-4">
        <div class="section-title text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-serif font-bold text-primary dark:text-white inline-block relative pb-3 after:content-[''] after:absolute after:bottom-0 after:left-1/2 after:-translate-x-1/2 after:w-20 after:h-1 after:bg-secondary">
                Academic Departments
            </h2>
            <p class="text-gray-600 dark:text-gray-300 mt-4 max-w-2xl mx-auto">Our departments foster interdisciplinary collaboration and cutting-edge research across diverse fields.</p>
        </div>

        <!-- Departments Grid - Show only first 6 by default -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mx-4 md:mx-8 lg:mx-16" id="departmentsGrid">
            @foreach($departments as $index => $department)
                @php
                    $deptType = $department->category ?? 'engineering';
                    $color = $departmentColors[$deptType] ?? $departmentColors['engineering'];
                    $icon = $departmentIcons[$deptType] ?? $departmentIcons['engineering'];
                    $categoryLabel = $departmentCategories[$deptType]['label'] ?? 'Engineering';

                    // Safe research data handling
                    $researchCount = $department->researchings ? $department->researchings->count() : 0;
                    $uniqueResearchTypes = $department->researchings ? $department->researchings->unique('research_type') : collect();
                @endphp

                <div class="department-card bg-white dark:bg-gray-700 rounded-xl shadow-md overflow-hidden opacity-0 translate-y-8 transition-colors duration-300 @if($index >= 6) department-hidden @endif"
                     data-category="{{ $deptType }}"
                     data-name="{{ strtolower($department->name) }}"
                     data-description="{{ strtolower($department->description ?? '') }}"
                     style="animation-delay: {{ $index * 0.2 }}s">
                    @if($department->image)
                        <div class="h-48 relative overflow-hidden">
                            <img src="{{ asset('storage/' . $department->image) }}" alt="{{ $department->name }}" class="w-full h-full object-cover">
                            <div class="absolute top-4 right-4">
                                <span class="px-3 py-1 bg-white/20 backdrop-blur-sm text-white rounded-full text-sm">
                                    {{ $department->teachers->count() }} Faculty
                                </span>
                            </div>
                        </div>
                    @else
                        <div class="h-48 bg-gradient-to-r from-{{ $color['from'] }} to-{{ $color['to'] }} flex items-center justify-center relative">
                            <i class="fas {{ $icon }} text-white text-5xl"></i>
                            <div class="absolute top-4 right-4">
                                <span class="px-3 py-1 bg-white/20 backdrop-blur-sm text-white rounded-full text-sm">
                                    {{ $department->teachers->count() }} Faculty
                                </span>
                            </div>
                        </div>
                    @endif
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-3">
                            <h3 class="text-xl font-serif font-bold text-primary dark:text-white">{{ $department->name }}</h3>
                            <span class="text-xs bg-{{ $color['bg'] }} dark:bg-{{ $color['dark_bg'] }} text-{{ $color['text'] }} dark:text-{{ $color['dark_text'] }} px-2 py-1 rounded">{{ $categoryLabel }}</span>
                        </div>
                        <p class="text-gray-600 dark:text-gray-300 mb-4 line-clamp-2">
                            {{ $department->description ?: 'Leading education and research with cutting-edge facilities and expert faculty.' }}
                        </p>

                        <!-- Department Stats -->
                        <div class="flex justify-between items-center text-sm text-gray-500 dark:text-gray-400 mb-4">
                            <div class="flex items-center">
                                <i class="fas fa-user-graduate mr-1"></i>
                                <span>{{ $department->students->count() }} Students</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-flask mr-1"></i>
                                <span>{{ $researchCount }} Projects</span>
                            </div>
                        </div>

                        <!-- Research Areas -->
                        @if($researchCount > 0 && $uniqueResearchTypes->count() > 0)
                        <div class="mb-4">
                            <h4 class="text-sm font-semibold text-primary dark:text-white mb-2">Research Areas:</h4>
                            <div class="flex flex-wrap gap-1">
                                @foreach($uniqueResearchTypes->take(2) as $research)
                                    <span class="research-badge px-2 py-1 bg-gray-100 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded text-xs">
                                        {{ $research->research_type }}
                                    </span>
                                @endforeach
                                @if($uniqueResearchTypes->count() > 2)
                                    <span class="research-badge px-2 py-1 bg-gray-100 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded text-xs">
                                        +{{ $uniqueResearchTypes->count() - 2 }} more
                                    </span>
                                @endif
                            </div>
                        </div>
                        @endif

                        <a href="{{ route('departments.show', $department->id) }}" class="text-secondary font-semibold flex items-center justify-between group">
                            <span>Explore Department</span>
                            <i class="fas fa-arrow-right ml-2 transform group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- No Results Message -->
        <div id="noResults" class="text-center py-12 hidden">
            <i class="fas fa-search text-4xl text-gray-400 mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-600 dark:text-gray-300 mb-2">No departments found</h3>
            <p class="text-gray-500 dark:text-gray-400">Try adjusting your search or filter criteria</p>
        </div>

        <!-- Show All Departments Button (only show if there are more than 6 departments) -->
        @if($departments->count() > 6)
        <div class="text-center mt-12">
            <button id="showAllDepartments" class="inline-block px-8 py-3 bg-secondary text-white rounded-full font-semibold transition-all duration-300 hover:bg-blue-600 hover:-translate-y-1 hover:shadow-lg">
                Show All Departments ({{ $departments->count() - 6 }} more)
            </button>
        </div>
        @endif
    </div>
</section>

<!-- Featured Faculty Section -->
<section class="py-20 bg-gray-50 dark:bg-gray-900 transition-colors duration-300">
    <div class="container mx-auto px-4">
        <div class="section-title text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-serif font-bold text-primary dark:text-white inline-block relative pb-3 after:content-[''] after:absolute after:bottom-0 after:left-1/2 after:-translate-x-1/2 after:w-20 after:h-1 after:bg-secondary">
                Featured Faculty
            </h2>
            <p class="text-gray-600 dark:text-gray-300 mt-4 max-w-2xl mx-auto">Meet our distinguished faculty members who are leaders in their respective fields.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($featuredTeachers as $index => $teacher)
                @php
                    // Generate initials from teacher name
                    $initials = '';
                    if (!empty($teacher->name)) {
                        $nameParts = explode(' ', $teacher->name);
                        foreach ($nameParts as $part) {
                            if (!empty(trim($part))) {
                                $initials .= strtoupper(substr(trim($part), 0, 1));
                            }
                        }
                        $initials = substr($initials, 0, 2);
                    } else {
                        $initials = 'NN';
                    }
                @endphp
                <div class="faculty-card bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 text-center opacity-0 translate-y-8 transition-colors duration-300"
                     style="animation-delay: {{ $index * 0.2 }}s">
                    <div class="w-24 h-24 rounded-full bg-gradient-to-r from-blue-500 to-blue-700 mx-auto mb-4 flex items-center justify-center text-white text-2xl font-bold">
                        {{ $initials }}
                    </div>
                    <h3 class="text-lg font-semibold text-primary dark:text-white mb-1">{{ $teacher->name }}</h3>
                    <p class="text-gray-600 dark:text-gray-300 text-sm mb-3">
                        {{ $teacher->department->name ?? 'No Department' }}
                    </p>
                    <p class="text-gray-500 dark:text-gray-400 text-sm mb-4">
                        {{ $teacher->designation ?: 'Professor' }}
                    </p>
                    <p class="text-gray-500 dark:text-gray-400 text-xs mb-4">
                        {{ $teacher->specialization ?: 'Expert in advanced research and teaching methodologies.' }}
                    </p>
                    <div class="flex justify-center space-x-3">
                        <a href="#" class="text-gray-400 hover:text-secondary transition-colors">
                            <i class="fab fa-google-scholar"></i>
                        </a>
                        <a href="mailto:{{ $teacher->email }}" class="text-gray-400 hover:text-secondary transition-colors">
                            <i class="fas fa-envelope"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="#" class="inline-block px-6 py-3 border-2 border-secondary text-secondary rounded-full font-semibold transition-all duration-300 hover:bg-secondary hover:text-white dark:text-secondary dark:border-secondary dark:hover:bg-secondary dark:hover:text-white">
                Meet All Faculty
            </a>
        </div>
    </div>
</section>

<script>
    // Search and Filter Functionality
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('departmentSearch');
        const filterButtons = document.querySelectorAll('.filter-btn');
        const departmentCards = document.querySelectorAll('.department-card');
        const departmentsGrid = document.getElementById('departmentsGrid');
        const noResults = document.getElementById('noResults');
        const showAllButton = document.getElementById('showAllDepartments');

        // Show all departments when button is clicked
        if (showAllButton) {
            showAllButton.addEventListener('click', function() {
                // Remove hidden class from all departments
                departmentCards.forEach(card => {
                    card.classList.remove('department-hidden');
                });
                // Hide the button
                this.style.display = 'none';

                // Re-run filter to ensure all departments are properly shown
                filterDepartments();
            });
        }

        // Filter function
        function filterDepartments() {
            const searchTerm = searchInput.value.toLowerCase();
            const activeFilter = document.querySelector('.filter-btn.active').dataset.filter;

            let visibleCount = 0;

            departmentCards.forEach(card => {
                // Skip if card is hidden by default (unless we've clicked show all)
                if (card.classList.contains('department-hidden') && (!showAllButton || showAllButton.style.display !== 'none')) {
                    return;
                }

                const name = card.dataset.name;
                const description = card.dataset.description;
                const category = card.dataset.category;

                const matchesSearch = name.includes(searchTerm) || description.includes(searchTerm);
                const matchesFilter = activeFilter === 'all' || category === activeFilter;

                if (matchesSearch && matchesFilter) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            // Show/hide no results message
            if (visibleCount === 0) {
                noResults.classList.remove('hidden');
                departmentsGrid.classList.add('hidden');
            } else {
                noResults.classList.add('hidden');
                departmentsGrid.classList.remove('hidden');
            }
        }

        // Event listeners for search and filter
        searchInput.addEventListener('input', filterDepartments);

        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                filterButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');
                filterDepartments();
            });
        });

        // Initialize filter
        filterDepartments();
    });

    // Scroll Progress Bar
    window.onscroll = function() {
        updateProgressBar();
        animateOnScroll();
    };

    function updateProgressBar() {
        const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
        const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        const scrolled = (winScroll / height) * 100;
        document.getElementById("progressBar").style.width = scrolled + "%";
    }

    // Animated Counting Function
    function animateCounter(elementId, targetValue, duration = 2000) {
        const element = document.getElementById(elementId);
        let startValue = 0;
        const increment = targetValue / (duration / 16);

        const updateCounter = () => {
            startValue += increment;
            if (startValue < targetValue) {
                element.textContent = Math.floor(startValue);
                requestAnimationFrame(updateCounter);
            } else {
                element.textContent = targetValue;
            }
        };

        updateCounter();
    }

    // Initialize counters when page loads
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(() => {
            animateCounter('counter1', {{ $departments->count() }});
            animateCounter('counter2', {{ $totalTeachers }});
            animateCounter('counter3', {{ $totalStudents }});
            animateCounter('counter4', {{ $totalLabs }});
        }, 500);
    });

    // Intersection Observer for animations
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('opacity-100', 'translate-y-0');
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });

    // Observe elements for animation
    document.addEventListener('DOMContentLoaded', function() {
        const elementsToAnimate = document.querySelectorAll('.department-card, .stat-item, .faculty-card');
        elementsToAnimate.forEach(el => {
            observer.observe(el);
        });
    });

    function animateOnScroll() {
        const elements = document.querySelectorAll('.department-card, .stat-item, .faculty-card');
        elements.forEach(element => {
            const elementTop = element.getBoundingClientRect().top;
            const elementVisible = 150;

            if (elementTop < window.innerHeight - elementVisible) {
                element.classList.add('opacity-100', 'translate-y-0');
            }
        });
    }

    // Initialize animations on page load
    animateOnScroll();
</script>

@endsection
