@extends('layouts.app')

@php
    $roleIcons = ['ph-megaphone', 'ph-code', 'ph-film-slate'];
    $terms = lines($content->equation_terms ?? '');
@endphp

<x-meta :page="$content" :image="$content->hero_image" />

@section('content')
    {{-- ─── Hero: full-bleed photo, statement and the "Strategy + Technology + Content = I MUST" line across the bottom ─── --}}
    <section class="page-hero">
        <x-cinema-media :src="img($content->hero_image)" :alt="$content->hero_image_alt" />

        <div class="container about-hero-content">
            <p class="eyebrow" data-reveal>{{ $content->hero_eyebrow }}</p>
            <h1 class="hero-title max-w-5xl" data-reveal style="--d:1">
                {{ $content->hero_title }}
            </h1>
            <p class="hero-lead" data-reveal style="--d:2">{{ $content->hero_lead }}</p>

            @if ($terms)
                <div class="about-equation">
                    <p class="about-equation-line">
                        @foreach ($terms as $term)
                            <a href="#team" class="about-equation-term" data-reveal style="--d:{{ 3 + $loop->index }}">{{ $term }}</a>
                            <span class="text-primary" aria-hidden="true">{{ $loop->last ? '=' : '+' }}</span>
                        @endforeach
                        <span class="about-equation-result" data-reveal style="--d:6">I&nbsp;MUST</span>
                    </p>
                </div>
            @endif
        </div>
    </section>

    {{-- ─── Approach: statement left, what we bring together right ─── --}}
    <section class="about-structure">
        <div class="container about-structure-grid">
            <div class="about-structure-intro" data-reveal>
                <h2 class="section-heading">{{ $content->structure_title }}</h2>
                @foreach (lines($content->structure_lead) as $paragraph)
                    <p class="about-structure-lead">{{ $paragraph }}</p>
                @endforeach
            </div>
            <ul class="about-roles">
                @foreach (array_column($content->structure_roles ?? [], 'attributes') as $role)
                    <li class="about-role" data-reveal style="--d:{{ $loop->index }}">
                        <i class="ph-light {{ $roleIcons[$loop->index] ?? 'ph-user' }} about-role-icon" aria-hidden="true"></i>
                        <div>
                            <h3 class="about-role-title">{{ $role['title'] }}</h3>
                            <p class="about-role-text">{{ $role['text'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ─── Why I MUST ─── --}}
    @if ($content->why_title)
        <section class="about-why">
            <div class="container about-why-grid">
                <h2 class="about-why-title" data-reveal>{{ $content->why_title }}</h2>
                <div class="about-why-body" data-reveal style="--d:1">
                    <p class="about-why-text">{{ $content->why_text }}</p>
                    <div class="about-why-actions">
                        <a href="#team" class="btn btn-glass">{{ __('about.why.cta_team') }}</a>
                        <a href="{{ route('contact') }}" class="btn btn-primary">
                            {{ __('common.cta_discuss') }}
                            <i class="ph ph-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- ─── Team: photo cards, the description slides up on hover (always visible on touch / small screens) ─── --}}
    @if ($team->isNotEmpty())
        <section id="team" class="about-founders">
            <div class="container">
                <div class="about-founders-head" data-reveal>
                    <p class="eyebrow">{{ $content->founders_eyebrow }}</p>
                    <h2 class="section-heading section-heading-xl mt-16">{{ $content->founders_title }}</h2>
                    @if ($content->founders_lead ?? null)
                        <p class="about-founders-lead">{{ $content->founders_lead }}</p>
                    @endif
                </div>

                <ul class="about-founders-grid">
                    @foreach ($team as $member)
                        <li class="photo-card founder-card" tabindex="0" data-reveal style="--d:{{ $loop->index % 4 }}">
                            @if ($photo = img($member->photo))
                                <img src="{{ $photo }}" width="765" height="1024" loading="lazy" alt="{{ $member->name }}" class="photo-card-img">
                            @else
                                <span class="founder-card-initials" aria-hidden="true">{{ $member->initials() }}</span>
                            @endif
                            <div class="photo-card-shade" aria-hidden="true"></div>

                            <h3 class="founder-card-name">{{ $member->name }}</h3>
                            <p class="founder-card-position">{{ $member->headline }}</p>
                            @if ($member->bio)
                                <div class="founder-bio">
                                    @foreach (lines($member->bio) as $paragraph)
                                        <p class="founder-bio-text">{{ $paragraph }}</p>
                                    @endforeach
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    {{-- ─── External specialists: text, plus optional photo cards in the same style ─── --}}
    <section class="about-network">
        <div class="container">
            <div class="section-head about-network-head" data-reveal>
                <h2 class="about-network-title">{{ $content->network_title }}</h2>
                <p class="about-network-lead">{{ $content->network_lead }}</p>
            </div>
            @if ($people = array_column($content->network_people ?? [], 'attributes'))
                <ul class="about-network-grid">
                    @foreach ($people as $person)
                        <li data-reveal style="--d:{{ $loop->index }}">
                            <a href="{{ $person['link'] ?? '#' ?: '#' }}" class="photo-card network-card">
                                @if ($photo = img($person['photo'] ?? null))
                                    <img src="{{ $photo }}" width="1024" height="1024" loading="lazy" alt="" class="photo-card-img">
                                @endif
                                <div class="photo-card-shade" aria-hidden="true"></div>
                                <p class="network-card-name">{{ $person['name'] }}</p>
                                <p class="network-card-role">{{ $person['role'] }}</p>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>

    {{-- ─── Projects: Swiper slider (components/gallery.js), only when projects are published ─── --}}
    @if ($projects->isNotEmpty())
        <section class="about-projects" data-gallery>
            <div class="container section-head" data-reveal>
                <div>
                    <h2 class="section-heading section-heading-xl">{{ $content->projects_title }}</h2>
                    <p class="about-projects-lead">{{ $content->projects_lead }}</p>
                </div>
                <div class="gallery-arrows">
                    <button type="button" data-gallery-prev class="glass-pill gallery-arrow" aria-label="{{ __('about.projects.prev') }}">
                        <i class="ph ph-arrow-left" aria-hidden="true"></i>
                    </button>
                    <button type="button" data-gallery-next class="glass-pill gallery-arrow" aria-label="{{ __('about.projects.next') }}">
                        <i class="ph ph-arrow-right" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <div class="container">
                <div class="swiper" data-gallery-swiper>
                    <ul class="swiper-wrapper">
                        @foreach ($projects as $project)
                            <li class="swiper-slide project-slide" data-reveal style="--d:{{ min($loop->index, 3) }}">
                                <a href="{{ route('portfolio.show', $project) }}" class="photo-card project-card">
                                    <img src="{{ img($project->cover) }}" width="1024" height="687" loading="lazy" alt="" class="photo-card-img">
                                    <div class="photo-card-shade" aria-hidden="true"></div>
                                    <p class="project-card-category">{{ $project->tags->first()?->name }}</p>
                                    <p class="project-card-title">
                                        {{ $project->title }}
                                        <i class="ph ph-arrow-up-right" aria-hidden="true"></i>
                                    </p>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </section>
    @endif

    @include('partials.cta-band', ['title' => $content->cta_title])
@endsection
