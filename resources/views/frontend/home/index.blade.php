@extends('frontend.layouts.master')

@section('content')
<style>
    .student-card {
        opacity: 1 !important;
        transform: none !important;
    }

    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>

@include('frontend.home.mainSection')
@include('frontend.home.persective')

<!-- LATEST RESEARCH -->
<section id="research" class="relative overflow-hidden bg-gradient-to-br from-gray-50 via-white to-gray-50 py-16 sm:py-20 lg:py-24 dark:bg-slate-900">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_30%_20%,rgba(52,152,219,0.08),transparent_50%),radial-gradient(circle_at_70%_80%,rgba(255,153,0,0.06),transparent_50%)] dark:bg-[radial-gradient(circle_at_30%_20%,rgba(52,152,219,0.12),transparent_50%),radial-gradient(circle_at_70%_80%,rgba(255,153,0,0.08),transparent_50%)]"></div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 max-w-3xl mx-auto">
            <span class="inline-flex items-center gap-2 rounded-full bg-white/80 px-4 py-1.5 text-xs font-semibold text-slate-700 shadow-sm dark:bg-slate-800/80 dark:text-slate-200 mb-4">
                <i class="fas fa-flask text-[#ff9900]"></i>
                Research Highlights
            </span>
            <h3 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white mb-4">Latest Research</h3>
            <p class="text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto leading-relaxed">Cutting-edge research that shapes the future of technology</p>
        </div>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($researchings as $research)
                <article class="group relative overflow-hidden rounded-2xl bg-white shadow-lg transition-all duration-500 hover:shadow-2xl hover:-translate-y-2 dark:bg-slate-800 dark:border dark:border-slate-700">
                            <!-- Image Section -->
                            <div class="relative overflow-hidden">
                                @php
                                    $researchImage = $research->file_path ?? null;
                                    if ($researchImage) {
                                        if (Str::startsWith($researchImage, ['http://','https://'])) {
                                            $researchImage = $researchImage;
                                        } else {
                                            $publicPath = public_path('storage/'.$researchImage);
                                            if (file_exists($publicPath)) {
                                                $researchImage = asset('storage/'.$researchImage);
                                            } else {
                                                $researchImage = route('files.show', ['path' => $researchImage]);
                                            }
                                        }
                                    } else {
                                        $researchImage = 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=1200&q=60';
                                    }
                                @endphp
                                <img src="{{ $researchImage }}"
                                     class="w-full h-48 object-cover transition-transform duration-700 group-hover:scale-110"
                                     alt="{{ $research->title }}">

                        <!-- Gradient Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

                        <!-- Category Badge -->
                        <div class="absolute top-4 left-4">
                            <span class="inline-flex items-center gap-1 rounded-full bg-gradient-to-r from-[#ff9900] to-[#ffae33] px-3 py-1 text-xs font-semibold text-white shadow-lg">
                                <i class="fas fa-tag text-xs"></i>
                                {{ $research->research_type ?? 'Research' }}
                            </span>
                        </div>

                        <!-- Field Badge -->
                        <div class="absolute top-4 right-4">
                            <span class="inline-flex items-center gap-1 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-slate-700 shadow-sm dark:bg-slate-800/90 dark:text-slate-200">
                                <i class="fas fa-flask text-xs text-[#ff9900]"></i>
                                {{ $research->field ?? 'General' }}
                            </span>
                        </div>
                    </div>

                    <!-- Content Section -->
                    <div class="p-6">
                        <!-- Header -->
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-xs font-medium text-primary dark:text-blue-300">
                                <i class="fas fa-calendar-alt mr-1"></i>
                                {{ $research->updated_at ? \Carbon\Carbon::parse($research->updated_at)->format('M d, Y') : 'Recently' }}
                            </span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">
                                <i class="fas fa-clock mr-1"></i>
                                6 min read
                            </span>
                        </div>

                        <!-- Title -->
                        <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-3 leading-tight line-clamp-2">
                            {{ $research->title }}
                        </h4>

                        <!-- Description -->
                        <p class="text-gray-600 dark:text-gray-300 text-sm mb-6 leading-relaxed line-clamp-3">
                            {{ Str::limit($research->description, 120, '...') }}
                        </p>

                        <!-- Rating and Stats -->
                        <div class="flex items-center justify-between mb-6">
                            <div class="flex items-center gap-2">
                                <div class="flex text-amber-400">
                                    <i class="fas fa-star text-sm"></i>
                                    <i class="fas fa-star text-sm"></i>
                                    <i class="fas fa-star text-sm"></i>
                                    <i class="fas fa-star text-sm"></i>
                                    <i class="fas fa-star-half-alt text-sm"></i>
                                </div>
                                <span class="text-xs text-gray-500 dark:text-gray-400">4.8</span>
                            </div>

                            <div class="flex items-center gap-4 text-xs text-gray-500 dark:text-gray-400">
                                <span class="flex items-center gap-1">
                                    <i class="fas fa-eye"></i>
                                    2.4K
                                </span>
                                <span class="flex items-center gap-1">
                                    <i class="fas fa-download"></i>
                                    156
                                </span>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-slate-700">
                            <!-- Author Info -->
                            <div class="flex items-center gap-3">
                                <div class="relative">
                                    @php
                                        $teacherPhoto = $research->teacher->profile_photo ?? null;
                                        if ($teacherPhoto) {
                                            if (Str::startsWith($teacherPhoto, ['http://','https://'])) {
                                                $teacherPhoto = $teacherPhoto;
                                            } else {
                                                $publicPath = public_path('storage/'.$teacherPhoto);
                                                if (file_exists($publicPath)) {
                                                    $teacherPhoto = asset('storage/'.$teacherPhoto);
                                                } else {
                                                    $teacherPhoto = route('files.show', ['path' => $teacherPhoto]);
                                                }
                                            }
                                        } else {
                                            $teacherPhoto = 'https://images.unsplash.com/photo-1494790108755-2616b612b786?w=40&q=60';
                                        }
                                    @endphp
                                    <img src="{{ $teacherPhoto }}"
                                         class="w-10 h-10 rounded-full object-cover border-2 border-white shadow-sm dark:border-slate-700"
                                         alt="author">
                                    <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-400 rounded-full border-2 border-white dark:border-slate-800"></div>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white">
                                        {{ $research->teacher->name ?? 'Unknown Author' }}
                                    </p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ $research->teacher->designation ?? 'Senior Researcher' }}
                                    </p>
                                </div>
                            </div>

                            <!-- Action Button -->
                            <button class="group/btn flex items-center gap-2 rounded-full bg-gradient-to-r from-primary to-secondary px-4 py-2.5 text-sm font-semibold text-white shadow-lg transition-all duration-300 hover:shadow-xl hover:gap-3 hover:-translate-y-0.5">
                                <span>Explore</span>
                                <i class="fas fa-arrow-right text-xs transition-transform duration-300 group-hover/btn:translate-x-1"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Hover Effect Border -->
                    <div class="absolute inset-0 rounded-2xl border-2 border-transparent bg-gradient-to-r from-primary/20 to-secondary/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500 -z-10"></div>
                </article>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('research.index') }}" class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-[#ff9900] to-[#ffae33] text-white px-8 py-3.5 rounded-full font-semibold hover:from-[#ffae33] hover:to-[#ff9900] transition-all duration-300 shadow-lg shadow-[#ff9900]/30 hover:shadow-xl hover:shadow-[#ff9900]/40 hover:-translate-y-0.5">
                <span>View All Research</span>
                <i class="fas fa-arrow-right text-sm"></i>
            </a>
        </div>
    </div>
