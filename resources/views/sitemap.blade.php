<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach ($staticPaths as $entry)
    <url>
        <loc>{{ $baseUrl . $entry['path'] }}</loc>
        <changefreq>{{ $entry['changefreq'] }}</changefreq>
        <priority>{{ $entry['priority'] }}</priority>
    </url>
@endforeach
@foreach ($products as $product)
    <url>
        <loc>{{ $baseUrl }}/product/{{ ltrim($product->slug, '/') }}</loc>
        @if ($product->updated_at ?? $product->created_at)
        <lastmod>{{ ($product->updated_at ?? $product->created_at)->toAtomString() }}</lastmod>
        @endif
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
@endforeach
@foreach ($posts as $post)
    <url>
        <loc>{{ $baseUrl }}/{{ ltrim($post->slug, '/') }}</loc>
        @if ($post->updated_at ?? $post->created_at)
        <lastmod>{{ ($post->updated_at ?? $post->created_at)->toAtomString() }}</lastmod>
        @endif
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
@endforeach
</urlset>
