@extends('frontend.layouts.master')
@section('title', $student->name . ' - Student Profile')

@section('content')

<style>
    body {
        animation: fadeIn 0.8s ease-in-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .profile-card {
        background: white;
        border-radius: 24px;
        box-shadow: 0 20px 60px rgba(44, 62, 80, 0.3);
        backdrop-filter: blur(10px);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .dark .profile-card {
        background: #1a252f;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
    }
    .profile-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 30px 80px rgba(44, 62, 80, 0.4);
    }
    .dark .profile-card:hover {
        box-shadow: 0 30px 80px rgba(0, 0, 0, 0.7);
    }
    .gradient-header {
        background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
        position: relative;
        overflow: hidden;
    }
    .gradient-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23ffffff' fill-opacity='0.1' fill-rule='evenodd'/%3E%3C/svg%3E");
    }
    .info-card {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        border: 1px solid #e9ecef;
        border-radius: 16px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    .dark .info-card {
        background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
        border: 1px solid #34495e;
    }
    .info-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
    }
    .info-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(44, 62, 80, 0.2);
        border-color: #3498db;
    }
    .dark .info-card:hover {
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.4);
        border-color: #3498db;
    }
    .gpa-badge {
        background: linear-gradient(135deg, #2c3e50, #3498db);
        color: white;
        box-shadow: 0 4px 15px rgba(44, 62, 80, 0.3);
    }
    .back-btn {
        background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
        transition: all 0.3s ease;
        border: none;
        box-shadow: 0 6px 20px rgba(44, 62, 80, 0.3);
    }
    .back-btn:hover {
        transform: translateY(-2px) translateX(-4px);
        box-shadow: 0 10px 30px rgba(44, 62, 80, 0.4);
        background: linear-gradient(135deg, #3498db 0%, #2c3e50 100%);
    }
    .achievement-badge {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border: 2px solid #3498db;
        border-radius: 12px;
        position: relative;
    }
    .dark .achievement-badge {
        background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
        border: 2px solid #3498db;
    }
    .achievement-badge::before {
        content: '🏆';
        margin-right: 8px;
    }
    .pulse-animation {
        animation: pulse 2s infinite;
    }
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    /* Print Styles */
    @media print {
        @page {
            size: A4;
            margin: 0;
        }

        body, html {
            margin: 0 !important;
            padding: 0 !important;
            background: white !important;
            color: black !important;
            font-size: 12pt;
            line-height: 1.4;
            width: 100% !important;
        }

        .no-print {
            display: none !important;
        }

        /* Hide everything except the profile content */
        body * {
            visibility: hidden;
        }

        .profile-card,
        .profile-card * {
            visibility: visible;
        }

        .profile-card {
            box-shadow: none !important;
            border: none !important;
            border-radius: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            position: absolute !important;
            top: 0 !important;
            left: 0 !important;
        }

        .gradient-header {
            background: #2c3e50 !important;
            color: white !important;
            height: auto !important;
            padding: 1cm 0 1.5cm !important;
            margin: 0 !important;
        }

        .gradient-header::before {
            display: none !important;
        }

        .profile-card > div:not(.gradient-header) {
            padding: 0.5cm !important;
            margin: 0 !important;
        }

        .info-card {
            break-inside: avoid;
            page-break-inside: avoid;
            background: white !important;
            border: 1px solid #ddd !important;
            box-shadow: none !important;
            margin-bottom: 0.3cm !important;
        }

        .dark .info-card,
        .dark .profile-card,
        .dark .achievement-badge {
            background: white !important;
            color: black !important;
            border-color: #ddd !important;
        }

        .text-primary,
        .text-secondary {
            color: #2c3e50 !important;
        }

        .bg-gray-50,
        .bg-white {
            background: white !important;
        }

        .border-gray-200,
        .border-gray-600 {
            border-color: #ddd !important;
        }

        .text-gray-800,
        .text-gray-600,
        .text-gray-700 {
            color: black !important;
        }

        .text-gray-500,
        .text-gray-300 {
            color: #666 !important;
        }

        /* Page break for two-page layout */
        .page-break {
            page-break-before: always;
        }

        /* Optimize spacing for print */
        .mb-8, .mb-10, .mb-6, .mb-4 {
            margin-bottom: 0.3cm !important;
        }

        .pt-20, .pt-24 {
            padding-top: 0.5cm !important;
        }

        .pb-8 {
            padding-bottom: 0.3cm !important;
        }

        .px-6, .px-12 {
            padding-left: 0.5cm !important;
            padding-right: 0.5cm !important;
        }

        .gap-6, .gap-8 {
            gap: 0.3cm !important;
        }

        .p-6, .p-8 {
            padding: 0.3cm !important;
        }

        /* Header adjustments */
        .gradient-header h1 {
            font-size: 18pt !important;
            margin-bottom: 0.2cm !important;
        }

        .gradient-header p {
            font-size: 12pt !important;
        }

        /* Profile image for print */
        .absolute.-bottom-16 {
            position: relative !important;
            bottom: auto !important;
            left: auto !important;
            transform: none !important;
            margin: 0.5cm auto !important;
            display: block !important;
        }

        .absolute.-bottom-16 img {
            width: 2cm !important;
            height: 2cm !important;
            border-width: 2px !important;
        }

        .gpa-badge {
            position: relative !important;
            top: auto !important;
            right: auto !important;
            display: inline-block !important;
            margin-top: 0.2cm !important;
        }

        /* Student name and info */
        .text-center h2 {
            font-size: 16pt !important;
            margin-bottom: 0.2cm !important;
        }

        .text-center p {
            font-size: 11pt !important;
            margin-bottom: 0.1cm !important;
        }

        /* Grid adjustments */
        .grid-cols-1.sm\\:grid-cols-2.lg\\:grid-cols-4 {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 0.2cm !important;
        }

        /* Skills and strengths */
        .lg\\:grid-cols-2 {
            grid-template-columns: 1fr !important;
        }

        .flex-wrap {
            justify-content: flex-start !important;
        }

        /* Hide decorative elements */
        .pulse-animation,
        .shadow-2xl,
        .shadow-lg,
        .shadow-sm,
        .hover\\:shadow-md,
        .hover\\:shadow-xl {
            animation: none !important;
            box-shadow: none !important;
        }

        /* Remove any headers and footers from print */
        @page {
            margin: 0;
            size: A4;
            marks: none;
        }

        /* Ensure good contrast */
        * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
    }
</style>

<div class="min-h-screen flex items-center justify-center p-4 py-8">
    <div class="profile-card w-full max-w-6xl mx-auto">
        <!-- Header Section with Gradient -->
        <div class="gradient-header h-48 sm:h-56 relative flex items-center justify-center">
            <div class="text-center text-white px-4">
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold mb-2 tracking-tight">
                    Student Profile
                </h1>
                <p class="text-blue-100 text-lg sm:text-xl opacity-90">
                    Outstanding Achiever
                </p>
            </div>

            <!-- Profile Image -->
            <div class="absolute -bottom-16 left-1/2 transform -translate-x-1/2">
                <div class="relative">
                    <img src="{{ $student->image ? asset('storage/' . $student->image) : 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80' }}"
                         alt="{{ $student->name }}"
                         class="w-28 h-28 sm:w-32 sm:h-32 lg:w-36 lg:h-36 rounded-full border-4 border-white shadow-2xl object-cover pulse-animation">
                    <div class="gpa-badge absolute -top-2 -right-2 px-4 py-2 rounded-full text-sm font-bold shadow-lg">
                        {{ $student->gpa }} GPA
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="pt-20 sm:pt-24 pb-8 px-6 sm:px-12">
            <!-- Student Name and Department -->
            <div class="text-center mb-8">
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-gray-800 dark:text-white mb-2">
                    {{ $student->name }}
                </h2>
                <p class="text-primary font-semibold text-lg sm:text-xl mb-1 dark:text-secondary">
                    {{ $student->department->name ?? 'Computer Science Department' }}
                </p>
                <p class="text-gray-600 dark:text-gray-300 text-sm sm:text-base">
                    Specialization: <span class="font-semibold text-primary dark:text-secondary">{{ $student->specialization }}</span>
                </p>
            </div>

            <!-- Info Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                <div class="info-card p-6 text-center">
                    <div class="text-primary dark:text-secondary text-2xl mb-3">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <p class="text-gray-500 dark:text-gray-300 text-sm font-medium mb-1">Hire Year</p>
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white">
                        {{ $student->Hire_date ? \Carbon\Carbon::parse($student->Hire_date)->format('Y') : 'N/A' }}
                    </h3>
                </div>

                <div class="info-card p-6 text-center">
                    <div class="text-primary dark:text-secondary text-2xl mb-3">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <p class="text-gray-500 dark:text-gray-300 text-sm font-medium mb-1">Current GPA</p>
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white">
                        {{ $student->gpa ?? 'N/A' }}
                    </h3>
                </div>

                <div class="info-card p-6 text-center">
                    <div class="text-primary dark:text-secondary text-2xl mb-3">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <p class="text-gray-500 dark:text-gray-300 text-sm font-medium mb-1">Status</p>
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white capitalize">
                        {{ $student->status ?? 'Active' }}
                    </h3>
                </div>

                <div class="info-card p-6 text-center">
                    <div class="text-primary dark:text-secondary text-2xl mb-3">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <p class="text-gray-500 dark:text-gray-300 text-sm font-medium mb-1">Performance</p>
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white">
                        Top Student
                    </h3>
                </div>
            </div>

            <!-- Achievement Section -->
            @if($student->achivment)
            <div class="mb-10">
                <div class="achievement-badge p-6 text-center">
                    <h3 class="text-lg font-semibold text-primary dark:text-secondary mb-2">Notable Achievement</h3>
                    <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
                        "{{ $student->achivment }}"
                    </p>
                </div>
            </div>
            @endif

            <!-- Page Break for Print -->
            <div class="page-break"></div>

            <!-- About Section -->
            <div class="bg-gray-50 dark:bg-dark rounded-2xl p-8 mb-10 border border-gray-200 dark:border-gray-600">
                <h3 class="text-2xl font-bold text-gray-800 dark:text-white mb-6 flex items-center">
                    <i class="fas fa-user-graduate text-primary dark:text-secondary mr-3"></i>
                    About {{ explode(' ', $student->name)[0] }}
                </h3>

                <div class="prose prose-lg text-gray-600 dark:text-gray-300 leading-relaxed">
                    <p class="mb-4">
                        {{ $student->name }} is an exceptional student in the
                        <strong class="text-primary dark:text-secondary">{{ $student->department->name ?? 'Computer Science' }}</strong>
                        department, specializing in
                        <strong class="text-primary dark:text-secondary">{{ $student->specialization }}</strong>.
                    </p>

                    <p class="mb-4">
                        With an outstanding GPA of <strong class="text-primary dark:text-secondary">{{ $student->gpa }}</strong>,
                        they have consistently demonstrated excellence in academic performance and practical applications.
                    </p>

                    @if($student->achivment)
                    <p class="mb-4">
                        Their remarkable achievement includes:
                        <em class="text-primary dark:text-secondary">"{{ $student->achivment }}"</em>
                    </p>
                    @endif

                    <p>
                        Currently maintaining a <strong class="text-primary dark:text-secondary">{{ $student->status ?? 'active' }}</strong> status,
                        {{ explode(' ', $student->name)[0] }} continues to be a valuable asset to the academic community
                        and shows great promise for future accomplishments in the field of technology.
                    </p>
                </div>
            </div>

            <!-- Skills & Interests -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-10">
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-200 dark:border-gray-600 shadow-sm">
                    <h4 class="text-xl font-bold text-gray-800 dark:text-white mb-4 flex items-center">
                        <i class="fas fa-tools text-primary dark:text-secondary mr-3"></i>
                        Technical Skills
                    </h4>
                    <div class="flex flex-wrap gap-2">
                        @php
                            $skills = ['Programming', 'Algorithms', 'Web Development', 'Database Management', 'Machine Learning', 'Data Structures'];
                        @endphp
                        @foreach(array_slice($skills, 0, 4) as $skill)
                            <span class="bg-primary bg-opacity-10 text-primary dark:bg-secondary dark:bg-opacity-20 dark:text-secondary px-3 py-2 rounded-full text-sm font-medium">
                                {{ $skill }}
                            </span>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-200 dark:border-gray-600 shadow-sm">
                    <h4 class="text-xl font-bold text-gray-800 dark:text-white mb-4 flex items-center">
                        <i class="fas fa-star text-primary dark:text-secondary mr-3"></i>
                        Key Strengths
                    </h4>
                    <div class="flex flex-wrap gap-2">
                        @php
                            $strengths = ['Problem Solving', 'Team Leadership', 'Research', 'Innovation', 'Communication'];
                        @endphp
                        @foreach(array_slice($strengths, 0, 4) as $strength)
                            <span class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 px-3 py-2 rounded-full text-sm font-medium border border-gray-200 dark:border-gray-600">
                                {{ $strength }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Action Buttons (No Print) -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center pt-6 border-t border-gray-200 dark:border-gray-600 no-print">
                <button onclick="history.back()"
                        class="back-btn text-white px-8 py-4 rounded-full font-semibold text-lg transition-all duration-300 flex items-center gap-3">
                    <i class="fas fa-arrow-left"></i>
                    Back to Students List
                </button>

                <button onclick="window.print()"
                        class="border-2 border-primary dark:border-secondary text-primary dark:text-secondary hover:bg-primary dark:hover:bg-secondary hover:text-white dark:hover:text-white px-8 py-4 rounded-full font-semibold text-lg transition-all duration-300 flex items-center gap-3">
                    <i class="fas fa-print"></i>
                    Print Profile
                </button>
            </div>
        </div>
    </div>
</div>

@endsection
