@extends('layouts.app')

<x-meta :page="$content" :title="__('common.meta_title')" />

@section('content')
    {{-- ─── Hero: centered message over a glowing horizon ─── --}}
    <section class="home-hero">
        <div class="container home-hero-content">
            <a href="{{ route('services') }}" class="home-hero-badge" data-reveal>
                <span class="home-hero-badge-chip">{{ __('home.hero.badge') }}</span>
                <span>{{ implode(' · ', App\Nova\Templates\ServicesPage::PACKAGES) }}</span>
                <i class="ph ph-caret-right" aria-hidden="true"></i>
            </a>

            <h1 class="hero-title home-hero-title" data-reveal style="--d:1">{{ $content->hero_subtitle }}</h1>

            @if ($content->hero_lead)
                <p class="hero-lead home-hero-lead" data-reveal style="--d:2">{{ $content->hero_lead }}</p>
            @endif

            <div class="home-hero-actions" data-reveal style="--d:3">
                <a href="{{ route('services') }}" class="btn btn-glass">{{ __('common.cta_services') }}</a>
                <a href="{{ route('contact') }}" class="btn btn-primary">
                    {{ __('common.cta_discuss') }}
                    <i class="ph ph-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>

        <div class="container horizon-stage home-hero-stage" data-reveal data-horizon style="--d:4">
            <div class="horizon" data-horizon-arc aria-hidden="true"></div>
        </div>
    </section>

    {{-- ─── Disciplines: strategy, technology and content, each with its services ─── --}}
    @php($disciplineIcons = ['strategy' => 'ph-megaphone', 'technology' => 'ph-code', 'content' => 'ph-film-slate'])
    <section class="home-disciplines">
        <div class="container">
            <div class="home-disciplines-head">
                <h2 class="section-heading section-heading-xl home-disciplines-title" data-reveal>{{ $content->team_title }}</h2>
                <div class="home-disciplines-aside" data-reveal style="--d:1">
                    <p class="home-disciplines-lead">{{ $content->team_lead }}</p>
                    <a href="{{ route('services') }}#catalogue" class="link-arrow mt-20">{{ __('services.back') }} <i class="ph ph-arrow-right" aria-hidden="true"></i></a>
                </div>
            </div>

            <div class="home-disciplines-grid">
                @foreach ($content->team_roles ?? [] as $discipline)
                    @php($discipline = $discipline['attributes'])
                    <article class="discipline-card" data-fade style="--d:{{ $loop->index }}">
                        <span class="discipline-card-icon" aria-hidden="true">
                            <i class="ph-light {{ $disciplineIcons[$discipline['discipline'] ?? ''] ?? 'ph-sparkle' }}"></i>
                        </span>
                        <h3 class="discipline-card-title">{{ $discipline['title'] }}</h3>
                        <p class="discipline-card-text">{{ $discipline['text'] ?? '' }}</p>

                        <ul class="discipline-card-services">
                            @foreach ($catalogue->where('discipline', $discipline['discipline'] ?? null) as $service)
                                <li>
                                    <a href="{{ $service->hasPage() ? route('services.show', $service) : route('services').'#catalogue' }}" class="discipline-card-service">
                                        {{ $service->name }}
                                        <i class="ph ph-arrow-up-right" aria-hidden="true"></i>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ─── Collaboration models: short cards (full versions on the services page) ─── --}}
    <section class="home-packages">
        <div class="container">
            <div class="section-head home-packages-head" data-reveal>
                <h2 class="section-heading section-heading-xl">{{ $content->packages_title }}</h2>
                <a href="{{ route('services') }}" class="btn btn-glass w-fit">{{ __('common.cta_services') }} <i class="ph ph-arrow-right" aria-hidden="true"></i></a>
            </div>

            @include('partials.package-cards', ['services' => $services, 'compact' => true])
        </div>
    </section>

    {{-- ─── How we work: the four steps from the services page ─── --}}
    <section class="home-process">
        <div class="container">
            <h2 class="section-heading section-heading-xl" data-reveal>{{ $services->process_title }}</h2>
            @include('partials.process-steps', ['steps' => $services->process_steps])
        </div>
    </section>

    {{-- ─── I MUST Talks: full-bleed image, title word across the bottom edge (echoes the hero) ─── --}}
    <section class="home-studio">
        <img src="{{ img($content->studio_image) }}" width="1024" height="572" loading="lazy" alt="{{ $content->studio_image_alt }}" class="home-studio-img">
        <div class="home-studio-shade" aria-hidden="true"></div>

        <div class="container home-studio-content">
            <div class="home-studio-text" data-reveal>
                <h2 class="section-heading">{{ $content->studio_title }}</h2>
                <p class="home-studio-lead">{{ $content->studio_lead }}</p>
                <a href="{{ route('services.show', 'i-must-talks') }}" class="btn btn-glass mt-28">{{ __('home.studio.link') }} <i class="ph ph-arrow-right" aria-hidden="true"></i></a>
            </div>
        </div>

        <p class="talks-word" aria-hidden="true" data-reveal>Talks</p>
    </section>

    {{-- ─── Latest articles ─── --}}
    @if ($posts->isNotEmpty())
        <section class="home-blog">
            <div class="container">
                <div class="section-head" data-reveal>
                    <h2 class="section-heading section-heading-xl">{{ $content->blog_title }}</h2>
                    <a href="{{ route('blog.index') }}" class="btn btn-glass w-fit">{{ __('home.blog.all') }} <i class="ph ph-arrow-right" aria-hidden="true"></i></a>
                </div>
                <ul class="post-grid">
                    @foreach ($posts as $post)
                        <li data-fade style="--d:{{ $loop->index }}">
                            @include('blog.partials.card', ['post' => $post])
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    {{-- ─── FAQ: heading left, questions open in place on the right ─── --}}
    @if (! empty($content->faq_items))
        <section class="home-faq">
            <div class="container home-faq-grid">
                <h2 class="section-heading home-faq-title" data-reveal>{{ $content->faq_title }}</h2>
                <div class="home-faq-list" data-reveal style="--d:1">
                    @foreach ($content->faq_items as $item)
                        @php($item = $item['attributes'])
                        <details class="home-faq-item">
                            <summary class="home-faq-question">
                                {{ $item['question'] }}
                                <i class="ph ph-plus" aria-hidden="true"></i>
                            </summary>
                            <p class="home-faq-answer">{{ $item['answer'] }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ─── Closing call to action: large type ─── --}}
    <section class="home-cta">
        <div class="container home-cta-inner">
            <h2 class="home-cta-title" data-reveal>
                {{ $content->cta_title }}
            </h2>
            <div class="home-cta-row" data-reveal style="--d:1">
                <p class="home-cta-lead">{{ $content->cta_lead }}</p>
                <a href="{{ route('contact') }}" class="btn btn-primary btn-lg w-fit">
                    {{ __('common.cta_discuss') }}
                    <i class="ph ph-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>
        <div class="horizon-stage home-cta-stage" aria-hidden="true">
            <div class="horizon horizon-faint"></div>
        </div>
    </section>
@endsection
