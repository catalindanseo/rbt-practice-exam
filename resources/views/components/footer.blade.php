<footer class="mt-10 bg-gray-900 px-4 py-8 text-center text-sm text-white space-y-4 print:hidden">
    <nav class="flex flex-wrap justify-center gap-x-5 gap-y-3" aria-label="Footer">
        @foreach($exams as $exam)
            <a href="{{ route('exam.show', $exam->slug) }}" class="underline">{{ $exam->title }}</a>
        @endforeach

        <a href="{{ route('flashcards') }}" class="underline">Flashcards</a>
        <a href="{{ route('about') }}" class="underline">About Us</a>
        <a href="{{ route('privacy') }}" class="underline">Privacy Policy</a>
    </nav>

    <p class="max-w-3xl mx-auto text-gray-300">
        This is an independent study website. It is not affiliated with, or endorsed by, the Behavior Analyst Certification Board (BACB). RBT® is a registered trademark of the BACB. All practice questions are unofficial.
    </p>

    <p>© RBT Practice {{ date('Y') }} - Exams. Implemented by <a href="https://websterit.ro" target="_blank" rel="noopener">Websterit</a>.</p>
</footer>
