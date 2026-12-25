<?php

namespace App\Livewire;

use App\Livewire\Concerns\AnswersQuestions;
use App\Models\Exam;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * Timed exam: the answers are only checked at the end, like on the official exam.
 */
class MockExam extends Component
{
    use AnswersQuestions {
        showQuestion as private openQuestion;
    }

    #[Locked]
    public Exam $exam;

    #[Locked]
    public ?int $startedAt = null;

    #[Locked]
    public array $flagged = []; //question IDs marked for review

    #[Locked]
    public bool $reviewing = false; //the list with all the questions, before the exam is submitted

    private const STATE = ['startedAt', 'finishedAt', 'answers', 'flagged', 'reviewing', 'currentIndex'];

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
        $this->finishWhenTimeIsUp();

        return view('livewire.mock-exam', $this->finishedAt ? $this->results() : []);
    }

    //--- --- Properties ----------------------------------------------------------------------------------------------

    public function getQuestionsProperty(): Collection
    {
        return $this->exam->loadMissing('questions.answers')->questions;
    }

    public function getSecondsLeftProperty(): int
    {
        return max(0, $this->startedAt + $this->exam->duration_minutes * 60 - now()->timestamp);
    }

    //--- --- Helpers -------------------------------------------------------------------------------------------------

    private function isRunning(): bool
    {
        return $this->startedAt && !$this->finishedAt;
    }

    private function finishWhenTimeIsUp(): void
    {
        if ($this->isRunning() && $this->secondsLeft === 0) $this->finish();
    }

    protected function sessionKey(): string
    {
        return 'mock-exam-' . $this->exam->id;
    }

    protected function resultLink(): array
    {
        return ['title' => $this->exam->title, 'url' => route('exam.show', $this->exam->slug)];
    }

    //--- --- Actions -------------------------------------------------------------------------------------------------

    public function start(): void
    {
        $this->reset(self::STATE);

        $this->startedAt = now()->timestamp;

        $this->dispatch('question-changed');
    }

    public function selectAnswer(int $answerID): void
    {
        if (!$this->isRunning() || !$this->currentQuestion->answers->contains('id', $answerID)) return;

        $this->answers[$this->currentQuestion->id] = $answerID;
    }

    public function showQuestion(int $index): void
    {
        $this->reviewing = false;

        $this->openQuestion($index);
    }

    public function review(): void
    {
        $this->reviewing = true;

        $this->dispatch('question-changed');
    }

    public function toggleFlag(): void
    {
        $id = $this->currentQuestion->id;

        $this->flagged = in_array($id, $this->flagged)
            ? array_values(array_diff($this->flagged, [$id]))
            : [...$this->flagged, $id];
    }

    public function finish(): void
    {
        if (!$this->isRunning()) return;

        $this->finishedAt = min(now()->timestamp, $this->startedAt + $this->exam->duration_minutes * 60);

        $this->dispatch('question-changed');
    }
}
