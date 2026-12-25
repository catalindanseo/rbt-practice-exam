<?php

namespace App\Livewire\Concerns;

use App\Livewire\Questions;
use App\Models\Question;
use App\Support\DomainScore;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Locked;

/**
 * Shared by the timed exam and the practice tests.
 *
 * @property-read Collection<int, Question> $questions
 * @property-read Question $currentQuestion
 * @property-read int $answeredCount
 * @property-read int $correctCount
 */
trait AnswersQuestions
{
    #[Locked]
    public array $answers = []; //selected answer ID by question ID

    #[Locked]
    public int $currentIndex = 0;

    /**
     * Questions of this test, in the order in which they are shown.
     *
     * @return Collection<int, Question>
     */
    abstract public function getQuestionsProperty(): Collection;

    /**
     * Name under which the progress is kept in the session.
     */
    abstract protected function sessionKey(): string;

    //--- --- Properties ----------------------------------------------------------------------------------------------

    public function getCurrentQuestionProperty(): Question
    {
        //questions can be deleted from the admin panel during a test
        return $this->questions[$this->currentIndex] ?? $this->questions->last();
    }

    public function getAnsweredCountProperty(): int
    {
        return $this->questions->whereIn('id', array_keys($this->answers))->count();
    }

    public function getCorrectCountProperty(): int
    {
        return $this->questions->filter($this->isCorrect(...))->count();
    }

    //--- --- Helpers -------------------------------------------------------------------------------------------------

    public function isCorrect(Question $question): bool
    {
        $answer = $question->answers->firstWhere('id', $this->answers[$question->id] ?? null);

        return (bool) $answer?->is_correct;
    }

    /**
     * Data for the results view.
     */
    protected function results(): array
    {
        $domainScores = DomainScore::forQuestions($this->questions, $this->isCorrect(...));

        return [
            'percent'      => (int) round($this->correctCount * 100 / $this->questions->count()),
            'domainScores' => $domainScores,
            'weakest'      => collect($domainScores)->filter(fn (DomainScore $score) => $score->correct < $score->total)->sortBy(fn (DomainScore $score) => $score->percent())->first(),
        ];
    }

    //--- --- Actions -------------------------------------------------------------------------------------------------

    public function showQuestion(int $index): void
    {
        if (!$this->questions->has($index)) return;

        $this->currentIndex = $index;

        $this->dispatch('question-changed');
    }

    /**
     * Start a practice test with only the questions that were missed.
     */
    public function practiceMissed()
    {
        $missed = $this->questions->reject($this->isCorrect(...))->pluck('id');

        if ($missed->isEmpty()) return null;

        Questions::prepareMissed($missed->shuffle()->all());

        return $this->redirectRoute('practice.missed');
    }
}
