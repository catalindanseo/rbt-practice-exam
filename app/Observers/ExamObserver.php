<?php

namespace App\Observers;

use App\Models\Exam;
use Illuminate\Support\Str;

class ExamObserver
{
    /**
     * Handle the Exam "creating" event.
     */
    public function creating(Exam $exam): void
    {
        $exam->slug = Str::slug($exam->title);
    }

    /**
     * Handle the Exam "updating" event.
     */
    public function updating(Exam $exam): void
    {
        $exam->slug = Str::slug($exam->title);
    }
}
