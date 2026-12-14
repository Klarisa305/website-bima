@extends('layouts.app')

@section('title', 'Project - CV BIMA TECHNOLOGIES')

@section('body_class', 'page-project page-blue')

@section('content')
    @php
        $categoryLabels = [
            'web' => 'WEB & SISTEM',
            'digital' => 'DIGITAL SYSTEM',
            'monitoring' => 'SMART MONITORING',
            'support' => 'IT SUPPORT & INFRA',
        ];
    @endphp

    <div class="page-header">
        <div class="page-header-copy">
            <span class="eyebrow">{{ $content['project_header_eyebrow'] }}</span>
            <h1>
                @if (str_contains($content['project_header_title'], $content['project_header_highlight']))
                    {{ \Illuminate\Support\Str::before($content['project_header_title'], $content['project_header_highlight']) }}<span>{{ $content['project_header_highlight'] }}</span>{{ \Illuminate\Support\Str::after($content['project_header_title'], $content['project_header_highlight']) }}
                @else
                    {{ $content['project_header_title'] }}
                @endif
            </h1>
            <p>{{ $content['project_header_description'] }}</p>
        </div>

        <figure class="page-header-media">
            <img src="{{ asset('image/project-showcase.jpg') }}" alt="Tim developer CV Bima Technologies mengerjakan proyek" loading="eager" decoding="async">
            <figcaption class="media-badge">
                <span class="pulse-dot" aria-hidden="true"></span>
                {{ $content['project_header_highlight'] }}
            </figcaption>
        </figure>
    </div>

    <section class="section">
        <div class="project-filter reveal">
            <button type="button" class="filter-btn active" data-filter="all">{{ $content['project_filter_all'] }}</button>
            <button type="button" class="filter-btn" data-filter="web">{{ $content['project_filter_web'] }}</button>
            <button type="button" class="filter-btn" data-filter="digital">{{ $content['project_filter_digital'] }}</button>
            <button type="button" class="filter-btn" data-filter="monitoring">{{ $content['project_filter_monitoring'] }}</button>
            <button type="button" class="filter-btn" data-filter="support">{{ $content['project_filter_support'] }}</button>
        </div>

        <div class="project-grid">
            @foreach ($projects as $project)
                <article class="project-card reveal" data-category="{{ $project->category }}" style="--reveal-delay: {{ min($loop->index, 6) * 60 }}ms">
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
                </article>
            @endforeach
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const filterButtons = document.querySelectorAll('.filter-btn');
            const projectCards = document.querySelectorAll('.project-card');

            filterButtons.forEach((button) => {
                button.addEventListener('click', function () {
                    filterButtons.forEach((item) => item.classList.remove('active'));
                    this.classList.add('active');

                    const filter = this.getAttribute('data-filter');

                    projectCards.forEach((card) => {
                        const isVisible = filter === 'all' || card.getAttribute('data-category') === filter;
                        card.style.display = isVisible ? 'flex' : 'none';

                        if (isVisible) {
                            card.classList.add('is-visible');
                        }
                    });
                });
            });
        });
    </script>
@endpush
