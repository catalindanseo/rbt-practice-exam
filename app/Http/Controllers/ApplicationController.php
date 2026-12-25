<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Question;

class ApplicationController extends Controller
{
    /**
     * Display the home page of the application.
     */
    public function home()
    {
        $exams = Exam::query()->withCount('questions')->get();
        $practiceDomains = Question::practiceDomains();

        return view('home', compact('exams', 'practiceDomains'));
    }

    /**
     * Display about us page of the application.
     */
    public function about()
    {
        $exams = Exam::query()->get();

        return view('about', compact('exams'));
    }

    /**
     * Display the privacy page of the application.
     */
    public function privacy()
    {
        $exams = Exam::query()->get();

        return view('privacy', compact('exams'));
    }
}
