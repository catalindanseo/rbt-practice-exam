<?php

namespace App\Http\Controllers;

use App\Models\Exam;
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

        $content = view('google.sitemaps', compact('exams'))->render();

        return response($content)->header('Content-Type', 'text/xml');
    }
}
