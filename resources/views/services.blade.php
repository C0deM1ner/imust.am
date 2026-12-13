@extends('layouts.app')

<x-meta :page="$content" :image="$content->hero_image" />

@section('content')
    {{-- ─── Hero: full-bleed photo, title top-left, model names across the bottom edge (each jumps to its card) ─── --}}
    <section class="page-hero page-hero-split">
        <x-cinema-media :src="img($content->hero_image)" variant="page" />

        <div class="container page-hero-top">
            <div class="max-w-5xl">
                <p class="eyebrow hero-enter">{{ $content->hero_eyebrow }}</p>
                <h1 class="hero-title hero-enter" style="--d:1">{{ $content->hero_title }}</h1>
                <p class="hero-lead hero-lead-narrow hero-enter" style="--d:2">{{ $content->hero_lead }}</p>
            </div>
        </div>

        <nav class="tier-words" aria-label="{{ $content->packages_title }}">
            @foreach (App\Nova\Templates\ServicesPage::PACKAGES as $key => $package)
                <a class="hero-enter" href="#{{ $key }}" style="--d:{{ 3 + $loop->index }}">
                    <span class="sr-only">I MUST </span>{{ $package }}
                </a>
            @endforeach
        </nav>
    </section>

    {{-- ─── Introduction ─── --}}
    @if ($content->intro_text)
        <section class="services-intro">
            <div class="container">
                <p class="services-intro-text" data-reveal>{{ $content->intro_text }}</p>
            </div>
        </section>
    @endif

    {{-- ─── Collaboration models ─── --}}
    <section class="services-packages">
        <div class="container">
            <div class="services-head" data-reveal>
                <h2 class="section-heading section-heading-xl">{{ $content->packages_title }}</h2>
                <p class="services-head-lead">{{ $content->packages_lead }}</p>
            </div>
            @include('partials.package-cards', ['services' => $content])
        </div>
    </section>

    {{-- ─── Service catalogue: the services with their own page link to it ─── --}}
    <section id="catalogue" class="services-catalogue">
        <div class="container">
            <div class="services-head" data-reveal>
                <h2 class="section-heading section-heading-xl">{{ $content->catalogue_title }}</h2>
                <p class="services-head-lead">{{ $content->catalogue_lead }}</p>
            </div>
            <ol class="service-grid">
                @foreach ($services as $service)
                    <li class="service-card" data-fade style="--d:{{ $loop->index % 3 }}">
                        <span class="service-card-number" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3 class="service-card-name">
                            @if ($service->hasPage())
                                <a href="{{ route('services.show', $service) }}" class="service-card-link">
                                    {{ $service->name }}
                                    <i class="ph ph-arrow-up-right" aria-hidden="true"></i>
                                </a>
                            @else
                                {{ $service->name }}
                            @endif
                        </h3>
                        <p class="service-card-text">{{ $service->summary }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- ─── Full-service engagement ─── --}}
    <section class="services-premium">
        <div class="container">
            <div class="services-premium-panel" data-reveal>
                <div class="services-premium-text">
                    <h2 class="section-heading">{{ $content->premium_title }}</h2>
                    <p class="services-premium-tagline">{{ $content->premium_tagline }}</p>
                    <p class="services-premium-body">{{ $content->premium_text }}</p>
                    <p class="services-premium-note">{{ $content->premium_note }}</p>
                    <a href="{{ route('contact', ['package' => 'full']) }}" class="btn btn-primary mt-32">
                        {{ $content->premium_cta ?: __('common.cta_discuss') }}
                        <i class="ph ph-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
                <div class="services-premium-components">
                    <p class="services-premium-label">{{ __('services.premium_includes') }}</p>
                    <ul class="services-premium-list">
                        @foreach ($services as $service)
                            <li>{{ $service->name }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- ─── How we work ─── --}}
    <section class="services-process">
        <div class="container">
            <h2 class="section-heading section-heading-xl" data-reveal>{{ $content->process_title }}</h2>
            @include('partials.process-steps', ['steps' => $content->process_steps])
        </div>
    </section>

    @include('partials.cta-band', ['title' => $content->help_title, 'lead' => $content->help_lead, 'cta' => $content->help_cta])
@endsection
