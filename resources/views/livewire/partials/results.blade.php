@php($total = $this->questions->count())
@php($missedCount = $total - $this->correctCount)

{{-- keep the score in this browser, for the progress on the home page --}}
<div x-data="saveResult({{ Js::from($attempt) }})" wire:key="{{ $attempt['id'] }}"></div>

<div class="grid gap-9 md:grid-cols-[minmax(0,2fr)_minmax(0,3fr)] md:gap-14">
    <div>
        <h2 class="text-heading outline-none" tabindex="-1" data-question>Your results</h2>

        <p class="mt-2 text-[5.5rem] font-extrabold leading-none tracking-tighter">{{ $percent }}%</p>

        <p class="mt-2 text-lead font-bold">{{ $this->correctCount }} of {{ $total }} correct</p>

        @if($summary)
            <p class="mt-2 max-w-prose text-ink-muted">{{ $summary }}</p>
        @endif

        <div class="mt-6 flex flex-col items-start gap-3">
            @if($missedCount)
                <button type="button" wire:click="practiceMissed" class="btn btn-primary">
                    Practice the {{ $missedCount }} missed {{ Str::plural('question', $missedCount) }}
                </button>
            @endif

            <button type="button" wire:click="{{ $restart }}" class="btn btn-secondary">
                {{ $restartLabel }}
            </button>
        </div>
    </div>

    @if($domainScores)
        <div>
            <h3 class="text-heading">Score by content area</h3>

            <ul class="mt-4 space-y-4">
                @foreach($domainScores as $score)
                    @php([$level, $levelText] = $score->level())

                    <li class="flex items-center gap-4">
                        <x-area-icon :domain="$score->domain" />

                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap justify-between gap-x-4">
                                <a href="{{ route('practice.domain', $score->domain) }}" class="font-bold underline-offset-4 hover:underline">{{ $score->domain->getLabel() }}</a>

                                <span>{{ $score->correct }} of {{ $score->total }}{{ $total > 10 ? ', ' . Str::lower($levelText) : '' }}</span>
                            </div>

                            <div class="meter mt-1.5" @if($total > 10) data-level="{{ $level }}" @endif><div style="width: {{ $score->percent() }}%"></div></div>
                        </div>
                    </li>
                @endforeach
            </ul>

            @if($weakest && count($domainScores) > 1)
                <p class="notice mt-6">
                    <x-heroicon-o-light-bulb aria-hidden="true" />

                    <span><b>Study next:</b> <a href="{{ route('practice.domain', $weakest->domain) }}" class="link">{{ $weakest->domain->getLabel() }}</a>, your lowest score at {{ $weakest->percent() }}%.</span>
                </p>
            @endif

            @if($total > 10)
                <p class="mt-4 text-small text-ink-muted">Strong is 80% or more, almost there is 60% or more. This is our own guide, not a BACB score.</p>
            @endif
        </div>
    @endif
</div>

<div class="mt-12" x-data="{ filter: '{{ $missedCount ? 'missed' : 'all' }}' }">
    <h3 class="text-title">Answers and explanations</h3>

    @if($missedCount && $missedCount < $total)
        <div class="filter mt-4" role="group" aria-label="Show">
            @foreach(['missed' => "Missed $missedCount", 'all' => "All $total"] as $value => $label)
                <button type="button" x-on:click="filter = '{{ $value }}'" x-bind:aria-pressed="filter === '{{ $value }}'">{{ $label }}</button>
            @endforeach
        </div>
    @endif

    <ol class="mt-5 space-y-4">
        @foreach($this->questions as $index => $question)
            @php($correct = $this->isCorrect($question))
            @php($selected = $question->answers->firstWhere('id', $answers[$question->id] ?? null))

            <li wire:key="result-{{ $question->id }}" @if($correct) x-show="filter === 'all'" @endif class="card md:p-6">
                <p class="answer-status {{ $correct ? 'text-success' : 'text-danger' }}">
                    @svg($correct ? 'heroicon-s-check-circle' : 'heroicon-s-x-circle', ['aria-hidden' => 'true'])

                    Question {{ $index + 1 }}: {{ $correct ? 'correct' : ($selected ? 'incorrect' : 'not answered') }}
                </p>

                <p class="mt-2 text-lead font-bold">{{ $question->title }}</p>

                @if($selected && !$correct)
                    <p class="mt-3"><span class="text-ink-muted">Your answer:</span> {{ $selected->title }}</p>
                @endif

                <p class="mt-1"><span class="text-ink-muted">Correct answer:</span> <b>{{ $question->answers->firstWhere('is_correct', true)?->title }}</b></p>

                @if($question->explanation_correct)
                    <p class="mt-3 max-w-prose">{{ $question->explanation_correct }}</p>
                @endif

                @include('livewire.partials.study-link')

                <button type="button" x-on:click="$dispatch('report-question', {{ $question->id }})" class="link mt-2 py-1 text-small">Report a problem</button>
            </li>
        @endforeach
    </ol>
</div>
