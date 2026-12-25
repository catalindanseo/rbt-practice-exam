@props(['head', 'rows'])

{{-- The first cell of a row is its title. On a phone the other cells show the name of their column --}}
<table {{ $attributes->class('table') }}>
    <thead>
        <tr>
            @foreach($head as $label)
                <th scope="col">{{ $label }}</th>
            @endforeach
        </tr>
    </thead>

    <tbody>
        @foreach($rows as $row)
            <tr>
                @foreach($row as $index => $cell)
                    @if($index === 0)
                        <th scope="row">{{ $cell }}</th>
                    @else
                        <td @if(count($row) > 2) data-label="{{ $head[$index] }}" @endif>{{ $cell }}</td>
                    @endif
                @endforeach
            </tr>
        @endforeach
    </tbody>
</table>
