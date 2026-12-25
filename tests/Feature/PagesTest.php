<?php

namespace Tests\Feature;

use App\Models\Exam;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function createExam(string $title, ?string $description = null): Exam
    {
        $exam = Exam::query()->create(['title' => $title, 'description' => $description]);

        $question = $exam->questions()->create(['title' => 'What is reinforcement?']);
        $question->answers()->create(['title' => 'Correct answer', 'is_correct' => true]);

        return $exam;
    }

    public function test_static_pages_have_their_own_title_and_description(): void
    {
        foreach (['/' => 'RBT Practice Exam - Free', '/about' => 'About Us', '/privacy-policy' => 'Privacy Policy'] as $url => $title) {
            $this->get($url)
                ->assertOk()
                ->assertSee('<title>' . $title, false)
                ->assertDontSee('<meta name="description" content="">', false);
        }
    }

    public function test_home_shows_the_2026_exam_outline(): void
    {
        $this->get('/')->assertSeeInOrder([
            'Data Collection and Graphing</h3>', '13</b> questions',
            'Behavior Assessment</h3>', '8</b> questions',
            'Behavior Acquisition</h3>', '19</b> questions',
            'Behavior Reduction</h3>', '14</b> questions',
            'Documentation and Reporting</h3>', '10</b> questions',
            'Ethics</h3>', '11</b> questions',
        ], false);
    }

    public function test_exam_page_shows_the_quiz_and_its_own_meta(): void
    {
        $this->createExam('Practice Test 1', 'Covers "measurement" basics.');

        $this->get('/quizzes/practice-test-1?utm_source=x')
            ->assertOk()
            ->assertSee('What is reinforcement?')
            ->assertSee('<title>Practice Test 1 | RBT Practice Exam</title>', false)
            ->assertSee('content="Covers &quot;measurement&quot; basics."', false)
            ->assertSee('<link rel="canonical" href="' . url('/quizzes/practice-test-1') . '">', false);
    }

    public function test_unknown_exam_returns_404(): void
    {
        $this->get('/quizzes/unknown')->assertNotFound();
    }

    public function test_exam_without_questions_does_not_crash(): void
    {
        Exam::query()->create(['title' => 'Empty']);

        $this->get('/quizzes/empty')->assertOk()->assertSee('coming soon');
    }

    public function test_renaming_an_exam_keeps_its_url(): void
    {
        $exam = $this->createExam('Practice Test 1');
        $exam->update(['title' => 'Renamed']);

        $this->get('/quizzes/practice-test-1')->assertOk()->assertSee('Renamed');
    }

    public function test_a_reused_title_gets_a_different_url(): void
    {
        $this->createExam('Practice Test 1')->update(['title' => 'Renamed']);

        $this->assertSame('practice-test-1-2', $this->createExam('Practice Test 1')->slug);
    }
}
