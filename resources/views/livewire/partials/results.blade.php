@php($total = $this->questions->count())
@php($missedCount = $total - $this->correctCount)

<h2 class="text-2xl font-medium outline-none" tabindex="-1" data-question>Your results</h2>

<div class="mt-5 grid gap-6 rounded-2xl border border-gray-200 p-5 md:grid-cols-2 md:p-8">
    <div>
        <p class="text-6xl font-bold text-blue-700">{{ $percent }}%</p>

        <p class="mt-2 text-lg">{{ $this->correctCount }} of {{ $total }} correct</p>

        @if($summary)
            <p class="mt-1 text-gray-700">{{ $summary }}</p>
        @endif

        <div class="mt-6 flex flex-col items-start gap-3">
            @if($missedCount)
                <button type="button" wire:click="practiceMissed" class="bg-blue-600 hover:bg-blue-700 text-white rounded-full px-6 py-3 font-medium cursor-pointer">
                    Practice the {{ $missedCount }} missed {{ Str::plural('question', $missedCount) }}
                </button>
            @endif

            <button type="button" wire:click="{{ $restart }}" class="border border-gray-400 rounded-full px-6 py-3 cursor-pointer hover:bg-gray-50">
                {{ $restartLabel }}
            </button>
        </div>
    </div>

    @if($domainScores)
        <div>
            <h3 class="text-lg font-medium">Score by content area</h3>

            <ul class="mt-3 space-y-3">
                @foreach($domainScores as $score)
                    <li>
                        <div class="flex justify-between gap-4">
                            <a href="{{ route('practice.domain', $score->domain) }}" class="text-blue-700 underline">{{ $score->domain->getLabel() }}</a>

                            <span class="whitespace-nowrap">{{ $score->correct }} of {{ $score->total }}</span>
                        </div>

                        <div class="mt-1 h-2 bg-gray-200 rounded-full">
                            <div class="h-2 bg-blue-600 rounded-full" style="width: {{ $score->percent() }}%"></div>
                        </div>
                    </li>
                @endforeach
            </ul>

            @if($weakest && count($domainScores) > 1)
                <p class="mt-5 rounded-xl bg-blue-50 p-4">
                    <b>Study next:</b>
                    <a href="{{ route('practice.domain', $weakest->domain) }}" class="text-blue-700 underline">{{ $weakest->domain->getLabel() }}</a>, your lowest score at {{ $weakest->percent() }}%.
                </p>
            @endif
        </div>
    @endif
</div>

<div class="mt-10" x-data="{ onlyMissed: {{ $missedCount ? 'true' : 'false' }} }">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h3 class="text-xl font-medium">Answers and explanations</h3>

        @if($missedCount && $missedCount < $total)
            <label class="flex items-center gap-2 cursor-pointer py-2">
                <input type="checkbox" x-model="onlyMissed" class="w-5 h-5"> Only the missed ones
            </label>
        @endif
    </div>

    <ol class="mt-4 space-y-3">
        @foreach($this->questions as $index => $question)
            @php($correct = $this->isCorrect($question))
            @php($selected = $question->answers->firstWhere('id', $answers[$question->id] ?? null))

            <li wire:key="review-{{ $question->id }}" @if($correct) x-show="!onlyMissed" @endif class="rounded-xl border border-gray-200 p-4 md:p-5">
                <p class="text-sm font-medium {{ $correct ? 'text-green-800' : 'text-red-800' }}">
                    Question {{ $index + 1 }}: {{ $correct ? 'correct' : ($selected ? 'incorrect' : 'not answered') }}
                </p>

                <p class="mt-1 font-medium">{{ $question->title }}</p>

                @if($selected && !$correct)
                    <p class="mt-3"><span class="text-gray-600">Your answer:</span> {{ $selected->title }}</p>
                @endif

                <p class="mt-1"><span class="text-gray-600">Correct answer:</span> <b>{{ $question->answers->firstWhere('is_correct', true)?->title }}</b></p>

                @if($question->explanation_correct)
                    <p class="mt-3 text-gray-700">{{ $question->explanation_correct }}</p>
                @endif
            </li>
        @endforeach
    </ol>
</div>
