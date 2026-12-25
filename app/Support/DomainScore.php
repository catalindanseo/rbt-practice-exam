<?php

namespace App\Support;

use App\Enums\ExamDomain;
use App\Models\Question;
use Illuminate\Support\Collection;

/**
 * Score for one content area of the exam.
 */
class DomainScore
{
    public function __construct(
        public readonly ExamDomain $domain,
        public readonly int $correct,
        public readonly int $total,
    ) {
    }

    public function percent(): int
    {
        return (int) round($this->correct * 100 / $this->total);
    }

    /**
     * Group the questions by content area. Questions without a content area are left out.
     *
     * @param Collection<int, Question> $questions
     * @param callable(Question): bool $isCorrect
     * @return array<DomainScore>
     */
    public static function forQuestions(Collection $questions, callable $isCorrect): array
    {
        $scores = [];

        foreach (ExamDomain::cases() as $domain) {
            $group = $questions->where('domain', $domain);

            if ($group->isNotEmpty())
                $scores[] = new self($domain, $group->filter($isCorrect)->count(), $group->count());
        }

        return $scores;
    }
}
