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

    .section-container--wide {
        width: min(96rem, 100%);
    }

    .surface-section {
        background: linear-gradient(150deg, rgba(248, 249, 250, 0.97), rgba(226, 234, 242, 0.9));
        color: var(--brand-primary);
    }

    .dark .surface-section {
        background: linear-gradient(140deg, rgba(10, 16, 23, 0.95), rgba(23, 34, 49, 0.88));
        color: rgba(240, 245, 255, 0.9);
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

    .chip {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        border-radius: 9999px;
        border: 1px solid rgba(44, 62, 80, 0.18);
        background: rgba(52, 152, 219, 0.12);
        color: var(--brand-dark);
        font-weight: 600;
        padding: 0.4rem 1rem;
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
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 20px 40px rgba(255, 153, 0, 0.3);
        background: #ffae33;
    }

    .dark .btn-primary {
        color: #0f172a;
        box-shadow: 0 18px 36px rgba(255, 153, 0, 0.35);
    }

    .dark .btn-primary:hover {
        background: #ffae33;
        box-shadow: 0 22px 44px rgba(255, 153, 0, 0.45);
    }

    .stats-section {
        position: relative;
        overflow: hidden;
        background: radial-gradient(circle at 12% 8%, rgba(52, 152, 219, 0.12), transparent 52%),
                    radial-gradient(circle at 88% 12%, rgba(231, 76, 60, 0.1), transparent 55%),
                    linear-gradient(180deg, rgba(248, 249, 250, 0.98) 0%, rgba(237, 242, 247, 0.9) 100%);
    }

    .stats-section::before,
    .stats-section::after {
        content: "";
        position: absolute;
        width: clamp(240px, 35vw, 420px);
        height: clamp(240px, 35vw, 420px);
        border-radius: 50%;
        filter: blur(110px);
        opacity: 0.45;
        pointer-events: none;
        transition: opacity 0.3s ease;
    }

    .stats-section::before {
        top: -8rem;
        left: -6rem;
        background: rgba(52, 152, 219, 0.25);
    }

    .stats-section::after {
        bottom: -9rem;
        right: -6rem;
        background: rgba(231, 76, 60, 0.18);
    }

    .dark .stats-section {
        background: radial-gradient(circle at 18% -10%, rgba(52, 152, 219, 0.25), transparent 58%),
                    radial-gradient(circle at 90% 10%, rgba(231, 76, 60, 0.2), transparent 60%),
                    linear-gradient(185deg, rgba(7, 13, 21, 0.96) 0%, rgba(8, 16, 26, 0.94) 100%);
    }

    .dark .stats-section::before {
        background: rgba(52, 152, 219, 0.3);
        opacity: 0.55;
    }

    .dark .stats-section::after {
        background: rgba(231, 76, 60, 0.24);
        opacity: 0.55;
    }

    .stats-header {
        display: grid;
        gap: 1.25rem;
        margin-bottom: clamp(2rem, 4vw, 3.5rem);
        text-align: center;
        justify-items: center;
    }

    .stats-header span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .stats-grid {
        display: grid;
        gap: clamp(1.25rem, 3vw, 2rem);
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    }

    .stat-card {
        position: relative;
        overflow: hidden;
        border-radius: 1.75rem;
        padding: clamp(1.75rem, 3vw, 2.5rem);
        background: linear-gradient(150deg, rgba(255, 255, 255, 0.9), rgba(236, 242, 247, 0.9));
        border: 1px solid rgba(44, 62, 80, 0.08);
        box-shadow: 0 24px 40px rgba(15, 23, 42, 0.08);
        transition: transform 0.35s ease, box-shadow 0.35s ease, border-color 0.35s ease;
    }

    .stat-card::after {
        content: "";
        position: absolute;
        inset: auto -3rem -3rem auto;
        width: 220px;
        height: 220px;
        background: radial-gradient(circle, rgba(52, 152, 219, 0.25), transparent 60%);
        transform: scale(0.8);
        transition: transform 0.6s ease, opacity 0.6s ease;
        opacity: 0.6;
    }

    .stat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 28px 50px rgba(15, 23, 42, 0.12);
        border-color: rgba(52, 152, 219, 0.35);
    }

    .stat-card:hover::after {
        transform: scale(1);
        opacity: 0.85;
    }

    .stat-card .icon {
        display: inline-flex;
        width: 3.5rem;
        height: 3.5rem;
        border-radius: 1rem;
        align-items: center;
        justify-content: center;
        background: rgba(52, 152, 219, 0.16);
        color: var(--brand-secondary);
        margin-bottom: 1.25rem;
        font-size: 1.35rem;
    }

    .stat-card__label {
        font-size: 0.75rem;
        letter-spacing: 0.38em;
        text-transform: uppercase;
        color: rgba(44, 62, 80, 0.6);
        margin-bottom: 0.75rem;
    }

    .stat-card__value {
        font-size: clamp(2.5rem, 4vw, 3.25rem);
        font-weight: 700;
        color: var(--brand-primary);
        margin-bottom: 0.5rem;
        line-height: 1.1;
    }

    .stat-card__description {
        font-size: 0.95rem;
        line-height: 1.5;
        color: rgba(44, 62, 80, 0.7);
        max-width: 18rem;
    }

    .dark .stat-card {
        background: linear-gradient(150deg, rgba(13, 19, 30, 0.92), rgba(21, 32, 46, 0.92));
        border-color: rgba(59, 91, 123, 0.28);
        box-shadow: 0 24px 48px rgba(0, 0, 0, 0.45);
        }

    .dark .stat-card::after {
        background: radial-gradient(circle, rgba(52, 152, 219, 0.3), transparent 60%);
    }

    .dark .stat-card .icon {
        background: rgba(52, 152, 219, 0.2);
        color: rgba(191, 219, 254, 0.95);
    }

    .dark .stat-card__label {
        color: rgba(226, 232, 240, 0.6);
    }

    .dark .stat-card__value {
        color: rgba(239, 246, 255, 0.95);
    }

    .dark .stat-card__description {
        color: rgba(203, 213, 225, 0.75);
    }

    .hero-bg {
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at 0% 0%, rgba(52, 152, 219, 0.22), transparent 45%),
                    radial-gradient(circle at 75% 15%, rgba(231, 76, 60, 0.18), transparent 55%),
                    linear-gradient(135deg, #2c3e50 0%, #1a252f 100%);
        opacity: 0.96;
    }

    .hero-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(120deg, rgba(26, 37, 47, 0.9) 0%, rgba(44, 62, 80, 0.7) 45%, rgba(52, 152, 219, 0.45) 100%);
    }

    .floating-shape {
        position: absolute;
        inset: auto -6rem -8rem auto;
        width: clamp(360px, 55vw, 640px);
        aspect-ratio: 1/1;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(52, 152, 219, 0.28), transparent 60%);
        filter: blur(0);
        opacity: 0.82;
        transform: translate3d(0, 0, 0);
        animation: float 8s ease-in-out infinite;
    }

    .card-hover {
        transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        border: 1px solid rgba(44, 62, 80, 0.18);
    }

    .card-hover:hover {
        transform: translateY(-6px);
        box-shadow: 0 24px 48px rgba(44, 62, 80, 0.12);
        border-color: rgba(52, 152, 219, 0.35);
    }

    .dark .card-hover {
        background: rgba(17, 27, 38, 0.92);
        border-color: rgba(52, 152, 219, 0.25);
        box-shadow: 0 24px 48px rgba(5, 10, 18, 0.4);
    }

    .dark .card-hover:hover {
        border-color: rgba(52, 152, 219, 0.45);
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

    .search-loading::after {
        content: '';
        position: absolute;
        top: 50%;
        right: 1.25rem;
        transform: translateY(-50%);
        width: 16px;
        height: 16px;
        border-radius: 50%;
        border: 2px solid transparent;
        border-top-color: var(--brand-secondary);
        animation: spin 0.8s linear infinite;
    }

    @keyframes float {
        0%, 100% {
            transform: translate3d(0, 0, 0);
        }
        50% {
            transform: translate3d(0, -12px, 0);
        }
    }

    @keyframes spin {
        to {
            transform: translateY(-50%) rotate(360deg);
        }
    }

    .research-card-media {
        position: relative;
        overflow: hidden;
        border-radius: 1.25rem;
        aspect-ratio: 16 / 9;
        background: var(--brand-muted);
    }

    .research-card-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .card-hover:hover .research-card-media img {
        transform: scale(1.04);
    }

    .dark .research-card-media {
        background: rgba(15, 21, 28, 0.8);
    }

    .section-gradient {
        position: relative;
        overflow: hidden;
        background: radial-gradient(circle at 15% 20%, rgba(52, 152, 219, 0.12), transparent 55%),
                    radial-gradient(circle at 85% 0%, rgba(231, 76, 60, 0.1), transparent 45%),
                    linear-gradient(180deg, rgba(248, 249, 250, 0.98) 0%, rgba(255, 255, 255, 1) 100%);
    }

    .section-gradient::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(120deg, rgba(52, 152, 219, 0.08), transparent 50%, rgba(231, 76, 60, 0.08) 100%);
        pointer-events: none;
    }

    .dark .section-gradient {
        background: radial-gradient(circle at 20% 0%, rgba(52, 152, 219, 0.25), transparent 55%),
                    radial-gradient(circle at 80% 10%, rgba(231, 76, 60, 0.18), transparent 45%),
                    linear-gradient(180deg, rgba(10, 16, 23, 0.94) 0%, rgba(7, 11, 18, 0.97) 100%);
    }

    .dark .section-gradient::before {
        background: linear-gradient(140deg, rgba(52, 152, 219, 0.18), transparent 55%, rgba(231, 76, 60, 0.16) 100%);
    }

    .dark .glass-card {
        background: rgba(15, 23, 32, 0.92);
        border-color: rgba(52, 152, 219, 0.22);
        box-shadow: 0 24px 48px rgba(4, 9, 16, 0.5);
    }

    .dark .chip {
        border-color: rgba(52, 152, 219, 0.28);
        background: rgba(52, 152, 219, 0.2);
        color: #e5edf7;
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

    .dark .stat-card {
        background: linear-gradient(160deg, rgba(18, 26, 37, 0.95), rgba(52, 152, 219, 0.7));
        border: 1px solid rgba(52, 152, 219, 0.28);
    }

    .dark .stat-card .icon {
        background: rgba(52, 152, 219, 0.22);
        color: rgba(186, 230, 253, 0.95);
    }

    @media (max-width: 1024px) {
        .hero-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 640px) {
        .hero-grid h1 {
            font-size: 2.3rem;
        }
    }
</style>

<div id="progressBar" class="progress-bar"></div>

<section class="relative overflow-hidden text-white dark:text-slate-100">
    <img
        src="https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=2400&q=80"
        alt="Research innovation background"
        class="absolute inset-0 w-full h-full object-cover"
    >
    <div class="absolute inset-0 bg-slate-900/75 dark:bg-slate-950/80"></div>

    <div class="section-container section-container--wide py-24 lg:py-32 relative">
        <div class="max-w-3xl">
            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold bg-white/15 backdrop-blur">
                <i class="fas fa-flask"></i>
                Research & Innovation
            </span>

            <h1 class="mt-6 text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight">
                Pioneering research that transforms our world
        </h1>

            <p class="mt-6 text-lg sm:text-xl text-slate-200">
                Explore groundbreaking discoveries, multidisciplinary collaborations, and the visionary minds shaping the future across our university.
            </p>

            <div class="mt-8">
                <a href="#discover" class="btn-primary">
                    Explore research highlights
                    <i class="fas fa-arrow-right text-sm"></i>
            </a>
        </div>
        </div>
    </div>
</section>

<section id="discover" class="stats-section py-20">
    <div class="section-container relative z-10">
            @php
                use App\Models\Researching;
                use App\Models\Department;
                use App\Models\Lab;

                $stats = [
                    'research_projects' => Researching::count(),
                    'published_research' => Researching::where('status', 'Published')->count(),
                    'research_labs' => Lab::count(),
                'departments' => Department::count(),
                ];
            @endphp

        <div class="stats-header fade-up">
            <span class="badge-soft blue">Research impact in numbers</span>
            <h2 class="text-3xl md:text-4xl font-bold text-slate-900 dark:text-white">
                A vibrant ecosystem of innovation
            </h2>
            <p class="text-base md:text-lg max-w-2xl text-slate-600 dark:text-slate-300">
                Our research community is growing every day—here is a snapshot of the projects, publications, and facilities driving meaningful change across disciplines.
            </p>
                </div>

        <div class="stats-grid">
            <div class="stat-card fade-up">
                <div class="icon"><i class="fas fa-flask"></i></div>
                <p class="stat-card__label">Projects</p>
                <p class="stat-card__value" id="counter1">0</p>
                <p class="stat-card__description">
                    Ongoing and completed research projects showcasing multidisciplinary collaboration.
                </p>
            </div>

            <div class="stat-card fade-up" style="animation-delay: 0.05s">
                <div class="icon"><i class="fas fa-scroll"></i></div>
                <p class="stat-card__label">Published</p>
                <p class="stat-card__value" id="counter2">0</p>
                <p class="stat-card__description">
                    Peer-reviewed publications capturing global recognition and citations.
                </p>
            </div>

            <div class="stat-card fade-up" style="animation-delay: 0.1s">
                <div class="icon"><i class="fas fa-microscope"></i></div>
                <p class="stat-card__label">Labs</p>
                <p class="stat-card__value" id="counter3">0</p>
                <p class="stat-card__description">
                    Advanced laboratories empowering experimentation, prototyping, and discovery.
                </p>
            </div>

            <div class="stat-card fade-up" style="animation-delay: 0.15s">
                <div class="icon"><i class="fas fa-building"></i></div>
                <p class="stat-card__label">Departments</p>
                <p class="stat-card__value" id="counter4">0</p>
                <p class="stat-card__description">
                    Academic departments aligning expertise to deliver transformative research outcomes.
                </p>
            </div>
        </div>
    </div>
</section>

<section id="featured" class="py-20">
    <div class="section-container">
        <div class="section-gradient relative rounded-[3rem] px-6 sm:px-12 py-16 shadow-2xl shadow-slate-200/60 dark:shadow-black/40 overflow-hidden">
            <div class="absolute -top-10 -right-20 w-72 h-72 rounded-full bg-sky-400/10 blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -left-10 w-72 h-72 rounded-full bg-red-400/10 blur-3xl pointer-events-none"></div>

            <div class="text-center max-w-3xl mx-auto mb-16 fade-up relative">
                <span class="badge-soft sky">Featured research</span>
                <h2 class="text-4xl md:text-5xl font-bold text-slate-900 dark:text-white mt-5">Latest published projects</h2>
                <p class="text-lg text-slate-600 dark:text-slate-200 mt-4">
                    Explore the most recent breakthroughs from our research community, featuring interdisciplinary collaborations and pioneering discoveries.
            </p>
        </div>

                @php
                    $featuredResearch = Researching::with(['teacher', 'department'])
                        ->where('status', 'Published')
                    ->latest()
                        ->limit(3)
                        ->get();
                @endphp

            <div id="featured-list" class="grid gap-6 lg:gap-8 relative">
                @foreach($featuredResearch as $index => $research)
                    @php
                        $featuredImageCandidates = collect([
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

                        $featuredRawImage = $featuredImageCandidates->first();
                        $featuredFallback = 'https://images.unsplash.com/photo-1520607162513-77705c0f0d4a?auto=format&fit=crop&w=1400&q=80';

                        if ($featuredRawImage && Str::startsWith($featuredRawImage, ['http://', 'https://'])) {
                            $featuredCardImage = $featuredRawImage;
                        } elseif ($featuredRawImage) {
                            $featuredCardImage = asset(ltrim($featuredRawImage, '/'));
                        } else {
                            $featuredCardImage = $featuredFallback;
                        }
                    @endphp

                    <article class="card-hover rounded-3xl p-6 md:p-8 flex flex-col lg:flex-row gap-6 lg:gap-10 fade-up relative z-10">
                        <div class="w-full lg:w-1/3">
                            <figure class="research-card-media mb-6 lg:mb-0">
                                <img src="{{ $featuredCardImage }}"
                                     alt="{{ $research->title }}"
                                     loading="lazy"
                                     decoding="async"
                                     onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1520607162513-77705c0f0d4a?auto=format&fit=crop&w=1400&q=80';">
                            </figure>
                                </div>

                        <div class="flex-1 space-y-5">
                            <div class="flex flex-wrap items-center gap-3 text-sm">
                                <span class="badge-soft blue">
                                    <i class="fas fa-building mr-2"></i>
                                    {{ $research->department->name ?? 'Unknown Department' }}
                                </span>
                                <span class="badge-soft sky">
                                    <i class="fas fa-tag mr-2"></i>
                                    {{ $research->research_type }}
                                </span>
                                <span class="badge-soft green">
                                    <i class="fas fa-circle-check mr-2"></i>
                                    {{ $research->status }}
                                </span>
                                <span class="badge-soft">
                                    <i class="far fa-calendar-alt mr-2"></i>
                                    {{ \Carbon\Carbon::parse($research->created_at)->format('M Y') }}
                                </span>
                            </div>

                            <h3 class="text-2xl lg:text-3xl font-bold text-slate-900 dark:text-white leading-tight">
                                {{ $research->title }}
                            </h3>

                            <p class="text-slate-600 dark:text-slate-300 leading-relaxed line-clamp-3">
                                {{ $research->description }}
                            </p>

                            <div class="flex flex-wrap gap-4 text-sm text-slate-500 dark:text-slate-300">
                                <span class="inline-flex items-center gap-2">
                                    <i class="fas fa-user text-sky-500"></i>
                                    {{ $research->teacher->name ?? 'Unknown Researcher' }}
                                </span>
                                <span class="inline-flex items-center gap-2">
                                    <i class="fas fa-clock text-sky-500"></i>
                                    Updated {{ $research->updated_at?->diffForHumans() ?? 'recently' }}
                                </span>
                        </div>
                        </div>

                        <div class="flex lg:flex-col items-start lg:items-end justify-between gap-4 lg:gap-6">
                        <a href="{{ route('research.show', $research->id) }}" class="btn-primary">
                                View details
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                @endforeach

                @if($featuredResearch->isEmpty())
                    <div class="text-center py-16 fade-up relative z-10">
                        <div class="w-24 h-24 mx-auto mb-6 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center text-3xl text-slate-400 dark:text-slate-300">
                            <i class="fas fa-search"></i>
                    </div>
                        <h3 class="text-2xl font-semibold text-slate-700 dark:text-slate-100 mb-3">No published research yet</h3>
                        <p class="text-slate-500 dark:text-slate-300 max-w-xl mx-auto">
                            Our researchers are currently preparing their publications. Please check back soon to discover the latest breakthroughs.
                    </p>
                </div>
                @endif
        </div>

            <div class="text-center mt-14 fade-up relative z-10">
                <a href="{{ route('research.index') }}" class="btn-primary">
                    View all research
                    <i class="fas fa-arrow-right"></i>
            </a>
            </div>
        </div>
    </div>
</section>

<section id="filters" class="py-16 bg-slate-50 dark:bg-[#050a12]">
    <div class="section-container">
        <div class="max-w-6xl mx-auto" id="filters-wrapper">
            <div class="glass-card rounded-3xl p-6 md:p-10 fade-up">
                <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-6 mb-8">
                    <div>
                        <span class="badge-soft sky">Find research</span>
                        <h2 class="text-3xl md:text-4xl font-bold text-slate-900 dark:text-white mt-4">Search & filter projects</h2>
                        <p class="text-slate-500 dark:text-slate-300 mt-3">Search by keywords, filter by department or research type, and explore tailored results instantly.</p>
                    </div>
                    <div class="flex gap-2 text-sm text-slate-500 dark:text-slate-300">
                        <span class="chip">
                            <i class="fas fa-check text-sky-500"></i>
                            Real-time filters
                        </span>
                        <span class="chip">
                            <i class="fas fa-mobile-alt text-sky-500"></i>
                            Mobile friendly
                        </span>
                    </div>
                </div>

                <form id="searchForm" method="GET" action="{{ request()->url() }}" class="space-y-6">
                    <div class="grid grid-cols-1 xl:grid-cols-4 gap-6">
                        <div class="xl:col-span-2">
                            <label class="block text-sm font-semibold text-slate-600 dark:text-slate-300 mb-2">
                                <i class="fas fa-search mr-2 text-sky-500"></i>
                                Search research
                            </label>
                            <div class="relative">
                                <input
                                    type="text"
                                    name="search"
                                    id="searchInput"
                                       value="{{ request('search') }}"
                                    placeholder="Search projects, researchers, departments..."
                                    class="w-full px-5 py-4 pl-12 rounded-2xl border border-slate-200 focus:outline-none focus:ring-4 focus:ring-blue-200 text-slate-800 dark:border-slate-700 dark:bg-[#0d1724] dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:ring-blue-400/30"
                                >
                                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500"></i>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-600 dark:text-slate-300 mb-2">
                                <i class="fas fa-building mr-2 text-sky-500"></i>
                                Department
                            </label>
                            <select
                                name="department"
                                id="departmentSelect"
                                class="w-full px-4 py-4 rounded-2xl border border-slate-200 focus:outline-none focus:ring-4 focus:ring-blue-200 text-slate-800 dark:border-slate-700 dark:bg-[#0d1724] dark:text-slate-100 dark:focus:ring-blue-400/30"
                            >
                                <option value="all">All departments</option>
                                @php
                                    $departments = Department::all();
                                @endphp
                                @foreach($departments as $department)
                                <option value="{{ $department->id }}" {{ request('department') == $department->id ? 'selected' : '' }}>
                                    {{ $department->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-600 dark:text-slate-300 mb-2">
                                <i class="fas fa-layer-group mr-2 text-sky-500"></i>
                                Research type
                            </label>
                            <select
                                name="research_type"
                                id="researchTypeSelect"
                                class="w-full px-4 py-4 rounded-2xl border border-slate-200 focus:outline-none focus:ring-4 focus:ring-blue-200 text-slate-800 dark:border-slate-700 dark:bg-[#0d1724] dark:text-slate-100 dark:focus:ring-blue-400/30"
                            >
                                <option value="all">All types</option>
                                <option value="AI" {{ request('research_type') === 'AI' ? 'selected' : '' }}>AI</option>
                                <option value="Machine Learning" {{ request('research_type') === 'Machine Learning' ? 'selected' : '' }}>Machine Learning</option>
                                <option value="Data Science" {{ request('research_type') === 'Data Science' ? 'selected' : '' }}>Data Science</option>
                            </select>
                        </div>
                    </div>

                    <div id="activeFilters" class="flex flex-wrap gap-2 items-center {{ request('search') || request('department') !== 'all' || request('research_type') !== 'all' ? '' : 'hidden' }}">
                        <span class="text-sm font-semibold text-slate-600 dark:text-slate-300">Active filters:</span>

                        @if(request('search'))
                            <span class="badge-soft blue flex items-center gap-3">
                            Search: "{{ request('search') }}"
                                <button type="button" class="w-5 h-5 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center dark:bg-blue-500/20 dark:text-blue-200" onclick="clearSearch()">
                                <i class="fas fa-times text-xs"></i>
                            </button>
                        </span>
                        @endif

                        @if(request('department') !== 'all')
                        @php
                            $dept = Department::find(request('department'));
                        @endphp
                            <span class="badge-soft sky flex items-center gap-3">
                            Department: {{ $dept->name ?? 'Unknown' }}
                                <button type="button" class="w-5 h-5 rounded-full bg-sky-100 text-sky-600 flex items-center justify-center dark:bg-sky-500/20 dark:text-sky-200" onclick="clearFilter('department')">
                                <i class="fas fa-times text-xs"></i>
                            </button>
                        </span>
                        @endif

                        @if(request('research_type') !== 'all')
                            <span class="badge-soft green flex items-center gap-3">
                            Type: {{ request('research_type') }}
                                <button type="button" class="w-5 h-5 rounded-full bg-green-100 text-green-600 flex items-center justify-center dark:bg-green-500/20 dark:text-green-200" onclick="clearFilter('research_type')">
                                <i class="fas fa-times text-xs"></i>
                            </button>
                        </span>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<section id="research-grid" class="py-20 bg-white dark:bg-[#030910]">
    <div class="section-container">
        <div class="text-center max-w-3xl mx-auto mb-16 fade-up">
            <span class="badge-soft sky">Our expertise</span>
            <h2 class="text-4xl md:text-5xl font-bold text-slate-900 dark:text-white mt-5">Research areas & projects</h2>
            <p class="text-lg text-slate-600 dark:text-slate-300 mt-4">
                Browse a diverse portfolio of projects across emerging technologies, health sciences, sustainable development, and more.
            </p>
        </div>

            @php
                $query = Researching::with(['teacher', 'department']);

                if (request('search')) {
                    $searchTerm = request('search');
                $query->where(function ($q) use ($searchTerm) {
                    $q->where('title', 'like', "%{$searchTerm}%")
                      ->orWhere('description', 'like', "%{$searchTerm}%")
                      ->orWhereHas('teacher', function ($teacherQuery) use ($searchTerm) {
                          $teacherQuery->where('name', 'like', "%{$searchTerm}%");
                          });
                    });
                }

            if (request('department') && request('department') !== 'all') {
                    $query->where('department_id', request('department'));
                }

            if (request('research_type') && request('research_type') !== 'all') {
                    $query->where('research_type', request('research_type'));
                }

            $researchings = $query->latest()->get();
            @endphp

        <div id="research-cards" class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @forelse($researchings as $index => $research)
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
                    $defaultImage = 'https://images.unsplash.com/photo-1520607162513-77705c0f0d4a?auto=format&fit=crop&w=1200&q=80';

                    if ($rawImage && Str::startsWith($rawImage, ['http://', 'https://'])) {
                        $cardImage = $rawImage;
                    } elseif ($rawImage) {
                        $normalizedPath = ltrim($rawImage, '/');
                        $cardImage = asset($normalizedPath);
                    } else {
                        $cardImage = $defaultImage;
                    }
                @endphp

                <div class="card-hover rounded-3xl p-6 flex flex-col gap-5 fade-up {{ $index >= 6 ? 'hidden extra-research-card' : '' }}">
                    <figure class="research-card-media">
                        <img src="{{ $cardImage }}"
                             alt="{{ $research->title }}"
                             loading="lazy"
                             decoding="async"
                             onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1520607162513-77705c0f0d4a?auto=format&fit=crop&w=1200&q=80';">
                    </figure>

                    <div class="flex items-center justify-between">
                        <span class="badge-soft blue">
                            <i class="fas fa-building mr-2"></i>
                            {{ $research->department->name ?? 'Unknown Department' }}
                        </span>
                        <span class="text-sm text-slate-500 dark:text-slate-400">
                            {{ \Carbon\Carbon::parse($research->created_at)->format('Y') }}
                        </span>
                    </div>

                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white line-clamp-2">
                        {{ $research->title }}
                    </h3>

                    <p class="text-slate-600 dark:text-slate-300 line-clamp-3">
                        {{ \Illuminate\Support\Str::limit($research->description, 140) }}
                    </p>

                    <div class="flex items-center justify-between gap-4">
                        <span class="badge-soft sky">
                            <i class="fas fa-layer-group mr-2"></i>
                            {{ $research->research_type }}
                        </span>
                        <span class="badge-soft {{ $research->status === 'Published' ? 'green' : ($research->status === 'Completed' ? 'blue' : 'yellow') }}">
                            <i class="fas fa-circle mr-2"></i>
                            {{ $research->status }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between pt-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-slate-900 text-white flex items-center justify-center">
                                <i class="fas fa-user text-sm"></i>
                            </div>
                            <div>
                                <p class="text-sm text-slate-500 dark:text-slate-300">Researcher</p>
                                <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">
                                {{ $research->teacher->name ?? 'Unknown Researcher' }}
                                </p>
                        </div>
                        </div>

                        <div class="flex items-center gap-3">
                            @if($research->file_path)
                                <a href="{{ asset('storage/' . ltrim($research->file_path, '/')) }}" target="_blank" class="inline-flex items-center gap-2 text-sm font-semibold text-gray-700 hover:text-gray-900 dark:text-gray-200">
                                    <i class="fas fa-download"></i>
                                    Download
                                </a>
                            @endif

                            <a href="{{ route('research.show', $research->id) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-sky-600 hover:text-sky-700 dark:text-sky-300 dark:hover:text-sky-200">
                                View details
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16 fade-up">
                    <div class="w-24 h-24 mx-auto mb-6 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center text-3xl text-slate-400 dark:text-slate-300">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3 class="text-2xl font-semibold text-slate-700 dark:text-slate-100 mb-3">No research projects found</h3>
                    <p class="text-slate-500 dark:text-slate-300 max-w-xl mx-auto mb-6">
                        @if(request('search') || request('department') !== 'all' || request('research_type') !== 'all')
                            No projects match your current filters. Try adjusting or clearing the filters to explore more research.
                        @else
                            The research catalogue is being updated. Please check back soon for new projects.
                        @endif
                    </p>
                    @if(request('search') || request('department') !== 'all' || request('research_type') !== 'all')
                        <button onclick="clearAllFilters()" class="btn-primary">
                            Clear all filters
                            <i class="fas fa-undo"></i>
                    </button>
                    @endif
                </div>
            @endforelse
        </div>

        @if($researchings->count() > 0)
            <div class="text-center mt-16 fade-up">
                @if($researchings->count() > 6)
                    <button id="toggleAllResearch" type="button" class="btn-primary" data-expanded="false">
                        <span>View all research projects</span>
                        <i class="fas fa-chevron-down transition-transform" aria-hidden="true"></i>
                    </button>
                @else
                    <a href="{{ route('research.index') }}" class="btn-primary">
                        Explore all research projects
                        <i class="fas fa-arrow-right"></i>
            </a>
                @endif
        </div>
        @endif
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
        const stats = {
            counter1: {{ $stats['research_projects'] }},
            counter2: {{ $stats['published_research'] }},
            counter3: {{ $stats['research_labs'] }},
            counter4: {{ $stats['departments'] }},
        };

        setTimeout(() => {
            Object.entries(stats).forEach(([id, value], index) => {
                setTimeout(() => animateCounter(id, value), index * 200);
            });
        }, 400);

        animateOnScroll();
        initializeResearchToggle();
    });

    function animateCounter(elementId, targetValue, duration = 1800) {
        const element = document.getElementById(elementId);
        if (!element) return;

        let startValue = 0;
        const increment = targetValue / (duration / 16);

        const update = () => {
            startValue += increment;
            if (startValue < targetValue) {
                element.textContent = `${Math.floor(startValue).toLocaleString()}+`;
                requestAnimationFrame(update);
            } else {
                element.textContent = `${targetValue.toLocaleString()}+`;
            }
        };

        requestAnimationFrame(update);
    }

    function animateOnScroll() {
        document.querySelectorAll('.fade-up').forEach((element) => {
            const rect = element.getBoundingClientRect();
            if (rect.top < window.innerHeight - 120) {
                element.classList.add('show');
            }
        });
    }

    const searchInput = document.getElementById('searchInput');
    const departmentSelect = document.getElementById('departmentSelect');
    const researchTypeSelect = document.getElementById('researchTypeSelect');
    const searchForm = document.getElementById('searchForm');
    const sectionsToUpdate = ['activeFilters', 'featured-list', 'research-cards'];
    let searchTimeout;
    let activeRequestController = null;

    async function performSearch() {
        if (!searchForm) return;

        const formData = new FormData(searchForm);
        const params = new URLSearchParams(formData);
        const queryString = params.toString();
        const requestUrl = queryString ? `${searchForm.action}?${queryString}` : searchForm.action;

        searchForm.classList.add('pointer-events-none', 'opacity-90');

        if (activeRequestController) {
            activeRequestController.abort();
        }
        activeRequestController = new AbortController();

        try {
            const response = await fetch(requestUrl, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                },
                signal: activeRequestController.signal,
            });

            if (!response.ok) {
                throw new Error(`Request failed with status ${response.status}`);
            }

            const html = await response.text();
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');

            sectionsToUpdate.forEach((id) => {
                const current = document.getElementById(id);
                const updated = doc.getElementById(id);
                if (current && updated) {
                    current.innerHTML = updated.innerHTML;
                }
            });

            window.history.replaceState({}, '', requestUrl);
            animateOnScroll();
            initializeResearchToggle();
        } catch (error) {
            if (error.name !== 'AbortError') {
                console.error('AJAX search failed, falling back to full reload.', error);
                searchForm.submit();
            }
        } finally {
            if (searchInput) {
        searchInput.classList.remove('search-loading');
            }
            searchForm.classList.remove('pointer-events-none', 'opacity-90');
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', (event) => {
            const value = event.target.value.trim();
            clearTimeout(searchTimeout);
            searchInput.classList.remove('search-loading');

            if (value.length > 0 && value.length < 2) {
            return;
        }

            if (value.length >= 2) {
            searchInput.classList.add('search-loading');
        }

        searchTimeout = setTimeout(() => {
                if (value.length === 0 || value.length >= 2) {
                    performSearch();
            }
            }, 700);
    });
    }

    departmentSelect?.addEventListener('change', performSearch);
    researchTypeSelect?.addEventListener('change', performSearch);

    function clearSearch() {
        if (!searchInput) return;
        searchInput.value = '';
        performSearch();
    }

    function clearFilter(filterName) {
        if (filterName === 'department' && departmentSelect) {
            departmentSelect.value = 'all';
        }
        if (filterName === 'research_type' && researchTypeSelect) {
            researchTypeSelect.value = 'all';
        }
        performSearch();
    }

    function clearAllFilters() {
        if (searchInput) searchInput.value = '';
        if (departmentSelect) departmentSelect.value = 'all';
        if (researchTypeSelect) researchTypeSelect.value = 'all';
        performSearch();
    }

    function initializeResearchToggle() {
        const toggleButton = document.getElementById('toggleAllResearch');
        const extraCards = document.querySelectorAll('.extra-research-card');

        if (!toggleButton || extraCards.length === 0) {
            return;
        }

        if (toggleButton.dataset.bound === 'true') {
            return;
        }

        toggleButton.dataset.bound = 'true';
        toggleButton.setAttribute('data-expanded', 'false');

        toggleButton.addEventListener('click', () => {
            const isExpanded = toggleButton.getAttribute('data-expanded') === 'true';
            const icon = toggleButton.querySelector('i');
            const label = toggleButton.querySelector('span');

            extraCards.forEach(card => {
                card.classList.toggle('hidden', isExpanded);
            });

            toggleButton.setAttribute('data-expanded', (!isExpanded).toString());
            label.textContent = isExpanded ? 'View all research projects' : 'Show less';

            if (icon) {
                icon.classList.toggle('fa-chevron-down', isExpanded);
                icon.classList.toggle('fa-chevron-up', !isExpanded);
            }

            if (!isExpanded) {
                extraCards[0]?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
    }

    document.addEventListener('DOMContentLoaded', initializeResearchToggle);
</script>

@endsection
