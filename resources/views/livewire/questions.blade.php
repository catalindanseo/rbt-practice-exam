<div>
    @if($finished)
        <div class="mt-8">
            <h2 class="text-2xl font-medium text-gray-900">Results</h2>

            <div class="mt-4 text-lg">{{ $this->correctQuestionsCount }} of {{ $this->questions->count() }} Questions answered correctly</div>

            <div class="mt-6 bg-blue-200 border-blue-300 rounded-md py-3 max-w-max font-medium text-gray-900 text-lg text-center px-8 md:px-12">
                You have reached {{ $this->correctQuestionsCount }} of {{ $this->questions->count() }} point(s), ({{ (int) ($this->correctQuestionsCount * 100 / $this->questions->count()) }}%)
            </div>

            @include('livewire.partials.domain-scores')

            <a href="{{ route('home') }}" class="mt-8 block bg-blue-500 rounded-full px-4 p-2 max-w-max text-white">
                Main menu
            </a>
        </div>
    @else
        <div class="mt-8">
            <div class="bg-gray-100 p-3 rounded-b-md flex items-center gap-2 flex-wrap w-full md:max-w-1/2">
                @foreach($this->questions as $index => $question)
                    <div class="border rounded-md py-2 w-9 text-center text-sm cursor-pointer {{ $this->getQuestionStateClasses($question, $index) }}"
                         wire:click="showQuestion({{$index}})"
                    >
                        {{ $index + 1 }}
                    </div>
                @endforeach
            </div>

            <div class="mt-2 flex items-center space-x-3">
                <div class="flex items-center space-x-1.5">
                    <div class="w-3.5 h-3.5 rounded-sm border-2 border-blue-400"></div>

                    <span class="text-sm font-medium text-gray-900">Current</span>
                </div>

                <div class="flex items-center space-x-1.5">
                    <div class="w-3.5 h-3.5 rounded-sm border-2 border-green-500 bg-green-500"></div>

                    <span class="text-sm font-medium text-gray-900">Correct</span>
                </div>

                <div class="flex items-center space-x-1.5">
                    <div class="w-3.5 h-3.5 rounded-sm border-2 border-red-500 bg-red-500"></div>

                    <span class="text-sm font-medium text-gray-900">Incorrect</span>
                </div>
            </div>

            <div class="mt-10">
                <div class="text-gray-800">Question <b>{{ $currentIndex + 1 }}</b> of <b>{{ $this->questions->count() }}</b></div>

                <hr class="w-full text-gray-100 mt-2 mb-4 border-t-2">

                <h2 class="text-lg font-medium text-gray-800">
                    {{ $this->currentQuestion->title }}
                </h2>

                <div class="mt-6 space-y-2">
                    @foreach ($this->currentQuestion->answers as $answer)
                        <div class="border flex items-center space-x-2 p-4 rounded-md md:max-w-1/2 {{ $this->getQuestionCardStateClasses($answer) }}"
                             wire:click="selectAnswer({{ $answer->id }})"
                        >
                            <input id="answer-{{ $answer->id }}"
                                   type="radio"
                                   wire:model="selectedAnswer"
                                   value="{{ $answer->id }}"
                            >

                            <label for="answer-{{ $answer->id }}">
                                {{ $answer->title }}
                            </label>
                        </div>
                    @endforeach
                </div>

                @if($this->questionHasResponse)
                    <div class="mt-8 bg-gray-100 border-gray-300 px-5 py-3.5 rounded-md md:max-w-1/2">
                        @if ($this->isCorrectAnswer())
                            <div class="text-green-500 font-medium text-lg">Correct</div>

                            <div class="mt-1">{{ $this->currentQuestion->explanation_correct }}</div>
                        @else
                            <div class="text-red-500 font-medium text-lg">Incorrect</div>

                            <div class="mt-1">{{ $this->currentQuestion->explanation_wrong }}</div>
                        @endif
                    </div>
                @endif

                <div class="mt-4 flex justify-end md:max-w-1/2">
                    @if($this->questionHasResponse)
                        @if($this->questions->last()->id !== $this->currentQuestion->id)
                            <div class="bg-blue-500 rounded-full text-white text-sm font-medium px-5 py-1.5 cursor-pointer"
                                 wire:click="nextQuestion"
                            >
                                Next
                            </div>
                        @else
                            <div class="bg-blue-500 rounded-full text-white text-sm font-medium px-5 py-1.5 cursor-pointer"
                                 wire:click="finishTest"
                            >
                                Finish test
                            </div>
                        @endif
                    @else
                        <div class="bg-blue-500 rounded-full text-white text-sm font-medium px-5 py-1.5 cursor-pointer"
                             wire:click="submitAnswer"
                        >
                            Check
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
