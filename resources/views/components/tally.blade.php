@props(['total', 'done' => null, 'special' => 0])

{{--
    Tally marks in groups of five, the way behavior is counted on a data sheet.
    done: number of filled marks, all by default. special: number of marks at the end in the accent colour.
--}}
@php($done ??= $total)

<div {{ $attributes->class('flex flex-wrap') }} aria-hidden="true">
    @foreach(array_chunk(range(1, $total), 5) as $group)
        <svg viewBox="0 0 46 40" class="tally-group" fill="none" stroke-width="4" stroke-linecap="round">
            @foreach($group as $position => $mark)
                <path d="{{ ['M8 5 7 35', 'M17 6 17 34', 'M26 4 27 35', 'M35 6 35 34', 'M2 29 43 11'][$position] }}"
                      stroke="{{ $mark > $total - $special ? 'var(--color-sun)' : 'currentColor' }}"
                      @if($mark > $done) opacity=".18" @endif
                />
            @endforeach
        </svg>
    @endforeach
</div>
