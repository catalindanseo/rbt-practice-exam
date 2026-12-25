<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Question;
use Illuminate\Support\Carbon;

class SitemapController extends Controller
{
    /**
     * Prepare the sitemap for the search engines.
     */
    public function index()
    {
        $exams = Exam::query()->withMax('questions', 'updated_at')->get();
        $domains = Question::practiceDomains();
        $questionDates = Question::query()->toBase()->groupBy('domain')->selectRaw('domain, max(updated_at) as updated_at')->pluck('updated_at', 'domain');

        $checkedAt = Carbon::parse(config('site.checked_at'));

        return response()
            ->view('google.sitemap', compact('exams', 'domains', 'questionDates', 'checkedAt'))
            ->header('Content-Type', 'application/xml');
    }

    /**
     * Tell the search engines what to read and where the sitemap is.
     */
    public function robots()
    {
        $lines = ['User-agent: *', 'Disallow: /admin', '', 'Sitemap: ' . route('sitemap')];

        return response(implode("\n", $lines) . "\n")->header('Content-Type', 'text/plain');
    }
}
