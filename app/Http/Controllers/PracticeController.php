<?php

namespace App\Http\Controllers;

use App\Enums\ExamDomain;
use App\Models\Exam;
use App\Models\Question;

class PracticeController extends Controller
{
    /**
     * Practice the questions of one content area. Unknown areas return 404.
     */
    public function domain(ExamDomain $domain)
    {
        $exams = Exam::query()->get();
        $hasQuestions = Question::query()->where('domain', $domain)->exists();

        return view('practice.domain', compact('exams', 'domain', 'hasQuestions'));
    }

    /**
     * Practice the questions missed in the last test. They are kept in the session.
     */
    public function missed()
    {
        if (!session()->has('practice-missed')) return redirect()->route('home');

        $exams = Exam::query()->get();

        return view('practice.missed', compact('exams'));
    }

    /**
     * Display the flashcards.
     */
    public function flashcards()
    {
        $exams = Exam::query()->get();
        $flashcards = require resource_path('content/flashcards.php');

        return view('practice.flashcards', compact('exams', 'flashcards'));
    }
}
