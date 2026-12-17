<?php

use App\Models\Partner;
use App\Models\Project;
use App\Models\SiteContent;
use App\Models\SiteTheme;
use App\Models\User;
use App\Services\SiteContentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

it('protects the CMS routes from unauthenticated visitors', function () {
    $this->get(route('dashboard'))->assertRedirect(route('login'));
    $this->get(route('dashboard.content.edit', 'home'))->assertRedirect(route('login'));
    $this->get(route('dashboard.projects.index'))->assertRedirect(route('login'));
    $this->get(route('dashboard.partners.index'))->assertRedirect(route('login'));
    $this->get(route('dashboard.theme.edit'))->assertRedirect(route('login'));
});

it('authenticates administrators with their email and password and logs them out', function () {
    $user = User::factory()->create(['email' => 'admin@example.com', 'is_admin' => true]);

    $this->post(route('login.authenticate'), [
        'email' => 'admin@example.com',
        'password' => 'password',
    ])->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);

    $this->post(route('logout'))->assertRedirect(route('login'));

    $this->assertGuest();
});

it('denies CMS access to authenticated non-admin users', function () {
    $user = User::factory()->create(['email' => 'user@example.com']);

    $this->post(route('login.authenticate'), [
        'email' => 'user@example.com',
        'password' => 'password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();

    $this->actingAs($user)->get(route('dashboard'))->assertForbidden();
});

it('creates an administrator through the interactive artisan command', function () {
    $this->artisan('admin:create')
        ->expectsQuestion('Administrator name', 'Site Admin')
        ->expectsQuestion('Administrator email', 'cms@example.com')
        ->expectsQuestion('Password (minimum 12 characters)', 'Use-a-strong-password-2026')
        ->expectsQuestion('Confirm password', 'Use-a-strong-password-2026')
        ->assertSuccessful();

    $this->assertDatabaseHas('users', [
        'email' => 'cms@example.com',
        'is_admin' => true,
    ]);
});

it('renders the public pages and authenticated CMS screens', function () {
    $this->actingAs(User::factory()->create(['is_admin' => true]));

    foreach ([
        route('home'),
        route('about'),
        route('project'),
        route('kerjasama'),
        route('dashboard'),
        route('dashboard.content.edit', 'footer'),
        route('dashboard.projects.index'),
        route('dashboard.partners.index'),
        route('dashboard.theme.edit'),
        route('dashboard.dokumen'),
    ] as $url) {
        $this->get($url)->assertOk();
    }
});

it('updates page content and displays the saved value on the public site', function () {
    $user = User::factory()->create(['is_admin' => true]);
    $values = app(SiteContentService::class)->page('home');
    $values['hero_title_line_1'] = 'Membangun Masa Depan';

    $this->actingAs($user)
        ->put(route('dashboard.content.update', 'home'), ['content' => $values])
        ->assertRedirect();

    $this->assertDatabaseHas('site_contents', [
        'page' => 'home',
        'content_key' => 'hero_title_line_1',
        'value' => 'Membangun Masa Depan',
    ]);

    $this->get(route('home'))->assertOk()->assertSeeText('Membangun Masa Depan');
});

it('updates home images from the content editor and displays them on the home page', function () {
    Storage::fake('public');
    $this->actingAs(User::factory()->create(['is_admin' => true]));

    $values = app(SiteContentService::class)->page('home');

    $this->put(route('dashboard.content.update', 'home'), [
        'content' => [
            ...$values,
            'home_hero_image' => UploadedFile::fake()->image('hero.jpg'),
            'home_intro_image' => UploadedFile::fake()->image('office.png'),
        ],
    ])->assertRedirect();

    $heroPath = SiteContent::query()->where('page', 'home')->where('content_key', 'home_hero_image')->value('value');
    $introPath = SiteContent::query()->where('page', 'home')->where('content_key', 'home_intro_image')->value('value');

    Storage::disk('public')->assertExists($heroPath);
    Storage::disk('public')->assertExists($introPath);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee(Storage::disk('public')->url($heroPath), false)
        ->assertSee(Storage::disk('public')->url($introPath), false);

    $this->put(route('dashboard.content.update', 'home'), [
        'content' => [
            ...$values,
            'home_hero_image' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
        ],
    ])->assertSessionHasErrors('content.home_hero_image');

    $values = app(SiteContentService::class)->page('home');

    $this->put(route('dashboard.content.update', 'home'), [
        'content' => [
            ...$values,
            'home_hero_image' => UploadedFile::fake()->image('hero-new.jpg'),
        ],
    ])->assertRedirect();

    $newHeroPath = SiteContent::query()->where('page', 'home')->where('content_key', 'home_hero_image')->value('value');

    expect($newHeroPath)->not->toBe($heroPath);
    Storage::disk('public')->assertMissing($heroPath);
    Storage::disk('public')->assertExists($newHeroPath);

    $this->put(route('dashboard.content.update', 'home'), [
        'content' => $values,
        'reset' => ['home_hero_image' => '1'],
    ])->assertRedirect();

    $this->assertDatabaseHas('site_contents', [
        'page' => 'home',
        'content_key' => 'home_hero_image',
        'value' => 'image/home-hero.jpg',
    ]);
    Storage::disk('public')->assertMissing($newHeroPath);
});

it('validates and saves the website theme colors', function () {
    Storage::fake('public');
    $user = User::factory()->create(['is_admin' => true]);
    $this->actingAs($user);

    $this->put(route('dashboard.theme.update'), [
        'primary_color' => 'blue',
        'accent_color' => '#1A1F3A',
        'background_color' => '#F4F5FB',
        'surface_color' => '#FFFFFF',
    ])->assertSessionHasErrors('primary_color');

    $this->put(route('dashboard.theme.update'), [
        'primary_color' => '#123456',
        'accent_color' => '#234567',
        'background_color' => '#345678',
        'surface_color' => '#456789',
        'logo' => UploadedFile::fake()->image('brand.png'),
    ])->assertRedirect();

    $theme = SiteTheme::query()->sole();

    expect($theme->primary_color)->toBe('#123456');
    expect($theme->accent_color)->toBe('#234567');
    expect($theme->background_color)->toBe('#345678');
    expect($theme->surface_color)->toBe('#456789');
    Storage::disk('public')->assertExists($theme->logo_path);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('#123456', false)
        ->assertSee(Storage::disk('public')->url($theme->logo_path), false);
});

it('creates projects with uploaded images and shows them on the portfolio page', function () {
    Storage::fake('public');
    $this->actingAs(User::factory()->create(['is_admin' => true]));

    $this->post(route('dashboard.projects.store'), [
        'title' => 'Digital Archive',
        'category' => 'digital',
        'description' => 'A searchable records platform.',
        'client' => 'City Office',
        'year' => '2025',
        'image' => UploadedFile::fake()->image('archive.jpg'),
    ])->assertRedirect();

    $project = Project::query()->sole();

    expect($project->slug)->toBe('digital-archive');
    Storage::disk('public')->assertExists($project->image_path);

    $this->get(route('project'))->assertOk()->assertSeeText('Digital Archive');

    $this->put(route('dashboard.projects.update', $project), [
        'title' => 'Digital Archive 2',
        'category' => 'web',
        'description' => 'Updated records platform.',
        'client' => 'City Office',
        'year' => '2026',
        'is_featured' => '1',
    ])->assertRedirect();

    $this->assertDatabaseHas('projects', [
        'id' => $project->id,
        'title' => 'Digital Archive 2',
        'is_featured' => true,
    ]);

    $this->delete(route('dashboard.projects.destroy', $project))->assertRedirect();
    $this->assertDatabaseMissing('projects', ['id' => $project->id]);
});

it('creates partner records with uploaded logos and renders their information', function () {
    Storage::fake('public');
    $this->actingAs(User::factory()->create(['is_admin' => true]));

    $this->post(route('dashboard.partners.store'), [
        'name' => 'Jember Innovation Center',
        'category' => 'Technology Partner',
        'description' => 'Supporting local digital services.',
        'logo' => UploadedFile::fake()->image('partner.png'),
    ])->assertRedirect();

    $partner = Partner::query()->sole();

    expect($partner->slug)->toBe('jember-innovation-center');
    Storage::disk('public')->assertExists($partner->logo_path);

    $this->get(route('kerjasama'))->assertOk()->assertSeeText('Jember Innovation Center');

    $this->delete(route('dashboard.partners.destroy', $partner))->assertRedirect();
    $this->assertDatabaseMissing('partners', ['id' => $partner->id]);
});
