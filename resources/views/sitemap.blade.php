<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @foreach ($urls as $url)
        <url>
            <loc><?php echo htmlspecialchars($url->loc); ?></loc>
            <lastmod><?php echo htmlspecialchars($url->lastmod); ?></lastmod>
        </url>
    @endforeach
</urlset>
