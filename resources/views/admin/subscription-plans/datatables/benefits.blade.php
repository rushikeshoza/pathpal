@if (! empty($lines))
    <ul class="mb-0 ps-3">
        @foreach ($lines as $line)
            <li>{{ $line }}</li>
        @endforeach
    </ul>
@else
    <span class="text-muted">—</span>
@endif
