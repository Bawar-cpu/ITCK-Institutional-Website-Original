@extends('frontend.layouts.master')

@section('title', $department->name . ' - Academic Department')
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

    .lab-card {
        transition: all 0.3s ease;
    }

    .lab-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .dark .lab-card:hover {
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }

    .research-card {
        transition: all 0.3s ease;
    }

    .research-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .dark .research-card:hover {
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }

    .department-image {
        height: 300px;
        object-fit: cover;
        width: 100%;
        border-radius: 0.5rem;
    }

    .default-department-image {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        font-weight: bold;
    }
</style>

<!-- Scroll Progress Bar -->
<div id="progressBar" class="fixed top-0 left-0 h-1 bg-blue-600 z-50 transition-all duration-300" style="width: 0%"></div>

<!-- Hero Section -->
<section class="hero min-h-[50vh] bg-gradient-to-r from-blue-600 to-blue-800 flex items-center justify-center text-center text-white relative overflow-hidden">
    <div class="absolute inset-0 bg-black/40 z-10"></div>
    <div class="hero-content max-w-4xl px-4 z-20">
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif font-bold mb-6 opacity-0 translate-y-8 animate-fade-up" style="animation-delay: 0.5s">{{ $department->name }}</h1>
        <p class="text-xl md:text-2xl mb-8 opacity-0 translate-y-8 animate-fade-up" style="animation-delay: 0.8s">
            {{ $department->description ?: 'Leading education and research with cutting-edge facilities and expert faculty.' }}
        </p>
    </div>
</section>

<!-- Department Stats Section -->
<section class="py-16 bg-white dark:bg-gray-800 transition-colors duration-300">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div class="stat-item opacity-0 translate-y-8">
                <div id="counter1" class="stats-counter">{{ $departmentStats['faculty_count'] }}</div>
                <p class="text-gray-600 dark:text-gray-300 mt-2">Faculty Members</p>
            </div>
            <div class="stat-item opacity-0 translate-y-8" style="animation-delay: 0.2s">
                <div id="counter2" class="stats-counter">{{ $departmentStats['labs_count'] }}</div>
                <p class="text-gray-600 dark:text-gray-300 mt-2">Research Labs</p>
            </div>
            <div class="stat-item opacity-0 translate-y-8" style="animation-delay: 0.4s">
                <div id="counter3" class="stats-counter">{{ $departmentStats['students_count'] }}</div>
                <p class="text-gray-600 dark:text-gray-300 mt-2">Students Enrolled</p>
            </div>
            <div class="stat-item opacity-0 translate-y-8" style="animation-delay: 0.6s">
                <div id="counter4" class="stats-counter">{{ $departmentStats['research_count'] }}</div>
                <p class="text-gray-600 dark:text-gray-300 mt-2">Research Projects</p>
            </div>
        </div>
    </div>
</section>

