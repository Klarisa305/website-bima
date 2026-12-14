@extends('layouts.app')

@section('title', 'Kerja Sama - CV BIMA TECHNOLOGIES')

@section('body_class', 'page-kerjasama page-blue')

@section('content')
    <div class="page-header">
        <div class="page-header-copy">
            <span class="eyebrow">{{ $content['partner_header_eyebrow'] }}</span>
            <h1>
                @if (str_contains($content['partner_header_title'], $content['partner_header_highlight']))
                    {{ \Illuminate\Support\Str::before($content['partner_header_title'], $content['partner_header_highlight']) }}<span>{{ $content['partner_header_highlight'] }}</span>{{ \Illuminate\Support\Str::after($content['partner_header_title'], $content['partner_header_highlight']) }}
                @else
                    {{ $content['partner_header_title'] }}
                @endif
            </h1>
            <p>{{ $content['partner_header_description'] }}</p>
        </div>

        <figure class="page-header-media">
            <img src="{{ asset('image/partnership.jpg') }}" alt="Kolaborasi dan kerja sama CV Bima Technologies" loading="eager" decoding="async">
            <figcaption class="media-badge">
                <span class="pulse-dot" aria-hidden="true"></span>
                {{ $content['partner_header_highlight'] }}
            </figcaption>
        </figure>
    </div>

    <section class="section">
        <div class="partner-grid">
            @foreach ($partners as $partner)
                @php
                    $logoUrl = $partner->logo_path
                        ? (str_starts_with($partner->logo_path, 'image/')
                            ? asset($partner->logo_path)
                            : \Illuminate\Support\Facades\Storage::disk('public')->url($partner->logo_path))
                        : null;
                @endphp
                <article class="partner-card reveal" style="--reveal-delay: {{ min($loop->index, 6) * 50 }}ms">
                    @if ($logoUrl)
                        <div class="partner-logo">
                            <img class="partner-logo-img" src="{{ $logoUrl }}" alt="{{ $partner->name }}">
                        </div>
                    @endif
                    <h3>{{ $partner->name }}</h3>
                    @if ($partner->category)
                        <span>{{ $partner->category }}</span>
                    @endif
                    @if ($partner->description)
                        <p>{{ $partner->description }}</p>
                    @endif
                </article>
            @endforeach
        </div>
    </section>
@endsection
