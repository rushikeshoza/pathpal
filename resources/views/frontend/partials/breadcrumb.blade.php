@php declare(strict_types=1); @endphp
{{-- resources/views/frontend/partials/breadcrumb.blade.php --}}
<div class="breadcrumbs">
    <ul class="items">
        <li class="item">
            <a href="{{ route('frontend.dashboard') }}" title="Go to Dashboard"><i class="icon-Home"></i></a>
        </li>
        @isset($items)
            @foreach($items as $item)
                <li class="item">
                    @if($item['url'] ?? false)
                        <a href="{{ $item['url'] }}" title="{{ $item['label'] }}">{{ $item['label'] }}</a>
                    @else
                        <span>{{ $item['label'] }}</span>
                    @endif
                </li>
            @endforeach
        @endisset
    </ul>
</div>
