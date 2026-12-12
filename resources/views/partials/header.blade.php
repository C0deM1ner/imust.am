@php
    // [url, label, active]. Team is a section of the about page, so it is never marked as the current page.
    $current = Route::currentBaseName();
    $navLinks = [
        [route('home'), __('common.nav.home'), $current === 'home'],
        [route('about'), __('common.nav.about'), $current === 'about'],
        [route('services'), __('common.nav.services'), Str::is('services*', $current)],
        [route('portfolio.index'), __('common.nav.portfolio'), Str::is('portfolio.*', $current)],
        [route('blog.index'), __('common.nav.blog'), Str::is('blog.*', $current)],
    ];
@endphp

{{-- ─── Header: transparent over the page top, glass once the page scrolls ─── --}}
<header data-header class="site-header">
    <div class="site-header-bar">
        <x-logo />

        <nav class="site-nav" aria-label="Main">
            @foreach ($navLinks as [$url, $label, $active])
                <a href="{{ $url }}" class="site-nav-link" @if ($active) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>

        <div class="site-header-actions">
            @include('partials.language-switcher', ['class' => 'hidden lg:block'])
            <a href="{{ route('contact') }}" class="btn btn-light site-header-cta">{{ __('common.cta_contact') }}</a>

            <button type="button" data-menu-open aria-expanded="false" aria-controls="mobile-menu" class="site-header-burger">
                <span class="sr-only">{{ __('common.toggle_menu') }}</span>
                <i class="ph ph-list" aria-hidden="true"></i>
            </button>
        </div>
    </div>
</header>

{{-- ─── Mobile menu: full-screen overlay (same approach as the Sep project) ─── --}}
<div id="mobile-menu" data-menu role="dialog" aria-modal="true" aria-label="{{ __('common.toggle_menu') }}" class="mobile-menu">
    <div class="mobile-menu-top">
        <div class="mobile-menu-bar">
            <x-logo />
            <button type="button" data-menu-close class="mobile-menu-close">
                <span class="sr-only">{{ __('common.close_menu') }}</span>
                <i class="ph ph-x" aria-hidden="true"></i>
            </button>
        </div>
    </div>

    <nav class="mobile-menu-nav" aria-label="Mobile">
        @foreach ($navLinks as [$url, $label, $active])
            <a href="{{ $url }}" class="mobile-menu-link" style="--i:{{ $loop->index }}" @if ($active) aria-current="page" @endif>
                <span>{{ $label }}</span>
                <i class="ph ph-arrow-right" aria-hidden="true"></i>
            </a>
        @endforeach
    </nav>

    <div class="mobile-menu-footer">
        <a href="{{ route('contact') }}" class="btn btn-light w-full">{{ __('common.cta_contact') }}</a>
        @include('partials.language-switcher', ['class' => 'justify-center', 'inline' => true])
    </div>
</div>
