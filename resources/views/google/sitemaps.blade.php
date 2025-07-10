<urlset xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
        xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd"
        xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
>
    <url>
        <loc>{{ route('home') }}</loc>

        <lastmod>2025-07-10</lastmod>

        <priority>1</priority>
    </url>

    @foreach($exams as $exam)
        <url>
            <loc>{{ route('exam.show', $exam->slug) }}</loc>

            <lastmod>{{ $exam->created_at->format('Y-m-d') }}</lastmod>

            <priority>0.8</priority>
        </url>
    @endforeach

    <url>
        <loc>{{ route('about') }}</loc>

        <lastmod>2025-07-10</lastmod>

        <priority>0.7</priority>
    </url>

    <url>
        <loc>{{ route('privacy') }}</loc>

        <lastmod>2025-07-10</lastmod>

        <priority>0.5</priority>
    </url>
</urlset>
