@extends('frontend.layouts.master')
@section('content')

<style>
    .card-hover {
        transition: all 0.3s ease;
    }
    .card-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px -5px rgba(255, 153, 0, 0.2), 0 10px 10px -5px rgba(255, 153, 0, 0.1);
    }
    .search-box:focus {
        box-shadow: 0 0 0 3px rgba(255, 153, 0, 0.3);
        border-color: #ff9900;
    }
    .filter-active {
        background-color: #ff9900;
        color: white;
    }
    .tab-active {
        border-bottom: 3px solid #ff9900;
        color: #ff9900;
        font-weight: 600;
    }
    .banner-height {
        height: 100vh;
        max-height: 1000px;
        min-height: 600px;
    }
    .gradient-bg {
        background: linear-gradient(135deg, #ff9900 0%, #ff6b00 100%);
    }
    .text-primary-orange {
        color: #ff9900;
    }
    .bg-primary-orange {
        background-color: #ff9900;
    }
    .border-primary-orange {
        border-color: #ff9900;
    }
    @media (max-width: 768px) {
        .banner-height {
            height: 70vh;
            min-height: 500px;
        }
    }
    @media (max-width: 640px) {
        .banner-height {
            height: 60vh;
            min-height: 450px;
        }
    }
    .student-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid #e5e7eb;
    }
    .student-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px -10px rgba(255, 153, 0, 0.3);
        border-color: #ff9900;
    }
    .gpa-badge {
        background: linear-gradient(135deg, #ff9900, #ff6b00);
        color: white;
    }
    .search-suggestions {
        max-height: 300px;
        overflow-y: auto;
        z-index: 1000;
    }
    .suggestion-item:hover {
        background-color: #fff7ed;
    }
    .show-all-btn {
        transition: all 0.3s ease;
    }
</style>

<!-- Full Screen Banner Section -->
<section class="relative banner-height">
    <div class="absolute inset-0 bg-gradient-to-r from-orange-900/80 to-orange-900/50 z-10"></div>
    <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1920&q=80"
         alt="Computer Science Department" class="w-full h-full object-cover">
    <div class="absolute inset-0 z-20 flex items-center">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="md:w-2/3 lg:w-1/2 text-white">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-4 leading-tight">Computer Science Department</h1>
                <p class="text-lg md:text-xl mb-8">Innovating the future through technology and cutting-edge research</p>
                <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                    <button class="bg-white text-orange-700 hover:bg-orange-50 px-6 py-3 rounded-lg font-semibold transition duration-300 shadow-lg">
                        Explore Programs
                    </button>
                    <button class="bg-transparent border-2 border-white text-white hover:bg-white/10 px-6 py-3 rounded-lg font-semibold transition duration-300">
                        Meet Our Faculty
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 z-20 animate-bounce">
        <a href="#content" class="text-white text-2xl">
            <i class="fas fa-chevron-down"></i>
        </a>
    </div>
</section>

<!-- Main Content Section -->
<section id="content" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Breadcrumb Navigation -->
    <div class="mb-8">
        <nav class="flex" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3 flex-wrap">
                <li class="inline-flex items-center">
                    <a href="#" class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-orange-600">
                        <i class="fas fa-home mr-2"></i>
                        Home
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <a href="#" class="ml-1 text-sm font-medium text-gray-500 hover:text-orange-600 md:ml-2">Departments</a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <span class="ml-1 text-sm font-medium text-orange-600 md:ml-2">Computer Science</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>

    <!-- Quick Stats -->
    <div class="mb-12 grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
        <div class="bg-white dark:bg-gray-800 p-4 md:p-6 rounded-xl shadow-md flex items-center card-hover transition-colors duration-300 border-l-4 border-orange-500">
            <div class="rounded-full bg-orange-100 dark:bg-orange-900/30 p-2 md:p-3 mr-3 md:mr-4">
                <i class="fas fa-user-graduate text-orange-600 dark:text-orange-400 text-lg md:text-xl"></i>
            </div>
            <div>
                <p class="text-xs md:text-sm text-gray-500 dark:text-gray-300">Total Students</p>
                <h3 class="text-lg md:text-2xl font-bold text-gray-800 dark:text-white">{{ $totalStudents }}</h3>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 p-4 md:p-6 rounded-xl shadow-md flex items-center card-hover transition-colors duration-300 border-l-4 border-green-500">
            <div class="rounded-full bg-green-100 dark:bg-green-900/30 p-2 md:p-3 mr-3 md:mr-4">
                <i class="fas fa-chalkboard-teacher text-green-600 dark:text-green-400 text-lg md:text-xl"></i>
            </div>
            <div>
                <p class="text-xs md:text-sm text-gray-500 dark:text-gray-300">Faculty Members</p>
                <h3 class="text-lg md:text-2xl font-bold text-gray-800 dark:text-white">{{ $totalDepartment }}</h3>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 p-4 md:p-6 rounded-xl shadow-md flex items-center card-hover transition-colors duration-300 border-l-4 border-purple-500">
            <div class="rounded-full bg-purple-100 dark:bg-purple-900/30 p-2 md:p-3 mr-3 md:mr-4">
                <i class="fas fa-laptop-code text-purple-600 dark:text-purple-400 text-lg md:text-xl"></i>
            </div>
            <div>
                <p class="text-xs md:text-sm text-gray-500 dark:text-gray-300">Research Labs</p>
                <h3 class="text-lg md:text-2xl font-bold text-gray-800 dark:text-white">{{ $totalLabs }}</h3>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 p-4 md:p-6 rounded-xl shadow-md flex items-center card-hover transition-colors duration-300 border-l-4 border-yellow-500">
            <div class="rounded-full bg-yellow-100 dark:bg-yellow-900/30 p-2 md:p-3 mr-3 md:mr-4">
                <i class="fas fa-trophy text-yellow-600 dark:text-yellow-400 text-lg md:text-xl"></i>
            </div>
            <div>
                <p class="text-xs md:text-sm text-gray-500 dark:text-gray-300">Awards This Year</p>
                <h3 class="text-lg md:text-2xl font-bold text-gray-800 dark:text-white">30</h3>
            </div>
        </div>
    </div>

    <!-- Students Section -->
    <section id="students" class="w-full bg-gray-50 dark:bg-gray-900 py-16 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-orange-600 dark:text-white mb-2 transition-colors duration-300">Our Outstanding Students</h2>
                <p class="text-gray-500 dark:text-gray-300 text-sm md:text-base transition-colors duration-300">
                    Discover our top-performing students and their remarkable achievements
                </p>
            </div>

            <!-- Search and Filters Section -->
            <div class="mb-10 space-y-6">
                <!-- Student Search Bar -->
                <div class="max-w-2xl mx-auto">
                    <div class="relative">
                        <input
                            type="text"
                            id="studentSearch"
                            placeholder="Search students by name, specialization, or skills..."
                            class="w-full rounded-2xl border border-gray-300 bg-white/80 py-4 pl-12 pr-6 text-gray-700 shadow-lg shadow-gray-200/50 backdrop-blur-sm placeholder:text-gray-400 focus:border-orange-300 focus:ring-2 focus:ring-orange-200/50 dark:border-gray-600 dark:bg-gray-800/80 dark:text-white dark:shadow-gray-900/50 dark:placeholder:text-gray-500 dark:focus:border-orange-500 dark:focus:ring-orange-500/20 search-box"
                            autocomplete="off"
                        >
                        <div class="absolute left-4 top-1/2 -translate-y-1/2">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <button
                            id="clearSearch"
                            class="absolute right-16 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 hidden"
                        >
                            <i class="fas fa-times"></i>
                        </button>
                    </div>

                    <!-- Search Suggestions -->
                    <div id="searchSuggestions" class="hidden absolute top-full left-0 right-0 mt-2 bg-white dark:bg-gray-800 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 overflow-hidden z-50 search-suggestions">
                        <div class="max-h-80 overflow-y-auto">
                            <!-- Suggestions will be populated here -->
                        </div>
                    </div>
                </div>

                <!-- Filters -->
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <select id="filterHireDate" class="border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-orange-500 focus:outline-none bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 shadow-sm">
                        <option value="all">All Years</option>
                        <option value="2025">2025</option>
                        <option value="2024">2024</option>
                        <option value="2023">2023</option>
                        <option value="2022">2022</option>
                    </select>

                    <select id="filterGpa" class="border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-orange-500 focus:outline-none bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 shadow-sm">
                        <option value="all">All GPAs</option>
                        <option value="3.5">Above 3.5</option>
                        <option value="3.0">Above 3.0</option>
                        <option value="2.5">Above 2.5</option>
                    </select>

                    <select id="sortBy" class="border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-orange-500 focus:outline-none bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 shadow-sm">
                        <option value="name">Sort by Name</option>
                        <option value="gpa-desc">GPA High → Low</option>
                        <option value="hire_date">Newest Hire Date</option>
                    </select>
                </div>
            </div>

            <!-- Students Grid -->
            <div id="studentsList" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Student cards will be injected here by JavaScript -->
            </div>

            <!-- Show All / Show Less Button -->
            <div class="text-center mt-12">
                <button id="showAllBtn" class="px-8 py-4 bg-orange-500 text-white font-semibold rounded-xl hover:bg-orange-600 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1 show-all-btn hidden">
                    <span class="flex items-center gap-2">
                        <i class="fas fa-users"></i>
                        Show All Students
                    </span>
                </button>
            </div>

            <!-- No Results Message -->
            <div id="noResults" class="hidden text-center py-12">
                <div class="max-w-md mx-auto">
                    <div class="text-orange-500 text-6xl mb-4">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-600 dark:text-gray-300 mb-2">Student not found</h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-4">Try adjusting your search criteria or filters</p>
                    <button id="clearSearchBtn" class="px-6 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition-colors">
                        Clear Search
                    </button>
                </div>
            </div>
        </div>
    </section>
</section>

<!-- JavaScript Section -->
<script>
    const studentShowBase = "{{ url('student/student-profile') }}";

document.addEventListener('DOMContentLoaded', () => {
    let students = [];
    let allStudents = [];
    let isShowingAll = false;
    let displayed = 6; // Show 6 students initially (2 rows × 3 cards)
    let currentSearchTerm = '';
    let searchTimeout;

    // DOM Elements
    const studentSearch = document.getElementById('studentSearch');
    const clearSearch = document.getElementById('clearSearch');
    const clearSearchBtn = document.getElementById('clearSearchBtn');
    const searchSuggestions = document.getElementById('searchSuggestions');
    const studentsList = document.getElementById('studentsList');
    const showAllBtn = document.getElementById('showAllBtn');
    const noResults = document.getElementById('noResults');

    // Fetch students with filters and search
    const fetchStudents = async (searchTerm = '') => {
        const hireDate = document.getElementById('filterHireDate').value;
        const gpa = document.getElementById('filterGpa').value;
        const sort = document.getElementById('sortBy').value;

        const params = new URLSearchParams({
            search: searchTerm,
            hire_date: hireDate,
            gpa: gpa,
            sort: sort,
        });

        try {
            const response = await fetch(`/students?${params.toString()}`);
            const data = await response.json();
            students = data.data || [];
            allStudents = [...students]; // Keep a copy of all students
            // Keep initial collapsed view to 6 cards
            displayed = 6;
            isShowingAll = false;
            renderStudents();
            updateShowAllButton();
            updateNoResults();
        } catch (error) {
            console.error('Error fetching students:', error);
            students = [];
            allStudents = [];
            renderStudents();
            updateNoResults();
        }
    };

    // Search for student suggestions (triggered after 2 characters)
    const searchStudents = async (query) => {
        if (query.length < 2) {
            hideSuggestions();
            return;
        }

        try {
            const response = await fetch(`/students/search?q=${encodeURIComponent(query)}`);
            const suggestions = await response.json();
            displaySuggestions(suggestions);
        } catch (error) {
            console.error('Error fetching suggestions:', error);
            hideSuggestions();
        }
    };

    // Build storage image URL helper
    const storageBase = "{{ asset('storage') }}";
    const fallbackImage = 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80';
    const getImageUrl = (path) => {
        if (!path) return fallbackImage;
        // normalize
        let p = String(path).replace(/^\/+/, '');
        // if already a full URL, return as-is
        if (/^https?:\/\//i.test(p) || /^\/\//.test(p)) return p;
        // if path starts with 'storage/', strip it to avoid doubling
        if (p.startsWith('storage/')) p = p.replace(/^storage\//, '');
        return `${storageBase}/${p}`;
    };

    // Display search suggestions
    const displaySuggestions = (suggestions) => {
        if (!suggestions || suggestions.length === 0) {
            hideSuggestions();
            return;
        }
        const suggestionsHTML = suggestions.map(student => `
            <div class="suggestion-item p-4 border-b border-gray-100 dark:border-gray-700 cursor-pointer hover:bg-orange-50 dark:hover:bg-gray-700 transition-colors" data-student-id="${student.id}">
                <div class="flex items-center gap-3">
                    <img src="${getImageUrl(student.image)}"
                         alt="${student.name}"
                         class="w-10 h-10 rounded-full object-cover">
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-gray-800 dark:text-gray-200 truncate">${student.name}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400 truncate">${student.specialization || 'Computer Science'}</p>
                    </div>
                    <div class="gpa-badge px-2 py-1 rounded-full text-xs font-semibold">
                        GPA: ${student.gpa || 'N/A'}
                    </div>
                </div>
            </div>
        `).join('');

        searchSuggestions.innerHTML = suggestionsHTML;
        searchSuggestions.classList.remove('hidden');

        // Add click event listeners to suggestions
        document.querySelectorAll('.suggestion-item').forEach(item => {
            item.addEventListener('click', function() {
                const studentId = this.getAttribute('data-student-id');
                const student = suggestions.find(s => s.id == studentId);
                if (student) {
                    studentSearch.value = student.name;
                    hideSuggestions();
                    currentSearchTerm = student.name;
                    fetchStudents(student.name);
                }
            });
        });
    };

    const hideSuggestions = () => {
        searchSuggestions.classList.add('hidden');
    };

    // Render students grid
    const renderStudents = () => {
        studentsList.innerHTML = '';

        const studentsToShow = isShowingAll ? students : students.slice(0, displayed);

        if (studentsToShow.length === 0) {
            updateNoResults();
            return;
        }

        studentsToShow.forEach(student => {
            const card = document.createElement('div');
            card.className = 'student-card bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-lg flex flex-col items-center text-center group';

            card.innerHTML = `
                <div class="relative mb-4">
                    <img src="${getImageUrl(student.image)}"
                         alt="${student.name}"
                         class="w-24 h-24 rounded-full object-cover mb-4 border-4 border-orange-100 dark:border-orange-900/30 group-hover:border-orange-300 transition-colors">
                    <div class="gpa-badge absolute -top-2 -right-2 px-3 py-1 rounded-full text-xs font-bold shadow-lg">
                        ${student.gpa || 'N/A'} GPA
                    </div>
                </div>

                <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-2 group-hover:text-orange-600 transition-colors">${student.name}</h3>

                <p class="text-sm text-gray-500 dark:text-gray-400 mb-3">
                    <i class="fas fa-calendar-alt mr-1"></i>
                    Hire Date: ${student.hire_date || 'N/A'}
                </p>

                <p class="text-sm text-gray-600 dark:text-gray-300 mb-4 font-medium">
                    <i class="fas fa-graduation-cap mr-1"></i>
                    ${student.specialization || 'Computer Science'}
                </p>

                <div class="flex flex-wrap gap-1 justify-center mb-4">
                    ${(student.skills ? student.skills.slice(0, 3) : ['Programming', 'Algorithms', 'Web Dev']).map(skill => `
                        <span class="inline-block bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs px-2 py-1 rounded-full">
                            ${skill}
                        </span>
                    `).join('')}
                </div>

                <a href="${studentShowBase}/${student.id}"
                   class="mt-auto w-full bg-orange-500 hover:bg-orange-600 text-white py-2 px-4 rounded-lg font-semibold transition-colors duration-300 transform group-hover:scale-105 text-center block">
                    View Profile
                </a>
            `;

            studentsList.appendChild(card);
        });

        updateShowAllButton();
        updateNoResults();
    };

    // Update Show All/Show Less button
    const updateShowAllButton = () => {
        if (!showAllBtn) return;
        if (students.length > 6) {
            showAllBtn.classList.remove('hidden');
            if (isShowingAll) {
                showAllBtn.innerHTML = `<span class="flex items-center gap-2"><i class="fas fa-minus"></i> Show Less</span>`;
            } else {
                const more = Math.max(0, students.length - 6);
                showAllBtn.innerHTML = `<span class="flex items-center gap-2"><i class="fas fa-plus"></i> Show All Students (${more} more)</span>`;
            }
        } else {
            showAllBtn.classList.add('hidden');
        }
    };

    const updateNoResults = () => {
        if (students.length === 0 && currentSearchTerm) {
            noResults.classList.remove('hidden');
            studentsList.classList.add('hidden');
            showAllBtn.classList.add('hidden');
        } else {
            noResults.classList.add('hidden');
            studentsList.classList.remove('hidden');
        }
    };

    // Event Listeners
    studentSearch.addEventListener('input', (e) => {
        const query = e.target.value.trim();
        currentSearchTerm = query;

        // Show/hide clear button
        clearSearch.classList.toggle('hidden', !query);

        // Clear previous timeout
        clearTimeout(searchTimeout);

        // Set new timeout for search (trigger after 2 characters)
        searchTimeout = setTimeout(() => {
            if (query.length >= 2) {
                searchStudents(query);
                fetchStudents(query);
            } else if (query.length === 0) {
                hideSuggestions();
                fetchStudents();
            } else {
                hideSuggestions();
            }
        }, 300);
    });

    clearSearch.addEventListener('click', () => {
        studentSearch.value = '';
        currentSearchTerm = '';
        clearSearch.classList.add('hidden');
        hideSuggestions();
        fetchStudents();
    });

    clearSearchBtn.addEventListener('click', () => {
        studentSearch.value = '';
        currentSearchTerm = '';
        clearSearch.classList.add('hidden');
        hideSuggestions();
        fetchStudents();
    });

    // Filter events
    document.getElementById('filterHireDate').addEventListener('change', () => fetchStudents(currentSearchTerm));
    document.getElementById('filterGpa').addEventListener('change', () => fetchStudents(currentSearchTerm));
    document.getElementById('sortBy').addEventListener('change', () => fetchStudents(currentSearchTerm));

    // Show All / Show Less Button
    showAllBtn.addEventListener('click', () => {
        isShowingAll = !isShowingAll;
        // when toggled to show all, set displayed to total; when toggled back, collapse to 6
        displayed = isShowingAll ? students.length : 6;
        renderStudents();
        updateShowAllButton();
        // smooth scroll to top of students list when expanding
        if (isShowingAll) {
            studentsList.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });

    // Hide suggestions when clicking outside
    document.addEventListener('click', (e) => {
        if (!studentSearch.contains(e.target) && !searchSuggestions.contains(e.target)) {
            hideSuggestions();
        }
    });

    // Initial fetch
    fetchStudents();
});
</script>

@endsection
