<?php

namespace App\Livewire;

use App\Enums\ExamDomain;
use App\Livewire\Concerns\AnswersQuestions;
use App\Models\Exam;
use App\Models\Question;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * Practice test: every answer is checked and explained right away.
 */
class Questions extends Component
{
    use AnswersQuestions;

    public const QUICK_QUESTIONS = 10;

    //what is practiced: an exam, a content area, the missed questions or, by default, a few random questions
    #[Locked]
    public ?Exam $exam = null;

    #[Locked]
    public ?ExamDomain $domain = null;

    #[Locked]
    public bool $missed = false;

    #[Locked]
    public array $questionIDs = [];

    private const STATE = ['questionIDs', 'answers', 'currentIndex', 'finishedAt'];

    /**
     * Continue the test from this browser session, so a page refresh does not lose it.
     */
    public function mount(): void
    {
        $this->fill(session($this->sessionKey(), []));

        if ($this->questions->isEmpty()) $this->startOver();
    }

    public function dehydrate(): void
    {
        session([$this->sessionKey() => $this->only(self::STATE)]);
    }

    public function render()
    {
        $view = $this->finishedAt && $this->questions->isNotEmpty() ? $this->results() : [];

        return view('livewire.questions', $view);
    }

    //--- --- Properties ----------------------------------------------------------------------------------------------

    public function getQuestionsProperty(): Collection
    {
        $order = array_flip($this->questionIDs);

        return Question::query()
            ->with('answers')
            ->findMany($this->questionIDs)
            ->sortBy(fn (Question $question) => $order[$question->id])
            ->values();
    }

    //--- --- Helpers -------------------------------------------------------------------------------------------------

    protected function sessionKey(): string
    {
        return 'practice-' . match (true) {
            $this->exam !== null   => 'exam-' . $this->exam->id,
            $this->domain !== null => $this->domain->value,
            $this->missed          => 'missed',
            default                => 'quick',
        };
    }

    protected function resultLink(): array
    {
        return match (true) {
            $this->exam !== null   => ['title' => $this->exam->title, 'url' => route('exam.show', $this->exam->slug)],
            $this->domain !== null => ['title' => $this->domain->getLabel(), 'url' => route('practice.domain', $this->domain)],
            $this->missed          => ['title' => 'Missed questions', 'url' => route('practice.missed')],
            default                => ['title' => 'Quick practice', 'url' => route('home')],
        };
    }

    /**
     * Set the questions for the next "missed questions" practice.
     */
    public static function prepareMissed(array $questionIDs): void
    {
        session(['practice-missed' => ['questionIDs' => $questionIDs]]);
    }

    private function newQuestionIDs(): array
    {
        //practice the same missed questions again
        if ($this->missed) return $this->questionIDs;

        $query = Question::query();

        return match (true) {
            $this->exam !== null   => $query->where('exam_id', $this->exam->id)->orderBy('id')->pluck('id')->all(),
            $this->domain !== null => $query->where('domain', $this->domain)->orderBy('id')->pluck('id')->all(),
            default                => $query->inRandomOrder()->limit(self::QUICK_QUESTIONS)->pluck('id')->all(),
        };
    }

    //--- --- Actions -------------------------------------------------------------------------------------------------

    public function startOver(): void
    {
        $this->reset('answers', 'currentIndex', 'finishedAt');

        $this->questionIDs = $this->newQuestionIDs();

        unset($this->questions);
    }

    public function selectAnswer(int $answerID): void
    {
        $question = $this->currentQuestion;

        //the first answer counts
        if (isset($this->answers[$question->id]) || !$question->answers->contains('id', $answerID)) return;

        $this->answers[$question->id] = $answerID;

        $this->dispatch('answer-checked');
    }

    public function finish(): void
    {
        $this->finishedAt = now()->timestamp;

        $this->dispatch('question-changed');
    }
}
