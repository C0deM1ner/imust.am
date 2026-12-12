{{-- Expects $steps: the services page's process_steps Flexible list. --}}
<ol class="process-steps">
    @foreach ($steps ?? [] as $step)
        <li class="process-step" data-fade style="--d:{{ $loop->index }}">
            <span class="process-step-number" aria-hidden="true">{{ $loop->iteration }}</span>
            <h3 class="process-step-title">{{ $step['attributes']['title'] }}</h3>
            <p class="process-step-text">{{ $step['attributes']['text'] ?? '' }}</p>
        </li>
    @endforeach
</ol>