<!-- About Department Section -->
<section class="py-20 bg-gray-50 dark:bg-gray-900 transition-colors duration-300">
    <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-8 department-card opacity-0 translate-y-8">
                <div class="flex flex-col lg:flex-row gap-8">
                    <!-- Department Image Section -->
                    <div class="lg:w-2/5">
                        @if($department->image)
                            <!-- If department has image -->
                            <div class="bg-gray-100 dark:bg-gray-700 rounded-lg overflow-hidden">
                                <img src="{{ asset('storage/' . $department->image) }}"
                                     alt="{{ $department->name }}"
                                     class="department-image w-full">
                            </div>
                        @else
                            <!-- Default department image from internet -->
                            <div class="bg-gray-100 dark:bg-gray-700 rounded-lg overflow-hidden">
                                <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80"
                                     alt="Academic Department"
                                     class="department-image w-full">
                            </div>
                        @endif

                        <!-- Department Quick Info -->
                        <div class="mt-6 space-y-4">
                            <div class="flex items-center p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
                                <div class="w-12 h-12 bg-blue-100 dark:bg-blue-800 rounded-full flex items-center justify-center mr-4">
                                    <i class="fas fa-users text-blue-600 dark:text-blue-300"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600 dark:text-gray-300">Total Faculty</p>
                                    <p class="text-lg font-bold text-blue-600 dark:text-blue-300">{{ $departmentStats['faculty_count'] }}</p>
                                </div>
                            </div>

                            <div class="flex items-center p-4 bg-green-50 dark:bg-green-900/20 rounded-lg">
                                <div class="w-12 h-12 bg-green-100 dark:bg-green-800 rounded-full flex items-center justify-center mr-4">
                                    <i class="fas fa-flask text-green-600 dark:text-green-300"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600 dark:text-gray-300">Research Labs</p>
                                    <p class="text-lg font-bold text-green-600 dark:text-green-300">{{ $departmentStats['labs_count'] }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Department Content -->
                    <div class="lg:w-3/5">
                        <h2 class="text-3xl font-serif font-bold text-gray-800 dark:text-white mb-6">About Our Department</h2>

                        <div class="prose dark:prose-invert max-w-none mb-6">
                            <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                                {{ $department->description ?: 'Our department is committed to excellence in education, research, and innovation. We provide students with comprehensive programs that combine theoretical foundations with practical applications, preparing them for successful careers in their chosen fields.' }}
                            </p>
                        </div>

                        <!-- Research Focus Areas -->
                        @if($department->researchings && $department->researchings->count() > 0)
                        <div class="mb-8">
                            <h3 class="text-xl font-semibold text-gray-800 dark:text-white mb-4">Research Focus Areas</h3>
                            <div class="flex flex-wrap gap-3">
                                @foreach($department->researchings->unique('research_type')->take(6) as $research)
                                    <span class="px-4 py-2 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 rounded-full text-sm font-medium shadow-sm">
                                        {{ $research->research_type }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Key Features -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-8">
                            <div class="flex items-start space-x-3">
                                <div class="w-10 h-10 bg-purple-100 dark:bg-purple-800 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                                    <i class="fas fa-graduation-cap text-purple-600 dark:text-purple-300"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-800 dark:text-white">Quality Education</h4>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Comprehensive academic programs</p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-3">
                                <div class="w-10 h-10 bg-red-100 dark:bg-red-800 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                                    <i class="fas fa-researchgate text-red-600 dark:text-red-300"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-800 dark:text-white">Research Excellence</h4>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Cutting-edge research facilities</p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-3">
                                <div class="w-10 h-10 bg-green-100 dark:bg-green-800 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                                    <i class="fas fa-briefcase text-green-600 dark:text-green-300"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-800 dark:text-white">Career Development</h4>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Industry partnerships & placements</p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-3">
                                <div class="w-10 h-10 bg-yellow-100 dark:bg-yellow-800 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                                    <i class="fas fa-handshake text-yellow-600 dark:text-yellow-300"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-800 dark:text-white">Collaboration</h4>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Global academic partnerships</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Faculty Members Section -->
@if($department->teachers && $department->teachers->count() > 0)
<section class="py-20 bg-white dark:bg-gray-800 transition-colors duration-300">
    <div class="container mx-auto px-4">
        <div class="section-title text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-serif font-bold text-gray-800 dark:text-white inline-block relative pb-3 after:content-[''] after:absolute after:bottom-0 after:left-1/2 after:-translate-x-1/2 after:w-20 after:h-1 after:bg-blue-500">
                Faculty Members
            </h2>
            <p class="text-gray-600 dark:text-gray-300 mt-4 max-w-2xl mx-auto">Meet our dedicated faculty members who are experts in their fields.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($department->teachers as $index => $teacher)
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
                <div class="faculty-card bg-white dark:bg-gray-700 rounded-xl shadow-sm p-6 text-center opacity-0 translate-y-8 transition-colors duration-300"
                     style="animation-delay: {{ $index * 0.2 }}s">
                    @if($teacher->profile_photo)
                        <img src="{{ asset('storage/' . $teacher->profile_photo) }}"
                             alt="{{ $teacher->name }}"
                             class="w-20 h-20 rounded-full mx-auto mb-4 object-cover border-2 border-gray-200 dark:border-gray-600">
                    @else
                        <div class="w-20 h-20 rounded-full bg-gradient-to-r from-blue-500 to-blue-700 mx-auto mb-4 flex items-center justify-center text-white text-xl font-bold border-2 border-gray-200 dark:border-gray-600">
                            {{ $initials }}
                        </div>
                    @endif

                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-1">{{ $teacher->name }}</h3>
                    <p class="text-gray-600 dark:text-gray-300 text-sm mb-3">
                        {{ $teacher->designation ?: 'Professor' }}
                    </p>
                    <p class="text-gray-500 dark:text-gray-400 text-xs mb-4 line-clamp-2">
                        {{ $teacher->specialization ?: 'Expert in advanced research and teaching methodologies.' }}
                    </p>
                    <div class="flex justify-center space-x-4">
                        <a href="mailto:{{ $teacher->email }}" class="text-gray-400 hover:text-blue-500 transition-colors" title="Email">
                            <i class="fas fa-envelope"></i>
                        </a>
                        @if($teacher->phone)
                        <a href="tel:{{ $teacher->phone }}" class="text-gray-400 hover:text-green-500 transition-colors" title="Phone">
                            <i class="fas fa-phone"></i>
                        </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Research Labs Section -->
@if($department->labs && $department->labs->count() > 0)
<section class="py-20 bg-gray-50 dark:bg-gray-900 transition-colors duration-300">
    <div class="container mx-auto px-4">
        <div class="section-title text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-serif font-bold text-gray-800 dark:text-white inline-block relative pb-3 after:content-[''] after:absolute after:bottom-0 after:left-1/2 after:-translate-x-1/2 after:w-20 after:h-1 after:bg-blue-500">
                Research Laboratories
            </h2>
            <p class="text-gray-600 dark:text-gray-300 mt-4 max-w-2xl mx-auto">State-of-the-art facilities driving innovation and cutting-edge research.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($department->labs as $index => $lab)
                <div class="lab-card bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 opacity-0 translate-y-8 transition-colors duration-300"
                     style="animation-delay: {{ $index * 0.2 }}s">
                    <div class="flex items-start mb-4">
                        <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                            <i class="fas fa-flask text-blue-600 dark:text-blue-300"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-1">{{ $lab->name }}</h3>
                            @if($lab->headTeacher)
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                Lab Head: {{ $lab->headTeacher->name }}
                            </p>
                            @endif
                        </div>
                    </div>
                    <p class="text-gray-600 dark:text-gray-300 mb-4 leading-relaxed">
                        {{ $lab->description ?: 'Advanced research laboratory focusing on innovative solutions and cutting-edge technologies.' }}
                    </p>
                    <div class="flex items-center text-sm text-gray-500 dark:text-gray-400">
                        <i class="fas fa-map-marker-alt mr-2"></i>
                        <span>Department of {{ $department->name }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Research Projects Section -->
@if($department->researchings && $department->researchings->count() > 0)
<section class="py-20 bg-white dark:bg-gray-800 transition-colors duration-300">
    <div class="container mx-auto px-4">
        <div class="section-title text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-serif font-bold text-gray-800 dark:text-white inline-block relative pb-3 after:content-[''] after:absolute after:bottom-0 after:left-1/2 after:-translate-x-1/2 after:w-20 after:h-1 after:bg-blue-500">
                Research Projects
            </h2>
            <p class="text-gray-600 dark:text-gray-300 mt-4 max-w-2xl mx-auto">Current research projects and ongoing investigations.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($department->researchings as $index => $research)
                @php
                    $statusColors = [
                        'Ongoing' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
                        'Completed' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                        'Published' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200'
                    ];
                    $statusColor = $statusColors[$research->status] ?? 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200';
                @endphp

                <div class="research-card bg-gray-50 dark:bg-gray-700 p-6 rounded-lg shadow-sm opacity-0 translate-y-8 transition-colors duration-300"
                     style="animation-delay: {{ $index * 0.2 }}s">
                    <div class="flex justify-between items-start mb-3">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white pr-4">{{ $research->title }}</h3>
                        <span class="px-3 py-1 {{ $statusColor }} rounded-full text-xs font-medium whitespace-nowrap">
                            {{ $research->status }}
                        </span>
                    </div>
                    <p class="text-gray-600 dark:text-gray-300 mb-4 leading-relaxed">
                        {{ $research->description ?: 'Advanced research project focusing on innovative solutions and cutting-edge technologies.' }}
                    </p>
                    <div class="flex justify-between items-center">
                        <span class="px-3 py-1 bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-200 rounded-full text-xs font-medium">
                            {{ $research->research_type }}
                        </span>
                        @if($research->teacher)
                        <span class="text-sm text-gray-500 dark:text-gray-400">
                            By: {{ $research->teacher->name }}
                        </span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<script>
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
            animateCounter('counter1', {{ $departmentStats['faculty_count'] }});
            animateCounter('counter2', {{ $departmentStats['labs_count'] }});
            animateCounter('counter3', {{ $departmentStats['students_count'] }});
            animateCounter('counter4', {{ $departmentStats['research_count'] }});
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
        const elementsToAnimate = document.querySelectorAll('.department-card, .stat-item, .faculty-card, .lab-card, .research-card');
        elementsToAnimate.forEach(el => {
            observer.observe(el);
        });
    });

    function animateOnScroll() {
        const elements = document.querySelectorAll('.department-card, .stat-item, .faculty-card, .lab-card, .research-card');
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
