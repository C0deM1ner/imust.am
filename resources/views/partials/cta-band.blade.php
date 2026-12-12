{{-- Closing call to action shared by the inner pages. Expects $title; $lead, $cta (button label) and $url are optional. --}}
<section class="cta-band">
    <div class="container">
        <div class="cta-band-panel" data-reveal>
            <div class="cta-band-grid">
                <div class="cta-band-text">
                    <h2 class="cta-band-title">{{ $title }}</h2>
                    @isset($lead)
                        <p class="cta-band-lead">{{ $lead }}</p>
                    @endisset
                </div>
                <div class="cta-band-action">
                    <a href="{{ $url ?? route('contact') }}" class="btn btn-dark">
                        {{ ($cta ?? null) ?: __('common.cta_discuss') }}
                        <i class="ph ph-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
