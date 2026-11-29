{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @php
        // File modification times keep <lastmod> stable between requests instead of
        // reporting "now" on every crawl, which search engines learn to ignore.
        $newestModified = function (string $path): int {
            if (! is_dir($path)) {
                return is_file($path) ? (int) filemtime($path) : 0;
            }

            $latest = 0;
            $files = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS)
            );

            foreach ($files as $file) {
                if ($file->isFile() && $file->getExtension() === 'php') {
                    $latest = max($latest, $file->getMTime());
                }
            }

            return $latest;
        };

        $siteModified = max(
            $newestModified(resource_path('views/marketing')),
            $newestModified(resource_path('views/components')),
            $newestModified(resource_path('views/layouts/marketing.blade.php')),
        );

        $pages = [
            [
                'url' => route('home'),
                'lastmod' => $siteModified ?: time(),
                'changefreq' => 'weekly',
                'priority' => '1.0',
            ],
            ...(filled(config('site.app_url')) ? [[
                'url' => route('get-started'),
                'lastmod' => $newestModified(resource_path('views/marketing/get-started.blade.php')) ?: time(),
                'changefreq' => 'monthly',
                'priority' => '0.8',
            ]] : []),
            [
                'url' => route('privacy'),
                'lastmod' => $newestModified(resource_path('views/legal/privacy.blade.php')) ?: time(),
                'changefreq' => 'yearly',
                'priority' => '0.3',
            ],
            [
                'url' => route('terms'),
                'lastmod' => $newestModified(resource_path('views/legal/terms.blade.php')) ?: time(),
                'changefreq' => 'yearly',
                'priority' => '0.3',
            ],
        ];
    @endphp

    @foreach ($pages as $page)
        <url>
            <loc>{{ $page['url'] }}</loc>
            <lastmod>{{ date(DATE_ATOM, $page['lastmod']) }}</lastmod>
            <changefreq>{{ $page['changefreq'] }}</changefreq>
            <priority>{{ $page['priority'] }}</priority>
        </url>
    @endforeach
</urlset>
