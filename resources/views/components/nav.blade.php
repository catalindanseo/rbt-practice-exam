@php($links = [
    [route('home') . '#tests', 'Mock exam'],
    [route('home') . '#areas', 'Topics'],
    [route('study-guide'), 'Study guide'],
    [route('flashcards'), 'Flashcards'],
    [route('exam-guide'), 'Exam guide'],
])

<header class="band relative flex items-center justify-between gap-4 border-b border-line h-16 print:hidden">
    {{--- --- Logo --------------------------------------------------------------------------------------------------}}
    <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-lg font-extrabold tracking-tight">
        <x-logo class="w-9 h-9 flex-none" />

        {{ config('site.name') }}
    </a>

    @if($focus)
        <a href="{{ route('home') }}" class="btn btn-quiet -mr-3">Exit</a>
    @else
        {{--- --- Desktop menu --------------------------------------------------------------------------------------}}
        <nav class="hidden md:flex gap-5 lg:gap-7" aria-label="Main">
            @foreach($links as [$url, $label])
                <a href="{{ $url }}" class="py-2 font-semibold hover:text-brand">{{ $label }}</a>
            @endforeach
        </nav>

        {{--- --- Mobile menu ---------------------------------------------------------------------------------------}}
        <details id="mobile-menu" class="md:hidden">
            <summary class="flex items-center gap-2 list-none [&::-webkit-details-marker]:hidden cursor-pointer -mr-3 px-3 py-2.5 font-semibold">
                <x-heroicon-o-bars-3 class="w-6 h-6" aria-hidden="true" /> Menu
            </summary>

            <nav class="absolute inset-x-0 top-full z-20 border-b border-line bg-surface px-4 py-2 shadow-raised" aria-label="Main">
                @foreach($links as [$url, $label])
                    <a href="{{ $url }}" class="block py-3 text-lg font-semibold">{{ $label }}</a>
                @endforeach
            </nav>
        </details>

        <script>
            //close the mobile menu after a link to a section of the same page
            document.getElementById('mobile-menu').addEventListener('click', event => {
                if (event.target.closest('a')) event.currentTarget.open = false;
            });
        </script>
    @endif
</header>
