<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class NormalizeIndexableUrls
{
    /**
     * Former HTML template filenames that Google can still request.
     *
     * @var array<string, string>
     */
    private const LEGACY_PATHS = [
        'index.html' => '/',
        'index-2.html' => '/',
        'index-3.html' => '/',
        'index-4.html' => '/',
        'about.html' => '/about',
        'team.html' => '/about',
        'contact.html' => '/contact',
        'faq.html' => '/faq',
        'tour.html' => '/packages',
        'tour-2.html' => '/kilimanjaro-treks',
        'tour-details.html' => '/packages',
        'destination-1.html' => '/destinations',
        'destination-2.html' => '/destinations',
        'destination-3.html' => '/destinations',
        'destination-4.html' => '/destinations',
        'gallery.html' => '/destinations',
        'gallery-2.html' => '/destinations',
        'blog.html' => '/blog',
        'blog-2.html' => '/blog',
        'blog-3.html' => '/blog',
        'blog-details.html' => '/blog',
        'comingsoon.html' => '/',
        'error.html' => '/',
        'sendemail.php' => '/contact',
    ];

    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('GET') || $request->isMethod('HEAD')) {
            $redirect = $this->wwwRedirect($request) ?? $this->legacyRedirect($request);
            if ($redirect instanceof RedirectResponse) {
                return $redirect;
            }
        }

        View::share('indexableRobots', $this->robotsDirective($request));

        $response = $next($request);

        if ($request->is('up')) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        return $response;
    }

    private function wwwRedirect(Request $request): ?RedirectResponse
    {
        $appHost = parse_url((string) config('app.url'), PHP_URL_HOST);

        if (! is_string($appHost) || $appHost === '') {
            return null;
        }

        if (strcasecmp($request->getHost(), 'www.'.$appHost) !== 0) {
            return null;
        }

        return redirect()->away(rtrim((string) config('app.url'), '/').$request->getRequestUri(), 301);
    }

    private function legacyRedirect(Request $request): ?RedirectResponse
    {
        $path = $request->path();

        if ($path === 'index.php' || str_starts_with($path, 'index.php/')) {
            $remainder = trim(substr($path, strlen('index.php')), '/');

            return redirect()->to($remainder === '' ? '/' : '/'.$remainder, 301);
        }

        $target = self::LEGACY_PATHS[$path] ?? null;

        if ($target === null) {
            return null;
        }

        return redirect()->to($target, 301);
    }

    private function robotsDirective(Request $request): string
    {
        if ($request->query() !== []) {
            return 'noindex, follow';
        }

        return 'index, follow, max-image-preview:large, max-snippet:-1';
    }
}
