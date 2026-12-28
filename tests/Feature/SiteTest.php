<?php

namespace Tests\Feature;

use App\Enums\LeadStatus;
use App\Enums\UserRole;
use App\Filament\Pages\SocialLinks;
use App\Filament\Resources\Leads\Pages\ManageLeads;
use App\Filament\Resources\Projects\Pages\ManageProjects;
use App\Models\Lead;
use App\Models\Project;
use App\Models\User;
use App\Support\SitePhoto;
use Database\Seeders\ProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('public');
        Storage::fake('local');
    }

    public static function locales(): array
    {
        return [['en', 'ltr'], ['ar', 'rtl'], ['fr', 'ltr'], ['de', 'ltr']];
    }

    #[DataProvider('locales')]
    public function test_home_is_translated(string $locale, string $dir): void
    {
        $this->get("/$locale")->assertOk()
            ->assertSee("lang=\"$locale\" dir=\"$dir\"", false)
            ->assertSee(trans('seo.meta.home.0', [], $locale))
            ->assertSee('brand/logo-white.svg')
            ->assertSee(config('company.legal_name'))
            ->assertDontSee('site.services.');
    }

    #[DataProvider('locales')]
    public function test_brand_guide_links_only_to_existing_files(string $locale, string $dir): void
    {
        $page = $this->get("/$locale/brand")->assertOk()
            ->assertSee(trans('brand.title', [], $locale))
            ->assertSee('noindex')
            ->assertSee('#12406E')
            ->assertDontSee('brand.logo')->getContent();

        preg_match_all('~/(brand/[\w./-]+\.(?:svg|png|zip))~', $page, $files);
        $this->assertGreaterThan(30, count(array_unique($files[1])));
        foreach (array_unique($files[1]) as $file) {
            $this->assertFileExists(public_path($file));
        }
        $this->get('/sitemap.xml')->assertDontSee('/brand');
    }

    #[DataProvider('locales')]
    public function test_partners_are_on_home_and_about(string $locale, string $dir): void
    {
        foreach (["/$locale", "/$locale/about"] as $page) {
            $this->get($page)->assertOk()->assertSee(trans('site.trust.title', [], $locale))->assertDontSee('site.trust.');
        }
        foreach (config('company.partners') as $partner => $name) {
            $this->assertFileExists(public_path("brand/partners/$partner.svg"));
            $this->get("/$locale")->assertSee("alt=\"$name\"", false)->assertSee(trans("site.trust.roles.$partner", [], $locale));
        }
    }

    public function test_search_engines_get_one_address_and_complete_data(): void
    {
        config(['app.url' => 'https://lasttouch.ae']);
        $this->app->detectEnvironment(fn () => 'production');
        foreach (['http://lasttouch.ae/en?a=1', 'https://www.lasttouch.ae/en?a=1', 'https://lasttouch.ae/index.php/en?a=1'] as $copy) {
            $this->get($copy)->assertStatus(301)->assertRedirect('https://lasttouch.ae/en?a=1');
        }
        $html = $this->get('https://lasttouch.ae/fr/services/air-conditioning')->assertOk()
            ->assertSee('<link rel="canonical" href="https://lasttouch.ae/fr/services/air-conditioning">', false)
            ->assertSee('content="https://lasttouch.ae/brand/og-fr.png"', false)
            ->assertDontSee('data-consent', false)->getContent();

        preg_match('~<script type="application/ld\+json">(.*?)</script>~s', $html, $json);
        $graph = collect(json_decode($json[1], true, flags: JSON_THROW_ON_ERROR)['@graph'])->keyBy('@type');
        $this->assertSame('+971561021116', $graph['HomeAndConstructionBusiness']['telephone']);
        $this->assertCount(3, $graph['FAQPage']['mainEntity']);
        foreach ($graph['FAQPage']['mainEntity'] as $question) {
            $this->assertStringContainsString(e($question['name']), $html);
        }

        config(['services.google.analytics' => 'G-TEST', 'services.google.tag_manager' => 'GTM-TEST', 'services.google.verification' => 'abc']);
        $this->get('https://lasttouch.ae/en')->assertSee('data-analytics="G-TEST" data-manager="GTM-TEST"', false)->assertSee('content="abc"', false)
            ->assertDontSee('googletagmanager');
    }

    public function test_social_links_are_managed_in_admin(): void
    {
        $this->get('/en')->assertDontSee('aria-label="Follow us"', false);

        $this->actingAs(User::factory()->create(['role' => UserRole::Technician]));
        $this->get('/admin/social-links')->assertForbidden();

        $this->actingAs(User::factory()->create(['role' => UserRole::Admin]));
        $this->get('/admin/social-links')->assertOk();
        foreach (['https://notfacebook.com/x', 'javascript:alert(1)//facebook.com/x', 'https://evil.com/facebook.com/x'] as $bad) {
            Livewire::test(SocialLinks::class)->fillForm(['social_facebook' => $bad])->call('save')->assertHasFormErrors(['social_facebook']);
        }
        Livewire::test(SocialLinks::class)->fillForm([
            'social_facebook' => 'https://www.facebook.com/lasttouch', 'social_google' => 'https://www.google.com/maps/place/A/@25.0,55.1,17z',
        ])->call('save')->assertHasNoFormErrors();

        $this->get('/en')->assertSee('href="https://www.facebook.com/lasttouch"', false)->assertSee('aria-label="Google Maps"', false)
            ->assertSee('"sameAs":["https://www.facebook.com/lasttouch"', false)->assertDontSee('aria-label="Instagram"', false);

        Livewire::test(SocialLinks::class)->fillForm(['social_facebook' => null, 'social_google' => null])->call('save');
        $this->get('/en')->assertDontSee('aria-label="Follow us"', false);
    }

    public function test_every_sitemap_page_declares_its_own_clean_address(): void
    {
        preg_match_all('~<loc>(.*?)</loc>~', $this->get('/sitemap.xml')->getContent(), $pages);
        foreach ($pages[1] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $path = preg_replace('~^(https?://[^/]+)/\w\w~', '', $url);
            $this->assertStringContainsString("<link rel=\"canonical\" href=\"$url\">", $html);
            $this->assertStringContainsString("<meta property=\"og:url\" content=\"$url\">", $html);
            foreach (['en', 'ar', 'fr', 'de'] as $code) {
                $this->assertStringContainsString("hreflang=\"$code\" href=\"".url("/$code$path").'"', $html);
            }
            $this->assertStringNotContainsString('?view=', $html);
        }
        $this->get('/fr/about?view=site.about&status=200')->assertStatus(301)->assertRedirect('/fr/about');
    }

    public function test_unknown_address_shows_a_helpful_page_in_the_right_language(): void
    {
        $this->get('/fr/rien')->assertNotFound()->assertSee('Page introuvable')->assertSee('lang="fr"', false)
            ->assertSee('content="noindex"', false)->assertDontSee('rel="canonical"', false)->assertSee(url('/fr/services/plumbing'));
        $this->get('/ar/services/rien')->assertNotFound()->assertSee('dir="rtl"', false);
        $this->get('/rien')->assertNotFound()->assertSee('Page not found');
    }

    public function test_photos_have_small_versions(): void
    {
        $photo = UploadedFile::fake()->image('a.jpg', 1600, 900)->getContent();
        $project = Project::create(['photo' => SitePhoto::store($photo), 'title' => ['en' => 'Hall'], 'is_published' => true]);
        $small = str_replace('.webp', '-480.webp', $project->photo);
        $this->assertSame([1600, 900], [$project->width, $project->height]);
        Storage::disk('public')->assertExists($small);
        $this->get('/en/projects')->assertSee("$small 480w", false)->assertSee('width="1600" height="900"', false)->assertSee('fetchpriority="high"', false);

        Project::query()->update(['width' => null]);
        $this->get('/en/projects')->assertOk()->assertDontSee('srcset', false);
        $this->artisan('lasttouch:photos')->assertSuccessful();
        $this->assertSame(1600, $project->fresh()->width);

        $project->delete();
        Storage::disk('public')->assertMissing([$small, $project->photo]);
    }

    public function test_every_page_has_its_own_title(): void
    {
        foreach (array_keys(config('company.locales')) as $locale) {
            $meta = require lang_path("$locale/seo.php");
            $this->assertCount(15, array_unique(array_column($meta['meta'], 0)));
            $this->assertFileExists(public_path("brand/og-$locale.png"));
        }
    }

    public function test_root_opens_english(): void
    {
        $this->get('/', ['Accept-Language' => 'fr'])->assertRedirect('/en');
    }

    public function test_unknown_locale_is_not_found(): void
    {
        $this->get('/xx')->assertNotFound();
    }

    public function test_translation_files_have_the_same_keys(): void
    {
        foreach (['site', 'admin', 'brand', 'crm', 'document', 'seo'] as $file) {
            $expected = array_keys(\Arr::dot(require lang_path("en/$file.php")));
            foreach (['ar', 'fr', 'de'] as $locale) {
                $this->assertSame($expected, array_keys(\Arr::dot(require lang_path("$locale/$file.php"))));
            }
        }
    }

    #[DataProvider('locales')]
    public function test_every_page_opens(string $locale, string $dir): void
    {
        $this->seed(ProjectSeeder::class);
        $pages = ['', '/projects', '/about', '/contact', '/privacy', '/services'];
        foreach (config('company.services') as $service) {
            $pages[] = '/services/'.str_replace('_', '-', $service);
        }

        foreach ($pages as $page) {
            $html = $this->get("/$locale$page")->assertOk()->assertSee("dir=\"$dir\"", false)->getContent();
            $this->assertDoesNotMatchRegularExpression('/site\.[a-z_]+\.[a-z_]+/', strip_tags($html));
        }
        $this->get("/$locale")->assertDontSee(' selected', false);
        $this->get("/$locale/services/plumbing")->assertSee('value="plumbing" selected', false);
        $this->get("/$locale/services/unknown")->assertNotFound();
    }

    public function test_only_published_photos_are_shown(): void
    {
        $this->seed(ProjectSeeder::class);

        $this->get('/fr/projects')->assertSee('Majlis de style marocain')->assertDontSee('Villa, vue 3D');
        $this->assertSame(9, Project::count());
    }

    public function test_sitemap_lists_all_pages(): void
    {
        $xml = simplexml_load_string($this->get('/sitemap.xml')->assertOk()->getContent());
        $this->assertCount(60, $xml->url);
    }

    public function test_quote_request_is_saved_with_private_photos(): void
    {
        $this->post('/ar/contact', [
            'name' => 'Sara', 'phone' => '٠٥٠ ١٢٣ ٤٥٦٧', 'service' => 'plumbing', 'message' => 'Leak',
            'photos' => [UploadedFile::fake()->image('a.jpg')],
        ])->assertRedirect('/ar/contact#quote')->assertSessionHas('sent');

        $lead = Lead::sole();
        $this->assertSame(['050 123 4567', 'ar', LeadStatus::New], [$lead->phone, $lead->locale, $lead->status]);
        $this->assertSame('https://wa.me/971501234567', $lead->whatsappUrl());
        Storage::disk('local')->assertExists($lead->photos[0]);
        Storage::disk('public')->assertDirectoryEmpty('');
    }

    public function test_bad_requests_and_robots_are_not_saved(): void
    {
        $this->post('/fr/contact', ['phone' => 'abc', 'service' => 'x', 'photos' => [UploadedFile::fake()->create('a.pdf', 5)]])
            ->assertRedirect('/fr/contact#quote')
            ->assertSessionHasErrors([
                'name' => 'Merci de remplir ce champ.',
                'phone' => 'Merci de saisir un numéro de téléphone valide.',
                'photos.0' => '5 photos maximum (JPG, PNG ou WebP), 8 Mo chacune.',
                'service', 'message',
            ]);
        $this->post('/en/contact', ['name' => 'Bot', 'phone' => '0501234567', 'message' => 'x', 'website' => 'spam'])->assertRedirect();

        $this->assertSame(0, Lead::count());
    }

    public function test_office_manages_leads_and_projects_but_technicians_do_not(): void
    {
        $lead = Lead::create(['name' => 'Sara', 'phone' => '0501234567']);
        foreach (['/admin/leads', '/admin/projects'] as $url) {
            $this->actingAs(User::factory()->create(['role' => UserRole::Technician]))->get($url)->assertForbidden();
            $this->actingAs(User::factory()->create(['role' => UserRole::Office]))->get($url)->assertOk();
        }

        Livewire::test(ManageLeads::class)
            ->callTableAction('edit', $lead, ['status' => LeadStatus::Visit->value])->assertHasNoTableActionErrors()
            ->assertTableActionHidden('delete', $lead);
        $this->assertSame(LeadStatus::Visit, $lead->refresh()->status);
    }

    public function test_office_adds_and_replaces_a_photo(): void
    {
        $this->actingAs(User::factory()->create(['role' => UserRole::Office]));

        Livewire::test(ManageProjects::class)->callAction('create', [
            'photo' => [UploadedFile::fake()->image('a.jpg', 3000, 1500)], 'title' => ['en' => 'Kitchen'],
            'service' => 'tiling', 'is_published' => true,
        ])->assertHasNoFormErrors();

        $project = Project::sole();
        $old = $project->photo;
        $this->assertStringEndsWith('.webp', $old);
        $this->assertSame([1920, 960], array_slice(getimagesizefromstring(Storage::disk('public')->get($old)), 0, 2));
        $this->get('/fr/services/tiling')->assertSee('Kitchen');

        Storage::disk('public')->put('projects/new.webp', 'x');
        $project->update(['photo' => 'projects/new.webp']);
        Storage::disk('public')->assertMissing($old);
    }
}
