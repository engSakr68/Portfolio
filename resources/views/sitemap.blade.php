{{-- The tag is split because servers with short_open_tag on would run it as PHP. --}}
{!! '<'.'?xml version="1.0" encoding="UTF-8"?'.'>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{{ route('home') }}</loc>
        <lastmod>{{ date('Y-m-d', $lastModified) }}</lastmod>
    </url>
</urlset>
