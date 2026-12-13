{{-- Page title block without a hero photo (blog, portfolio). Expects $eyebrow, $title and $lead. --}}
<div class="page-intro">
    <p class="eyebrow hero-enter">{{ $eyebrow }}</p>
    <h1 class="hero-title page-intro-title hero-enter" style="--d:1">{{ $title }}</h1>
    @if ($lead)
        <p class="hero-lead hero-enter" style="--d:2">{{ $lead }}</p>
    @endif
</div>
