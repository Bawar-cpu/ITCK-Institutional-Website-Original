@extends('frontend.layouts.master')

@section('content')
<div class="min-h-screen bg-gray-50 py-8 dark:bg-gray-900">
    <div class="max-w-6xl mx-auto px-4">

        <!-- Breadcrumb -->
        <nav class="mb-6">
            <a href="{{ route('services.index') }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 flex items-center gap-2">
                <i class="fas fa-arrow-left"></i>
                Back to Services
            </a>
        </nav>

        <!-- Lab Header -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6 dark:bg-gray-800">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-16 h-16 bg-blue-100 rounded-lg flex items-center justify-center dark:bg-blue-900">
                    <i class="fas fa-flask text-blue-600 text-2xl dark:text-blue-400"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $lab->name }}</h1>
                    <p class="text-gray-600 dark:text-gray-300 flex items-center gap-2">
                        <i class="fas fa-building text-gray-400"></i>
                        {{ $lab->department->name ?? 'General Lab' }}
                    </p>
                </div>
            </div>
            <p class="text-gray-700 dark:text-gray-300 flex items-center gap-2">
                <i class="fas fa-info-circle text-blue-500"></i>
                {{ $lab->description ?? 'Research laboratory for scientific experiments and studies.' }}
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-6">

            <!-- Left Column - Main Info -->
            <div class="md:col-span-2 space-y-6">

                <!-- Basic Information -->
                <div class="bg-white rounded-lg shadow-md p-6 dark:bg-gray-800">
                    <h2 class="text-xl font-bold mb-4 text-gray-900 dark:text-white flex items-center gap-2">
                        <i class="fas fa-info-circle text-blue-500"></i>
                        Lab Information
                    </h2>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-user-tie text-green-500"></i>
                            <div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Lab Director</p>
                                <p class="font-semibold text-gray-900 dark:text-white">{{ $lab->headTeacher->name ?? 'Not assigned' }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <i class="fas fa-map-marker-alt text-red-500"></i>
                            <div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Location</p>
                                <p class="font-semibold text-gray-900 dark:text-white">{{ $lab->location ?? 'Main Campus' }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <i class="fas fa-users text-purple-500"></i>
                            <div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Capacity</p>
                                <p class="font-semibold text-gray-900 dark:text-white">{{ $lab->capacity ?? '20' }} students</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <i class="fas fa-calendar-alt text-orange-500"></i>
                            <div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Established</p>
                                <p class="font-semibold text-gray-900 dark:text-white">{{ $lab->established_year ?? '2020' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Equipment -->
                <div class="bg-white rounded-lg shadow-md p-6 dark:bg-gray-800">
                    <h2 class="text-xl font-bold mb-4 text-gray-900 dark:text-white flex items-center gap-2">
                        <i class="fas fa-tools text-yellow-500"></i>
                        Equipment
                    </h2>
                    <div class="flex flex-wrap gap-2">
                        @php
                            $equipment = $lab->equipment ? explode(',', $lab->equipment) : [
                                'Microscopes',
                                'Computers',
                                'Lab Instruments',
                                'Safety Equipment'
                            ];
                        @endphp
                        @foreach ($equipment as $eq)
                            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm dark:bg-blue-900 dark:text-blue-200 flex items-center gap-1">
                                <i class="fas fa-check text-green-500 text-xs"></i>
                                {{ trim($eq) }}
                            </span>
                        @endforeach
                    </div>
                </div>

                <!-- Schedule -->
                <div class="bg-white rounded-lg shadow-md p-6 dark:bg-gray-800">
                    <h2 class="text-xl font-bold mb-4 text-gray-900 dark:text-white flex items-center gap-2">
                        <i class="fas fa-clock text-indigo-500"></i>
                        Operating Hours
                    </h2>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <i class="fas fa-calendar-day text-blue-500"></i>
                                <span class="text-gray-600 dark:text-gray-300">Monday - Friday</span>
                            </div>
                            <span class="font-semibold text-gray-900 dark:text-white">8:00 AM - 6:00 PM</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <i class="fas fa-calendar-weekend text-green-500"></i>
                                <span class="text-gray-600 dark:text-gray-300">Saturday</span>
                            </div>
                            <span class="font-semibold text-gray-900 dark:text-white">9:00 AM - 4:00 PM</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <i class="fas fa-calendar-times text-red-500"></i>
                                <span class="text-gray-600 dark:text-gray-300">Sunday</span>
                            </div>
                            <span class="font-semibold text-gray-900 dark:text-white">Closed</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right Column - Sidebar -->
            <div class="space-y-6">

                <!-- Contact -->
                <div class="bg-white rounded-lg shadow-md p-6 dark:bg-gray-800">
                    <h2 class="text-xl font-bold mb-4 text-gray-900 dark:text-white flex items-center gap-2">
                        <i class="fas fa-address-card text-teal-500"></i>
                        Contact
                    </h2>
                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-envelope text-blue-500"></i>
                            <span class="text-gray-700 dark:text-gray-300">{{ $lab->email ?? 'lab@university.edu' }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <i class="fas fa-phone text-blue-500"></i>
                            <span class="text-gray-700 dark:text-gray-300">{{ $lab->phone ?? '+1 (555) 123-4567' }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <i class="fas fa-map-marker-alt text-blue-500"></i>
                            <span class="text-gray-700 dark:text-gray-300">Room {{ $lab->room_number ?? 'B-204' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-lg shadow-md p-6 dark:bg-gray-800">
                    <h2 class="text-xl font-bold mb-4 text-gray-900 dark:text-white flex items-center gap-2">
                        <i class="fas fa-bolt text-yellow-500"></i>
                        Quick Actions
                    </h2>
                    <div class="space-y-3">
                        <button class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition flex items-center justify-center gap-2">
                            <i class="fas fa-calendar-plus"></i>
                            Schedule Visit
                        </button>
                        <button class="w-full bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-700 transition flex items-center justify-center gap-2">
                            <i class="fas fa-tools"></i>
                            Book Equipment
                        </button>
                        <button class="w-full bg-gray-600 text-white py-2 px-4 rounded-lg hover:bg-gray-700 transition flex items-center justify-center gap-2">
                            <i class="fas fa-envelope"></i>
                            Contact Director
                        </button>
                    </div>
                </div>

                <!-- Related Labs -->
                <div class="bg-white rounded-lg shadow-md p-6 dark:bg-gray-800">
                    <h2 class="text-xl font-bold mb-4 text-gray-900 dark:text-white flex items-center gap-2">
                        <i class="fas fa-flask text-purple-500"></i>
                        Related Labs
                    </h2>
                    <div class="space-y-3">
                        @foreach ($relatedLabs ?? [] as $relatedLab)
                            <a href="{{ route('labs.show', $relatedLab->id) }}" class="block p-3 border rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition flex items-center gap-3">
                                <i class="fas fa-flask text-blue-500"></i>
                                <div>
                                    <p class="font-semibold text-gray-900 dark:text-white">{{ $relatedLab->name }}</p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $relatedLab->department->name ?? 'General' }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>

        <!-- Back Button -->
        <div class="mt-8 text-center">
            <a href="{{ url()->previous() }}" class="inline-flex items-center gap-2 bg-gray-200 text-gray-800 py-3 px-6 rounded-lg hover:bg-gray-300 transition dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600">
                <i class="fas fa-arrow-left"></i>
                Back to Labs List
            </a>
        </div>

    </div>
</div>
@endsection
