@extends('layouts.app')

<x-meta :page="$content" />

@section('content')
    <section class="blog-list">
        <div class="container">
            @include('partials.page-intro', ['eyebrow' => $content->hero_eyebrow, 'title' => $content->hero_title, 'lead' => $content->hero_lead])

            @if ($posts->isNotEmpty())
                <ul class="post-grid">
                    @foreach ($posts as $post)
                        <li data-fade style="--d:{{ $loop->index % 3 }}">
                            @include('blog.partials.card', ['post' => $post, 'featured' => false])
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>

    @include('partials.cta-band', ['title' => $content->cta_title, 'lead' => $content->cta_lead])
@endsection
