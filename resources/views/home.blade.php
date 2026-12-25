@php
    use App\Enums\ExamDomain;

    $title = 'Free RBT Practice Exam ' . config('site.exam_year') . ': 85 Questions With Answers';
    $description = 'Free RBT practice exam for the 3rd edition outline: 85 questions in 90 minutes, practice by topic and explained answers. No account needed.';
    $mockExam = $exams->firstWhere('duration_minutes', '!=', null);
    $otherExams = $exams->where('id', '!=', $mockExam?->id);
@endphp

<x-layout :title="$title" :description="$description" :exams="$exams" :schema="[App\Support\Schema::website()]" livewire bands>
    {{--- --- First screen, with a question ready to answer ---------------------------------------------------------}}
    <section class="band bg-brand-subtle pt-9 pb-12 lg:py-20">
        <div class="lg:grid lg:grid-cols-[minmax(0,1fr)_minmax(0,1.1fr)] lg:gap-16 lg:items-center">
            <div>
                <h1 class="text-display">Free RBT practice exam</h1>

                <p class="mt-5 text-lead max-w-prose">
                    Get ready for the Registered Behavior Technician® exam with questions on the current outline, the 3rd edition. Every answer is explained, everything is free and you don't need an account.
                </p>

                <div class="mt-7 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                    @if($mockExam)
                        <a href="{{ route('exam.show', $mockExam->slug) }}" class="btn btn-primary">Take the mock exam <x-heroicon-o-arrow-right aria-hidden="true" /></a>
                    @endif

                    <a href="#areas" class="btn btn-secondary">Practice by topic</a>
                </div>
            </div>

            @if($exams->sum('questions_count'))
                <section class="card card-raised mt-9 px-4 pb-2 sm:px-7 sm:pt-6 sm:pb-5 lg:mt-0" aria-label="Try a question">
                    <livewire:questions />
                </section>
            @endif
        </div>
    </section>

    {{--- --- Results saved in this browser -------------------------------------------------------------------------}}
    <section class="band pt-12 lg:pt-16" x-data="progress" x-show="results.length" x-cloak aria-labelledby="progress">
        <div class="flex flex-wrap items-baseline justify-between gap-x-6 gap-y-1">
            <h2 id="progress" class="text-title">Your progress</h2>

            <p class="text-small text-ink-muted">Saved only in this browser. <button type="button" class="link" x-on:click="if (confirm('Clear your progress in this browser?')) clear()">Clear</button></p>
        </div>

        <ul class="mt-5 grid gap-x-14 gap-y-4 md:grid-cols-2">
            <template x-for="result in results.slice(0, 6)" x-bind:key="result.id">
                <li>
                    <div class="flex items-baseline justify-between gap-4">
                        <a class="font-bold underline-offset-4 hover:underline" x-bind:href="result.url" x-text="result.title"></a>

                        <span class="flex-none"><span class="text-small text-ink-muted" x-text="date(result)"></span> <b class="ml-2" x-text="percent(result) + '%'"></b></span>
                    </div>

                    <div class="meter mt-1.5" aria-hidden="true"><div x-bind:style="`width: ${percent(result)}%`"></div></div>
                </li>
            </template>
        </ul>
    </section>

    {{--- --- Content areas -----------------------------------------------------------------------------------------}}
    <section id="areas" class="band py-14 lg:py-20" x-data="progress">
        <h2 class="text-title">What is on the RBT exam?</h2>

        <p class="mt-4 text-lead max-w-prose">
            75 scored questions from six content areas, each with four answers. Start with the area you find hard. The <a href="{{ route('study-guide') }}" class="link">study guide</a> explains all 43 tasks.
        </p>

        <div class="exam-bar mt-8" aria-hidden="true">
            @foreach(ExamDomain::cases() as $domain)
                <span data-area="{{ $domain->value }}" style="--share: {{ $domain->officialQuestions() }}">
                    @svg($domain->icon(), 'hidden sm:block w-6 h-6')

                    {{ $domain->officialQuestions() }}
                </span>
            @endforeach
        </div>

        <ul class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach(ExamDomain::cases() as $domain)
                @php($canPractice = in_array($domain, $practiceDomains, true))

                <li>
                    <{{ $canPractice ? 'a href=' . route('practice.domain', $domain) : 'div' }} class="card flex h-full flex-col lg:p-6" data-area="{{ $domain->value }}">
                        <div class="flex items-center gap-4">
                            <x-area-icon :domain="$domain" />

                            <div>
                                <h3 class="text-lg font-bold leading-snug">{{ $domain->getLabel() }}</h3>

                                <p class="text-small text-ink-muted"><b>{{ $domain->officialQuestions() }}</b> questions on the exam</p>
                            </div>
                        </div>

                        <p class="mt-4 mb-4">{{ $domain->description() }}</p>

                        @if($canPractice)
                            <p class="mt-auto flex items-center justify-between gap-4 font-bold text-(--area)">
                                <span class="flex items-center gap-1.5">Practice <x-heroicon-o-arrow-right class="w-5 h-5" aria-hidden="true" /></span>

                                <span x-show="areaScore('{{ $domain->value }}') !== null" x-cloak>Last score <span x-text="areaScore('{{ $domain->value }}')"></span>%</span>
                            </p>
                        @endif
                    </{{ $canPractice ? 'a' : 'div' }}>
                </li>
            @endforeach
        </ul>
    </section>

    {{--- --- Mock exam ---------------------------------------------------------------------------------------------}}
    @if($mockExam)
        <section id="tests" class="band on-brand bg-brand text-white py-14 lg:py-20">
            <div class="lg:grid lg:grid-cols-[minmax(0,1.1fr)_minmax(0,1fr)] lg:gap-16 lg:items-center">
                <div>
                    <h2 class="text-title">{{ $mockExam->questions_count }} questions in {{ $mockExam->duration_minutes }} minutes, like the real exam</h2>

                    <p class="mt-5 text-lead max-w-prose">
                        Know how it feels before the day comes. After you submit, you see your score for each content area and practice only what you missed.
                    </p>

                    <a href="{{ route('exam.show', $mockExam->slug) }}" class="btn btn-inverse mt-7">Start the mock exam <x-heroicon-o-arrow-right aria-hidden="true" /></a>
                </div>

                <ul class="mt-10 space-y-5 lg:mt-0">
                    @foreach([
                        ['heroicon-o-flag', 'Mark questions and check them all on one page before you submit.'],
                        ['heroicon-o-eye-slash', 'Hide the clock if it makes you nervous.'],
                        ['heroicon-o-clipboard-document-check', 'Only 75 of the 85 official questions are scored. The other 10 are being tried out, and you won\'t know which ones they are.'],
                    ] as [$icon, $text])
                        <li class="flex gap-4 text-lead">
                            @svg($icon, 'mt-0.5 w-7 h-7 flex-none', ['aria-hidden' => 'true'])

                            {{ $text }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    {{--- --- Other practice tests ----------------------------------------------------------------------------------}}
    @if($otherExams->isNotEmpty())
        <section @if(!$mockExam) id="tests" @endif class="band pt-14 lg:pt-20">
            <h2 class="text-title">Short practice tests</h2>

            <ul class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($otherExams as $exam)
                    <li>
                        <a href="{{ route('exam.show', $exam->slug) }}" class="card block h-full">
                            <span class="block text-lg font-bold">{{ $exam->title }}</span>

                            <span class="block mt-1 text-ink-muted">{{ $exam->questions_count }} {{ Str::plural('question', $exam->questions_count) }}, {{ $exam->duration_minutes ? $exam->duration_minutes . ' minutes' : 'explained as you go' }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    {{--- --- Flashcards --------------------------------------------------------------------------------------------}}
    <section class="band py-14 lg:py-20">
        <div class="lg:grid lg:grid-cols-[minmax(0,1fr)_minmax(0,1.1fr)] lg:gap-16 lg:items-center">
            <div>
                <h2 class="text-title">Know the words before you need them</h2>

                <p class="mt-4 text-lead max-w-prose">Read about each task in the study guide, with tables and examples. Then test yourself with the flashcards on your phone, or print them.</p>

                <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                    <a href="{{ route('study-guide') }}" class="btn btn-secondary">Open the study guide</a>
                    <a href="{{ route('flashcards') }}" class="btn btn-secondary">Open the flashcards</a>
                </div>
            </div>

            <div class="mt-9 space-y-3 lg:mt-0">
                @foreach([
                    ['Latency', 'The time between an instruction and the start of the response.', ExamDomain::DataCollection],
                    ['Shaping', 'Reinforcing responses that get closer and closer to the target behavior.', ExamDomain::BehaviorAcquisition],
                    ['DRO', 'Reinforcement when the target behavior has not occurred for a set time.', ExamDomain::BehaviorReduction],
                ] as [$term, $meaning, $domain])
                    <details class="flashcard" data-area="{{ $domain->value }}" @if($loop->first) open @endif>
                        <summary>{{ $term }} <x-heroicon-o-chevron-down aria-hidden="true" /></summary>

                        <p>{{ $meaning }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    {{--- --- FAQ and 2027 changes ----------------------------------------------------------------------------------}}
    <section id="faq" class="band bg-surface-subtle py-14 lg:py-20">
        <div class="lg:grid lg:grid-cols-[minmax(0,3fr)_minmax(0,2fr)] lg:gap-16 lg:items-start">
            <div>
                <h2 class="text-title">RBT exam FAQ</h2>

                <div class="mt-7 space-y-7 max-w-prose">
                    @foreach([
                        'What score do I need to pass?' => 'The result is pass or fail. The BACB sets the passing score with a panel of experts and does not publish a percentage.',
                        'How much does the exam cost?' => 'The BACB application costs $65 and the Pearson VUE exam appointment costs $45.',
                        'How many questions are on the RBT exam?' => '85 multiple-choice questions in 90 minutes. 75 are scored. The other 10 are being tried out and don\'t count.',
                        'Is the RBT exam hard?' => 'In 2025, 75% of people passed on the first attempt and 38% on a retake. Practice the areas with your lowest score first.',
                        'Who can take the exam?' => 'You must be at least 18, have a high school diploma or equivalent, pass the background checks, complete a 40-hour training and pass the Initial Competency Assessment. The BACB must then approve your application.',
                        'What happens if I fail?' => 'You can try again after 7 days. You have up to 8 attempts in the 12 months after your application is approved.',
                        'Are these the real exam questions?' => 'No. Our questions are unofficial and only help you practice the same topics.',
                        'What if a question looks wrong?' => 'Select "Report a problem" under the explanation. Your report is saved together with the question, so it can be fixed.',
                    ] as $question => $answer)
                        <div>
                            <h3 class="text-lg font-bold">{{ $question }}</h3>
                            <p class="mt-1.5">{{ $answer }}</p>
                        </div>
                    @endforeach
                </div>

                <p class="mt-8 max-w-prose">More about the format, the exam day and the pass rates in the <a href="{{ route('exam-guide') }}" class="link">RBT exam guide</a>. New to this job? See <a href="{{ route('career') }}" class="link">how to become an RBT</a>.</p>
            </div>

            <aside class="card mt-12 lg:mt-0 lg:p-8">
                <h2 class="text-heading">New from January 2027</h2>

                <ul class="mt-5 space-y-5">
                    <li><b class="block text-lg text-brand">Every 2 years</b> RBTs renew their certification every two years. It used to be every year.</li>
                    <li><b class="block text-lg text-brand">12 units</b> They need 12 professional development units in each two-year cycle. Supervision and ethics requirements still apply.</li>
                    <li><b class="block text-lg text-brand">Australia</b> Residents of Australia can no longer apply for BACB certification.</li>
                    <li><b class="block text-lg text-brand">Same exam</b> The questions still follow the 3rd edition of the outline.</li>
                </ul>

                <x-checked :sources="['handbook', 'outline', 'results']" class="mt-6" />
            </aside>
        </div>
    </section>
</x-layout>
