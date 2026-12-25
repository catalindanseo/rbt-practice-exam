<?php

namespace App\Http\Controllers;

use App\Enums\ExamDomain;
use App\Models\Exam;
use App\Models\Question;
use App\Support\StudyGuide;

class GuideController extends Controller
{
    private const SAMPLE_QUESTIONS = 3;

    /**
     * Display the study guide with all the content areas.
     */
    public function index()
    {
        $exams = Exam::query()->get();

        return view('guides.index', compact('exams'));
    }

    /**
     * Display the study guide of one content area. Unknown areas return 404.
     */
    public function area(ExamDomain $domain)
    {
        $exams = Exam::query()->get();
        $guide = StudyGuide::area($domain);
        $questionsCount = Question::query()->where('domain', $domain)->count();
        $questions = Question::query()->with('answers')->where('domain', $domain)->orderBy('id')->limit(self::SAMPLE_QUESTIONS)->get();

        return view('guides.area', compact('exams', 'domain', 'guide', 'questionsCount', 'questions'));
    }

    /**
     * Display the facts about the exam: format, cost, score and retakes.
     */
    public function exam()
    {
        $exams = Exam::query()->get();

        return view('guides.exam', compact('exams'));
    }

    /**
     * Display the steps to become an RBT.
     */
    public function career()
    {
        $exams = Exam::query()->get();

        return view('guides.career', compact('exams'));
    }
}
