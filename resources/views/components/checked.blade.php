@props(['sources'])

@use('Illuminate\Support\Carbon')
@php($links = array_map(fn (string $source) => config('site.sources')[$source], $sources))

{{-- When and against which official documents the page was checked --}}
<p {{ $attributes->class('text-small text-ink-muted') }}>
    Checked on <time datetime="{{ config('site.checked_at') }}">{{ Carbon::parse(config('site.checked_at'))->format('F j, Y') }}</time> against:
    @foreach($links as [$name, $url])
        <a href="{{ $url }}" class="link" rel="noopener">{{ $name }}</a>{{ $loop->last ? '.' : ', ' }}
    @endforeach
    Rules can change, so check the BACB website before you apply.
</p>
