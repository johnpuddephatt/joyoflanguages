@php
    $embed_url = isset($attrs['src']) ? \App\Support\YouTube::embedUrl($attrs['src']) : null;
@endphp

@if ($embed_url)
    <figure class="{{ $class }}">
        <iframe class="block aspect-video w-full" src="{{ $embed_url }}" frameborder="0"
            allow="autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>

        @if (isset($content))
            @include('blocks.text', ['content' => $content])
        @endif
    </figure>
@else
    <!-- Video not found -->
@endif
