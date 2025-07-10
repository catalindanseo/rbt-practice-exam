<?php

namespace App\Http\Controllers;

use App\Models\Exam;

class ExamController extends Controller
{
    /**
     * Display the specified resource.
     */
    public function show(string $slug)
    {
        $exams = Exam::query()->get();

        $exam = $exams->firstWhere('slug', $slug);

        return view('exams.show', compact('exams', 'exam'));
    }
}
