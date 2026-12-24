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

        abort_if(!$exam, 404);

        return view('exams.show', compact('exams', 'exam'));
    }
}
