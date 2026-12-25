<footer class="band border-t border-line bg-surface-subtle py-10 print:hidden">
    <div class="flex items-center gap-2.5 text-lg font-extrabold tracking-tight">
        <x-logo class="w-9 h-9 flex-none" />

        {{ config('site.name') }}
    </div>

    <nav class="mt-5 flex flex-wrap gap-x-6 gap-y-1" aria-label="Footer">
        @foreach($exams as $exam)
            <a href="{{ route('exam.show', $exam->slug) }}" class="py-2 font-semibold hover:text-brand">{{ $exam->title }}</a>
        @endforeach

        <a href="{{ route('flashcards') }}" class="py-2 font-semibold hover:text-brand">Flashcards</a>
        <a href="{{ route('about') }}" class="py-2 font-semibold hover:text-brand">About Us</a>
        <a href="{{ route('privacy') }}" class="py-2 font-semibold hover:text-brand">Privacy Policy</a>
    </nav>

    <p class="mt-5 max-w-3xl text-small text-ink-muted">
        This is an independent study website. It is not affiliated with, or endorsed by, the Behavior Analyst Certification Board (BACB). Registered Behavior Technician® and RBT® are trademarks of the BACB. All practice questions are unofficial.
    </p>

    <p class="mt-3 text-small text-ink-muted">© {{ date('Y') }} {{ config('site.name') }}. Implemented by <a href="https://websterit.ro" target="_blank" rel="noopener" class="underline">Websterit</a>.</p>
</footer>
