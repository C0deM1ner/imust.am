{{-- Collaboration model cards (home + services). Expects $services, the services page content (one Nova tab per model).
     $compact (home) shows the tagline and button only, with a link to the full card on the services page. --}}
@php
    $compact ??= false;
    $packageIcons = ['start' => 'ph-rocket-launch', 'grow' => 'ph-trend-up', 'maintain' => 'ph-shield-check'];
@endphp
<div class="package-cards">
    @foreach (App\Nova\Templates\ServicesPage::PACKAGES as $key => $tier)
        @php($groups = $services->{"{$key}_groups"} ?? [])
        <article id="{{ $key }}" @class(['package-card', 'package-card-featured' => $key === 'grow']) data-fade data-glow style="--d:{{ $loop->index }}">
            <div class="package-card-body">
                <i class="ph-light {{ $packageIcons[$key] }} package-card-icon" aria-hidden="true"></i>
                <h3 class="package-card-name">I MUST {{ $tier }}</h3>
                <p class="package-card-label">{{ $services->{"{$key}_label"} ?? '' }}</p>
                <p class="package-card-summary">{{ $services->{"{$key}_summary"} ?? '' }}</p>
                @unless ($compact)
                    <p class="package-card-description">{{ $services->{"{$key}_description"} ?? '' }}</p>
                @endunless
                <div class="package-card-actions">
                    <a href="{{ route('contact', ['package' => $key]) }}" class="package-card-button">{{ ($services->{"{$key}_cta"} ?? null) ?: __('common.cta_discuss') }}</a>
                    @if ($compact)
                        <a href="{{ route('services') }}#{{ $key }}" class="package-card-details">{{ __('home.packages.details') }}</a>
                    @endif
                </div>
            </div>
            @unless ($compact)
                <div class="package-card-features">
                    <div class="package-card-groups">
                        @foreach ($groups as $group)
                            <div>
                                @if ($title = $group['attributes']['title'] ?? null)
                                    <p class="package-card-included">{{ $title }}</p>
                                @endif
                                <ul class="package-card-list">
                                    @foreach (lines($group['attributes']['features'] ?? '') as $feature)
                                        <li>
                                            <i class="ph-light ph-check" aria-hidden="true"></i>
                                            {{ $feature }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                    @if ($note = $services->{"{$key}_note"} ?? null)
                        <div class="package-card-note">
                            <i class="ph-light ph-info" aria-hidden="true"></i>
                            <p>{{ $note }}</p>
                        </div>
                    @endif
                </div>
            @endunless
        </article>
    @endforeach
</div>
