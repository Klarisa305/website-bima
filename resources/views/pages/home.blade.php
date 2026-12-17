@extends('layouts.app')

@section('title', 'Home - CV BIMA TECHNOLOGIES')

@section('body_class', 'page-home page-blue')

@section('content')
    @php
        $imageUrl = static fn (string $path): string => str_starts_with($path, 'image/')
            ? asset($path)
            : \Illuminate\Support\Facades\Storage::disk('public')->url($path);
        $heroStats = [];
        $achievementStats = [];
        $features = [];
        $services = [];
        $testimonials = [];
        $categoryLabels = [
            'web' => 'WEB & SISTEM',
            'digital' => 'DIGITAL SYSTEM',
            'monitoring' => 'SMART MONITORING',
            'support' => 'IT SUPPORT & INFRA',
        ];

        for ($index = 1; $index <= 4; $index++) {
            $heroStats[] = [
                'value' => $content["hero_stat_{$index}_value"],
                'label' => $content["hero_stat_{$index}_label"],
                'description' => $content["hero_stat_{$index}_description"],
            ];
            $achievementStats[] = [
                'value' => $content["achievement_{$index}_value"],
                'label' => $content["achievement_{$index}_label"],
                'description' => $content["achievement_{$index}_description"],
            ];
        }

        for ($index = 1; $index <= 3; $index++) {
            $features[] = [
                'number' => $content["feature_{$index}_number"],
                'title' => $content["feature_{$index}_title"],
                'description' => $content["feature_{$index}_description"],
            ];
            $testimonials[] = [
                'quote' => $content["testimonial_{$index}_quote"],
                'initials' => $content["testimonial_{$index}_initials"],
                'name' => $content["testimonial_{$index}_name"],
                'location' => $content["testimonial_{$index}_location"],
            ];
        }

        for ($index = 1; $index <= 6; $index++) {
            $services[] = [
                'title' => $content["service_{$index}_title"],
                'description' => $content["service_{$index}_description"],
                'bullets' => preg_split('/\R/', $content["service_{$index}_bullets"], -1, PREG_SPLIT_NO_EMPTY),
            ];
        }
    @endphp

    <div class="hero-region">
        <div class="hero-glow hero-glow--one" aria-hidden="true"></div>
        <div class="hero-glow hero-glow--two" aria-hidden="true"></div>

        <div class="hero">
            <div class="hero-topline">
                <span>{{ $content['hero_kicker_left'] }}</span>
                <span>{{ $content['hero_kicker_right'] }}</span>
            </div>

            <div class="hero-copy">
                <h1>
                    {{ $content['hero_title_line_1'] }}<br>
                    {{ $content['hero_title_line_2'] }} <span>{{ $content['hero_title_highlight'] }}</span><br>
                    {{ $content['hero_title_line_3'] }}
                </h1>

                <div class="hero-aside">
                    <p>{{ $content['hero_description'] }}</p>
                    <a href="{{ route('about') }}" class="pill-link">
                        {{ $content['hero_cta'] }}
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>

            <div class="hero-showcase reveal">
                <figure class="hero-photo hero-photo--main">
                    <img src="{{ $imageUrl($content['home_hero_image']) }}" alt="Tim CV Bima Technologies sedang berdiskusi" loading="eager" decoding="async">
                    <figcaption class="hero-photo-badge">
                        <span class="pulse-dot" aria-hidden="true"></span>
                        <span>
                            <strong>{{ $heroStats[0]['value'] }}</strong>
                            {{ $heroStats[0]['label'] }}
                        </span>
                    </figcaption>
                </figure>

                <div class="hero-showcase-side">
                    <figure class="hero-photo hero-photo--sm">
                        <img src="{{ $imageUrl($content['home_hero_team_image']) }}" alt="Kolaborasi developer mengerjakan proyek" loading="lazy" decoding="async">
                    </figure>
                    <figure class="hero-photo hero-photo--sm">
                        <img src="{{ $imageUrl($content['home_hero_dashboard_image']) }}" alt="Tampilan dashboard sistem informasi" loading="lazy" decoding="async">
                    </figure>
                </div>
            </div>

            <div class="hero-stats reveal" style="--reveal-delay: 120ms">
                @foreach ($heroStats as $stat)
                    <div class="hero-stat">
                        <div class="hero-stat-num">{{ $stat['value'] }}</div>
                        <div class="hero-stat-label">{{ $stat['label'] }}</div>
                        <div class="hero-stat-desc">{{ $stat['description'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <section class="logo-marquee-section">
        <div class="marquee-wrapper">
            <div class="marquee-track">
                @for ($group = 0; $group < 2; $group++)
                    <div class="marquee-group" @if ($group === 1) aria-hidden="true" @endif>
                        @foreach ($partners->filter(fn ($partner) => $partner->logo_path) as $partner)
                            @php
                                $logoUrl = str_starts_with($partner->logo_path, 'image/')
                                    ? asset($partner->logo_path)
                                    : \Illuminate\Support\Facades\Storage::disk('public')->url($partner->logo_path);
                            @endphp
                            <div class="logo-marquee-item">
                                <img src="{{ $logoUrl }}" alt="{{ $partner->name }}">
                            </div>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>
    </section>

    <section class="section">
        <div class="about-intro-grid">
            <div class="about-intro-label reveal">
                <span class="eyebrow">{{ $content['intro_eyebrow'] }}</span>
            </div>
            <div class="about-intro-content reveal" style="--reveal-delay: 80ms">
                <h2>
                    @if (str_contains($content['intro_title'], $content['intro_highlight']))
                        {{ \Illuminate\Support\Str::before($content['intro_title'], $content['intro_highlight']) }}<span>{{ $content['intro_highlight'] }}</span>{{ \Illuminate\Support\Str::after($content['intro_title'], $content['intro_highlight']) }}
                    @else
                        {{ $content['intro_title'] }}
                    @endif
                </h2>
                <p>{{ $content['intro_description'] }}</p>
                <a href="{{ route('about') }}" class="arrow-link">
                    {{ $content['intro_link'] }}
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </div>
            <figure class="about-intro-media reveal" style="--reveal-delay: 160ms">
                <img src="{{ $imageUrl($content['home_intro_image']) }}" alt="Suasana kantor dan kolaborasi tim CV Bima Technologies" loading="lazy" decoding="async">
                <figcaption class="media-badge">
                    <span class="pulse-dot" aria-hidden="true"></span>
                    {{ $content['feature_1_title'] }}
                </figcaption>
            </figure>
        </div>

        <div class="feature-grid">
            @foreach ($features as $feature)
                <div class="feature-card reveal" style="--reveal-delay: {{ $loop->index * 90 }}ms">
                    <div class="number">{{ $feature['number'] }}</div>
                    <h3>{{ $feature['title'] }}</h3>
                    <p>{{ $feature['description'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <div class="section-bg-soft" style="border-top:1px solid var(--rule); border-bottom:1px solid var(--rule);">
        <section class="section">
            <div class="section-header reveal">
                <span class="eyebrow">{{ $content['services_eyebrow'] }}</span>
                <h2>
                    {{ $content['services_title_line_1'] }}<br>
                    @if (str_contains($content['services_title_line_2'], $content['services_highlight']))
                        {{ \Illuminate\Support\Str::before($content['services_title_line_2'], $content['services_highlight']) }}<span>{{ $content['services_highlight'] }}</span>{{ \Illuminate\Support\Str::after($content['services_title_line_2'], $content['services_highlight']) }}
                    @else
                        {{ $content['services_title_line_2'] }}
                    @endif
                </h2>
                <p>{{ $content['services_description'] }}</p>
            </div>

            <div class="service-grid">
                @foreach ($services as $service)
                    <div class="service-card reveal" style="--reveal-delay: {{ $loop->index * 70 }}ms">
                        <h3>{{ $service['title'] }}</h3>
                        <p>{{ $service['description'] }}</p>
                        <ul class="service-list">
                            @foreach ($service['bullets'] as $bullet)
                                <li>{{ $bullet }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    <section class="section">
        <div class="section-header-row">
            <div class="section-header reveal">
                <span class="eyebrow">{{ $content['achievement_eyebrow'] }}</span>
                <h2>{{ $content['achievement_title_line_1'] }}<br><span>{{ $content['achievement_title_line_2'] }}</span></h2>
                <p>{{ $content['achievement_description'] }}</p>
            </div>
        </div>

        <div class="home-stat-grid">
            @foreach ($achievementStats as $stat)
                <div class="home-stat-card reveal" style="--reveal-delay: {{ $loop->index * 80 }}ms">
                    <div class="home-stat-number">{{ $stat['value'] }}</div>
                    <div class="home-stat-label">{{ $stat['label'] }}</div>
                    <div class="home-stat-desc">{{ $stat['description'] }}</div>
                </div>
            @endforeach
        </div>
    </section>

    <div class="section-bg-soft" style="border-top:1px solid var(--rule);">
        <section class="section">
            <div class="section-header-row">
                <div class="section-header reveal">
                    <span class="eyebrow">{{ $content['home_projects_eyebrow'] }}</span>
                    <h2>
                        @if (str_contains($content['home_projects_title'], $content['home_projects_highlight']))
                            {{ \Illuminate\Support\Str::before($content['home_projects_title'], $content['home_projects_highlight']) }}<span>{{ $content['home_projects_highlight'] }}</span>{{ \Illuminate\Support\Str::after($content['home_projects_title'], $content['home_projects_highlight']) }}
                        @else
                            {{ $content['home_projects_title'] }}
                        @endif
                    </h2>
                    <p>{{ $content['home_projects_description'] }}</p>
                </div>
                <a href="{{ route('project') }}" class="arrow-link">
                    {{ $content['home_projects_link'] }}
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </div>

            <div class="project-grid">
                @foreach ($projects as $project)
                    <div class="project-card reveal" style="--reveal-delay: {{ $loop->index * 80 }}ms">
                        @if ($project->image_path)
                            <img class="project-card-image" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($project->image_path) }}" alt="{{ $project->title }}">
                        @endif
                        <span class="project-tag">{{ $categoryLabels[$project->category] ?? strtoupper($project->category) }}</span>
                        <h3>{{ $project->title }}</h3>
                        <p>{{ $project->description }}</p>
                        <div class="project-meta">
                            <span>{{ $project->client }}</span>
                            <span>{{ $project->year }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    <section class="section">
        <div class="section-header centered reveal">
            <span class="eyebrow">{{ $content['testimonials_eyebrow'] }}</span>
            <h2>
                @if (str_contains($content['testimonials_title'], $content['testimonials_highlight']))
                    {{ \Illuminate\Support\Str::before($content['testimonials_title'], $content['testimonials_highlight']) }}<span>{{ $content['testimonials_highlight'] }}</span>{{ \Illuminate\Support\Str::after($content['testimonials_title'], $content['testimonials_highlight']) }}
                @else
                    {{ $content['testimonials_title'] }}
                @endif
            </h2>
            <p>{{ $content['testimonials_description'] }}</p>
        </div>

        <div class="testi-grid">
            @foreach ($testimonials as $testimonial)
                <div class="testi-card reveal" style="--reveal-delay: {{ $loop->index * 80 }}ms">
                    <div class="testi-stars">★★★★★</div>
                    <p>"{{ $testimonial['quote'] }}"</p>
                    <div class="testi-author">
                        <div class="testi-avatar">{{ $testimonial['initials'] }}</div>
                        <div>
                            <strong>{{ $testimonial['name'] }}</strong>
                            <span>{{ $testimonial['location'] }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
