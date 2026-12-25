@if($domainScores)
    <h3 class="mt-8 text-xl font-medium text-gray-900">Score by content area</h3>

    <div class="mt-4 space-y-4 md:max-w-1/2">
        @foreach($domainScores as $score)
            <div>
                <div class="flex justify-between gap-4 text-gray-800">
                    <a href="{{ route('practice.domain', $score->domain) }}" class="underline">{{ $score->domain->getLabel() }}</a>

                    <span class="whitespace-nowrap">{{ $score->correct }} of {{ $score->total }} ({{ $score->percent() }}%)</span>
                </div>

                <div class="mt-1 h-2 bg-gray-200 rounded-full">
                    <div class="h-2 bg-blue-500 rounded-full" style="width: {{ $score->percent() }}%"></div>
                </div>
            </div>
        @endforeach
    </div>

    <p class="mt-4 text-gray-700">Select a content area to practice more questions from it.</p>
@endif
