<nav class="veena-breadcrumb" aria-label="Breadcrumb">
    <ol>
        <li><a href="{{ route('veena.home') }}">Home</a></li>
        @foreach ($items as $label => $url)
            <li aria-hidden="true">/</li>
            @if ($url)
                <li><a href="{{ $url }}">{{ $label }}</a></li>
            @else
                <li aria-current="page">{{ $label }}</li>
            @endif
        @endforeach
    </ol>
</nav>
