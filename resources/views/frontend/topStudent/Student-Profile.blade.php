<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile | Beijing University of Technology</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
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
                        dark: '#1a252f',
                    },
                    fontFamily: {
                        'sans': ['Poppins', 'sans-serif'],
                        'serif': ['Playfair Display', 'serif'],
                    },
                    animation: {
                        'float': 'float 15s infinite linear',
                        'fade-up': 'fadeUp 1s forwards',
                        'shake': 'shake 0.5s ease-in-out',
                    },
                    keyframes: {
                        float: {
                            '0%': { transform: 'translateY(0) rotate(0deg)' },
                            '50%': { transform: 'translateY(-20px) rotate(180deg)' },
                            '100%': { transform: 'translateY(0) rotate(360deg)' },
                        },
                        fadeUp: {
                            'to': { opacity: '1', transform: 'translateY(0)' },
                        },
                        shake: {
                            '0%, 100%': { transform: 'translateX(0)' },
                            '25%': { transform: 'translateX(-5px)' },
                            '75%': { transform: 'translateX(5px)' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .student-card {
            transition: all 0.3s ease;
        }

        .student-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .stats-counter {
            font-size: 2.5rem;
            font-weight: bold;
            color: #3498db;
        }

        .dark .student-card {
            background-color: #1f2937;
        }

        .dark .student-card:hover {
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }

        .dark .stats-counter {
            color: #60a5fa;
        }

        .timeline {
            position: relative;
            padding-left: 2rem;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 3px;
            background: linear-gradient(to bottom, #3498db, #2c3e50);
            border-radius: 3px;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 2rem;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: -2.4rem;
            top: 0.5rem;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background-color: #3498db;
            border: 3px solid white;
            z-index: 1;
        }

        .dark .timeline-item::before {
            border-color: #1f2937;
        }

        .skill-bar {
            height: 8px;
            background-color: #e5e7eb;
            border-radius: 4px;
            overflow: hidden;
        }

        .dark .skill-bar {
            background-color: #374151;
        }

        .skill-progress {
            height: 100%;
            border-radius: 4px;
            transition: width 1s ease-in-out;
        }

        .event-card {
            transition: all 0.3s ease;
        }

        .event-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .dark .event-card:hover {
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
    </style>
</head>
<body class="font-sans bg-gray-50 text-gray-800 dark:bg-gray-900 dark:text-gray-200 transition-colors duration-300">
    <!-- Scroll Progress Bar -->
    <div id="progressBar" class="fixed top-0 left-0 h-1 bg-secondary z-50 transition-all duration-300" style="width: 0%"></div>

    <!-- Hero Section -->
    <section class="hero min-h-[70vh] bg-gradient-to-r from-primary/80 to-primary/90 bg-cover bg-center flex items-center justify-center text-center text-white relative overflow-hidden" style="background-image: url('https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80')">
        <div class="floating-shapes absolute top-0 left-0 w-full h-full overflow-hidden z-10">
            <div class="shape absolute rounded-full bg-secondary/10 w-20 h-20 top-1/5 left-1/10 animate-float"></div>
            <div class="shape absolute rounded-full bg-secondary/10 w-32 h-32 top-3/5 left-4/5 animate-float" style="animation-delay: 2s"></div>
            <div class="shape absolute rounded-full bg-secondary/10 w-16 h-16 top-4/5 left-1/5 animate-float" style="animation-delay: 4s"></div>
            <div class="shape absolute rounded-full bg-secondary/10 w-24 h-24 top-1/3 left-3/4 animate-float" style="animation-delay: 6s"></div>
        </div>
        <div class="hero-content max-w-4xl px-4 z-20">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif font-bold mb-6 opacity-0 translate-y-8 animate-fade-up" style="animation-delay: 0.5s">Student Profile</h1>
            <p class="text-xl md:text-2xl mb-8 opacity-0 translate-y-8 animate-fade-up" style="animation-delay: 0.8s">Showcasing academic journey, skills, and campus life</p>
            <a href="#student-info" class="inline-block px-8 py-3 bg-secondary text-white rounded-full font-semibold transition-all duration-300 hover:bg-blue-600 hover:-translate-y-1 hover:shadow-lg relative overflow-hidden opacity-0 translate-y-8 animate-fade-up" style="animation-delay: 1.1s">
                <span class="relative z-10">Explore Profile</span>
            </a>
        </div>
    </section>

    <!-- Student Stats Section -->
    <section class="py-16 bg-white dark:bg-gray-800">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div class="stat-item opacity-0 translate-y-8">
                    <div id="counter1" class="stats-counter">0</div>
                    <p class="text-gray-600 dark:text-gray-300 mt-2">Projects Completed</p>
                </div>
                <div class="stat-item opacity-0 translate-y-8" style="animation-delay: 0.2s">
                    <div id="counter2" class="stats-counter">0</div>
                    <p class="text-gray-600 dark:text-gray-300 mt-2">Certifications</p>
                </div>
                <div class="stat-item opacity-0 translate-y-8" style="animation-delay: 0.4s">
                    <div id="counter3" class="stats-counter">0</div>
                    <p class="text-gray-600 dark:text-gray-300 mt-2">Events Attended</p>
                </div>
                <div class="stat-item opacity-0 translate-y-8" style="animation-delay: 0.6s">
                    <div id="counter4" class="stats-counter">0</div>
                    <p class="text-gray-600 dark:text-gray-300 mt-2">Skills Mastered</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Student Profile & Education Roadmap Section -->
    <section id="student-info" class="py-20 bg-white dark:bg-gray-800">
        <div class="container mx-auto px-4">
            <div class="section-title text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-serif font-bold text-primary dark:text-white inline-block relative pb-3 after:content-[''] after:absolute after:bottom-0 after:left-1/2 after:-translate-x-1/2 after:w-20 after:h-1 after:bg-secondary">
                    Student Profile
                </h2>
                <p class="text-gray-600 dark:text-gray-300 mt-4 max-w-2xl mx-auto">Comprehensive overview of academic journey, achievements, and personal development.</p>
            </div>

            <!-- Applied the same margin structure here -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mx-4 md:mx-8 lg:mx-16">
                <!-- Student Photo & Basic Info -->
                <div class="flex flex-col items-center lg:items-start">
                    <div class="w-64 h-64 rounded-full overflow-hidden border-4 border-white dark:border-gray-700 shadow-lg mb-6">
                        <img src="{{ isset($student) && $student->image ? asset('storage/' . ltrim($student->image, '/')) : 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=774&q=80' }}"
                             alt="{{ $student->name ?? 'Student Photo' }}" class="w-full h-full object-cover">
                    </div>

                    <div class="text-center lg:text-left">
                        <h2 class="text-3xl font-serif font-bold text-primary dark:text-white mb-2">{{ $student->name ?? 'Student Name' }}</h2>
                        <p class="text-xl text-secondary mb-4">{{ $student->department->name ?? ($student->specialization ?? 'Student') }}</p>
                        <p class="text-gray-600 dark:text-gray-300 mb-6 max-w-md">
                            {{ $student->bio ?? ($student->description ?? 'Profile overview not provided.') }}
                        </p>

                        <div class="flex flex-wrap justify-center lg:justify-start gap-4 mb-6">
                            @if(isset($student) && $student->email)
                            <div class="flex items-center text-gray-600 dark:text-gray-300">
                                <i class="fas fa-envelope text-secondary mr-2"></i>
                                <span>{{ $student->email }}</span>
                            </div>
                            @endif
                            @if(isset($student) && ($student->phone ?? false))
                            <div class="flex items-center text-gray-600 dark:text-gray-300">
                                <i class="fas fa-phone text-secondary mr-2"></i>
                                <span>{{ $student->phone }}</span>
                            </div>
                            @endif
                        </div>

                        <div class="flex justify-center lg:justify-start space-x-4">
                            @if(isset($student) && $student->linkedin)
                                <a href="{{ $student->linkedin }}" class="w-10 h-10 rounded-full bg-secondary text-white flex items-center justify-center hover:bg-blue-600 transition-colors">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                            @endif
                            @if(isset($student) && $student->github)
                                <a href="{{ $student->github }}" class="w-10 h-10 rounded-full bg-secondary text-white flex items-center justify-center hover:bg-blue-600 transition-colors">
                                    <i class="fab fa-github"></i>
                                </a>
                            @endif
                            @if(isset($student) && $student->twitter)
                                <a href="{{ $student->twitter }}" class="w-10 h-10 rounded-full bg-secondary text-white flex items-center justify-center hover:bg-blue-600 transition-colors">
                                    <i class="fab fa-twitter"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Education Roadmap -->
                <div>
                    <h3 class="text-2xl font-serif font-bold text-primary dark:text-white mb-8 pb-3 border-b border-gray-200 dark:border-gray-700">Education Roadmap</h3>

                    <div class="timeline">
                        <!-- Timeline Item 1 -->
                        <div class="timeline-item opacity-0 translate-y-8">
                            <div class="bg-white dark:bg-gray-700 p-6 rounded-lg shadow-sm student-card">
                                <div class="flex justify-between items-start mb-2">
                                    <h4 class="text-lg font-semibold text-primary dark:text-white">Beijing University of Technology</h4>
                                    <span class="text-sm bg-secondary text-white px-2 py-1 rounded">2021 - Present</span>
                                </div>
                                <p class="text-secondary font-medium mb-2">Bachelor of Science in Computer Science</p>
                                <p class="text-gray-600 dark:text-gray-300">Specializing in Artificial Intelligence and Machine Learning. Current GPA: 3.8/4.0</p>
                                <div class="mt-3 flex flex-wrap gap-2">
                                    <span class="px-2 py-1 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 rounded text-xs">Machine Learning</span>
                                    <span class="px-2 py-1 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded text-xs">Data Structures</span>
                                    <span class="px-2 py-1 bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-200 rounded text-xs">Algorithms</span>
                                </div>
                            </div>
                        </div>

                        <!-- Timeline Item 2 -->
                        <div class="timeline-item opacity-0 translate-y-8" style="animation-delay: 0.2s">
                            <div class="bg-white dark:bg-gray-700 p-6 rounded-lg shadow-sm student-card">
                                <div class="flex justify-between items-start mb-2">
                                    <h4 class="text-lg font-semibold text-primary dark:text-white">Beijing No.4 High School</h4>
                                    <span class="text-sm bg-secondary text-white px-2 py-1 rounded">2018 - 2021</span>
                                </div>
                                <p class="text-secondary font-medium mb-2">Science Track</p>
                                <p class="text-gray-600 dark:text-gray-300">Graduated with honors. President of Computer Science Club and member of Math Olympiad team.</p>
                                <div class="mt-3 flex flex-wrap gap-2">
                                    <span class="px-2 py-1 bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200 rounded text-xs">Mathematics</span>
                                    <span class="px-2 py-1 bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 rounded text-xs">Physics</span>
                                    <span class="px-2 py-1 bg-indigo-100 dark:bg-indigo-900 text-indigo-800 dark:text-indigo-200 rounded text-xs">Programming</span>
                                </div>
                            </div>
                        </div>

                        <!-- Timeline Item 3 -->
                        <div class="timeline-item opacity-0 translate-y-8" style="animation-delay: 0.4s">
                            <div class="bg-white dark:bg-gray-700 p-6 rounded-lg shadow-sm student-card">
                                <div class="flex justify-between items-start mb-2">
                                    <h4 class="text-lg font-semibold text-primary dark:text-white">Future Plans</h4>
                                    <span class="text-sm bg-secondary text-white px-2 py-1 rounded">2025 - Beyond</span>
                                </div>
                                <p class="text-secondary font-medium mb-2">Master's Degree in AI Research</p>
                                <p class="text-gray-600 dark:text-gray-300">Planning to pursue graduate studies focused on ethical AI and machine learning applications in healthcare diagnostics.</p>
                                <div class="mt-3 flex flex-wrap gap-2">
                                    <span class="px-2 py-1 bg-teal-100 dark:bg-teal-900 text-teal-800 dark:text-teal-200 rounded text-xs">Graduate Studies</span>
                                    <span class="px-2 py-1 bg-pink-100 dark:bg-pink-900 text-pink-800 dark:text-pink-200 rounded text-xs">Research</span>
                                    <span class="px-2 py-1 bg-gray-100 dark:bg-gray-600 text-gray-800 dark:text-gray-200 rounded text-xs">Internship</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Three Cards Section -->
    <section class="py-20 bg-gray-50 dark:bg-gray-900">
        <div class="container mx-auto px-4">
            <div class="section-title text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-serif font-bold text-primary dark:text-white inline-block relative pb-3 after:content-[''] after:absolute after:bottom-0 after:left-1/2 after:-translate-x-1/2 after:w-20 after:h-1 after:bg-secondary">
                    Student Portfolio
                </h2>
                <p class="text-gray-600 dark:text-gray-300 mt-4 max-w-2xl mx-auto">Comprehensive showcase of technical skills, campus involvement, and personal achievements.</p>
            </div>

            <!-- Applied the same margin structure (mx-4 md:mx-8 lg:mx-16) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mx-4 md:mx-8 lg:mx-16">
                <!-- Skills Card -->
                <div class="student-card bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden opacity-0 translate-y-8">
                    <div class="h-48 bg-gradient-to-r from-blue-500 to-blue-700 flex items-center justify-center">
                        <i class="fas fa-code text-white text-5xl"></i>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-3">
                            <h3 class="text-xl font-serif font-bold text-primary dark:text-white">Technical Skills</h3>
                            <span class="text-xs bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 px-2 py-1 rounded">Expertise</span>
                        </div>

                        <div class="space-y-4 mb-6">
                            <div>
                                <div class="flex justify-between mb-1">
                                    <span class="text-gray-700 dark:text-gray-300">Python & Machine Learning</span>
                                    <span class="text-gray-500 dark:text-gray-400">90%</span>
                                </div>
                                <div class="skill-bar">
                                    <div class="skill-progress bg-blue-500" style="width: 90%"></div>
                                </div>
                            </div>

                            <div>
                                <div class="flex justify-between mb-1">
                                    <span class="text-gray-700 dark:text-gray-300">Web Development</span>
                                    <span class="text-gray-500 dark:text-gray-400">85%</span>
                                </div>
                                <div class="skill-bar">
                                    <div class="skill-progress bg-green-500" style="width: 85%"></div>
                                </div>
                            </div>

                            <div>
                                <div class="flex justify-between mb-1">
                                    <span class="text-gray-700 dark:text-gray-300">Data Analysis</span>
                                    <span class="text-gray-500 dark:text-gray-400">80%</span>
                                </div>
                                <div class="skill-bar">
                                    <div class="skill-progress bg-purple-500" style="width: 80%"></div>
                                </div>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-gray-200 dark:border-gray-700">
                            <h4 class="font-semibold text-primary dark:text-white mb-2">Certifications</h4>
                            <ul class="text-sm text-gray-600 dark:text-gray-300 space-y-1">
                                <li class="flex items-center">
                                    <i class="fas fa-certificate text-secondary mr-2"></i>
                                    <span>Google Machine Learning Certification</span>
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-certificate text-secondary mr-2"></i>
                                    <span>AWS Cloud Practitioner</span>
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-certificate text-secondary mr-2"></i>
                                    <span>Python for Data Science</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Events & Activities Card -->
                <div class="student-card bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden opacity-0 translate-y-8" style="animation-delay: 0.2s">
                    <div class="h-48 bg-gradient-to-r from-green-500 to-green-700 flex items-center justify-center">
                        <i class="fas fa-calendar-alt text-white text-5xl"></i>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-3">
                            <h3 class="text-xl font-serif font-bold text-primary dark:text-white">Events & Activities</h3>
                            <span class="text-xs bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 px-2 py-1 rounded">Campus Life</span>
                        </div>

                        <div class="space-y-4 mb-6">
                            <!-- Event 1 -->
                            <div class="event-card bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                                <div class="flex justify-between items-start mb-2">
                                    <h4 class="font-semibold text-primary dark:text-white">AI Innovation Challenge 2023</h4>
                                    <span class="text-xs bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 px-2 py-1 rounded">Winner</span>
                                </div>
                                <p class="text-sm text-gray-600 dark:text-gray-300 mb-2">Developed an AI model for early disease detection using medical imaging.</p>
                                <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400">
                                    <span>Oct 2023</span>
                                    <span>Team Lead</span>
                                </div>
                            </div>

                            <!-- Event 2 -->
                            <div class="event-card bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                                <div class="flex justify-between items-start mb-2">
                                    <h4 class="font-semibold text-primary dark:text-white">Tech Conference Speaker</h4>
                                    <span class="text-xs bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 px-2 py-1 rounded">Speaker</span>
                                </div>
                                <p class="text-sm text-gray-600 dark:text-gray-300 mb-2">Presented research on ethical AI implementation at National Tech Summit.</p>
                                <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400">
                                    <span>Aug 2023</span>
                                    <span>Presenter</span>
                                </div>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-gray-200 dark:border-gray-700">
                            <h4 class="font-semibold text-primary dark:text-white mb-2">Clubs & Organizations</h4>
                            <ul class="text-sm text-gray-600 dark:text-gray-300 space-y-1">
                                <li class="flex items-center">
                                    <i class="fas fa-users text-secondary mr-2"></i>
                                    <span>President - Computer Science Club</span>
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-robot text-secondary mr-2"></i>
                                    <span>Member - AI Research Group</span>
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-music text-secondary mr-2"></i>
                                    <span>Member - University Orchestra</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Personal Life Card -->
                <div class="student-card bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden opacity-0 translate-y-8" style="animation-delay: 0.4s">
                    <div class="h-48 bg-gradient-to-r from-purple-500 to-purple-700 flex items-center justify-center">
                        <i class="fas fa-heart text-white text-5xl"></i>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-3">
                            <h3 class="text-xl font-serif font-bold text-primary dark:text-white">Personal Life</h3>
                            <span class="text-xs bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-200 px-2 py-1 rounded">Interests</span>
                        </div>

                        <div class="mb-6">
                            <h4 class="font-semibold text-primary dark:text-white mb-3">Hobbies & Interests</h4>
                            <div class="flex flex-wrap gap-2">
                                <span class="px-3 py-1 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 rounded-full text-sm">Photography</span>
                                <span class="px-3 py-1 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded-full text-sm">Hiking</span>
                                <span class="px-3 py-1 bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-200 rounded-full text-sm">Reading</span>
                                <span class="px-3 py-1 bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200 rounded-full text-sm">Cooking</span>
                            </div>
                        </div>

                        <div class="mb-6">
                            <h4 class="font-semibold text-primary dark:text-white mb-3">Recent Projects</h4>
                            <div class="space-y-3">
                                <div class="flex items-start">
                                    <i class="fas fa-star text-yellow-500 mt-1 mr-2"></i>
                                    <div>
                                        <h5 class="font-medium text-gray-800 dark:text-gray-200">HealthAI Diagnostic Tool</h5>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Developing an AI-powered tool for early disease detection</p>
                                    </div>
                                </div>
                                <div class="flex items-start">
                                    <i class="fas fa-star text-yellow-500 mt-1 mr-2"></i>
                                    <div>
                                        <h5 class="font-medium text-gray-800 dark:text-gray-200">Campus Navigation App</h5>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">AR-based mobile application for university navigation</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h4 class="font-semibold text-primary dark:text-white mb-3">Personal Goals</h4>
                            <ul class="text-sm text-gray-600 dark:text-gray-300 space-y-2">
                                <li class="flex items-start">
                                    <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                    <span>Publish research paper on ethical AI</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                    <span>Learn advanced data visualization</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                                    <span>Complete marathon training</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- View Full Portfolio Button -->
            <div class="text-center mt-12">
                <a href="#" class="inline-block px-8 py-3 bg-secondary text-white rounded-full font-semibold transition-all duration-300 hover:bg-blue-600 hover:-translate-y-1 hover:shadow-lg">
                    View Full Portfolio
                </a>
            </div>
        </div>
    </section>

    <script>
        // Set default mode to light mode
        document.documentElement.classList.remove('dark');
        localStorage.setItem('theme', 'light');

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
            const increment = targetValue / (duration / 16); // 60fps

            const updateCounter = () => {
                startValue += increment;
                if (startValue < targetValue) {
                    element.textContent = Math.floor(startValue) + "+";
                    requestAnimationFrame(updateCounter);
                } else {
                    element.textContent = targetValue + "+";
                }
            };

            updateCounter();
        }

        // Initialize counters when page loads
        document.addEventListener('DOMContentLoaded', function() {
            // Start counting animation
            setTimeout(() => {
                animateCounter('counter1', 15);
                animateCounter('counter2', 8);
                animateCounter('counter3', 12);
                animateCounter('counter4', 6);
            }, 500);
        });

        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('opacity-100', 'translate-y-0');
                }
            });
        }, observerOptions);

        // Observe elements for animation
        document.addEventListener('DOMContentLoaded', function() {
            const elementsToAnimate = document.querySelectorAll('.student-card, .stat-item, .timeline-item');
            elementsToAnimate.forEach(el => {
                observer.observe(el);
            });
        });

        function animateOnScroll() {
            const elements = document.querySelectorAll('.student-card, .stat-item, .timeline-item');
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
</body>
</html>
