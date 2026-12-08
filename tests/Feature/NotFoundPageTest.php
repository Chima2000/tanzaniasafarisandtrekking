<?php

it('renders the branded 404 page for unknown urls', function () {
    $this->get('/this-page-definitely-does-not-exist-'.uniqid())
        ->assertNotFound()
        ->assertSee('This trail does not lead anywhere', false)
        ->assertSee('Back to Home', false)
        ->assertSee('Browse Packages', false)
        ->assertSee('name="googlebot" content="noindex, follow"', false)
        ->assertDontSee('rel="canonical" href="'.url('/').'"', false)
        ->assertDontSee('rel="canonical" href="'.rtrim(url('/'), '/').'/"', false)
        ->assertSee('error-lost-section__media', false)
        ->assertSee('/photos/', false);
});
