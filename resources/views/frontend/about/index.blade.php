@extends('frontend.layouts.master')
@section('content')

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#2c3e50',
                        secondary: '#3498db',
                        accent: '#e74c3c',
                        light: '#f8f9fa',
                        dark: '#2c3e50',
                        text: '#333',
                        'text-light': '#666',
                    },
                    fontFamily: {
                        'sans': ['Segoe UI', 'Tahoma', 'Geneva', 'Verdana', 'sans-serif']
                    },
                    animation: {
                        'slide-in-left': 'slideInLeft 0.8s ease-out forwards',
                        'slide-in-right': 'slideInRight 0.8s ease-out forwards',
                        'slide-in-up': 'slideInUp 0.8s ease-out forwards',
                        'slide-in-down': 'slideInDown 0.8s ease-out forwards',
                        'fade-in': 'fadeIn 1s ease-out forwards',
                    },
                    keyframes: {
                        slideInLeft: {
                            '0%': { transform: 'translateX(-100px)', opacity: '0' },
                            '100%': { transform: 'translateX(0)', opacity: '1' },
                        },
                        slideInRight: {
                            '0%': { transform: 'translateX(100px)', opacity: '0' },
                            '100%': { transform: 'translateX(0)', opacity: '1' },
                        },
                        slideInUp: {
                            '0%': { transform: 'translateY(100px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' },
                        },
                        slideInDown: {
                            '0%': { transform: 'translateY(-100px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' },
                        },
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        /* Custom styles for elements that need specific handling */
        .dropdown-content {
            opacity: 0;
            transform: translateY(10px);
            transition: all 0.3s ease;
        }

        .dropdown:hover .dropdown-content {
            opacity: 1;
            transform: translateY(0);
        }

        .quote-icon {
            font-family: Georgia, serif;
        }

        .mandate-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: #3498db;
        }

        /* Scroll animation elements */
        .scroll-animate {
            opacity: 0;
            transition: all 0.8s ease-out;
        }

        .scroll-animate.animate-left {
            transform: translateX(-100px);
        }

        .scroll-animate.animate-right {
            transform: translateX(100px);
        }

        .scroll-animate.animate-up {
            transform: translateY(100px);
        }

        .scroll-animate.animate-down {
            transform: translateY(-100px);
        }

        .scroll-animate.animate-fade {
            transform: translateY(0);
        }

        .scroll-animate.animated {
            opacity: 1;
            transform: translate(0, 0) !important;
        }

        /* Dark mode text visibility fix */
        .dark .text-text,
        .dark .text-text-light {
            color: #f8f9fa !important;
        }

        .dark .text-primary {
            color: #e2e8f0 !important;
        }

        .dark .bg-white {
            background-color: #1e293b !important;
        }

        .dark .text-text-light {
            color: #cbd5e1 !important;
        }
    </style>
