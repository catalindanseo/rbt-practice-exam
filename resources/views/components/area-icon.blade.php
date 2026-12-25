@props(['domain', 'small' => false])

<span data-area="{{ $domain->value }}" {{ $attributes->class(['area-icon', 'area-icon-small' => $small]) }} aria-hidden="true">
    @svg($domain->icon())
</span>
