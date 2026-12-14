@extends('layouts.app')

@section('title', 'About - CV BIMA TECHNOLOGIES')

@section('body_class', 'page-about page-blue')

@section('content')
    @php
        $teamMembers = [];

        for ($index = 1; $index <= 7; $index++) {
            $teamMembers[] = [
                'name' => $content["team_{$index}_name"],
                'initials' => $content["team_{$index}_initials"],
                'role' => $content["team_{$index}_role"],
                'subrole' => $content["team_{$index}_subrole"] ?? null,
            ];
        }

        $director = $teamMembers[0];
        $supervisor = $teamMembers[1];
        $teamLeader = $teamMembers[2];
        $teamLeaderMembers = array_slice($teamMembers, 3, 3);
        $intern = $teamMembers[6];
    @endphp

    <div class="page-header">
        <div class="page-header-copy">
            <span class="eyebrow">{{ $content['about_header_eyebrow'] }}</span>
            <h1>
                @if (str_contains($content['about_header_title'], $content['about_header_highlight']))
                    {{ \Illuminate\Support\Str::before($content['about_header_title'], $content['about_header_highlight']) }}<span>{{ $content['about_header_highlight'] }}</span>{{ \Illuminate\Support\Str::after($content['about_header_title'], $content['about_header_highlight']) }}
                @else
                    {{ $content['about_header_title'] }}
                @endif
            </h1>
            <p>{{ $content['about_header_description'] }}</p>
        </div>

        <figure class="page-header-media">
            <img src="{{ asset('image/about-team.jpg') }}" alt="Tim CV Bima Technologies sedang berkolaborasi" loading="eager" decoding="async">
            <figcaption class="media-badge">
                <span class="pulse-dot" aria-hidden="true"></span>
                {{ $content['about_header_highlight'] }}
            </figcaption>
        </figure>
    </div>

    <section class="section">
        <div class="about-grid">
            <div class="reveal">
                <span class="eyebrow">{{ $content['about_profile_eyebrow'] }}</span>
                <h2>{{ $content['about_profile_title'] }}</h2>
                <p>{{ $content['about_profile_paragraph_1'] }}</p>
                <p>{{ $content['about_profile_paragraph_2'] }}</p>
            </div>

            <div class="about-highlight reveal" style="--reveal-delay: 120ms">
                “{{ $content['about_quote'] }}”
            </div>
        </div>
    </section>

    <div class="section-bg-soft" style="border-top:1px solid var(--rule); border-bottom:1px solid var(--rule);">
        <section class="section">
            <div class="section-header reveal">
                <span class="eyebrow">{{ $content['about_vision_eyebrow'] }}</span>
                <h2>
                    @if (str_contains($content['about_vision_title'], $content['about_vision_highlight']))
                        {{ \Illuminate\Support\Str::before($content['about_vision_title'], $content['about_vision_highlight']) }}<span>{{ $content['about_vision_highlight'] }}</span>{{ \Illuminate\Support\Str::after($content['about_vision_title'], $content['about_vision_highlight']) }}
                    @else
                        {{ $content['about_vision_title'] }}
                    @endif
                </h2>
            </div>

            <div class="vision-grid">
                <div class="vision-card reveal">
                    <h3>{{ $content['about_vision_heading'] }}</h3>
                    <p>{{ $content['about_vision_text'] }}</p>
                </div>

                <div class="vision-card reveal" style="--reveal-delay: 100ms">
                    <h3>{{ $content['about_mission_heading'] }}</h3>
                    <ul>
                        @for ($index = 1; $index <= 3; $index++)
                            <li>{{ $content["about_mission_{$index}"] }}</li>
                        @endfor
                    </ul>
                </div>
            </div>
        </section>
    </div>

    <section class="section">
        <div class="section-header centered reveal">
            <span class="eyebrow">{{ $content['about_team_eyebrow'] }}</span>
            <h2>
                @if (str_contains($content['about_team_title'], $content['about_team_highlight']))
                    {{ \Illuminate\Support\Str::before($content['about_team_title'], $content['about_team_highlight']) }}<span>{{ $content['about_team_highlight'] }}</span>{{ \Illuminate\Support\Str::after($content['about_team_title'], $content['about_team_highlight']) }}
                @else
                    {{ $content['about_team_title'] }}
                @endif
            </h2>
            <p>{{ $content['about_team_description'] }}</p>
        </div>

        <div class="org-scroll-hint">
            <span>&larr; {{ $content['about_team_scroll_hint'] }} &rarr;</span>
        </div>

        <div class="org-tree-wrapper reveal">
            <div class="org-tree">
                <ul>
                    <li>
                        <div class="person main-person">
                            <div class="avatar">{{ $director['initials'] }}</div>
                            <h3>{{ $director['name'] }}</h3>
                            <span class="role-badge">{{ $director['role'] }}</span>
                        </div>

                        <ul>
                            <li class="branch-leader">
                                <div class="person">
                                    <div class="avatar">{{ $supervisor['initials'] }}</div>
                                    <h3>{{ $supervisor['name'] }}</h3>
                                    <span class="role-badge">{{ $supervisor['role'] }}</span>
                                </div>

                                <ul>
                                    <li>
                                        <div class="person sub-person">
                                            <div class="avatar">{{ $intern['initials'] }}</div>
                                            <h3>{{ $intern['name'] }}</h3>
                                            <span class="role-badge">{{ $intern['role'] }}</span>
                                        </div>
                                    </li>
                                </ul>
                            </li>

                            <li class="branch-leader">
                                <div class="person leader-person">
                                    <div class="avatar">{{ $teamLeader['initials'] }}</div>
                                    <h3>{{ $teamLeader['name'] }}</h3>
                                    <span class="role-badge">{{ $teamLeader['role'] }}</span>
                                    <span class="role-sub">{{ $teamLeader['subrole'] }}</span>
                                </div>

                                <ul>
                                    @foreach ($teamLeaderMembers as $member)
                                        <li>
                                            <div class="person sub-person">
                                                <div class="avatar">{{ $member['initials'] }}</div>
                                                <h3>{{ $member['name'] }}</h3>
                                                <span class="role-badge">{{ $member['role'] }}</span>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </section>
@endsection
