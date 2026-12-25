<?php

namespace App\Livewire;

use App\Models\Exam;
use App\Models\Question;
use App\Support\DomainScore;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * Timed exam: the answers are only checked at the end, like on the official exam.
 */
class MockExam extends Component
{
    #[Locked]
    public Exam $exam;

    #[Locked]
    public ?int $startedAt = null;

    #[Locked]
    public ?int $finishedAt = null;

    #[Locked]
    public array $answers = []; //selected answer ID by question ID

    #[Locked]
    public array $flagged = []; //question IDs marked for review

    public int $currentIndex = 0;

    private const STATE = ['startedAt', 'finishedAt', 'answers', 'flagged', 'currentIndex'];

    /**
     * Continue the attempt from this browser session, so a page refresh does not lose it.
     */
    public function mount(): void
    {
        $this->fill(session($this->sessionKey(), []));
    }

    public function hydrate(): void
    {
        $this->finishWhenTimeIsUp();
    }

    public function dehydrate(): void
    {
        session([$this->sessionKey() => $this->only(self::STATE)]);
    }

    public function render()
    {
        $this->exam->loadMissing('questions.answers');

        $this->finishWhenTimeIsUp();

        //questions can be deleted from the admin panel during an attempt
        $this->currentIndex = max(0, min($this->currentIndex, $this->exam->questions->count() - 1));

        return view('livewire.mock-exam', [
            'domainScores' => $this->finishedAt ? DomainScore::forQuestions($this->exam->questions, $this->isCorrect(...)) : [],
        ]);
    }

    //--- --- Properties ----------------------------------------------------------------------------------------------

    public function getCurrentQuestionProperty(): Question
    {
        return $this->exam->questions[$this->currentIndex];
    }

    public function getSecondsLeftProperty(): int
    {
        return max(0, $this->startedAt + $this->exam->duration_minutes * 60 - now()->timestamp);
    }

    public function getAnsweredCountProperty(): int
    {
        return $this->exam->questions->whereIn('id', array_keys($this->answers))->count();
    }

    public function getCorrectCountProperty(): int
    {
        return $this->exam->questions->filter($this->isCorrect(...))->count();
    }

    //--- --- Helpers -------------------------------------------------------------------------------------------------

    public function isCorrect(Question $question): bool
    {
        $answer = $question->answers->firstWhere('id', $this->answers[$question->id] ?? null);

        return (bool) $answer?->is_correct;
    }

    private function isRunning(): bool
    {
        return $this->startedAt && !$this->finishedAt;
    }

    private function finishWhenTimeIsUp(): void
    {
        if ($this->isRunning() && $this->secondsLeft === 0) $this->finish();
    }

    private function sessionKey(): string
    {
        return 'mock-exam-' . $this->exam->id;
    }

    //--- --- Actions -------------------------------------------------------------------------------------------------

    public function start(): void
    {
        $this->reset(self::STATE);

        $this->startedAt = now()->timestamp;
    }

    public function selectAnswer(int $answerID): void
    {
        if (!$this->isRunning() || !$this->currentQuestion->answers->contains('id', $answerID)) return;

        $this->answers[$this->currentQuestion->id] = $answerID;
    }

    public function toggleFlag(): void
    {
        $id = $this->currentQuestion->id;

        $this->flagged = in_array($id, $this->flagged)
            ? array_values(array_diff($this->flagged, [$id]))
            : [...$this->flagged, $id];
    }

    public function showQuestion(int $index): void
    {
        if ($this->exam->questions->has($index)) $this->currentIndex = $index;
    }

    public function finish(): void
    {
        if (!$this->isRunning()) return;

        $this->finishedAt = min(now()->timestamp, $this->startedAt + $this->exam->duration_minutes * 60);
    }
}
