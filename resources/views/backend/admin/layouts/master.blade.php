<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Admin - @yield('title', 'Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body x-data="deleteModal()" class="min-h-screen font-sans text-gray-800 bg-light">
    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-72 bg-primary text-light min-h-screen shadow-lg hidden lg:block">
            <div class="p-6 border-b border-primary/20">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-secondary rounded-lg flex items-center justify-center shadow">
                        <i class="fas fa-university text-white"></i>
                    </div>
                    <div>
                        <div class="text-lg font-semibold">KU Admin</div>
                        <div class="text-xs text-primary/30">Management</div>
                    </div>
                </a>
            </div>

            <nav class="p-4 space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-2 rounded-md hover:bg-primary/80 {{ request()->routeIs('admin.dashboard') ? 'bg-secondary text-white' : 'text-light/90' }}">
                    <i class="fas fa-tachometer-alt w-4"></i>
                    <span class="text-sm">Dashboard</span>
                </a>

                <a href="{{ route('admin.teachers.index') }}" class="flex items-center gap-3 px-4 py-2 rounded-md hover:bg-primary/80 {{ request()->routeIs('admin.teachers.*') ? 'bg-secondary text-white' : 'text-light/90' }}">
                    <i class="fas fa-chalkboard-teacher w-4"></i>
                    <span class="text-sm">Teachers</span>
                </a>

                <a href="{{ route('admin.labs.index') }}" class="flex items-center gap-3 px-4 py-2 rounded-md hover:bg-primary/80 {{ request()->routeIs('admin.labs.*') ? 'bg-secondary text-white' : 'text-light/90' }}">
                    <i class="fas fa-microscope w-4"></i>
                    <span class="text-sm">Labs</span>
                </a>

                <a href="{{ route('admin.students.index') }}" class="flex items-center gap-3 px-4 py-2 rounded-md hover:bg-primary/80 {{ request()->routeIs('admin.students.*') ? 'bg-secondary text-white' : 'text-light/90' }}">
                    <i class="fas fa-user-graduate w-4"></i>
                    <span class="text-sm">Students</span>
                </a>

                <a href="{{ route('admin.departments.index') }}" class="flex items-center gap-3 px-4 py-2 rounded-md hover:bg-primary/80 {{ request()->routeIs('admin.departments.*') ? 'bg-secondary text-white' : 'text-light/90' }}">
                    <i class="fas fa-building w-4"></i>
                    <span class="text-sm">Departments</span>
                </a>
            </nav>

            <div class="mt-auto p-4 border-t border-primary/20">
                <div class="flex items-center gap-3">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'Admin') }}&background=3498db&color=fff" class="w-10 h-10 rounded-full border-2 border-white">
                    <div>
                        <div class="text-sm font-medium">{{ auth()->user()->name ?? 'Admin' }}</div>
                        <div class="text-xs text-primary/30">{{ auth()->user()->role ?? 'Administrator' }}</div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Mobile topbar -->
        <div class="lg:hidden w-full bg-white shadow-sm">
            <div class="flex items-center justify-between p-3">
                <div class="flex items-center gap-3">
                    <button @click="document.getElementById('mobile-sidebar').classList.toggle('hidden')" class="p-2 rounded-md text-primary bg-white shadow-sm">
                        <i class="fas fa-bars"></i>
                    </button>
                    <a href="{{ route('admin.dashboard') }}" class="text-lg font-semibold text-primary">KU Admin</a>
                </div>
                <div class="flex items-center gap-3">
                    <a href="#" class="text-primary/80"><i class="fas fa-bell"></i></a>
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'A') }}&background=3498db&color=fff" class="w-8 h-8 rounded-full">
                </div>
            </div>
            <div id="mobile-sidebar" class="hidden p-3 border-t">
                <nav class="space-y-1">
                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-md {{ request()->routeIs('admin.dashboard') ? 'bg-secondary text-white' : 'text-primary' }}">Dashboard</a>
                    <a href="{{ route('admin.teachers.index') }}" class="block px-3 py-2 rounded-md {{ request()->routeIs('admin.teachers.*') ? 'bg-secondary text-white' : 'text-primary' }}">Teachers</a>
                    <a href="{{ route('admin.labs.index') }}" class="block px-3 py-2 rounded-md {{ request()->routeIs('admin.labs.*') ? 'bg-secondary text-white' : 'text-primary' }}">Labs</a>
                    <a href="{{ route('admin.students.index') }}" class="block px-3 py-2 rounded-md {{ request()->routeIs('admin.students.*') ? 'bg-secondary text-white' : 'text-primary' }}">Students</a>
                    <a href="{{ route('admin.departments.index') }}" class="block px-3 py-2 rounded-md {{ request()->routeIs('admin.departments.*') ? 'bg-secondary text-white' : 'text-primary' }}">Departments</a>
                </nav>
            </div>
        </div>

        <!-- Content area -->
        <main class="flex-1 p-6 lg:pl-10">
            <div class="max-w-7xl mx-auto">
                <!-- Header / controls -->
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h1 class="text-2xl font-semibold text-dark">@yield('page-title', 'Dashboard')</h1>
                        <p class="text-sm text-primary/40">@yield('page-description', '')</p>
                    </div>
                    <div class="flex items-center gap-3">
                        @yield('header-actions')
                    </div>
                </div>

                <!-- Flash messages -->
                @if(session('success'))
                    <div class="mb-4 p-3 bg-secondary/10 text-secondary rounded">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                    <div class="mb-4 p-3 bg-accent/10 text-accent rounded">{{ session('error') }}</div>
                @endif

                @if($errors->any())
                    <div class="mb-4 p-3 bg-yellow-50 text-yellow-700 rounded">
                        <ul class="list-disc pl-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Main content slot -->
                <div class="space-y-6">
                    @yield('content')
                </div>
            </div>
        </main>
    </div>

    @stack('scripts')
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('deleteModal', () => ({
                open: false,
                action: '',
                name: '',
                formId: null,
                openModal(action = '', name = '', formId = null) {
                    this.action = action;
                    this.name = name;
                    this.formId = formId;
                    this.open = true;
                },
                confirm() {
                    // If a form ID is provided, submit the form. Otherwise, fallback to posting to action.
                    if (this.formId) {
                        const f = document.getElementById(this.formId);
                        if (f) f.submit();
                    } else if (this.action) {
                        // Create a temporary form and submit
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = this.action;
                        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                        const input = document.createElement('input');
                        input.name = '_token'; input.value = token; input.type = 'hidden';
                        form.appendChild(input);
                        const method = document.createElement('input');
                        method.name = '_method'; method.value = 'DELETE'; method.type = 'hidden';
                        form.appendChild(method);
                        document.body.appendChild(form);
                        form.submit();
                    }
                    this.open = false;
                }
            }));
        });
    </script>

    <!-- Delete confirmation modal -->
    <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
        <div class="bg-white rounded-lg max-w-sm w-full p-6">
            <h3 class="text-lg font-semibold mb-2">Confirm deletion</h3>
            <p class="text-sm text-gray-600 mb-4">Are you sure you want to delete <strong x-text="name"></strong>? This action cannot be undone.</p>
            <div class="flex justify-end gap-2">
                <button @click="open = false" class="px-4 py-2 rounded border">Cancel</button>
                <button @click="confirm()" class="px-4 py-2 rounded bg-red-600 text-white">Delete</button>
            </div>
        </div>
    </div>
</body>
</html>
