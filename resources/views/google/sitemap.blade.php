@use('App\Enums\ExamDomain')
@use('Illuminate\Support\Carbon')
@php
    $pages = [
        route('home')        => $checkedAt,
        route('exam-guide')  => $checkedAt,
        route('career')      => $checkedAt,
        route('study-guide') => $checkedAt,
        route('flashcards')  => $checkedAt,
        route('about')       => $checkedAt,
        route('privacy')     => $checkedAt,
    ];

    foreach (ExamDomain::cases() as $domain) $pages[route('study-guide.area', $domain)] = $checkedAt;
    foreach ($domains as $domain) $pages[route('practice.domain', $domain)] = Carbon::parse($questionDates[$domain->value]);
    foreach ($exams as $exam) $pages[route('exam.show', $exam->slug)] = Carbon::parse(max($exam->updated_at, $exam->questions_max_updated_at));
@endphp
{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @foreach($pages as $url => $updatedAt)
        <url>
            <loc>{{ $url }}</loc>
            <lastmod>{{ $updatedAt->format('Y-m-d') }}</lastmod>
        </url>
    @endforeach
</urlset>
