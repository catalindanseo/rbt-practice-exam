<?php

namespace Tests\Feature;

use App\Enums\ExamDomain;
use App\Enums\ReportReason;
use App\Filament\Resources\QuestionReportResource\Pages\ListQuestionReports;
use App\Livewire\MockExam;
use App\Livewire\Questions;
use App\Models\Exam;
use App\Models\Question;
use App\Models\QuestionReport;
use App\Models\User;
use App\Support\StudyGuide;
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
            $this->assertStringStartsWith($question->domain->letter() . '.', $question->studyTask()['code']);
        }

        //every task of the outline has a question
        $this->assertEqualsCanonicalizing(
            array_merge(...array_map(fn (ExamDomain $domain) => array_keys(StudyGuide::area($domain)['tasks']), ExamDomain::cases())),
            $this->exam->questions->pluck('task')->unique()->values()->all(),
        );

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
            ->assertSee('1 of 85 correct')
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
        $this->freezeSecond();

        $first = $this->exam->questions[0];

        Livewire::test(MockExam::class, ['exam' => $this->exam])
            ->call('start')
            ->call('selectAnswer', $this->answerID($first, true))
            ->call('toggleFlag');

        $this->travel(10)->minutes();

        $exam = Livewire::test(MockExam::class, ['exam' => $this->exam->fresh()])
            ->assertSet('flagged', [$first->id]);

        $this->assertSame(80 * 60, $exam->instance()->getSecondsLeftProperty());
    }

    public function test_mock_exam_is_reviewed_before_it_is_submitted(): void
    {
        [$first, $second] = $this->exam->questions;

        Livewire::test(MockExam::class, ['exam' => $this->exam])
            ->call('start')
            ->call('selectAnswer', $this->answerID($first, true))
            ->call('toggleFlag')
            ->call('review')
            ->assertSee('Review before you submit')
            ->assertSee('Unanswered 84')
            ->assertSee('Marked 1')
            ->assertSee('84 questions without an answer')
            ->assertDontSee($first->explanation_correct)
            ->call('showQuestion', 1)
            ->assertDontSee('Review before you submit')
            ->assertSee($second->title);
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
            ->assertSee($questions[0]->explanation_correct)
            ->call('showQuestion', 1)
            ->assertSee($questions[1]->title)
            ->call('finish')
            ->assertSee('1 of ' . $questions->count() . ' correct');
    }

    public function test_practice_keeps_the_first_answer_and_continues_after_a_refresh(): void
    {
        $question = $this->exam->questions->firstWhere('domain', ExamDomain::Ethics);
        $wrong = $this->answerID($question, false);

        Livewire::test(Questions::class, ['domain' => ExamDomain::Ethics])
            ->call('selectAnswer', $wrong)
            ->call('selectAnswer', $this->answerID($question, true))
            ->assertSet('answers', [$question->id => $wrong]);

        Livewire::test(Questions::class, ['domain' => ExamDomain::Ethics])
            ->assertSet('answers', [$question->id => $wrong])
            ->assertSee('Not quite')
            ->call('startOver')
            ->assertSet('answers', [])
            ->assertDontSee('Not quite');
    }

    public function test_missed_questions_can_be_practiced_again(): void
    {
        $this->get('/practice/missed')->assertRedirect('/');

        $questions = $this->exam->questions->where('domain', ExamDomain::Ethics)->values();
        $test = Livewire::test(Questions::class, ['domain' => ExamDomain::Ethics]);

        foreach ($questions as $index => $question) {
            $test->call('showQuestion', $index)->call('selectAnswer', $this->answerID($question, $index > 1));
        }

        $test->call('finish')->call('practiceMissed')->assertRedirect('/practice/missed');

        $this->get('/practice/missed')->assertOk()->assertSee('Question 1 of 2');

        Livewire::test(Questions::class, ['missed' => true])
            ->assertCount('questionIDs', 2)
            ->assertSet('answers', [])
            ->call('startOver')
            ->assertCount('questionIDs', 2);
    }

    public function test_problems_with_a_question_can_be_reported(): void
    {
        $question = $this->exam->questions->firstWhere('domain', ExamDomain::Ethics);
        $other = $this->exam->questions->firstWhere('domain', ExamDomain::DataCollection);

        $test = Livewire::test(Questions::class, ['domain' => ExamDomain::Ethics])
            ->call('selectAnswer', $this->answerID($question, true))
            ->assertSee('Report a problem')
            ->call('reportQuestion', $question->id, 'unclear', ' Typo in answer B. ')
            ->assertReturned(true)
            ->call('reportQuestion', $question->id, 'unknown')
            ->assertReturned(false)
            ->call('reportQuestion', $other->id, 'unclear')
            ->assertReturned(false);

        $report = QuestionReport::query()->sole();

        $this->assertTrue($report->question->is($question));
        $this->assertSame(ReportReason::Unclear, $report->reason);
        $this->assertSame('Typo in answer B.', $report->details);

        //one visitor cannot flood the list
        for ($i = 0; $i < 30; $i++) $test->call('reportQuestion', $question->id, 'other');

        $test->assertReturned(false);
        $this->assertSame(20, QuestionReport::query()->count());
    }

    public function test_reports_are_listed_in_the_admin_panel(): void
    {
        $question = $this->exam->questions[0];
        $report = $question->reports()->create(['reason' => ReportReason::WrongAnswer, 'details' => 'Should be B.']);

        $this->actingAs(User::factory()->create());

        Livewire::test(ListQuestionReports::class)
            ->assertCanSeeTableRecords([$report])
            ->assertSee('Should be B.')
            ->callTableAction('delete', $report);

        $this->assertModelMissing($report);
        $this->assertModelExists($question);
    }

    public function test_home_starts_with_ten_random_questions(): void
    {
        $this->get('/')->assertOk()->assertSee('Question 1 of 10');

        Livewire::test(Questions::class)->assertCount('questionIDs', 10);
    }

    public function test_practice_survives_a_deleted_question(): void
    {
        $test = Livewire::test(Questions::class, ['domain' => ExamDomain::Ethics])->call('showQuestion', 11);

        Question::query()->where('domain', ExamDomain::Ethics)->latest('id')->first()->delete();

        $test->call('$refresh')->assertOk()->assertSee('of 11');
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

    public function test_explanations_link_to_the_study_guide(): void
    {
        $test = Livewire::test(Questions::class, ['domain' => ExamDomain::Ethics]);
        $question = $test->instance()->currentQuestion;
        $link = $question->studyTask()['url'];

        $test->assertDontSee($link)
            ->call('selectAnswer', $this->answerID($question, true))
            ->assertSee($link);
    }

    public function test_sitemap_lists_the_practice_pages(): void
    {
        $this->get('/sitemaps')->assertRedirect('/sitemap.xml')->assertStatus(301);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee(url('/practice/ethics'))
            ->assertSee(url('/flashcards'))
            ->assertSee(url('/quizzes/' . $this->exam->slug));
    }
}
