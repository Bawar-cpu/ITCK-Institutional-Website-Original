<header id="header"
  class="w-full bg-white shadow-lg sticky top-0 z-50 transition-all duration-300 py-4">

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center">

      <!-- Logo -->
      <div class="flex items-center gap-3">
        <div
          class="w-12 h-12 rounded-lg bg-primary flex items-center justify-center text-white font-bold text-xl shadow-md transition-transform duration-300 hover:scale-105">
          U
        </div>
        <div class="text-start">
          <div class="text-xl font-bold text-primary dark:text-light">
            University Name
          </div>
          <div class="text-sm text-secondary font-medium">
            Faculty of Technology
          </div>
        </div>
      </div>

      <!-- Desktop Navigation -->
      <nav class="hidden md:flex items-center gap-1 text-sm font-medium">
        <a href="{{ route('home.index') }}"
          class="px-4 py-2 rounded-lg transition-all duration-300 hover:bg-secondary hover:text-white text-gray-700 dark:text-gray-200">
          Home
        </a>
        <a href="{{ route('about.index') }}"
          class="px-4 py-2 rounded-lg transition-all duration-300 hover:bg-secondary hover:text-white text-gray-700 dark:text-gray-200">
          About
        </a>
        <a href="{{ route('department.index') }}"
          class="px-4 py-2 rounded-lg transition-all duration-300 hover:bg-secondary hover:text-white text-gray-700 dark:text-gray-200">
          Departments
        </a>
        <a href="{{ route('services.index') }}"
          class="px-4 py-2 rounded-lg transition-all duration-300 hover:bg-secondary hover:text-white text-gray-700 dark:text-gray-200">
          Services
        </a>
        <a href="{{ route('research.index') }}"
          class="px-4 py-2 rounded-lg transition-all duration-300 hover:bg-secondary hover:text-white text-gray-700 dark:text-gray-200">
          Research
        </a>
        <a href="{{ route('student.index') }}"
          class="px-4 py-2 rounded-lg transition-all duration-300 hover:bg-secondary hover:text-white text-gray-700 dark:text-gray-200">
          Students
        </a>
        <a href="{{ route('contact.index') }}"
          class="px-4 py-2 rounded-lg transition-all duration-300 hover:bg-secondary hover:text-white text-gray-700 dark:text-gray-200">
          Contact
        </a>

        <!-- Login Button Only -->
        <a href="{{ route('login') }}"
          class="px-4 py-2 rounded-lg transition-all duration-300 bg-primary text-white hover:bg-secondary ml-2">
          Login
        </a>

        <!-- Dark Mode Toggle -->
        <button id="darkModeToggle"
          class="p-2 rounded-lg bg-gray-200 text-gray-800 hover:bg-gray-300 dark:bg-gray-700 dark:text-white transition-colors duration-300 ml-2">
          <!-- Sun Icon (Visible in Light Mode) -->
          <svg id="sunIcon" class="w-5 h-5" fill="none" stroke="currentColor"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364
              6.364l-.707-.707M6.343 6.343l-.707-.707m12.728
              0l-.707.707M6.343 17.657l-.707.707M16 12a4
              4 0 11-8 0 4 4 0 018 0z" />
          </svg>
          <!-- Moon Icon (Hidden in Light Mode) -->
          <svg id="moonIcon" class="w-5 h-5 hidden" fill="none" stroke="currentColor"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M20.354 15.354A9 9 0
              018.646 3.646 9.003 9.003 0
              0012 21a9.003 9.003 0 008.354-5.646z" />
          </svg>
        </button>
      </nav>

      <!-- Mobile Menu -->
      <div class="md:hidden flex items-center gap-2">
        <!-- Login Button for Mobile -->
        <a href="{{ route('login') }}"
          class="px-3 py-2 rounded-lg transition-all duration-300 bg-primary text-white hover:bg-secondary text-sm">
          Login
        </a>

        <button id="darkModeToggleMobile"
          class="p-2 rounded-lg bg-gray-200 text-gray-800 hover:bg-gray-300 dark:bg-gray-700 dark:text-white transition-colors duration-300">
          <!-- Sun Icon (Visible in Light Mode) -->
          <svg id="sunIconMobile" class="w-5 h-5" fill="none" stroke="currentColor"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364
              6.364l-.707-.707M6.343 6.343l-.707-.707m12.728
              0l-.707.707M6.343 17.657l-.707.707M16
              12a4 4 0 11-8 0 4 4 0 018 0z" />
          </svg>
          <!-- Moon Icon (Hidden in Light Mode) -->
          <svg id="moonIconMobile" class="w-5 h-5 hidden" fill="none" stroke="currentColor"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M20.354 15.354A9 9 0
              018.646 3.646 9.003 9.003 0
              0012 21a9.003 9.003 0 008.354-5.646z" />
          </svg>
        </button>

        <button id="mobileToggle"
          class="p-2 rounded-lg bg-primary text-white hover:bg-secondary transition-colors duration-300">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>
      </div>
    </div>
  </div>

  <!-- Mobile Navigation -->
  <div id="mobileNav" class="hidden md:hidden bg-white dark:bg-dark border-t border-gray-200 dark:border-gray-700 shadow-inner">
    <div class="px-4 py-3 space-y-1 text-end">
      <a href="{{ route('home.index') }}"
        class="block px-3 py-2 rounded-lg text-gray-700 dark:text-gray-200 hover:bg-secondary hover:text-white">Home</a>
      <a href="{{ route('about.index') }}"
        class="block px-3 py-2 rounded-lg text-gray-700 dark:text-gray-200 hover:bg-secondary hover:text-white">About</a>
      <a href="#departments"
        class="block px-3 py-2 rounded-lg text-gray-700 dark:text-gray-200 hover:bg-secondary hover:text-white">Departments</a>
      <a href="{{ route('services.index') }}"
        class="block px-3 py-2 rounded-lg text-gray-700 dark:text-gray-200 hover:bg-secondary hover:text-white">Services</a>
      <a href="#research"
        class="block px-3 py-2 rounded-lg text-gray-700 dark:text-gray-200 hover:bg-secondary hover:text-white">Research</a>
      <a href="{{ route('student.index') }}"
        class="block px-3 py-2 rounded-lg text-gray-700 dark:text-gray-200 hover:bg-secondary hover:text-white">Students</a>
      <a href="{{ route('contact.index') }}"
        class="block px-3 py-2 rounded-lg text-gray-700 dark:text-gray-200 hover:bg-secondary hover:text-white">Contact</a>
    </div>
  </div>
</header>
