@php($total = $this->questions->count())
@php($missedCount = $total - $this->correctCount)

<h2 class="text-3xl font-bold outline-none" tabindex="-1" data-question>Your results</h2>

<div class="mt-5 grid gap-8 rounded-2xl bg-sun p-5 md:grid-cols-2 md:gap-12 md:p-8">
    <div>
        <p class="font-display text-8xl font-extrabold leading-none">{{ $percent }}%</p>

        <p class="mt-2 text-xl font-semibold">{{ $this->correctCount }} of {{ $total }} correct</p>

        @if($summary)
            <p class="mt-2 max-w-prose">{{ $summary }}</p>
        @endif

        <div class="mt-6 flex flex-col items-start gap-3">
            @if($missedCount)
                <button type="button" wire:click="practiceMissed" class="btn btn-main">
                    Practice the {{ $missedCount }} missed {{ Str::plural('question', $missedCount) }}
                </button>
            @endif

            <button type="button" wire:click="{{ $restart }}" class="btn btn-line">
                {{ $restartLabel }}
            </button>
        </div>
    </div>

    @if($domainScores)
        <div>
            <h3 class="text-2xl font-bold">Score by content area</h3>

            <ul class="mt-3 space-y-3">
                @foreach($domainScores as $score)
                    <li>
                        <div class="flex justify-between gap-4">
                            <a href="{{ route('practice.domain', $score->domain) }}" class="font-semibold underline underline-offset-4">{{ $score->domain->getLabel() }}</a>

                            <span class="whitespace-nowrap">{{ $score->correct }} of {{ $score->total }}</span>
                        </div>

                        <div class="mt-1.5 h-3 bg-white/60 rounded-full">
                            <div class="h-3 bg-ink rounded-full" style="width: {{ $score->percent() }}%"></div>
                        </div>
                    </li>
                @endforeach
            </ul>

            @if($weakest && count($domainScores) > 1)
                <p class="mt-6 rounded-xl bg-white p-4">
                    <b>Study next:</b>
                    <a href="{{ route('practice.domain', $weakest->domain) }}" class="link">{{ $weakest->domain->getLabel() }}</a>, your lowest score at {{ $weakest->percent() }}%.
                </p>
            @endif
        </div>
    @endif
</div>

<div class="mt-10" x-data="{ onlyMissed: {{ $missedCount ? 'true' : 'false' }} }">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h3 class="text-3xl font-bold">Answers and explanations</h3>

        @if($missedCount && $missedCount < $total)
            <label class="flex items-center gap-2 cursor-pointer py-2">
                <input type="checkbox" x-model="onlyMissed" class="w-5 h-5 accent-ink"> Only the missed ones
            </label>
        @endif
    </div>

    <ol class="mt-4 space-y-3">
        @foreach($this->questions as $index => $question)
            @php($correct = $this->isCorrect($question))
            @php($selected = $question->answers->firstWhere('id', $answers[$question->id] ?? null))

            <li wire:key="review-{{ $question->id }}" @if($correct) x-show="!onlyMissed" @endif class="rounded-xl border-2 border-line p-4 md:p-5">
                <p class="font-semibold {{ $correct ? 'text-green-800' : 'text-red-800' }}">
                    Question {{ $index + 1 }}: {{ $correct ? 'correct' : ($selected ? 'incorrect' : 'not answered') }}
                </p>

                <p class="mt-1 text-lg font-semibold">{{ $question->title }}</p>

                @if($selected && !$correct)
                    <p class="mt-3"><span class="text-ink-soft">Your answer:</span> {{ $selected->title }}</p>
                @endif

                <p class="mt-1"><span class="text-ink-soft">Correct answer:</span> <b>{{ $question->answers->firstWhere('is_correct', true)?->title }}</b></p>

                @if($question->explanation_correct)
                    <p class="mt-3 max-w-prose">{{ $question->explanation_correct }}</p>
                @endif
            </li>
        @endforeach
    </ol>
</div>
