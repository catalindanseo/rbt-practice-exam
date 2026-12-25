<urlset xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
        xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd"
        xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
>
    <url>
        <loc>{{ route('home') }}</loc>

        <priority>1</priority>
    </url>

    @foreach($exams as $exam)
        <url>
            <loc>{{ route('exam.show', $exam->slug) }}</loc>

            <lastmod>{{ $exam->updated_at->format('Y-m-d') }}</lastmod>

            <priority>0.8</priority>
        </url>
    @endforeach

    @foreach($domains as $domain)
        <url>
            <loc>{{ route('practice.domain', $domain) }}</loc>

            <priority>0.8</priority>
        </url>
    @endforeach

    <url>
        <loc>{{ route('flashcards') }}</loc>

        <priority>0.8</priority>
    </url>

    <url>
        <loc>{{ route('about') }}</loc>

        <priority>0.7</priority>
    </url>

    <url>
        <loc>{{ route('privacy') }}</loc>

        <priority>0.5</priority>
    </url>
</urlset>