</section>

<!-- TOP STUDENTS -->
<section id="students" class="relative overflow-hidden bg-white py-16 lg:py-20 dark:bg-slate-900">
    <div class="absolute inset-0 bg-gradient-to-br from-blue-50/50 via-transparent to-orange-50/30 dark:from-slate-800 dark:via-slate-800 dark:to-slate-900"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 max-w-3xl mx-auto">
            <span class="inline-flex items-center gap-2 rounded-full bg-white/80 px-4 py-1.5 text-xs font-semibold text-slate-700 shadow-sm dark:bg-slate-800/80 dark:text-slate-200 mb-4">
                <i class="fas fa-trophy text-[#ff9900]"></i>
                Academic Excellence
            </span>
            <h3 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white mb-4">Top Students</h3>
            <p class="text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto leading-relaxed">
                Meet our outstanding students who excel in academics and innovation
            </p>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($topStudents as $student)
                <div class="group student-card relative overflow-hidden rounded-2xl bg-white shadow-lg transition-all duration-500 hover:shadow-2xl hover:-translate-y-2 dark:bg-slate-800 dark:border dark:border-slate-700">
                    <!-- Header with Background -->
                    <div class="relative bg-gradient-to-br from-primary to-secondary p-6 pt-8">
                        <!-- GPA Badge -->
                        <div class="absolute -top-3 right-6">
                            <span class="inline-flex items-center gap-1 rounded-full bg-white px-4 py-2 text-lg font-bold text-primary shadow-lg dark:bg-slate-900">
                                <i class="fas fa-star text-amber-400"></i>
                                {{ $student->gpa }}
                            </span>
                        </div>

                        <!-- Student Image and Basic Info -->
                        <div class="flex items-center gap-4">
                            <div class="relative">
                                @php
                                    $studentPhoto = $student->image ?? null;
                                    if ($studentPhoto) {
                                        if (Str::startsWith($studentPhoto, ['http://','https://'])) {
                                            $studentPhoto = $studentPhoto;
                                        } else {
                                            $publicPath = public_path('storage/'.$studentPhoto);
                                            if (file_exists($publicPath)) {
                                                $studentPhoto = asset('storage/'.$studentPhoto);
                                            } else {
                                                $studentPhoto = route('files.show', ['path' => $studentPhoto]);
                                            }
                                        }
                                    } else {
                                        $studentPhoto = asset('images/default-student.PNG');
                                    }
                                @endphp
                                <img src="{{ $studentPhoto }}"
                                     class="w-16 h-16 rounded-full object-cover border-4 border-white/20 shadow-lg"
                                     alt="student">
                                <div class="absolute -bottom-1 -right-1 w-6 h-6 bg-green-400 rounded-full border-2 border-white"></div>
                            </div>
                            <div class="flex-1 text-white">
                                <h4 class="text-xl font-bold leading-tight">{{ $student->name }}</h4>
                                <p class="text-white/80 text-sm mt-1 flex items-center gap-1">
                                    <i class="fas fa-graduation-cap"></i>
                                    {{ $student->department->name ?? 'No Department Assigned' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Content Section -->
                    <div class="p-6">
                        <!-- Achievement -->
                        <div class="mb-6">
                            <div class="flex items-center gap-2 mb-3">
                                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-amber-100 text-amber-600 dark:bg-amber-500/20 dark:text-amber-300">
                                    <i class="fas fa-trophy text-sm"></i>
                                </div>
                                <h5 class="font-semibold text-gray-900 dark:text-white">Achievement</h5>
                            </div>
                            <p class="text-gray-600 dark:text-gray-300 text-sm leading-relaxed pl-10">
                                {{ $student->achivment }}
                            </p>
                        </div>

                        <!-- Additional Info -->
                        <div class="space-y-3 border-t border-gray-200 dark:border-slate-700 pt-4">
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-500 dark:text-gray-400 flex items-center gap-2">
                                    <i class="fas fa-calendar-alt text-primary"></i>
                                    Join Date
                                </span>
                                <span class="font-medium text-gray-900 dark:text-white">
                                    {{ \Carbon\Carbon::parse($student->hire_date)->format('M d, Y') }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-500 dark:text-gray-400 flex items-center gap-2">
                                    <i class="fas fa-book-open text-secondary"></i>
                                    Semester
                                </span>
                                <span class="font-medium text-gray-900 dark:text-white">
                                    {{ rand(1, 8) }}th
                                </span>
                            </div>

                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-500 dark:text-gray-400 flex items-center gap-2">
                                    <i class="fas fa-award text-amber-500"></i>
                                    Rank
                                </span>
                                <span class="font-medium text-gray-900 dark:text-white">
                                    Top {{ rand(1, 10) }}
                                </span>
                            </div>
                        </div>

                        <!-- Skills Tags -->
                        <div class="mt-6 flex flex-wrap gap-2">
                            <span class="inline-flex items-center gap-1 rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-700 dark:bg-blue-500/20 dark:text-blue-300">
                                <i class="fas fa-code"></i>
                                Programming
                            </span>
                            <span class="inline-flex items-center gap-1 rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700 dark:bg-green-500/20 dark:text-green-300">
                                <i class="fas fa-chart-line"></i>
                                Analytics
                            </span>
                            <span class="inline-flex items-center gap-1 rounded-full bg-purple-100 px-3 py-1 text-xs font-medium text-purple-700 dark:bg-purple-500/20 dark:text-purple-300">
                                <i class="fas fa-lightbulb"></i>
                                Innovation
                            </span>
                        </div>

                        <!-- Action Button -->
                        <div class="mt-6">
                            <button class="group/btn w-full flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-primary to-secondary py-3 px-4 text-sm font-semibold text-white shadow-lg transition-all duration-300 hover:shadow-xl hover:gap-3 hover:-translate-y-0.5">
                                <span>View Full Profile</span>
                                <i class="fas fa-arrow-right text-xs transition-transform duration-300 group-hover/btn:translate-x-1"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Hover Effect -->
                    <div class="absolute inset-0 rounded-2xl border-2 border-transparent bg-gradient-to-r from-primary/10 to-secondary/10 opacity-0 group-hover:opacity-100 transition-opacity duration-500 -z-10"></div>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-10">
            <a href="{{ route('student.index') }}" class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-primary to-primary/80 text-white px-8 py-3.5 rounded-full font-semibold hover:from-primary/90 hover:to-primary transition-all duration-300 shadow-lg shadow-primary/25 hover:shadow-xl hover:shadow-primary/35 hover:-translate-y-0.5">
                <span>View All Students</span>
                <i class="fas fa-arrow-right text-sm"></i>
            </a>
        </div>
    </div>
</section>

<!-- ABOUT US -->
<section id="about" class="relative overflow-hidden bg-gradient-to-br from-gray-50 via-white to-gray-50 py-12 sm:py-16 lg:py-20 dark:bg-slate-900">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_50%,rgba(52,152,219,0.06),transparent_50%),radial-gradient(circle_at_80%_50%,rgba(255,153,0,0.05),transparent_50%)] dark:bg-[radial-gradient(circle_at_20%_50%,rgba(52,152,219,0.1),transparent_50%),radial-gradient(circle_at_80%_50%,rgba(255,153,0,0.08),transparent_50%)]"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-10 lg:grid-cols-[minmax(0,1.1fr)_minmax(0,0.9fr)] items-center">
            <!-- Image -->
            <div class="relative overflow-hidden rounded-3xl shadow-2xl shadow-slate-200/60 dark:shadow-black/50 ring-4 ring-white/50 dark:ring-slate-800/50">
                <div class="absolute inset-0 bg-gradient-to-tr from-blue-500/10 to-orange-500/10 dark:from-blue-500/20 dark:to-orange-500/20"></div>
                <img src="https://images.unsplash.com/photo-1562774053-701939374585?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2064&q=80"
                     alt="about"
                     class="h-full w-full object-cover transition-transform duration-700 hover:scale-110">
            </div>

            <!-- Content -->
            <div class="space-y-6">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/80 px-4 py-1.5 text-xs font-semibold text-slate-700 shadow-sm dark:bg-slate-800/80 dark:text-slate-200 mb-4">
                        <i class="fas fa-university text-[#ff9900]"></i>
                        Our Story
                    </span>
                    <h3 class="text-2xl font-bold mb-3 text-gray-900 dark:text-white lg:text-4xl">About Us</h3>
                </div>
                <p class="text-gray-700 dark:text-gray-300 leading-relaxed text-lg">
                    We are a modern university committed to excellence in education, research and community service. Our programs balance academic rigor with industry alignment and practical training.
                </p>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div class="flex items-center gap-3 rounded-xl bg-white/60 p-3 shadow-sm dark:bg-slate-800/60">
                        <span class="flex size-10 items-center justify-center rounded-lg bg-blue-100 text-blue-600 dark:bg-blue-500/20 dark:text-blue-300">
                            <i class="fas fa-bullseye text-sm"></i>
                        </span>
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Our mission and vision</span>
                    </div>
                    <div class="flex items-center gap-3 rounded-xl bg-white/60 p-3 shadow-sm dark:bg-slate-800/60">
                        <span class="flex size-10 items-center justify-center rounded-lg bg-orange-100 text-orange-600 dark:bg-orange-500/20 dark:text-orange-300">
                            <i class="fas fa-graduation-cap text-sm"></i>
                        </span>
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Academic programs</span>
                    </div>
                    <div class="flex items-center gap-3 rounded-xl bg-white/60 p-3 shadow-sm dark:bg-slate-800/60">
                        <span class="flex size-10 items-center justify-center rounded-lg bg-green-100 text-green-600 dark:bg-green-500/20 dark:text-green-300">
                            <i class="fas fa-microscope text-sm"></i>
                        </span>
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Research centers</span>
                    </div>
                    <div class="flex items-center gap-3 rounded-xl bg-white/60 p-3 shadow-sm dark:bg-slate-800/60">
                        <span class="flex size-10 items-center justify-center rounded-lg bg-purple-100 text-purple-600 dark:bg-purple-500/20 dark:text-purple-300">
                            <i class="fas fa-hands-helping text-sm"></i>
                        </span>
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Student services</span>
                    </div>
                </div>
                <div class="mt-6">
                    <a href="{{ route('about.index') }}"
                       class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-secondary to-blue-600 text-white px-6 py-3 rounded-full font-semibold hover:from-blue-600 hover:to-secondary transition-all duration-300 shadow-lg shadow-blue-500/25 hover:shadow-xl hover:shadow-blue-500/35 hover:-translate-y-0.5">
                        <span>Learn More About Us</span>
                        <i class="fas fa-arrow-right text-sm"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Stats row -->
        <div class="mt-12 grid grid-cols-2 gap-4 md:grid-cols-4">
            <x-home-small-cart4 />
            <x-home-small-cart4 />
            <x-home-small-cart4 />
            <x-home-small-cart4 />
        </div>
    </div>
</section>

<!-- LABS SECTION -->
<section id="facilities" class="relative overflow-hidden bg-white py-20 dark:bg-slate-900">
    <div class="absolute inset-0 bg-gradient-to-br from-white via-slate-100 to-white opacity-80 dark:from-slate-800 dark:via-slate-800 dark:to-slate-900"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 max-w-3xl mx-auto">
            <span class="inline-flex items-center gap-2 rounded-full bg-white/80 px-4 py-1.5 text-xs font-semibold text-slate-700 shadow-sm dark:bg-slate-800/80 dark:text-slate-200 mb-4">
                <i class="fas fa-microscope text-[#ff9900]"></i>
                Facilities & Infrastructure
            </span>
            <h3 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white mb-4">Our Labs</h3>
            <p class="text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto leading-relaxed">State-of-the-art facilities for cutting-edge research and innovation</p>
        </div>

        @php
            $labChunks = $labs->chunk(3);
        @endphp

        <div class="labs-slider fade-up relative mt-16 overflow-hidden rounded-3xl border border-slate-200/70 bg-white/90 p-6 shadow-2xl shadow-slate-900/5 dark:border-slate-700 dark:bg-slate-800/90 dark:shadow-black/40">
            {{-- Labs Groups --}}
            @foreach ($labChunks as $index => $chunk)
                <div
                    class="labs-group grid grid-cols-1 gap-6 transform transition-all duration-700 ease-in-out {{ $index === 0 ? 'opacity-100 translate-y-0 scale-100 pointer-events-auto' : 'hidden opacity-0 translate-y-6 scale-95 pointer-events-none' }} sm:grid-cols-2 xl:grid-cols-3"
                    data-visible="{{ $index === 0 ? 'true' : 'false' }}"
                >
                    @foreach ($chunk as $lab)
                        <article class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-lg transition-all duration-500 hover:shadow-xl hover:-translate-y-1 dark:border-slate-700 dark:bg-slate-800">
                            <div class="relative h-48 overflow-hidden">
                                @php
                                    $labImage = $lab->image ?? null;
                                    if ($labImage) {
                                        if (Str::startsWith($labImage, ['http://','https://'])) {
                                            $labImage = $labImage;
                                        } else {
                                            $publicPath = public_path('storage/'.$labImage);
                                            if (file_exists($publicPath)) {
                                                $labImage = asset('storage/'.$labImage);
                                            } else {
                                                $labImage = route('files.show', ['path' => $labImage]);
                                            }
                                        }
                                    } else {
                                        $labImage = 'https://images.unsplash.com/photo-1562774053-701939374585?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2064&q=80';
                                    }
                                @endphp
                                <img src="{{ $labImage }}"
                                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                     alt="{{ $lab->name }}">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                                <div class="absolute bottom-3 left-3 right-3">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-slate-700 shadow-sm dark:bg-slate-800/90 dark:text-slate-200">
                                        <i class="fas fa-building text-[#ff9900] text-xs"></i>
                                        {{ $lab->department?->name ?? 'General' }}
                                    </span>
                                </div>
                            </div>

                            <div class="p-5">
                                <div class="flex items-start justify-between gap-2 mb-3">
                                    <h4 class="text-lg font-semibold text-gray-900 dark:text-white leading-tight">{{ $lab->name }}</h4>
                                    <span class="inline-flex items-center gap-1 rounded-full bg-gray-100 px-2 py-1 text-xs font-medium text-gray-700 dark:bg-slate-700 dark:text-slate-300 whitespace-nowrap">
                                        <i class="fas fa-location-dot text-[#ff9900] text-xs"></i>
                                        {{ $lab->location ?: 'Campus' }}
                                    </span>
                                </div>

                                <p class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed mb-4 line-clamp-2">
                                    {{ Str::limit($lab->description, 100) }}
                                </p>

                                <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-slate-400 mb-4">
                                    <i class="fas fa-user-tie text-sky-500"></i>
                                    <span>Lead: {{ $lab->headTeacher?->name ?? 'Team-led' }}</span>
                                </div>

                                <div class="flex items-center justify-between gap-3">
                                    <a href="{{ route('department.index') }}" class="inline-flex items-center gap-1 text-sm font-medium text-primary hover:text-primary/80 transition-colors dark:text-blue-300">
                                        <span>Details</span>
                                        <i class="fas fa-arrow-right text-xs"></i>
                                    </a>
                                    <button class="inline-flex items-center gap-1 rounded-full bg-gradient-to-r from-[#ff9900] to-[#ffae33] px-3 py-2 text-xs font-semibold text-white shadow transition-all hover:shadow-md hover:-translate-y-0.5">
                                        <span>Explore</span>
                                        <i class="fas fa-arrow-right text-xs"></i>
                                    </button>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endforeach

            {{-- Navigation --}}
            <button id="labsPrev" class="absolute left-4 top-1/2 hidden -translate-y-1/2 rounded-full border border-gray-200 bg-white/90 p-2 text-gray-800 shadow-lg transition-all hover:-translate-y-1 hover:shadow-xl sm:flex dark:border-slate-600 dark:bg-slate-700/90 dark:text-slate-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </button>
            <button id="labsNext" class="absolute right-4 top-1/2 hidden -translate-y-1/2 rounded-full border border-gray-200 bg-white/90 p-2 text-gray-800 shadow-lg transition-all hover:-translate-y-1 hover:shadow-xl sm:flex dark:border-slate-600 dark:bg-slate-700/90 dark:text-slate-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </button>

            {{-- Dots --}}
            <div id="labsDots" class="flex justify-center mt-8 space-x-2">
                @foreach ($labChunks as $i => $chunk)
                    <span class="dot w-2.5 h-2.5 rounded-full cursor-pointer transition-all duration-300 {{ $i === 0 ? 'bg-primary scale-125' : 'bg-gray-300 hover:bg-gray-400 dark:bg-slate-600 dark:hover:bg-slate-500' }}"></span>
                @endforeach
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const labsGroups = document.querySelectorAll('.labs-group');
    const dots = document.querySelectorAll('#labsDots .dot');
    let currentLab = 0;
    let labsTimer = null;

    if (!labsGroups.length) {
        return;
    }

    function showLabs(index) {
        labsGroups.forEach((group, i) => {
            if (i === index) {
                group.classList.remove('hidden');
                group.dataset.visible = 'true';
                requestAnimationFrame(() => {
                    group.classList.remove('opacity-0', 'translate-y-6', 'scale-95', 'pointer-events-none');
                    group.classList.add('opacity-100', 'translate-y-0', 'scale-100', 'pointer-events-auto');
                });
            } else {
                if (group.dataset.visible === 'true') {
                    group.dataset.visible = 'false';
                    group.classList.remove('opacity-100', 'translate-y-0', 'scale-100', 'pointer-events-auto');
                    group.classList.add('opacity-0', 'translate-y-6', 'scale-95', 'pointer-events-none');
                    group.addEventListener('transitionend', function handleTransitionEnd(event) {
                        if (event.propertyName === 'opacity') {
                            group.classList.add('hidden');
                            group.removeEventListener('transitionend', handleTransitionEnd);
                        }
                    });
                }
            }
        });

        dots.forEach((dot, i) => {
            dot.classList.toggle('bg-primary', i === index);
            dot.classList.toggle('scale-125', i === index);
            dot.classList.toggle('bg-gray-300', i !== index);
            dot.classList.toggle('dark:bg-slate-600', i !== index);
        });
    }

    function nextLab() {
        currentLab = (currentLab + 1) % labsGroups.length;
        showLabs(currentLab);
    }

    function prevLab() {
        currentLab = (currentLab - 1 + labsGroups.length) % labsGroups.length;
        showLabs(currentLab);
    }

    document.getElementById('labsNext')?.addEventListener('click', nextLab);
    document.getElementById('labsPrev')?.addEventListener('click', prevLab);

    dots.forEach((dot, i) => {
        dot.addEventListener('click', () => {
            currentLab = i;
            showLabs(currentLab);
        });
    });

    function startLabsAuto() {
        labsTimer = setInterval(nextLab, 5000);
    }

    function stopLabsAuto() {
        clearInterval(labsTimer);
        labsTimer = null;
    }

    const sliderContainer = document.querySelector('#facilities .labs-slider');
    if (!sliderContainer) {
        return;
    }
    let startX = 0, endX = 0;

    sliderContainer.addEventListener('touchstart', e => {
        stopLabsAuto();
        startX = e.touches[0].clientX;
    });

    sliderContainer.addEventListener('touchmove', e => {
        endX = e.touches[0].clientX;
    });

    sliderContainer.addEventListener('touchend', () => {
        const diff = startX - endX;
        if (Math.abs(diff) > 50) {
            diff > 0 ? nextLab() : prevLab();
        }
        startLabsAuto();
    });

    sliderContainer.addEventListener('mouseenter', stopLabsAuto);
    sliderContainer.addEventListener('mouseleave', startLabsAuto);

    showLabs(0);
    startLabsAuto();
});
</script>

@endsection
