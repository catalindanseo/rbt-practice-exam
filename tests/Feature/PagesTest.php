<?php

namespace Tests\Feature;

use App\Enums\ExamDomain;
use App\Models\Exam;
use App\Providers\AppServiceProvider;
use App\Support\StudyGuide;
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
        $pages = [
            '/'                         => 'Free RBT Practice Exam',
            '/rbt-exam'                 => 'RBT Exam',
            '/how-to-become-an-rbt'     => 'How to Become an RBT',
            '/study-guide'              => 'RBT Study Guide',
            '/flashcards'               => '78 Free RBT Flashcards',
            '/about'                    => 'About Us',
            '/privacy-policy'           => 'Privacy Policy',
        ];

        foreach (ExamDomain::cases() as $domain) $pages['/study-guide/' . $domain->value] = 'RBT ' . $domain->getLabel() . ' Study Guide';

        $descriptions = [];

        foreach ($pages as $url => $title) {
            $html = $this->get($url)
                ->assertOk()
                ->assertSee('<title>' . $title, false)
                ->assertSee('<link rel="canonical" href="' . url($url) . '">', false)
                ->getContent();

            preg_match('/<meta name="description" content="([^"]+)">/', $html, $match);

            //longer descriptions are cut in the search results
            $this->assertLessThanOrEqual(160, mb_strlen(html_entity_decode($match[1])), $url);

            $descriptions[] = $match[1];
        }

        $this->assertSame($descriptions, array_unique($descriptions));
    }

    public function test_structured_data_is_valid_json(): void
    {
        foreach (['/' => 'WebSite', '/rbt-exam' => 'Article', '/study-guide/ethics' => 'BreadcrumbList', '/flashcards' => 'Quiz'] as $url => $type) {
            preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $this->get($url)->getContent(), $matches);

            $types = array_map(fn (string $json) => json_decode($json, true, flags: JSON_THROW_ON_ERROR)['@type'], $matches[1]);

            $this->assertContains($type, $types, $url);
        }
    }

    public function test_study_guide_explains_every_task_of_the_outline(): void
    {
        $tasks = ['data-collection' => 8, 'behavior-assessment' => 3, 'behavior-acquisition' => 11, 'behavior-reduction' => 7, 'documentation-reporting' => 4, 'ethics' => 10];

        foreach ($tasks as $value => $count) {
            $domain = ExamDomain::from($value);
            $response = $this->get('/study-guide/' . $value)->assertOk();

            for ($number = 1; $number <= $count; $number++) {
                $code = $domain->letter() . '.' . $number;

                $this->assertNotNull(StudyGuide::task($code), $code);
                $response->assertSee('id="' . StudyGuide::anchor($code) . '"', false);
            }

            $this->assertCount($count, StudyGuide::area($domain)['tasks']);
        }

        $this->assertNull(StudyGuide::task('A.99'));
        $this->assertNull(StudyGuide::task('X.1'));
        $this->get('/study-guide/unknown')->assertNotFound()->assertSee('We can\'t find this page', false);
    }

    public function test_search_engines_get_the_public_address(): void
    {
        config(['site.url' => 'https://example.com']);
        (new AppServiceProvider($this->app))->boot();

        $this->createExam('Practice Test 1');

        $this->get('/robots.txt')->assertOk()->assertSee('Sitemap: https://example.com/sitemap.xml')->assertSee('Disallow: /admin');
        $this->get('/study-guide')->assertSee('<link rel="canonical" href="https://example.com/study-guide">', false);

        $xml = simplexml_load_string($this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml')->getContent());
        $urls = [];

        foreach ($xml->url as $page) $urls[] = (string) $page->loc;

        foreach (['', '/rbt-exam', '/study-guide/ethics', '/quizzes/practice-test-1'] as $path) $this->assertContains('https://example.com' . $path, $urls);

        $this->assertNotContains('https://example.com/practice/missed', $urls);
        $this->assertSame($urls, array_unique($urls));
    }

    public function test_contact_is_shown_only_when_it_is_set(): void
    {
        config(['site.email' => null, 'site.owner' => null]);

        $this->get('/about')->assertDontSee('Contact');
        $this->get('/privacy-policy')->assertDontSee('mailto:');

        config(['site.email' => 'hello@example.com', 'site.owner' => 'Example SRL']);

        $this->get('/about')->assertSee('hello@example.com')->assertSee('Example SRL');
        $this->get('/privacy-policy')->assertSee('hello@example.com')->assertSee('Example SRL');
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
