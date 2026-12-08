<?php

namespace App\Http\Controllers;

use App\Services\SitemapGenerator;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function robots(): Response
    {
        $host = request()->getSchemeAndHttpHost();
        $lines = [
            'User-agent: *',
            'Allow: /aventour/assets/',
            'Disallow: /aventour/',
            'Disallow: /aventourhtml-10/',
            'Disallow: /panel-assets/',
            'Disallow: /search',
            'Disallow: /up',
            'Disallow: /index.php',
            '',
            'Sitemap: '.$host.'/sitemap.xml',
        ];

        return response(implode("\n", $lines), 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function sitemap(SitemapGenerator $sitemap): Response
    {
        return response($sitemap->xml(), 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
