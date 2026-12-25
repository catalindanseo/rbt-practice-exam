<?php

namespace App\Livewire;

use App\Enums\ExamDomain;
use App\Models\Exam;
use App\Models\Question;
use App\Support\DomainScore;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Locked;
use Livewire\Component;

class Questions extends Component
{
    #[Locked]
    public ?Exam $exam = null;

    #[Locked]
    public ?ExamDomain $domain = null; //practice one content area instead of an exam

    public array $answers = [];
    public int $currentIndex = 0;
    public ?int $selectedAnswer = null; //selected answer ID

    public bool $finished = false;

    public function render()
    {
        return view('livewire.questions', [
            'domainScores' => $this->finished && $this->exam
                ? DomainScore::forQuestions($this->questions, fn (Question $question) => $this->answers[$question->id]['is_correct'] ?? false)
                : [],
        ]);
    }

    //--- --- Properties ----------------------------------------------------------------------------------------------

    /**
     * @return Collection<int, Question>
     */
    public function getQuestionsProperty(): Collection
    {
        if ($this->exam) return $this->exam->loadMissing('questions.answers')->questions;

        return Question::query()->where('domain', $this->domain)->with('answers')->get();
    }

    public function getCurrentQuestionProperty()
    {
        return $this->questions[$this->currentIndex] ?? null;
    }

    public function getQuestionHasResponseProperty(): bool
    {
        return isset($this->answers[$this->currentQuestion->id]);
    }

    public function getCorrectQuestionsCountProperty(): int
    {
        return collect($this->answers)->where('is_correct', true)->count();
    }

    //--- --- Helpers -------------------------------------------------------------------------------------------------

    public function getQuestionStateClasses($question, $index): string
    {
        $answer = $this->answers[$question->id] ?? null;

        //if the question has been answered, return the state class based on the answer
        if ($answer)
            return $answer['is_correct'] ? 'border-green-500 bg-green-500 text-white' : 'border-red-500 bg-red-500 text-white';

        //if it's the current question, return the current state class
        if ($this->currentIndex === $index)
            return 'border-blue-400 bg-white';

        //return the default state class
        return 'border-gray-300 bg-white text-gray-700';
    }

    public function getQuestionCardStateClasses($answer): string
    {
        $data = $this->answers[$answer->question_id] ?? null;

        //if the question has been answered and the answer is correct, return the correct state class
        if ($data && $data['answer_id'] === $answer->id && $data['is_correct'])
            return 'border-green-500 bg-green-100';

        //if the question has been answered and the answer is incorrect, return the incorrect state class
        if ($data && $data['answer_id'] === $answer->id && !$data['is_correct'])
            return 'border-red-500 bg-red-100';

        $correctAnswer = $this->currentQuestion->answers->firstWhere('is_correct', true);

        //if the question has been answered and the answer is incorrect, show the correct answer
        if ($data && $correctAnswer->id === $answer->id)
            return 'border-green-500 bg-green-100';

        //if the answer is selected, just check the card state
        if ($this->selectedAnswer === $answer->id)
            return 'border-blue-500 bg-blue-100';

        return $data ? 'border-gray-100 bg-gray-100' : 'border-gray-100 bg-gray-100 cursor-pointer hover:bg-blue-50';
    }

    public function isCorrectAnswer()
    {
        if (!$this->questionHasResponse) return false;

        $data = $this->answers[$this->currentQuestion->id];

        return $data['is_correct'];
    }

    //--- --- Actions -------------------------------------------------------------------------------------------------

    public function showQuestion($index)
    {
        if ($this->currentIndex === $index) return;

        $this->currentIndex = $index;

        //select the answer if it has been answered
        $this->selectedAnswer = $this->answers[$this->questions[$index]->id]['answer_id'] ?? null;
    }

    public function selectAnswer($answerID)
    {
        if ($this->questionHasResponse) return;

        $this->selectedAnswer = $answerID;
    }

    public function submitAnswer(): void
    {
        if (!$this->selectedAnswer) return;

        $answer = $this->currentQuestion->answers->firstWhere('id', $this->selectedAnswer);

        $this->answers[$this->currentQuestion->id] = [
            'answer_id'  => $answer->id,
            'is_correct' => $answer->is_correct,
        ];
    }

    public function nextQuestion(): void
    {
        $this->currentIndex++;

        // Reset selected answer for the next question
        $this->selectedAnswer = null;
    }

    public function finishTest(): void
    {
        $this->finished = true;
    }
}
