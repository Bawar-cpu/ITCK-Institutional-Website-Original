@extends('frontend.layouts.master')

@section('content')

<style>
    :root {
        --brand-primary: #2c3e50;
        --brand-secondary: #3498db;
        --brand-accent: #e74c3c;
        --brand-muted: #f8f9fa;
        --brand-dark: #1a252f;
    }

    .section-container {
        width: min(90rem, 100%);
        margin-inline: auto;
        padding-inline: clamp(1.5rem, 4vw, 4.5rem);
    }

    .progress-bar {
        position: fixed;
        top: 0;
        left: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--brand-secondary), var(--brand-accent));
        width: 0%;
        z-index: 50;
        transition: width 0.2s ease;
    }

    .fade-up {
        opacity: 0;
        transform: translateY(24px);
        transition: all 0.6s ease;
    }

    .fade-up.show {
        opacity: 1;
        transform: translateY(0);
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(16px);
        border: 1px solid rgba(44, 62, 80, 0.2);
        box-shadow: 0 24px 48px rgba(44, 62, 80, 0.08);
    }

    .badge-soft {
        display: inline-flex;
        align-items: center;
        border-radius: 999px;
        font-weight: 600;
        padding: 0.35rem 0.9rem;
        transition: background-color 0.3s ease, color 0.3s ease;
    }

    .badge-soft.blue {
        background: rgba(52, 152, 219, 0.16);
        color: var(--brand-secondary);
    }

    .badge-soft.sky {
        background: rgba(231, 76, 60, 0.12);
        color: var(--brand-accent);
    }

    .badge-soft.green {
        background: rgba(46, 204, 113, 0.12);
        color: rgba(46, 204, 113, 1);
    }

    .badge-soft.yellow {
        background: rgba(241, 196, 15, 0.18);
        color: rgba(243, 156, 18, 1);
    }

    .btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        border-radius: 9999px;
        font-weight: 600;
        background: #ff9900;
        color: #1f2937;
        padding: 0.75rem 1.75rem;
        transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        box-shadow: 0 18px 36px rgba(255, 153, 0, 0.25);
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 20px 40px rgba(255, 153, 0, 0.3);
        background: #ffaa22;
    }

    .dark .btn-primary {
        color: #0f172a;
        box-shadow: 0 18px 36px rgba(255, 153, 0, 0.35);
    }

    .dark .btn-primary:hover {
        background: #ffaa22;
        box-shadow: 0 22px 44px rgba(255, 153, 0, 0.45);
    }

    .research-image {
        position: relative;
        overflow: hidden;
        border-radius: 1.25rem;
        aspect-ratio: 16 / 9;
        background: var(--brand-muted);
    }

    .research-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .dark .research-image {
        background: rgba(15, 21, 28, 0.8);
    }

    .info-card {
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(16px);
        border: 1px solid rgba(44, 62, 80, 0.2);
        box-shadow: 0 24px 48px rgba(44, 62, 80, 0.08);
        border-radius: 1.5rem;
        padding: 2rem;
    }

    .dark .info-card {
        background: rgba(15, 23, 32, 0.92);
        border-color: rgba(52, 152, 219, 0.22);
        box-shadow: 0 24px 48px rgba(4, 9, 16, 0.5);
    }

    .dark .glass-card {
        background: rgba(15, 23, 32, 0.92);
        border-color: rgba(52, 152, 219, 0.22);
        box-shadow: 0 24px 48px rgba(4, 9, 16, 0.5);
    }

    .dark .badge-soft {
        border: 1px solid rgba(148, 163, 184, 0.25);
    }

    .dark .badge-soft.blue {
        background: rgba(52, 152, 219, 0.24);
        color: rgba(191, 219, 254, 0.94);
    }

    .dark .badge-soft.sky {
        background: rgba(231, 76, 60, 0.26);
        color: rgba(255, 189, 173, 0.95);
    }

    .dark .badge-soft.green {
        background: rgba(46, 204, 113, 0.22);
        color: rgba(209, 250, 229, 0.95);
    }

    .dark .badge-soft.yellow {
        background: rgba(243, 156, 18, 0.28);
        color: rgba(252, 211, 77, 0.95);
        }
    </style>

