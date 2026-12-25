<?php

namespace Database\Seeders;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Random\Engine\Mt19937;
use Random\Randomizer;

class MockExamSeeder extends Seeder
{
    public const TITLE = 'Full-Length RBT Mock Exam';

    /**
     * Create the full-length mock exam. It is safe to run more than once.
     */
    public function run(): void
    {
        if (Exam::query()->where('title', self::TITLE)->exists()) return;

        //a fixed seed gives the same order on every server
        $randomizer = new Randomizer(new Mt19937(2026));

        $questions = [];

        foreach (require database_path('data/mock_exam_questions.php') as $domain => $items) {
            foreach ($items as $item) {
                $questions[] = [$domain, ...$item];
            }
        }

        DB::transaction(function () use ($randomizer, $questions) {
            $exam = Exam::query()->create([
                'title'            => self::TITLE,
                'description'      => 'A free 85-question RBT mock exam with a 90-minute timer, the same length as the official exam. You see your score for each content area and the explanations at the end.',
                'duration_minutes' => 90,
            ]);

            foreach ($randomizer->shuffleArray($questions) as [$domain, $title, $answers, $explanation, $task]) {
                $question = $exam->questions()->create([
                    'domain'              => $domain,
                    'task'                => $task,
                    'title'               => $title,
                    'explanation_correct' => $explanation,
                    'explanation_wrong'   => 'The correct answer is "' . $answers[0] . '". ' . $explanation,
                ]);

                foreach ($randomizer->shuffleArray($answers) as $answer) {
                    $question->answers()->create(['title' => $answer, 'is_correct' => $answer === $answers[0]]);
                }
            }
        });
    }
}
