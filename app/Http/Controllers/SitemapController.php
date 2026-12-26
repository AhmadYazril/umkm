<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Throwable;

class SitemapController extends Controller
{
    /**
     * Render the XML sitemap for Google Search Console and crawlers.
     */
    public function index(Request $request): Response
    {
        $baseUrl = $this->resolveBaseUrl($request);
        $entries = $this->buildUrlEntries($baseUrl);
        $xml = $this->renderXml($entries);

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    /**
     * Resolve canonical HTTPS base URL in production while preserving local dev hosts.
     */
    private function resolveBaseUrl(Request $request): string
    {
        $host = strtolower($request->getHost());
        $schemeAndHost = rtrim($request->getSchemeAndHttpHost(), '/');

        if ($host === 'nucomu.midverse.my.id' || $host === 'www.nucomu.midverse.my.id') {
            return 'https://nucomu.midverse.my.id';
        }

        if (app()->environment('production') && ! str_ends_with($host, '.test') && ! in_array($host, ['localhost', '127.0.0.1'], true)) {
            return preg_replace('/^http:/i', 'https:', $schemeAndHost) ?? $schemeAndHost;
        }

        return $schemeAndHost;
    }

    /**
     * Collect all indexable public routes and active menu detail URLs.
     *
     * @return list<array{loc: string, changefreq: string, priority: string, lastmod?: string}>
     */
    private function buildUrlEntries(string $baseUrl): array
    {
        $staticRoutes = [
            ['path' => '/', 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['path' => '/about', 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['path' => '/home', 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['path' => '/daftar-menu', 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['path' => '/reservasi', 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['path' => '/nucomu', 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['path' => '/galeri', 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['path' => '/fasilitas', 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['path' => '/event', 'changefreq' => 'weekly', 'priority' => '0.7'],
            ['path' => '/kontak', 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['path' => '/layanan', 'changefreq' => 'monthly', 'priority' => '0.7'],
        ];

        $entries = [];
        foreach ($staticRoutes as $item) {
            $entries[] = [
                'loc' => $baseUrl.($item['path'] === '/' ? '/' : $item['path']),
                'changefreq' => $item['changefreq'],
                'priority' => $item['priority'],
            ];
        }

        try {
            $menus = Menu::available()
                ->whereNotNull('slug')
                ->where('slug', '!=', '')
                ->orderBy('sort_order')
                ->get(['slug', 'updated_at']);

            foreach ($menus as $menu) {
                $entry = [
                    'loc' => $baseUrl.'/menu/'.rawurlencode((string) $menu->slug),
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];

                if ($menu->updated_at !== null) {
                    $entry['lastmod'] = $menu->updated_at->toAtomString();
                }

                $entries[] = $entry;
            }
        } catch (Throwable) {
            // Keep static routes available even if the database is unreachable.
        }

        return $entries;
    }

    /**
     * Build a valid Sitemaps.org 0.9 XML document.
     *
     * @param  list<array{loc: string, changefreq: string, priority: string, lastmod?: string}>  $entries
     */
    private function renderXml(array $entries): string
    {
        $lines = [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
        ];

        foreach ($entries as $entry) {
            $lines[] = '    <url>';
            $lines[] = '        <loc>'.$this->escapeXml($entry['loc']).'</loc>';
            if (isset($entry['lastmod'])) {
                $lines[] = '        <lastmod>'.$this->escapeXml($entry['lastmod']).'</lastmod>';
            }
            $lines[] = '        <changefreq>'.$this->escapeXml($entry['changefreq']).'</changefreq>';
            $lines[] = '        <priority>'.$this->escapeXml($entry['priority']).'</priority>';
            $lines[] = '    </url>';
        }

        $lines[] = '</urlset>';

        return implode("\n", $lines)."\n";
    }

    private function escapeXml(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