<div id="progressBar" class="progress-bar"></div>

<section class="relative overflow-hidden text-white dark:text-slate-100">
    <img
        src="https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=2400&q=80"
        alt="Research background"
        class="absolute inset-0 w-full h-full object-cover"
    >
    <div class="absolute inset-0 bg-slate-900/75 dark:bg-slate-950/80"></div>

    <div class="section-container py-24 lg:py-32 relative">
        <div class="max-w-4xl">
            <a href="{{ route('research.index') }}" class="inline-flex items-center gap-2 text-white/80 hover:text-white mb-6 transition-colors">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Research</span>
            </a>

            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold bg-white/15 backdrop-blur mb-6">
                <i class="fas fa-flask"></i>
                Research Details
            </span>

            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight mb-6">
                {{ $research->title }}
            </h1>

            <div class="flex flex-wrap items-center gap-4 text-slate-200">
                <span class="inline-flex items-center gap-2">
                    <i class="fas fa-user"></i>
                    {{ $research->teacher->name ?? 'Unknown Researcher' }}
                </span>
                <span class="inline-flex items-center gap-2">
                    <i class="fas fa-building"></i>
                    {{ $research->department->name ?? 'Unknown Department' }}
                </span>
                <span class="inline-flex items-center gap-2">
                    <i class="far fa-calendar-alt"></i>
                    {{ \Carbon\Carbon::parse($research->created_at)->format('M d, Y') }}
                </span>
                </div>
            </div>
        </div>
    </section>

