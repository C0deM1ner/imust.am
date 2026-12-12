@extends('layouts.app')

<x-meta :page="$service" :title="$service->name" :description="$service->summary" :schema="$schema" />

@section('content')
    <section class="service-page">
        <div class="container">
            @include('partials.page-intro', ['eyebrow' => $listing->hero_eyebrow, 'title' => $service->name, 'lead' => $service->summary])
        </div>
    </section>

    {{-- ─── Page text with a sticky contact card on desktop ─── --}}
    <section class="service-page-body">
        <div class="container service-page-grid">
            <article class="article-body">
                {{-- Written in Nova's CKEditor by admins. --}}
                {!! $service->body !!}
            </article>

            <aside class="service-page-aside">
                <div class="service-page-card">
                    <p class="service-page-card-title">{{ __('services.aside_title') }}</p>
                    <p class="service-page-card-text">{{ __('services.aside_text') }}</p>
                    <a href="{{ route('contact', ['service' => $service->slug]) }}" class="btn btn-primary w-full">
                        {{ $service->cta_label ?: __('common.cta_discuss') }}
                    </a>
                    <a href="{{ route('services') }}#catalogue" class="service-page-card-link">{{ __('services.back') }}</a>
                </div>
            </aside>
        </div>
    </section>

    {{-- ─── Other services that have their own page ─── --}}
    @if ($others->isNotEmpty())
        <section class="service-page-others">
            <div class="container">
                <h2 class="service-page-others-title" data-reveal>{{ __('services.other') }}</h2>
                <ul class="service-page-others-list" data-reveal style="--d:1">
                    @foreach ($others as $other)
                        <li>
                            <a href="{{ route('services.show', $other) }}" class="service-page-others-link">{{ $other->name }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    @include('partials.cta-band', [
        'title' => $listing->help_title,
        'lead' => $listing->help_lead,
        'cta' => $service->cta_label,
        'url' => route('contact', ['service' => $service->slug]),
    ])
@endsection