</head>
<body class="bg-light text-text dark:bg-gray-900 dark:text-gray-100">
    <!-- Full-width University Image Section -->
    <section class="university-image-section w-full">
        <div class="relative w-full h-screen">
            <img src="https://images.unsplash.com/photo-1562774053-701939374585?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2064&q=80"
                 alt="Beijing University of Technology Campus"
                 class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                <div class="text-center text-white px-4 max-w-4xl">
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 animate-fade dark:text-white">About University name University of Technology</h1>
                    <p class="text-xl md:text-2xl lg:text-3xl opacity-90 animate-fade dark:text-gray-200">Excellence in Education, Innovation, and Research since 1960</p>
                </div>
            </div>
        </div>
    </section>

    <main class="max-w-6xl mx-auto my-12 px-8">
        <!-- Leadership Message Section -->
        <section id="leadership" class="mb-20 bg-white rounded-xl overflow-hidden shadow-lg dark:bg-gray-800">
            <div class="flex flex-col lg:flex-row">
                <div class="lg:w-2/3 p-12 relative scroll-animate animate-left">
                    <div class="quote-icon text-6xl text-secondary opacity-20 absolute top-5 right-8">"</div>
                    <h2 class="text-3xl text-primary mb-6 relative pb-3 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-16 after:h-1 after:bg-secondary after:rounded dark:text-white">Message from the President</h2>
                    <p class="text-text-light text-lg mb-6 leading-relaxed dark:text-gray-300">Welcome to Name University of Technology, a leading institution dedicated to excellence in education, research, and innovation. For over six decades, BJUT has been at the forefront of technological advancement and higher education in China.</p>
                    <p class="text-text-light text-lg mb-6 leading-relaxed dark:text-gray-300">Our commitment to fostering a dynamic learning environment, promoting cutting-edge research, and serving our community has positioned us as a premier institution in engineering, science, and technology education.</p>
                    <p class="text-text-light text-lg mb-6 leading-relaxed dark:text-gray-300">As we look to the future, we remain dedicated to our mission of cultivating talented individuals who will contribute to societal progress and global sustainable development.</p>
                    <div class="chief-signature font-semibold text-primary text-lg mt-8 dark:text-white">
                        Professor Hayat khan ahmadzai<br>
                        <span class="chief-title text-secondary font-medium dark:text-blue-300">President, Name University of Technology</span>
                    </div>
                </div>
                <div class="lg:w-1/3 flex justify-center items-center p-8 bg-gradient-to-br from-gray-50 to-gray-200 scroll-animate animate-right dark:from-gray-700 dark:to-gray-600">
                    <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80"
                         alt="President of BJUT"
                         class="w-full max-w-xs rounded-full border-8 border-white shadow-xl transition-transform hover:scale-105 dark:border-gray-600">
                </div>
            </div>
        </section>

        <!-- Statistics Section -->
        <section class="stats-section bg-gradient-to-br from-primary to-dark rounded-xl py-16 px-8 mb-20 text-center text-white shadow-xl dark:from-gray-800 dark:to-gray-900">
            <h2 class="text-3xl font-bold mb-12 scroll-animate animate-down dark:text-white">BJUT By The Numbers</h2>
            <div class="stats-container grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="stat-item p-6 scroll-animate animate-up">
                    <div class="stat-icon text-4xl mb-4 text-secondary">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div class="stat-number text-5xl font-extrabold mb-2 dark:text-white" id="undergrad-count">0</div>
                    <div class="stat-label text-lg font-medium opacity-80 dark:text-gray-300">Undergraduate Students</div>
                </div>
                <div class="stat-item p-6 scroll-animate animate-up" style="transition-delay: 0.1s">
                    <div class="stat-icon text-4xl mb-4 text-secondary">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div class="stat-number text-5xl font-extrabold mb-2 dark:text-white" id="grad-count">0</div>
                    <div class="stat-label text-lg font-medium opacity-80 dark:text-gray-300">Graduate Students</div>
                </div>
                <div class="stat-item p-6 scroll-animate animate-up" style="transition-delay: 0.2s">
                    <div class="stat-icon text-4xl mb-4 text-secondary">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <div class="stat-number text-5xl font-extrabold mb-2 dark:text-white" id="faculty-count">0</div>
                    <div class="stat-label text-lg font-medium opacity-80 dark:text-gray-300">Faculty & Staff</div>
                </div>
                <div class="stat-item p-6 scroll-animate animate-up" style="transition-delay: 0.3s">
                    <div class="stat-icon text-4xl mb-4 text-secondary">
                        <i class="fas fa-globe-americas"></i>
                    </div>
                    <div class="stat-number text-5xl font-extrabold mb-2 dark:text-white" id="alumni-count">0</div>
                    <div class="stat-label text-lg font-medium opacity-80 dark:text-gray-300">Alumni Worldwide</div>
                </div>
            </div>
        </section>

        <!-- History Section -->
        <section id="history" class="history-section mb-20">
            <div class="section-header text-center mb-12">
                <h2 class="text-3xl text-primary mb-4 relative inline-block after:content-[''] after:absolute after:-bottom-3 after:left-1/2 after:-translate-x-1/2 after:w-20 after:h-1 after:bg-secondary after:rounded scroll-animate animate-down dark:text-white">Our History</h2>
                <p class="text-text-light text-lg max-w-2xl mx-auto scroll-animate animate-down dark:text-gray-300">From humble beginnings to a world-class institution of higher learning</p>
            </div>
            <div class="history-content flex flex-col lg:flex-row gap-12">
                <div class="history-text lg:w-1/2 bg-white rounded-xl p-10 shadow-lg scroll-animate animate-left dark:bg-gray-800">
                    <h3 class="text-2xl text-primary mb-6 dark:text-white">A Legacy of Excellence</h3>
                    <p class="text-text-light mb-6 leading-relaxed dark:text-gray-300">Founded in 1960, Beijing University of Technology (BJUT) has grown from a local engineering college to a comprehensive university renowned for its research and education in engineering, sciences, management, and arts.</p>
                    <p class="text-text-light mb-6 leading-relaxed dark:text-gray-300">Throughout our history, we have maintained a strong commitment to combining theoretical knowledge with practical application, preparing our students to become leaders in their chosen fields.</p>
                    <p class="text-text-light mb-6 leading-relaxed dark:text-gray-300">In 1990, BJUT was designated as one of China's key universities in the "211 Project," recognizing our excellence in higher education. This was followed by our inclusion in the "Double First-Class" initiative in 2017, further cementing our status as a premier institution.</p>
                    <p class="text-text-light leading-relaxed dark:text-gray-300">Today, with multiple campuses spanning over 800,000 square meters and state-of-the-art facilities, BJUT continues to push the boundaries of knowledge and innovation while serving as a bridge between China and the global academic community.</p>
                </div>
                <div class="history-image lg:w-1/2 h-96 rounded-xl overflow-hidden shadow-xl scroll-animate animate-right">
                    <img src="https://images.unsplash.com/photo-1562774053-701939374585?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2064&q=80"
                         alt="BJUT Campus"
                         class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
                </div>
            </div>
        </section>

        <!-- Mandate Section -->
        <section class="mandate-section mb-20">
            <div class="section-header text-center mb-12">
                <h2 class="text-3xl text-primary mb-4 relative inline-block after:content-[''] after:absolute after:-bottom-3 after:left-1/2 after:-translate-x-1/2 after:w-20 after:h-1 after:bg-secondary after:rounded scroll-animate animate-down dark:text-white">Our Mandate</h2>
                <p class="text-text-light text-lg max-w-2xl mx-auto scroll-animate animate-down dark:text-gray-300">The guiding principles that shape our institution</p>
            </div>
            <div class="mandate-grid grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="mandate-card bg-white rounded-xl p-10 shadow-lg relative overflow-hidden transition-all duration-300 hover:-translate-y-2 hover:shadow-xl scroll-animate animate-left dark:bg-gray-800">
                    <div class="mandate-icon text-4xl text-secondary mb-6">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h3 class="text-2xl text-primary mb-4 dark:text-white">Vision</h3>
                    <p class="text-text-light leading-relaxed dark:text-gray-300">To be a world-class university recognized for excellence in education, research, and innovation that addresses global challenges and contributes to sustainable development.</p>
                </div>
                <div class="mandate-card bg-white rounded-xl p-10 shadow-lg relative overflow-hidden transition-all duration-300 hover:-translate-y-2 hover:shadow-xl scroll-animate animate-right dark:bg-gray-800">
                    <div class="mandate-icon text-4xl text-secondary mb-6">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3 class="text-2xl text-primary mb-4 dark:text-white">Mission</h3>
                    <p class="text-text-light leading-relaxed dark:text-gray-300">To cultivate innovative talents, advance knowledge through cutting-edge research, and serve society by addressing complex challenges through interdisciplinary collaboration.</p>
                </div>
                <div class="mandate-card bg-white rounded-xl p-10 shadow-lg relative overflow-hidden transition-all duration-300 hover:-translate-y-2 hover:shadow-xl scroll-animate animate-left dark:bg-gray-800">
                    <div class="mandate-icon text-4xl text-secondary mb-6">
                        <i class="fas fa-flag"></i>
                    </div>
                    <h3 class="text-2xl text-primary mb-4 dark:text-white">Goals</h3>
                    <p class="text-text-light leading-relaxed dark:text-gray-300">Enhance educational quality, strengthen research capabilities, foster international cooperation, promote innovation and entrepreneurship, and contribute to community development.</p>
                </div>
                <div class="mandate-card bg-white rounded-xl p-10 shadow-lg relative overflow-hidden transition-all duration-300 hover:-translate-y-2 hover:shadow-xl scroll-animate animate-right dark:bg-gray-800">
                    <div class="mandate-icon text-4xl text-secondary mb-6">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <h3 class="text-2xl text-primary mb-4 dark:text-white">Objectives</h3>
                    <p class="text-text-light leading-relaxed dark:text-gray-300">Increase international rankings, expand research output, improve student success rates, enhance industry partnerships, and strengthen global engagement initiatives.</p>
                </div>
            </div>
        </section>

        <!-- Campus Facilities Section -->
        <section class="facilities-section mb-20">
            <div class="section-header text-center mb-12">
                <h2 class="text-3xl text-primary mb-4 relative inline-block after:content-[''] after:absolute after:-bottom-3 after:left-1/2 after:-translate-x-1/2 after:w-20 after:h-1 after:bg-secondary after:rounded scroll-animate animate-down dark:text-white">Campus Facilities</h2>
                <p class="text-text-light text-lg max-w-2xl mx-auto scroll-animate animate-down dark:text-gray-300">World-class facilities for learning, research, and campus life</p>
            </div>
            <div class="facilities-grid grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="facility-card bg-white rounded-xl p-8 shadow-lg relative overflow-hidden transition-all duration-300 hover:-translate-y-2 hover:shadow-xl scroll-animate animate-up dark:bg-gray-800">
                    <div class="icon-wrapper w-16 h-16 bg-secondary rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-utensils text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl text-primary mb-4 dark:text-white">Dining Halls</h3>
                    <p class="text-text-light leading-relaxed dark:text-gray-300">We have several dining halls across the campus, providing a wide variety of high-quality delicious meal options to suit the dining preferences and nutritional lifestyles of our diverse faculty, staff and student population.</p>
                </div>
                <div class="facility-card bg-white rounded-xl p-8 shadow-lg relative overflow-hidden transition-all duration-300 hover:-translate-y-2 hover:shadow-xl scroll-animate animate-up dark:bg-gray-800" style="transition-delay: 0.1s">
                    <div class="icon-wrapper w-16 h-16 bg-secondary rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-book text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl text-primary mb-4 dark:text-white">Library</h3>
                    <p class="text-text-light leading-relaxed dark:text-gray-300">As an essential partner in the research, teaching, and learning endeavors of BJUT, the library provides our community with a welcoming environment and a wide range of educational resources and supporting services.</p>
                </div>
                <div class="facility-card bg-white rounded-xl p-8 shadow-lg relative overflow-hidden transition-all duration-300 hover:-translate-y-2 hover:shadow-xl scroll-animate animate-up dark:bg-gray-800" style="transition-delay: 0.2s">
                    <div class="icon-wrapper w-16 h-16 bg-secondary rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-running text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl text-primary mb-4 dark:text-white">Sports Facilities</h3>
                    <p class="text-text-light leading-relaxed dark:text-gray-300">With a wide range of sport facilities from the fitness gym, basketball court, tennis court to the Olympic Stadium and the Natatorium, we aim to help everyone find their passion in sports and develop a fitness habit for life.</p>
                </div>
            </div>
        </section>
    </main>

    <script>
        // Counter animation for statistics
        function animateCounter(elementId, targetNumber, duration) {
            const element = document.getElementById(elementId);
            let currentNumber = 0;
            const increment = targetNumber / (duration / 16); // 60fps

            function updateCounter() {
                currentNumber += increment;
                if (currentNumber < targetNumber) {
                    element.textContent = Math.floor(currentNumber).toLocaleString();
                    requestAnimationFrame(updateCounter);
                } else {
                    element.textContent = targetNumber.toLocaleString();
                }
            }

            updateCounter();
        }

        // Scroll animation observer
        const scrollObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animated');

                    // If it's a stat-item, check if we need to start counters
                    if (entry.target.classList.contains('stat-item')) {
                        // Check if this is the first stat item to trigger all counters
                        if (entry.target.id === 'undergrad-count') {
                            // Start all counter animations when the first stat item becomes visible
                            animateCounter('undergrad-count', 15600, 2000);
                            animateCounter('grad-count', 8400, 2000);
                            animateCounter('faculty-count', 3200, 2000);
                            animateCounter('alumni-count', 125000, 2000);
                        }
                    }
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        // Observe all scroll-animate elements
        document.addEventListener('DOMContentLoaded', function() {
            const scrollElements = document.querySelectorAll('.scroll-animate');
            scrollElements.forEach(el => {
                scrollObserver.observe(el);
            });

            // Also observe the stats section directly as a fallback
            const statsSection = document.querySelector('.stats-section');
            const statsObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        // Start counter animations when stats section is visible
                        animateCounter('undergrad-count', 15600, 2000);
                        animateCounter('grad-count', 8400, 2000);
                        animateCounter('faculty-count', 3200, 2000);
                        animateCounter('alumni-count', 125000, 2000);
                        statsObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.3 });

            statsObserver.observe(statsSection);
        });
    </script>
@endsection
