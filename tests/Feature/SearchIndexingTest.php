<?php

it('redirects the front controller url to the homepage', function () {
    $this->get('/index.php')
        ->assertStatus(301)
        ->assertRedirect('/');
});

it('redirects legacy template pages to their live replacements', function () {
    $this->get('/about.html')
        ->assertStatus(301)
        ->assertRedirect('/about');

    $this->get('/contact.html')
        ->assertStatus(301)
        ->assertRedirect('/contact');

    $this->get('/tour.html')
        ->assertStatus(301)
        ->assertRedirect('/packages');

    $this->get('/tour-2.html')
        ->assertStatus(301)
        ->assertRedirect('/kilimanjaro-treks');

    $this->get('/blog-details.html')
        ->assertStatus(301)
        ->assertRedirect('/blog');

    $this->get('/destination-1.html')
        ->assertStatus(301)
        ->assertRedirect('/destinations');

    $this->get('/faq.html')
        ->assertStatus(301)
        ->assertRedirect('/faq');
});

it('keeps query string copies out of the index and canonicalizes the clean url', function () {
    $response = $this->get('/packages?q=serengeti');

    $response->assertOk();
    $response->assertSee('name="googlebot" content="noindex, follow"', false);
    $response->assertSee('rel="canonical" href="'.url('/packages').'"', false);
});

it('keeps the homepage indexable at the trailing slash canonical', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('name="googlebot" content="index, follow, max-image-preview:large, max-snippet:-1"', false);
    $home = rtrim(url('/'), '/').'/';
    $response->assertSee('rel="canonical" href="'.$home.'"', false);
    $response->assertSee('"@id":"'.$home.'#webpage"', false);
    $response->assertSee('"url":"'.$home.'"', false);
});

it('redirects the www host to the configured domain', function () {
    config(['app.url' => 'https://tanzaniasafarisandtrekking.com']);

    $this->get('http://www.tanzaniasafarisandtrekking.com/about')
        ->assertStatus(301)
        ->assertRedirect('https://tanzaniasafarisandtrekking.com/about');
});

it('hides the health endpoint and theme previews from crawlers', function () {
    $this->get('/up')
        ->assertOk()
        ->assertHeader('X-Robots-Tag', 'noindex, nofollow');

    $robots = $this->get(route('robots_txt'));

    $robots->assertOk();
    $robots->assertSee('Allow: /aventour/assets/', false);
    $robots->assertSee('Disallow: /aventour/', false);
    $robots->assertSee('Disallow: /aventourhtml-10/', false);
    $robots->assertSee('Disallow: /panel-assets/', false);
    $robots->assertSee('Disallow: /search', false);
    $robots->assertSee('Disallow: /up', false);
    $robots->assertSee('Disallow: /index.php', false);
    $robots->assertDontSee('Disallow: /'.trim((string) config('app.admin_path'), '/').'/', false);
});
