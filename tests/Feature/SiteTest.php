<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SiteTest extends TestCase
{
    public static function locales(): array
    {
        return [['en', 'ltr'], ['ar', 'rtl'], ['fr', 'ltr'], ['de', 'ltr']];
    }

    #[DataProvider('locales')]
    public function test_home_is_translated(string $locale, string $dir): void
    {
        $this->withoutVite()->get("/$locale")->assertOk()
            ->assertSee("lang=\"$locale\" dir=\"$dir\"", false)
            ->assertSee(trans('site.title', [], $locale))
            ->assertSee('brand/logo.svg')
            ->assertSee(config('company.legal_name'))
            ->assertDontSee('site.services.');
    }

    public function test_root_follows_browser_language(): void
    {
        $this->get('/', ['Accept-Language' => 'de-DE,de;q=0.9'])->assertRedirect('/de');
        $this->get('/', ['Accept-Language' => 'ja'])->assertRedirect('/en');
    }

    public function test_unknown_locale_is_not_found(): void
    {
        $this->get('/xx')->assertNotFound();
    }

    public function test_translation_files_have_the_same_keys(): void
    {
        foreach (['site', 'admin'] as $file) {
            $expected = array_keys(\Arr::dot(require lang_path("en/$file.php")));
            foreach (['ar', 'fr', 'de'] as $locale) {
                $this->assertSame($expected, array_keys(\Arr::dot(require lang_path("$locale/$file.php"))));
            }
        }
    }
}
