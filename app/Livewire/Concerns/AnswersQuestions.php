<?php

namespace App\Livewire\Concerns;

use App\Enums\ReportReason;
use App\Livewire\Questions;
use App\Models\Question;
use App\Support\DomainScore;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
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

    #[Locked]
    public ?int $finishedAt = null;

    private const REPORTS_PER_HOUR = 20;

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

    /**
     * Name and address of this test in the list with the visitor's results.
     *
     * @return array{title: string, url: string}
     */
    abstract protected function resultLink(): array;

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
            'attempt'      => [
                'id'      => $this->sessionKey() . '-' . $this->finishedAt,
                'date'    => $this->finishedAt,
                'correct' => $this->correctCount,
                'total'   => $this->questions->count(),
                'areas'   => collect($domainScores)->mapWithKeys(fn (DomainScore $score) => [$score->domain->value => $score->percent()])->all(),
                ...$this->resultLink(),
            ],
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

    /**
     * Save a problem that the visitor found in a question. Returns false when it was not saved.
     */
    public function reportQuestion(int $questionID, string $reason, string $details = ''): bool
    {
        $question = $this->questions->find($questionID);
        $reason = ReportReason::tryFrom($reason);

        if (!$question || !$reason) return false;

        return (bool) RateLimiter::attempt(
            'report-question-' . request()->ip(),
            self::REPORTS_PER_HOUR,
            fn () => $question->reports()->create([
                'reason'  => $reason,
                'details' => Str::limit(trim($details), 500, '') ?: null,
            ]),
            3600,
        );
    }
}
