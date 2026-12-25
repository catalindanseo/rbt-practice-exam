@use('App\Support\Schema')
@use('App\Support\StudyGuide')
@php
    $name = $domain->getLabel();
    $heading = 'RBT study guide: ' . $name;
    $title = 'RBT ' . $name . ' Study Guide ' . config('site.exam_year');
    $next = App\Enums\ExamDomain::cases()[ord($domain->letter()) - 64] ?? null;
@endphp

<x-layout :title="$title" :description="$guide['description']" :exams="$exams"
          :breadcrumbs="['Study guide' => route('study-guide'), $name => route('study-guide.area', $domain)]"
          :schema="[Schema::article($heading, $guide['description'])]"
>
    <article data-area="{{ $domain->value }}">
        <header>
            <div class="flex items-start gap-4">
                <x-area-icon :domain="$domain" class="mt-1" />

                <h1 class="text-title">{{ $heading }}</h1>
            </div>

            <p class="mt-5 text-lead max-w-prose">{{ $guide['intro'] }}</p>

            <p class="mt-4 max-w-prose">
                <b>{{ $domain->officialQuestions() }} of the 75 scored questions</b> on the RBT® exam come from this area, about {{ $domain->officialPercent() }}%. The outline has {{ count($guide['tasks']) }} tasks for it.
            </p>

            <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                @if($questionsCount)
                    <a href="{{ route('practice.domain', $domain) }}" class="btn btn-primary">Practice {{ $questionsCount }} questions <x-heroicon-o-arrow-right aria-hidden="true" /></a>
                @endif

                <a href="{{ route('flashcards') }}#{{ $domain->value }}" class="btn btn-secondary">Flashcards for this area</a>
            </div>
        </header>

        <div class="mt-12 lg:grid lg:grid-cols-[17rem_minmax(0,1fr)] lg:gap-16">
            {{--- --- Contents ----------------------------------------------------------------------------------------}}
            <nav aria-label="On this page">
                <div class="card lg:sticky lg:top-6">
                    <p class="font-bold">On this page</p>

                    <ol class="mt-2">
                        @foreach($guide['tasks'] as $code => $task)
                            <li><a href="#{{ StudyGuide::anchor($code) }}" class="flex gap-3 py-1.5 leading-snug hover:text-(--area)"><b class="w-9 flex-none text-(--area)">{{ $code }}</b> {{ $task['name'] }}</a></li>
                        @endforeach

                        <li><a href="#mix-ups" class="block py-1.5 hover:text-(--area)">Easy to mix up</a></li>

                        @if($questions->isNotEmpty())
                            <li><a href="#check" class="block py-1.5 hover:text-(--area)">Check yourself</a></li>
                        @endif
                    </ol>
                </div>
            </nav>

            <div class="mt-12 space-y-14 lg:mt-0">
                {{--- --- Tasks of the outline ------------------------------------------------------------------------}}
                @foreach($guide['tasks'] as $code => $task)
                    <section id="{{ StudyGuide::anchor($code) }}" class="scroll-mt-6">
                        <h2 class="text-heading"><span class="text-(--area)">{{ $code }}</span> {{ $task['name'] }}</h2>

                        @foreach($task['text'] as $paragraph)
                            <p class="mt-3 max-w-prose">{{ $paragraph }}</p>
                        @endforeach

                        @isset($task['table'])
                            <x-table :head="$task['table'][0]" :rows="$task['table'][1]" class="mt-5" />
                        @endisset

                        <p class="example mt-5 max-w-prose"><b>Example.</b> {{ $task['example'] }}</p>
                    </section>
                @endforeach

                {{--- --- Mix-ups -------------------------------------------------------------------------------------}}
                <section id="mix-ups" class="scroll-mt-6">
                    <h2 class="text-heading">Easy to mix up</h2>

                    <dl class="mt-4 space-y-5 max-w-prose">
                        @foreach($guide['mixups'] as $question => $answer)
                            <div>
                                <dt class="font-bold">{{ $question }}</dt>
                                <dd class="mt-1">{{ $answer }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </section>

                {{--- --- Sample questions ----------------------------------------------------------------------------}}
                @if($questions->isNotEmpty())
                    <section id="check" class="scroll-mt-6">
                        <h2 class="text-heading">Check yourself</h2>

                        <p class="mt-3 max-w-prose">Sample {{ $name }} questions. Choose an answer before you open it.</p>

                        <ol class="mt-5 space-y-5">
                            @foreach($questions as $question)
                                <li class="card md:p-6">
                                    <h3 class="text-lead font-bold">{{ $question->title }}</h3>

                                    <ul class="mt-3 space-y-1">
                                        @foreach($question->answers as $index => $answer)
                                            <li class="flex gap-3"><b>{{ chr(65 + $index) }}.</b> {{ $answer->title }}</li>
                                        @endforeach
                                    </ul>

                                    <details class="mt-3">
                                        <summary class="link inline-block py-2">Show the answer</summary>

                                        <p class="mt-1 max-w-prose"><b>{{ $question->answers->firstWhere('is_correct', true)?->title }}</b><br>{{ $question->explanation_correct }}</p>
                                    </details>
                                </li>
                            @endforeach
                        </ol>

                        <a href="{{ route('practice.domain', $domain) }}" class="btn btn-secondary mt-6">Practice all {{ $questionsCount }} questions</a>
                    </section>
                @endif

                <footer class="border-t border-line pt-6">
                    @if($next)
                        <p class="text-lead">Next: <a href="{{ route('study-guide.area', $next) }}" class="link">{{ $next->getLabel() }}</a></p>
                    @endif

                    <x-checked :sources="$domain === App\Enums\ExamDomain::Ethics ? ['outline', 'ethics', 'handbook'] : ['outline', 'ethics']" class="mt-4 max-w-prose" />
                </footer>
            </div>
        </div>
    </article>
</x-layout>
