<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $base = rtrim((string) business('site_url', config('app.url')), '/');

        $urls = [
            ['loc' => $base.'/', 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => $base.'/servicos', 'priority' => '0.9', 'changefreq' => 'weekly'],
        ];

        foreach (array_keys(seo_services() ?? []) as $slug) {
            $urls[] = [
                'loc' => $base.'/servicos/'.$slug,
                'priority' => '0.85',
                'changefreq' => 'monthly',
            ];
        }

        $urls = array_merge($urls, [
            ['loc' => $base.'/sobre', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => $base.'/contato', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => $base.'/politicas-de-atendimento', 'priority' => '0.4', 'changefreq' => 'yearly'],
        ]);

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

        foreach ($urls as $url) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>'.e($url['loc'])."</loc>\n";
            $xml .= '    <changefreq>'.($url['changefreq'] ?? 'weekly')."</changefreq>\n";
            $xml .= '    <priority>'.$url['priority']."</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
