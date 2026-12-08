<?php

use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('lets an admin update a managed website page', function () {
    $admin = User::factory()->admin()->create();
    $page = Page::query()->create([
        'slug' => 'about',
        'title' => 'About Us',
        'content' => [
            'heading' => 'Old heading',
            'body' => 'Old body',
        ],
        'is_published' => true,
    ]);

    $this->actingAs($admin)
        ->put(route('admin.pages.update', $page), [
            'title' => 'About Us',
            'seo_title' => 'About | Tanzania Safaris',
            'seo_description' => 'About our team',
            'is_published' => true,
            'content' => [
                'heading' => 'Our Tanzania Story',
                'body' => 'We guide safaris and Kilimanjaro climbs.',
                'subtitle' => 'Who We Are',
            ],
        ])
        ->assertRedirect(route('admin.pages.edit', $page));

    expect($page->fresh()->content['heading'])->toBe('Our Tanzania Story')
        ->and($page->fresh()->content['team_members'][0]['name'] ?? null)->toBe('Emmanuel Mroki');

    $this->get(route('about'))
        ->assertOk()
        ->assertSee('Our Tanzania Story', false)
        ->assertSeeText('We guide safaris and Kilimanjaro climbs.');
});

it('lets an admin edit about page sections and team members', function () {
    $admin = User::factory()->admin()->create();
    $page = Page::query()->create([
        'slug' => 'about',
        'title' => 'About Us',
        'content' => [],
        'is_published' => true,
    ]);

    $this->actingAs($admin)
        ->get(route('admin.pages.edit', $page))
        ->assertOk()
        ->assertSee('Founder', false)
        ->assertSee('Team members', false)
        ->assertSee('Add member', false)
        ->assertSee('What we offer', false)
        ->assertSee('Our promise', false)
        ->assertSee('content[team_members][0][name]', false);

    $this->actingAs($admin)
        ->put(route('admin.pages.update', $page), [
            'title' => 'About Us',
            'is_published' => true,
            'content' => [
                'founder_name' => 'Jerry Edited',
                'promise_heading' => 'A promise you can edit',
                'team_members' => [
                    [
                        'name' => 'Amina Guide',
                        'role' => 'Lead Guide',
                        'photo' => '/images/team/amina.jpg',
                        'position' => '40% 20%',
                        'bio' => "First paragraph of the bio.\n\nSecond paragraph of the bio.",
                    ],
                ],
            ],
        ])
        ->assertRedirect(route('admin.pages.edit', $page));

    $this->get(route('about'))
        ->assertOk()
        ->assertSee('Jerry Edited', false)
        ->assertSee('A promise you can edit', false)
        ->assertSee('Amina Guide', false)
        ->assertSee('Lead Guide', false)
        ->assertSee('First paragraph of the bio.', false)
        ->assertSee('Second paragraph of the bio.', false)
        ->assertDontSee('Emmanuel Mroki', false);
});
