@php
    $title = config('site.name') . ' - Free Practice Questions';
    $description = 'Free RBT practice exam for 2026: an 85-question timed mock exam, practice by content area, flashcards and explanations. No account needed.';
    $mockExam = $exams->firstWhere('duration_minutes', '!=', null);
    $otherExams = $exams->where('id', '!=', $mockExam?->id);
@endphp

<x-layout :title="$title" :description="$description" :exams="$exams" livewire bands>
    {{--- --- First screen, with a question ready to answer ---------------------------------------------------------}}
    <section class="band bg-sun pt-6 pb-14 lg:pt-12 lg:pb-20">
        <div class="lg:grid lg:grid-cols-[minmax(0,5fr)_minmax(0,6fr)] lg:gap-14 lg:items-center">
            <div>
                <h1 class="text-[2.6rem] font-extrabold sm:text-5xl lg:text-6xl">Free RBT practice exam</h1>

                <p class="mt-4 text-lg lg:text-xl max-w-prose">
                    Get ready for the 2026 Registered Behavior Technician® exam. Every answer is explained, and you don't need an account.
                </p>

                <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                    @if($mockExam)
                        <a href="{{ route('exam.show', $mockExam->slug) }}" class="btn btn-main text-lg">Take the {{ $mockExam->questions_count }}-question mock exam</a>
                    @endif

                    <a href="#areas" class="btn btn-line text-lg">Pick a content area</a>
                </div>
            </div>

            @if($exams->sum('questions_count'))
                {{-- a data sheet on a clipboard --}}
                <div class="relative mt-14 lg:mt-4">
                    <div class="absolute inset-0 translate-x-2 translate-y-3 rounded-2xl bg-sun-deep" aria-hidden="true"></div>

                    <section class="relative rounded-2xl bg-white px-4 pt-10 pb-3 sm:px-7 sm:pb-5" aria-labelledby="quick-practice">
                        <svg class="absolute left-1/2 -top-6 -translate-x-1/2 w-32" viewBox="0 0 128 52" aria-hidden="true">
                            <path d="M44 24a20 20 0 0 1 40 0z" fill="none" stroke="#1d1842" stroke-width="7"/>
                            <rect y="22" width="128" height="30" rx="8" fill="#1d1842"/>
                            <rect x="8" y="28" width="112" height="4" rx="2" fill="#58547a"/>
                        </svg>

                        <h2 id="quick-practice" class="text-2xl font-bold">Try a question</h2>

                        <livewire:questions />
                    </section>
                </div>
            @endif
        </div>
    </section>

    {{--- --- Mock exam ---------------------------------------------------------------------------------------------}}
    @if($mockExam)
        <section id="tests" class="band on-dark bg-ink text-white py-14 lg:py-20">
            <div class="lg:grid lg:grid-cols-2 lg:gap-14 lg:items-center">
                <div>
                    <h2 class="text-4xl font-bold lg:text-5xl">{{ $mockExam->questions_count }} questions in {{ $mockExam->duration_minutes }} minutes</h2>

                    <p class="mt-5 text-lg text-white/85 max-w-prose">
                        The mock exam is as long as the official one. Skip questions, mark them for review and change your mind until you submit. Then see your score for each content area and practice only what you missed.
                    </p>

                    <a href="{{ route('exam.show', $mockExam->slug) }}" class="btn btn-sun mt-7 text-lg">Start the mock exam</a>
                </div>

                <figure class="mt-12 lg:mt-0">
                    <x-tally :total="85" :special="10" class="gap-x-3 gap-y-4 sm:gap-x-5 [&_svg]:w-11 sm:[&_svg]:w-14" />

                    <figcaption class="mt-5 text-white/85">
                        The official exam has 85 questions. 75 are scored. The other <span class="font-bold text-sun">10 in yellow</span> are being tried out and do not count. You won't know which ones they are.
                    </figcaption>
                </figure>
            </div>
        </section>
    @endif

    {{--- --- Other practice tests ----------------------------------------------------------------------------------}}
    @if($otherExams->isNotEmpty())
        <section @if(!$mockExam) id="tests" @endif class="band pt-14 lg:pt-20">
            <h2 class="text-4xl font-bold">Short practice tests</h2>

            <ul class="mt-6 grid gap-3 md:grid-cols-2 lg:grid-cols-3">
                @foreach($otherExams as $exam)
                    <li>
                        <a href="{{ route('exam.show', $exam->slug) }}" class="block h-full rounded-2xl bg-sun-light p-5 hover:bg-sun">
                            <span class="block font-display text-2xl font-bold">{{ $exam->title }}</span>

                            <span class="block mt-2">{{ $exam->questions_count }} {{ Str::plural('question', $exam->questions_count) }}, {{ $exam->duration_minutes ? $exam->duration_minutes . ' minutes' : 'explained as you go' }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    {{--- --- Content areas -----------------------------------------------------------------------------------------}}
    <section id="areas" class="band py-14 lg:py-20">
        <h2 class="text-4xl font-bold lg:text-5xl">What is on the RBT exam?</h2>

        <p class="mt-5 text-lg max-w-prose">
            Multiple-choice questions with four answers each, from six content areas. The longer the bar, the more scored questions it has.
        </p>

        <ul class="mt-8 border-t-2 border-ink">
            @foreach(App\Enums\ExamDomain::cases() as $domain)
                <li class="grid gap-x-10 gap-y-3 border-b border-line py-6 md:grid-cols-[minmax(0,5fr)_minmax(0,4fr)_auto] md:items-center">
                    <div>
                        <h3 class="text-2xl font-bold">{{ $domain->getLabel() }}</h3>

                        <p class="mt-1.5 text-ink-soft">{{ $domain->description() }}</p>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="h-8 rounded-md bg-sun" style="width: {{ $domain->officialQuestions() * 72 / 19 }}%" aria-hidden="true"></div>

                        <span class="whitespace-nowrap"><b class="font-display text-2xl">{{ $domain->officialQuestions() }}</b> questions</span>
                    </div>

                    @if(in_array($domain, $practiceDomains, true))
                        <a href="{{ route('practice.domain', $domain) }}" class="btn btn-line justify-self-start md:w-32" aria-label="Practice {{ $domain->getLabel() }}">Practice</a>
                    @endif
                </li>
            @endforeach
        </ul>
    </section>

    {{--- --- Flashcards --------------------------------------------------------------------------------------------}}
    <section class="band bg-sun py-14 lg:py-16">
        <div class="lg:grid lg:grid-cols-[minmax(0,2fr)_minmax(0,3fr)] lg:gap-14 lg:items-center">
            <div>
                <h2 class="text-4xl font-bold">Know the words before you need them</h2>

                <p class="mt-4 text-lg max-w-prose">Flashcards with the key terms of every content area. Use them on your phone, or print them.</p>

                <a href="{{ route('flashcards') }}" class="btn btn-main mt-6 text-lg">Open the flashcards</a>
            </div>

            <div class="mt-10 grid gap-4 sm:grid-cols-3 lg:mt-0">
                @foreach([
                    'Latency' => 'The time between an instruction and the start of the response.',
                    'DRO' => 'Reinforcement when the target behavior has not occurred for a set time.',
                    'Shaping' => 'Reinforcing responses that get closer and closer to the target behavior.',
                ] as $term => $meaning)
                    <div class="rounded-xl bg-white p-5 shadow-[0_8px_0_var(--color-sun-deep)]">
                        <h3 class="border-b-2 border-pen pb-2 text-2xl font-bold">{{ $term }}</h3>

                        <p class="mt-3">{{ $meaning }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{--- --- FAQ and 2027 changes ----------------------------------------------------------------------------------}}
    <section id="faq" class="band py-14 lg:py-20 lg:grid lg:grid-cols-[minmax(0,3fr)_minmax(0,2fr)] lg:gap-14 lg:items-start">
        <div>
            <h2 class="text-4xl font-bold">RBT exam FAQ</h2>

            <div class="mt-7 space-y-7 text-lg max-w-prose">
                <div>
                    <h3 class="text-xl font-semibold">What score do I need to pass?</h3>
                    <p class="mt-1.5">The result is pass or fail. The BACB sets the passing score with a panel of experts and does not publish a percentage.</p>
                </div>

                <div>
                    <h3 class="text-xl font-semibold">How much does the exam cost?</h3>
                    <p class="mt-1.5">The BACB application costs $65 and the Pearson VUE exam appointment costs $45.</p>
                </div>

                <div>
                    <h3 class="text-xl font-semibold">Who can take the exam?</h3>
                    <p class="mt-1.5">You must be at least 18, have a high school diploma or equivalent, pass a background check, complete a 40-hour training and pass the Initial Competency Assessment. The BACB must then approve your application.</p>
                </div>

                <div>
                    <h3 class="text-xl font-semibold">What happens if I fail?</h3>
                    <p class="mt-1.5">You can try again after 7 days. You have up to 8 attempts in the 12 months after your application is approved.</p>
                </div>

                <div>
                    <h3 class="text-xl font-semibold">Are these the real exam questions?</h3>
                    <p class="mt-1.5">No. Our questions are unofficial and only help you practice the same topics.</p>
                </div>
            </div>
        </div>

        <aside class="mt-12 rounded-2xl bg-ink p-6 text-white on-dark lg:mt-0 lg:p-8">
            <h2 class="text-3xl font-bold">What changes in 2027?</h2>

            <p class="mt-4 text-white/85">These rules start on January 1, 2027.</p>

            <ul class="mt-5 space-y-5">
                <li><b class="block font-display text-2xl text-sun">Every 2 years</b> RBTs renew their certification every two years instead of every year.</li>
                <li><b class="block font-display text-2xl text-sun">12 units</b> They need 12 professional development units in each two-year cycle. Supervision and ethics requirements still apply.</li>
                <li><b class="block font-display text-2xl text-sun">Australia</b> Residents of Australia can no longer apply for BACB certification.</li>
            </ul>

            <p class="mt-6 text-sm text-white/85">
                Exam information checked in December 2026 against the <a href="https://www.bacb.com/wp-content/uploads/2026/10/RBTHandbook_261016-a.pdf" class="underline">BACB RBT Handbook</a>. Check the BACB website before you apply.
            </p>
        </aside>
    </section>
</x-layout>
