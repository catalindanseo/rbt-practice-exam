@php($links = [
    [route('home') . '#tests', 'Mock exam'],
    [route('home') . '#areas', 'Content areas'],
    [route('flashcards'), 'Flashcards'],
    [route('home') . '#faq', 'Exam FAQ'],
])

<header class="band relative flex items-center justify-between gap-4 bg-sun h-16 print:hidden">
    {{--- --- Logo --------------------------------------------------------------------------------------------------}}
    <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-display font-bold text-xl">
        <x-logo class="w-9 h-9 flex-none" />

        {{ config('site.name') }}
    </a>

    {{--- --- Desktop menu ------------------------------------------------------------------------------------------}}
    <nav class="hidden md:flex gap-7" aria-label="Main">
        @foreach($links as [$url, $label])
            <a href="{{ $url }}" class="py-2 font-semibold underline-offset-4 decoration-2 hover:underline">{{ $label }}</a>
        @endforeach
    </nav>

    {{--- --- Mobile menu -------------------------------------------------------------------------------------------}}
    <details id="mobile-menu" class="md:hidden">
        <summary class="list-none [&::-webkit-details-marker]:hidden cursor-pointer -mr-3 px-3 py-2.5 font-semibold">Menu</summary>

        <nav class="absolute inset-x-0 top-full z-20 bg-ink text-white on-dark px-4 py-3" aria-label="Main">
            @foreach($links as [$url, $label])
                <a href="{{ $url }}" class="block py-3 text-lg font-semibold">{{ $label }}</a>
            @endforeach
        </nav>
    </details>
</header>

<script>
    //close the mobile menu after a link to a section of the same page
    document.getElementById('mobile-menu').addEventListener('click', event => {
        if (event.target.closest('a')) event.currentTarget.open = false;
    });
</script>
