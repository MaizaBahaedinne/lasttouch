<?php

namespace Tests\Feature;

use App\Enums\LeadStatus;
use App\Enums\UserRole;
use App\Filament\Resources\Leads\Pages\ManageLeads;
use App\Filament\Resources\Projects\Pages\ManageProjects;
use App\Models\Lead;
use App\Models\Project;
use App\Models\User;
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
            ->assertSee(trans('site.title', [], $locale))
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
            ->assertSee('#0F2F24')
            ->assertDontSee('brand.logo')->getContent();

        preg_match_all('~/(brand/[\w./-]+\.(?:svg|png|zip))~', $page, $files);
        $this->assertGreaterThan(30, count(array_unique($files[1])));
        foreach (array_unique($files[1]) as $file) {
            $this->assertFileExists(public_path($file));
        }
        $this->get('/sitemap.xml')->assertDontSee('/brand');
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
        foreach (['site', 'admin', 'brand', 'crm', 'document'] as $file) {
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
        $pages = ['', '/projects', '/about', '/contact'];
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
        $this->assertCount(52, $xml->url);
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
