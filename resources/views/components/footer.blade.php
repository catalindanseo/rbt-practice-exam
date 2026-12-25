@use('App\Enums\ExamDomain')
@php($groups = [
    'Practice' => [
        ...$exams->map(fn ($exam) => [route('exam.show', $exam->slug), $exam->title]),
        [route('home') . '#areas', 'Practice by topic'],
        [route('flashcards'), 'RBT flashcards'],
    ],
    'Study guide' => array_map(fn (ExamDomain $domain) => [route('study-guide.area', $domain), $domain->getLabel()], ExamDomain::cases()),
    'The exam' => [
        [route('exam-guide'), 'RBT exam guide'],
        [route('career'), 'How to become an RBT'],
    ],
    'Website' => [
        [route('about'), 'About us'],
        [route('privacy'), 'Privacy policy'],
    ],
])

<footer class="band border-t border-line bg-surface-subtle py-10 lg:py-14 print:hidden">
    <div class="flex items-center gap-2.5 text-lg font-extrabold tracking-tight">
        <x-logo class="w-9 h-9 flex-none" />

        {{ config('site.name') }}
    </div>

    <nav class="mt-7 grid gap-x-8 gap-y-7 sm:grid-cols-2 lg:grid-cols-4" aria-label="Footer">
        @foreach($groups as $heading => $links)
            <div>
                <p class="text-small font-semibold text-ink-muted">{{ $heading }}</p>

                <ul class="mt-1">
                    @foreach($links as [$url, $label])
                        <li><a href="{{ $url }}" class="block py-1.5 font-semibold hover:text-brand">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </nav>

    <p class="mt-9 max-w-3xl text-small text-ink-muted">
        This is an independent study website. It is not affiliated with, or endorsed by, the Behavior Analyst Certification Board (BACB). Registered Behavior Technician® and RBT® are trademarks of the BACB. All practice questions are unofficial.
    </p>

    <p class="mt-3 text-small text-ink-muted">© {{ date('Y') }} {{ config('site.name') }}. Implemented by <a href="https://websterit.ro" target="_blank" rel="noopener" class="underline">Websterit</a>.</p>
</footer>
