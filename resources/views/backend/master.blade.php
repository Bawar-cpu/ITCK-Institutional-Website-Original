<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard')</title>

    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Alpine.js for interactivity -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <style>
        .sidebar {
            transition: all 0.3s ease;
        }
        .sidebar-collapsed {
            width: 70px;
        }
        .sidebar-expanded {
            width: 260px;
        }
        .main-content {
            transition: all 0.3s ease;
        }
        .content-expanded {
            margin-left: 260px;
        }
        .content-collapsed {
            margin-left: 70px;
        }
        .active-menu {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .active-menu:hover {
            background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
        }
        .dropdown-enter {
            transition: all 0.3s ease;
        }
        .notification-dot {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 8px;
            height: 8px;
            background: #ef4444;
            border-radius: 50%;
        }
    </style>
</head>
<body class="bg-gray-50" x-data="{ sidebarOpen: false, sidebarCollapsed: false }">
    <!-- Sidebar Backdrop -->
    <div x-show="sidebarOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-20 bg-black bg-opacity-50 lg:hidden"
         @click="sidebarOpen = false">
    </div>

    <!-- Sidebar -->
    <aside class="sidebar fixed inset-y-0 left-0 z-30 bg-white shadow-xl sidebar-expanded"
           :class="sidebarCollapsed ? 'sidebar-collapsed' : 'sidebar-expanded'"
           x-show="true">

        <!-- Logo Section -->
        <div class="flex items-center justify-between h-16 px-4 border-b border-gray-200">
            <div class="flex items-center space-x-3" x-show="!sidebarCollapsed">
                <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg flex items-center justify-center">
                    <i class="fas fa-graduation-cap text-white text-sm"></i>
                </div>
                <span class="text-xl font-bold text-gray-800">KU Admin</span>
            </div>
            <button @click="sidebarCollapsed = !sidebarCollapsed"
                    class="p-2 rounded-lg hover:bg-gray-100 text-gray-600">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        <!-- Navigation -->
        <nav class="mt-6 px-4 space-y-2">
            <!-- Dashboard -->
            <a href="{{ route('superadmin.dashboard') }}"
               class="flex items-center space-x-3 px-3 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors {{ request()->routeIs('superadmin.dashboard') ? 'active-menu' : '' }}">
                <i class="fas fa-tachometer-alt w-5 text-center"></i>
                <span x-show="!sidebarCollapsed">Dashboard</span>
            </a>

            <!-- Admins Management -->
            <div x-data="{ open: {{ request()->routeIs('admins.*') ? 'true' : 'false' }} }">
                <button @click="open = !open"
                        class="flex items-center justify-between w-full px-3 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-users-cog w-5 text-center"></i>
                        <span x-show="!sidebarCollapsed">Admins</span>
                    </div>
                    <i class="fas fa-chevron-down text-xs transition-transform" :class="open ? 'rotate-180' : ''" x-show="!sidebarCollapsed"></i>
                </button>

                <div x-show="open" x-collapse class="ml-4 space-y-1 mt-1">
                    <a href="#" class="flex items-center space-x-3 px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-100 text-sm">
                        <i class="fas fa-list w-4 text-center"></i>
                        <span x-show="!sidebarCollapsed">All Admins</span>
                    </a>
                    <a href="#" class="flex items-center space-x-3 px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-100 text-sm">
                        <i class="fas fa-plus w-4 text-center"></i>
                        <span x-show="!sidebarCollapsed">Add Admin</span>
                    </a>
                </div>
            </div>

            <!-- Departments -->
            <a href="{{ route('superadmin.departments.page') }}"
               class="flex items-center space-x-3 px-3 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors">
                <i class="fas fa-building w-5 text-center"></i>
                <span x-show="!sidebarCollapsed">Departments</span>
            </a>

            <!-- Teachers -->
            <a href="{{ route('superadmin.teachers.page') }}"
               class="flex items-center space-x-3 px-3 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors">
                <i class="fas fa-chalkboard-teacher w-5 text-center"></i>
                <span x-show="!sidebarCollapsed">Teachers</span>
            </a>

            <!-- Students -->
            <a href="{{route('superadmin.students.page')}}"
               class="flex items-center space-x-3 px-3 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors">
                <i class="fas fa-user-graduate w-5 text-center"></i>
                <span x-show="!sidebarCollapsed">Students</span>
            </a>

            <!-- Research -->
            <a href="{{ route('superadmin.research.index') }}"
               class="flex items-center space-x-3 px-3 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors">
                <i class="fas fa-flask w-5 text-center"></i>
                <span x-show="!sidebarCollapsed">Research</span>
            </a>

            <!-- Labs -->
            <a href="#"
               class="flex items-center space-x-3 px-3 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors">
                <i class="fas fa-microscope w-5 text-center"></i>
                <span x-show="!sidebarCollapsed">Labs</span>
            </a>

            <!-- Settings -->
            <div class="pt-4 border-t border-gray-200">
                <a href="#"
                   class="flex items-center space-x-3 px-3 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors">
                    <i class="fas fa-cog w-5 text-center"></i>
                    <span x-show="!sidebarCollapsed">Settings</span>
                </a>
            </div>
        </nav>

        <!-- User Profile Section -->
        <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-gray-200 bg-white">
            <div class="flex items-center space-x-3" x-show="!sidebarCollapsed">
                <img class="w-10 h-10 rounded-full border-2 border-gray-200"
                     src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'Admin') }}&background=667eea&color=fff"
                     alt="Profile">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-900 truncate">
                        {{ auth()->user()->name ?? 'Super Admin' }}
                    </p>
                    <p class="text-xs text-gray-500 truncate">
                        {{ auth()->user()->role ?? 'Super Admin' }}
                    </p>
                </div>
            </div>
            <div x-show="sidebarCollapsed" class="flex justify-center">
                <img class="w-8 h-8 rounded-full border-2 border-gray-200"
                     src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'A') }}&background=667eea&color=fff"
                     alt="Profile">
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="main-content min-h-screen content-expanded"
         :class="sidebarCollapsed ? 'content-collapsed' : 'content-expanded'">

        <!-- Top Header -->
        <header class="bg-white shadow-sm border-b border-gray-200">
            <div class="flex items-center justify-between h-16 px-6">
                <!-- Left Section -->
                <div class="flex items-center space-x-4">
                    <button @click="sidebarOpen = true" class="lg:hidden text-gray-600">
                        <i class="fas fa-bars text-xl"></i>
                    </button>

                    <!-- Search Bar -->
                    <div class="relative hidden md:block">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text"
                               class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 w-64"
                               placeholder="Search...">
                    </div>
                </div>

                <!-- Right Section -->
                <div class="flex items-center space-x-4">
                    <!-- Notifications -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open"
                                class="p-2 text-gray-600 hover:text-gray-900 relative">
                            <i class="fas fa-bell text-xl"></i>
                            <span class="notification-dot"></span>
                        </button>

                        <!-- Notification Dropdown -->
                        <div x-show="open"
                             @click.away="open = false"
                             class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-xl border border-gray-200 z-50">
                            <div class="p-4 border-b border-gray-200">
                                <h3 class="font-semibold text-gray-800">Notifications</h3>
                            </div>
                            <div class="max-h-60 overflow-y-auto">
                                <!-- Notification Items -->
                                <div class="p-4 border-b border-gray-100 hover:bg-gray-50">
                                    <p class="text-sm text-gray-700">New student registration</p>
                                    <p class="text-xs text-gray-500 mt-1">2 minutes ago</p>
                                </div>
                                <div class="p-4 border-b border-gray-100 hover:bg-gray-50">
                                    <p class="text-sm text-gray-700">Research paper submitted</p>
                                    <p class="text-xs text-gray-500 mt-1">1 hour ago</p>
                                </div>
                            </div>
                            <div class="p-2 border-t border-gray-200">
                                <a href="#" class="block text-center text-sm text-blue-600 hover:text-blue-800 py-2">
                                    View All Notifications
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- User Menu -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open"
                                class="flex items-center space-x-3 p-2 rounded-lg hover:bg-gray-100">
                            <img class="w-8 h-8 rounded-full border-2 border-gray-200"
                                 src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'Admin') }}&background=667eea&color=fff"
                                 alt="Profile">
                            <span class="hidden md:block text-sm font-medium text-gray-700">
                                {{ auth()->user()->name ?? 'Super Admin' }}
                            </span>
                            <i class="fas fa-chevron-down text-xs text-gray-500"></i>
                        </button>

                        <!-- User Dropdown -->
                        <div x-show="open"
                             @click.away="open = false"
                             class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl border border-gray-200 z-50">
                            <div class="py-2">
                                <a href="#" class="flex items-center space-x-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-user w-5"></i>
                                    <span>Profile</span>
                                </a>
                                <a href="#" class="flex items-center space-x-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-cog w-5"></i>
                                    <span>Settings</span>
                                </a>
                                <div class="border-t border-gray-200 my-1"></div>
                                <form method="POST" action="{{ route('superadmin.logout') }}">
                                    @csrf
                                    <button type="submit"
                                            class="flex items-center space-x-3 w-full px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                                        <i class="fas fa-sign-out-alt w-5"></i>
                                        <span>Logout</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="p-6">
            <!-- Breadcrumb -->
            <div class="mb-6">
                <nav class="flex" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center">
                            <a href="{{ route('superadmin.dashboard') }}"
                               class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-blue-600">
                                <i class="fas fa-home mr-2"></i>
                                Dashboard
                            </a>
                        </li>
                        @yield('breadcrumb')
                    </ol>
                </nav>
            </div>

            <!-- Page Header -->
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-900">@yield('page-title', 'Dashboard')</h1>
                <p class="text-gray-600 mt-1">@yield('page-description', 'Welcome to your dashboard')</p>
            </div>

            <!-- Main Content -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <!-- Flash messages -->
                @if(session('success'))
                    <div class="m-4 p-3 bg-green-50 border border-green-200 text-green-800 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="m-4 p-3 bg-red-50 border border-red-200 text-red-800 rounded">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="m-4 p-3 bg-yellow-50 border border-yellow-200 text-yellow-800 rounded">
                        <ul class="list-disc pl-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-gray-200 py-4 px-6">
            <div class="flex items-center justify-between">
                <p class="text-sm text-gray-600">
                    &copy; {{ date('Y') }} KU University. All rights reserved.
                </p>
                <div class="flex items-center space-x-4 text-sm text-gray-600">
                    <a href="#" class="hover:text-blue-600">Privacy Policy</a>
                    <a href="#" class="hover:text-blue-600">Terms of Service</a>
                    <a href="#" class="hover:text-blue-600">Help</a>
                </div>
            </div>
        </footer>
    </div>

    <!-- Scripts -->
    <script>
        // Mobile sidebar toggle
        document.addEventListener('alpine:init', () => {
            Alpine.data('sidebar', () => ({
                open: false,
                collapsed: false,

                toggleSidebar() {
                    this.open = !this.open;
                },

                toggleCollapse() {
                    this.collapsed = !this.collapsed;
                }
            }));
        });

        // Auto-hide sidebar on mobile when clicking a link
        document.addEventListener('DOMContentLoaded', function() {
            const mobileLinks = document.querySelectorAll('aside a');
            mobileLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth < 1024) {
                        Alpine.store('sidebar').open = false;
                    }
                });
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
