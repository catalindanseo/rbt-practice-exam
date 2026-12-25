<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Question;
use Throwable;

class SitemapController extends Controller
{
    /**
     * Prepare the sitemap for the search engines.
     *
     * @throws Throwable
     */
    public function index()
    {
        $exams = Exam::query()->get();
        $domains = Question::practiceDomains();

        $content = view('google.sitemaps', compact('exams', 'domains'))->render();

        return response($content)->header('Content-Type', 'text/xml');
    }
}
