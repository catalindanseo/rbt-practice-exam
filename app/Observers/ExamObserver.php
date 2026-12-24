<?php

namespace App\Observers;

use App\Models\Exam;
use Illuminate\Support\Str;

class ExamObserver
{
    /**
     * Handle the Exam "creating" event.
     *
     * The slug is only generated once, so the public URL stays the same when the exam is renamed.
     */
    public function creating(Exam $exam): void
    {
        $exam->slug = $this->uniqueSlug($exam->title);
    }

    /**
     * Generate a slug that is not used by another exam.
     */
    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;

        for ($suffix = 2; Exam::query()->where('slug', $slug)->exists(); $suffix++) {
            $slug = $base . '-' . $suffix;
        }

        return $slug;
    }
}