<section class="py-20 bg-white dark:bg-[#030910]">
    <div class="section-container">
        <div class="max-w-5xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
                <div class="lg:col-span-2 space-y-8">
                    @php
                        $imageCandidates = collect([
                            $research->cover_image ?? null,
                            $research->image ?? null,
                            $research->image_url ?? null,
                            $research->banner ?? null,
                            $research->feature_image ?? null,
                            $research->thumbnail ?? null,
                            $research->file_path ?? null,
                        ])->filter(function ($value) {
                            if (empty($value)) {
                                return false;
                            }
                            $extension = strtolower(pathinfo($value, PATHINFO_EXTENSION));
                            return in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg', 'heic', 'heif']);
                        });

                        $rawImage = $imageCandidates->first();
                        $defaultImage = 'https://images.unsplash.com/photo-1520607162513-77705c0f0d4a?auto=format&fit=crop&w=1400&q=80';

                        if ($rawImage && Str::startsWith($rawImage, ['http://', 'https://'])) {
                            $cardImage = $rawImage;
                        } elseif ($rawImage) {
                            $cardImage = asset(ltrim($rawImage, '/'));
                        } else {
                            $cardImage = $defaultImage;
                        }
                    @endphp

                    <div class="research-image fade-up">
                        <img src="{{ $cardImage }}"
                             alt="{{ $research->title }}"
                             loading="lazy"
                             decoding="async"
                             onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1520607162513-77705c0f0d4a?auto=format&fit=crop&w=1400&q=80';">
                        </div>

                    <div class="info-card fade-up">
                        <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">Description</h2>
                        <div class="prose dark:prose-invert max-w-none">
                            <p class="text-slate-600 dark:text-slate-300 leading-relaxed whitespace-pre-wrap">
                                {{ $research->description ?? 'No description available.' }}
                            </p>
                    </div>
                </div>

                    @if($research->file_path)
                    <div class="info-card fade-up">
                        <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">Research Document</h2>
                        <a href="{{ asset('storage/' . ltrim($research->file_path, '/')) }}" target="_blank" class="btn-primary">
                            <i class="fas fa-download"></i>
                            Download Research File
                        </a>
                    </div>
                    @endif
                        </div>

                <div class="space-y-6">
                    <div class="info-card fade-up">
                        <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-4">Research Information</h3>
                        <div class="space-y-4">
                            <div>
                                <p class="text-sm text-slate-500 dark:text-slate-400 mb-1">Research Type</p>
                                <span class="badge-soft blue">
                                    <i class="fas fa-layer-group mr-2"></i>
                                    {{ $research->research_type }}
                                </span>
                </div>

                            <div>
                                <p class="text-sm text-slate-500 dark:text-slate-400 mb-1">Status</p>
                                <span class="badge-soft {{ $research->status === 'Published' ? 'green' : ($research->status === 'Completed' ? 'blue' : 'yellow') }}">
                                    <i class="fas fa-circle mr-2"></i>
                                    {{ $research->status }}
                                </span>
                        </div>

                            <div>
                                <p class="text-sm text-slate-500 dark:text-slate-400 mb-1">Department</p>
                                <p class="text-slate-700 dark:text-slate-200 font-medium">
                                    {{ $research->department->name ?? 'Unknown Department' }}
                                </p>
                        </div>

                            <div>
                                <p class="text-sm text-slate-500 dark:text-slate-400 mb-1">Created</p>
                                <p class="text-slate-700 dark:text-slate-200 font-medium">
                                    {{ \Carbon\Carbon::parse($research->created_at)->format('F d, Y') }}
                                </p>
                </div>

                            <div>
                                <p class="text-sm text-slate-500 dark:text-slate-400 mb-1">Last Updated</p>
                                <p class="text-slate-700 dark:text-slate-200 font-medium">
                                    {{ \Carbon\Carbon::parse($research->updated_at)->format('F d, Y') }}
                                </p>
                    </div>
                </div>
            </div>

                    @if($research->teacher)
                    <div class="info-card fade-up">
                        <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-4">Researcher</h3>
                        <div class="flex items-center gap-4">
                            @if($research->teacher->profile_photo)
                            <img src="{{ asset(ltrim($research->teacher->profile_photo, '/')) }}"
                                 alt="{{ $research->teacher->name }}"
                                 class="w-16 h-16 rounded-full object-cover">
                            @else
                            <div class="w-16 h-16 rounded-full bg-slate-200 dark:bg-slate-700 flex items-center justify-center">
                                <i class="fas fa-user text-slate-400 text-xl"></i>
            </div>
                            @endif
                        <div>
                                <p class="font-semibold text-slate-900 dark:text-white">
                                    {{ $research->teacher->name }}
                                </p>
                                @if($research->teacher->designation)
                                <p class="text-sm text-slate-500 dark:text-slate-400">
                                    {{ $research->teacher->designation }}
                                </p>
                                @endif
                                @if($research->teacher->specialization)
                                <p class="text-sm text-slate-500 dark:text-slate-400">
                                    {{ $research->teacher->specialization }}
                                </p>
                                @endif
                        </div>
                    </div>
                </div>
                    @endif

                    @if($research->department)
                    <div class="info-card fade-up">
                        <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-4">Department</h3>
                        <p class="text-slate-700 dark:text-slate-200 font-medium mb-2">
                            {{ $research->department->name }}
                        </p>
                        @if($research->department->description)
                        <p class="text-sm text-slate-600 dark:text-slate-300">
                            {{ Str::limit($research->department->description, 150) }}
                        </p>
                        @endif
                    </div>
                    @endif
                    </div>
                </div>

            <div class="mt-12 flex flex-wrap gap-4 justify-center">
                <a href="{{ route('research.index') }}" class="btn-primary">
                    <i class="fas fa-arrow-left"></i>
                    Back to Research List
                </a>
                @if($research->file_path)
                <a href="{{ asset('storage/' . ltrim($research->file_path, '/')) }}" target="_blank" class="btn-primary">
                    <i class="fas fa-download"></i>
                    Download PDF
                </a>
                @endif
                    </div>
                </div>
            </div>
</section>

    <script>
    window.addEventListener('scroll', () => {
        const scrollTop = document.documentElement.scrollTop || document.body.scrollTop;
        const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        const scrolled = height ? (scrollTop / height) * 100 : 0;
        document.getElementById('progressBar').style.width = `${scrolled}%`;
        animateOnScroll();
    });

    document.addEventListener('DOMContentLoaded', () => {
            animateOnScroll();
        });

        function animateOnScroll() {
        document.querySelectorAll('.fade-up').forEach((element) => {
            const rect = element.getBoundingClientRect();
            if (rect.top < window.innerHeight - 120) {
                element.classList.add('show');
                }
            });
        }
</script>

@endsection

