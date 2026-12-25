<?php

namespace Tests\Feature;

use App\Enums\ExamDomain;
use App\Livewire\MockExam;
use App\Livewire\Questions;
use App\Models\Exam;
use App\Models\Question;
use Database\Seeders\MockExamSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PracticeTest extends TestCase
{
    use RefreshDatabase;

    private Exam $exam;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(MockExamSeeder::class);

        $this->exam = Exam::query()->with('questions.answers')->sole();
    }

    private function answerID(Question $question, bool $correct): int
    {
        return $question->answers->firstWhere('is_correct', $correct)->id;
    }

    public function test_seeder_creates_a_complete_exam_only_once(): void
    {
        $this->seed(MockExamSeeder::class);

        $this->assertSame(1, Exam::query()->count());
        $this->assertCount(85, $this->exam->questions);
        $this->assertSame(75, array_sum(array_map(fn (ExamDomain $domain) => $domain->officialQuestions(), ExamDomain::cases())));

        foreach ($this->exam->questions as $question) {
            $this->assertCount(4, $question->answers);
            $this->assertCount(1, $question->answers->where('is_correct', true));
            $this->assertNotEmpty($question->explanation_correct);
        }

        foreach (ExamDomain::cases() as $domain) {
            $this->assertGreaterThanOrEqual($domain->officialQuestions(), $this->exam->questions->where('domain', $domain)->count());
        }
    }

    public function test_mock_exam_hides_the_answers_until_it_is_submitted(): void
    {
        [$first, $second] = $this->exam->questions;

        Livewire::test(MockExam::class, ['exam' => $this->exam])
            ->assertSee('Start the exam')
            ->call('start')
            ->assertSee($first->title)
            ->call('selectAnswer', $this->answerID($first, true))
            ->assertDontSee($first->explanation_correct)
            ->call('showQuestion', 1)
            ->call('selectAnswer', $this->answerID($second, false))
            ->call('finish')
            ->assertSee('1 of 85 correct (1%)')
            ->assertSee('You answered 2 of 85 questions')
            ->assertSee('Score by content area')
            ->assertSee($first->explanation_correct);
    }

    public function test_mock_exam_ignores_answers_of_another_question(): void
    {
        [, $second] = $this->exam->questions;

        Livewire::test(MockExam::class, ['exam' => $this->exam])
            ->call('start')
            ->call('selectAnswer', $this->answerID($second, true))
            ->assertSet('answers', []);
    }

    public function test_mock_exam_continues_after_a_refresh(): void
    {
        $first = $this->exam->questions[0];

        Livewire::test(MockExam::class, ['exam' => $this->exam])
            ->call('start')
            ->call('selectAnswer', $this->answerID($first, true))
            ->call('toggleFlag');

        $this->travel(10)->minutes();

        $exam = Livewire::test(MockExam::class, ['exam' => $this->exam->fresh()])
            ->assertSee('1 of 85 answered')
            ->assertSet('flagged', [$first->id]);

        $this->assertSame(80 * 60, $exam->instance()->getSecondsLeftProperty());
    }

    public function test_mock_exam_ends_when_the_time_is_up(): void
    {
        $first = $this->exam->questions[0];

        $exam = Livewire::test(MockExam::class, ['exam' => $this->exam])->call('start');

        $this->travel(91)->minutes();

        $exam->call('selectAnswer', $this->answerID($first, true))
            ->assertSet('answers', [])
            ->assertSee('0 of 85 correct')
            ->assertSee('in 90 minutes');
    }

    public function test_domain_practice_only_has_questions_from_that_domain(): void
    {
        $this->get('/practice/ethics')->assertOk()->assertSee('Ethics Practice Questions');
        $this->get('/practice/unknown')->assertNotFound();

        $questions = $this->exam->questions->where('domain', ExamDomain::Ethics)->values();

        Livewire::test(Questions::class, ['domain' => ExamDomain::Ethics])
            ->assertSee($questions[0]->title)
            ->call('selectAnswer', $this->answerID($questions[0], true))
            ->call('submitAnswer')
            ->assertSee($questions[0]->explanation_correct)
            ->call('nextQuestion')
            ->assertSee($questions[1]->title)
            ->call('finishTest')
            ->assertSee('1 of ' . $questions->count());
    }

    public function test_domain_without_questions_does_not_crash(): void
    {
        Question::query()->where('domain', ExamDomain::Ethics)->delete();

        $this->get('/practice/ethics')->assertOk()->assertSee('coming soon');
        $this->get('/')->assertOk()->assertDontSee('/practice/ethics')->assertSee('/practice/behavior-reduction');
    }

    public function test_flashcards_cover_every_domain(): void
    {
        $response = $this->get('/flashcards')->assertOk();

        foreach (ExamDomain::cases() as $domain) {
            $response->assertSee($domain->getLabel());
        }
    }

    public function test_sitemap_lists_the_new_pages(): void
    {
        $this->get('/sitemaps')
            ->assertOk()
            ->assertSee(url('/practice/ethics'))
            ->assertSee(url('/flashcards'))
            ->assertSee(url('/quizzes/' . $this->exam->slug));
    }
}
