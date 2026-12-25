@php
    $title = 'RBT Practice Exam - Free Practice Questions';
    $description = 'Free RBT practice exam for 2026: an 85-question timed mock exam, practice by content area, flashcards and explanations. No account needed.';
@endphp

<x-layout :title="$title" :description="$description" :exams="$exams" livewire>
    @php($mockExam = $exams->firstWhere('duration_minutes', '!=', null))

    <div class="md:text-center">
        <h1 class="text-4xl font-bold md:text-5xl">RBT Practice Exam</h1>

        <p class="mt-4 text-lg text-gray-700 max-w-2xl mx-auto">
            Free practice for the 2026 Registered Behavior Technician (RBT) exam. Every answer is explained, and you don't need an account.
        </p>

        <div class="mt-6 flex flex-col gap-3 sm:flex-row md:justify-center">
            @if($mockExam)
                <a href="{{ route('exam.show', $mockExam->slug) }}" class="bg-blue-600 hover:bg-blue-700 text-white text-center font-medium rounded-full px-7 py-3.5">
                    Take the {{ $mockExam->questions_count }}-question mock exam
                </a>
            @endif

            <a href="#areas" class="border border-gray-400 hover:bg-gray-50 text-center rounded-full px-7 py-3.5">Practice by content area</a>
        </div>
    </div>

    {{--- --- Quick practice: the first question is already on the page ---------------------------------------------}}
    @if($exams->sum('questions_count'))
        <section class="mt-10 rounded-2xl border border-gray-200 p-4 md:p-8" aria-labelledby="quick-practice">
            <h2 id="quick-practice" class="text-xl font-medium">Quick practice</h2>

            <livewire:questions />
        </section>
    @endif

    {{--- --- Practice tests ----------------------------------------------------------------------------------------}}
    <h2 id="tests" class="mt-14 text-3xl font-medium scroll-mt-6">Free RBT practice tests</h2>

    <div class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
        @foreach($exams->sortByDesc('duration_minutes') as $exam)
            <a href="{{ route('exam.show', $exam->slug) }}" class="block rounded-xl border-2 p-5 hover:border-blue-600 {{ $exam->duration_minutes ? 'border-blue-300 bg-blue-50' : 'border-gray-200' }}">
                <span class="block text-xl font-medium text-blue-700">{{ $exam->title }}</span>

                <span class="block mt-2 text-gray-700">
                    {{ $exam->questions_count }} {{ Str::plural('question', $exam->questions_count) }}, {{ $exam->duration_minutes ? $exam->duration_minutes . '-minute timer, score at the end' : 'answers explained as you go' }}
                </span>
            </a>
        @endforeach
    </div>

    {{--- --- Content areas ---------------------------------------------------------------------------------}}
    <h2 id="areas" class="mt-14 text-3xl font-medium scroll-mt-6">What is on the RBT exam?</h2>

    <p class="mt-6 text-lg text-gray-700">
        The exam has 85 multiple-choice questions with four answer choices, and you have 90 minutes. 75 questions are scored. The other 10 are being tried out for future exams and do not count. The scored questions come from six content areas:
    </p>

    <ul class="mt-6 grid gap-4 md:grid-cols-2">
        @foreach(App\Enums\ExamDomain::cases() as $domain)
            <li class="flex flex-col rounded-xl border border-gray-200 p-5">
                <h3 class="text-lg font-medium">{{ $domain->getLabel() }} – {{ $domain->officialQuestions() }} questions</h3>

                <p class="mt-1 text-gray-700">{{ $domain->description() }}</p>

                @if(in_array($domain, $practiceDomains, true))
                    <a href="{{ route('practice.domain', $domain) }}" class="mt-auto pt-3 text-blue-700 underline">Practice {{ $domain->getLabel() }}</a>
                @endif
            </li>
        @endforeach
    </ul>

    <p class="mt-6 text-lg text-gray-700">
        Learn the key terms with our free <a href="{{ route('flashcards') }}" class="text-blue-700 underline">RBT flashcards</a>.
    </p>

    {{--- --- 2027 changes ----------------------------------------------------------------------------------}}
    <h2 class="mt-14 text-3xl font-medium">What changes in 2027?</h2>

    <p class="mt-6 text-lg text-gray-700">
        From January 1, 2027, RBTs renew their certification every two years instead of every year. They need 12 professional development units in each two-year cycle. Supervision and ethics requirements still apply. From the same date, residents of Australia can no longer apply for BACB certification.
    </p>

    {{--- --- FAQ -------------------------------------------------------------------------------------------}}
    <h2 id="faq" class="mt-14 text-3xl font-medium scroll-mt-6">RBT exam FAQ</h2>

    <div class="mt-6 space-y-6 text-lg text-gray-700">
        <div>
            <h3 class="font-medium text-gray-900">What score do I need to pass?</h3>
            <p class="mt-1">The result is pass or fail. The BACB sets the passing score with a panel of experts and does not publish a percentage.</p>
        </div>

        <div>
            <h3 class="font-medium text-gray-900">How much does the exam cost?</h3>
            <p class="mt-1">The BACB application costs $65 and the Pearson VUE exam appointment costs $45.</p>
        </div>

        <div>
            <h3 class="font-medium text-gray-900">Who can take the exam?</h3>
            <p class="mt-1">You must be at least 18, have a high school diploma or equivalent, pass a background check, complete a 40-hour training and pass the Initial Competency Assessment. The BACB must then approve your application.</p>
        </div>

        <div>
            <h3 class="font-medium text-gray-900">What happens if I fail?</h3>
            <p class="mt-1">You can try again after 7 days. You have up to 8 attempts in the 12 months after your application is approved.</p>
        </div>

        <div>
            <h3 class="font-medium text-gray-900">Are these the real exam questions?</h3>
            <p class="mt-1">No. Our questions are unofficial and only help you practice the same topics.</p>
        </div>
    </div>

    <p class="mt-8 text-gray-700">
        Exam information checked in December 2026 against the <a href="https://www.bacb.com/wp-content/uploads/2026/10/RBTHandbook_261016-a.pdf" class="text-blue-700 underline">BACB RBT Handbook</a>. Check the BACB website before you apply.
    </p>
</x-layout>
