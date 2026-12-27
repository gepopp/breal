<?php

namespace Tests\Feature;

use App\Enums\CompaniesEnum;
use App\Models\Realty;
use App\Models\Service;
use App\Services\GonePages;
use Database\Factories\CompetenceFactory;
use Database\Factories\JobVacancyFactory;
use Database\Factories\QuestionFactory;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use SimpleXMLElement;
use Tests\TestCase;

class UrlsRedirectsAndSitemapTest extends TestCase
{
    use RefreshDatabase;

    private const NOT_FOUND_TITLE = '<title>Seite nicht gefunden – be real Immobilien</title>';

    public function test_unknown_address_returns_a_real_404_with_the_site_page(): void
    {
        $response = $this->get('/diese-seite-gibt-es-nicht');

        $response->assertNotFound();
        $response->assertSee(self::NOT_FOUND_TITLE, false);
        $response->assertSee('<meta name="robots" content="noindex">', false);
    }

    public function test_unknown_english_address_returns_a_404_in_english(): void
    {
        $this->get('/en/this-page-does-not-exist')
            ->assertNotFound()
            ->assertSee('<title>Page Not Found – be real Immobilien</title>', false);
    }

    public function test_unknown_english_paths_answer_404_like_german_ones(): void
    {
        $this->get('/en/diese-seite-gibt-es-nicht')->assertNotFound();
        $this->get('/en/makler/diese-seite-gibt-es-nicht')->assertNotFound();
    }

    public function test_addresses_in_other_letter_case_go_to_their_lowercase_page(): void
    {
        $this->get('/Makler')->assertRedirect(url('/makler'))->assertStatus(301);
        $this->get('/Makler/Kontakt?x=1')->assertRedirect(url('/makler/kontakt').'?x=1')->assertStatus(301);
        $this->get('/Diese-Seite-Gibt-Es-Nicht')->assertNotFound();
    }

    public function test_removed_placeholder_services_and_missing_properties_answer_410_but_other_unknown_pages_404(): void
    {
        foreach (GonePages::COMPETENCE_SLUGS as $slug) {
            $this->get('/verwaltung/leistung/'.$slug)->assertStatus(410);
        }

        $this->get('/makler/immobilie/diese-immobilie-gibt-es-nicht-mehr')->assertStatus(410)->assertSee(self::NOT_FOUND_TITLE, false);
        $this->get('/en/makler/immobilie/diese-immobilie-gibt-es-nicht-mehr')->assertStatus(410);
        $this->get('/verwaltung/leistung/diese-leistung-gab-es-nie')->assertNotFound();
        $this->get('/faq/diese-frage-gab-es-nie')->assertNotFound();
    }

    public function test_404_page_loads_the_livewire_assets_so_the_menu_dropdowns_stay_closed(): void
    {
        $response = $this->get('/diese-seite-gibt-es-nicht')->assertNotFound();
        $html = $response->getContent();

        $this->assertSame(1, substr_count($html, 'data-update-uri'), 'Livewire script missing or duplicated on the 404 page');
        $this->assertSame(1, substr_count($html, '[x-cloak="x-cloak"]'), 'Livewire styles (x-cloak) missing or duplicated on the 404 page');
    }

    public function test_the_public_import_endpoint_is_gone(): void
    {
        $this->get('/import')->assertNotFound();

        $this->assertFalse(
            collect(Route::getRoutes()->getRoutes())->contains(fn ($route): bool => $route->uri() === 'import'),
            'The import must only run from the scheduler and the admin button, never from a public URL.'
        );
    }

    public function test_the_hourly_import_stays_scheduled(): void
    {
        $events = app(Schedule::class)->events();

        $this->assertCount(2, $events);
        $this->assertSame('0 * * * *', $events[0]->expression);
    }

    public function test_404_page_shows_a_still_image_instead_of_the_autoplaying_video(): void
    {
        $this->get('/diese-seite-gibt-es-nicht')
            ->assertNotFound()
            ->assertSee('404-man.webp', false)
            ->assertDontSee('<video', false)
            ->assertDontSee('404-man.webm', false);

        $this->assertFileExists(public_path('404-man.webp'));
    }

    public function test_normal_page_loads_the_livewire_assets_exactly_once(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertSame(1, substr_count($html, 'data-update-uri'));
        $this->assertSame(1, substr_count($html, '[x-cloak="x-cloak"]'));
    }

    /**
     * @return array<string, array{0: string}>
     */
    public static function missingContent(): array
    {
        return [
            'competence' => ['/verwaltung/leistung/gibt-es-nicht'],
            'makler competence' => ['/makler/leistung/gibt-es-nicht'],
            'faq' => ['/faq/gibt-es-nicht'],
        ];
    }

    #[DataProvider('missingContent')]
    public function test_missing_content_shows_the_site_404_page(string $path): void
    {
        $this->get($path)->assertNotFound()->assertSee(self::NOT_FOUND_TITLE, false);
    }

    public function test_expired_job_ads_are_gone_future_ones_not_found_and_active_ones_are_served(): void
    {
        $expired = JobVacancyFactory::new()->create(['from' => now()->subMonths(3), 'to' => now()->subMonth()]);
        $future = JobVacancyFactory::new()->create(['from' => now()->addMonth(), 'to' => now()->addMonths(3)]);
        $active = JobVacancyFactory::new()->create(['from' => now()->subDay(), 'to' => now()->addMonth()]);

        $this->get(route('stellenanzeige', $expired, false))->assertStatus(410)->assertSee(self::NOT_FOUND_TITLE, false);
        $this->get(route('stellenanzeige', $future, false))->assertNotFound();
        $this->get(route('stellenanzeige', $active, false))->assertOk();
    }

    public function test_unknown_and_removed_job_ads_answer_410(): void
    {
        $this->get('/stellenanzeige/gibt-es-nicht-mehr')->assertStatus(410)->assertSee(self::NOT_FOUND_TITLE, false);
        $this->get('/en/stellenanzeige/gibt-es-nicht-mehr')->assertStatus(410);

        $removed = JobVacancyFactory::new()->create(['from' => now()->subDay(), 'to' => now()->addMonth()]);
        $removed->delete();
        $this->get(route('stellenanzeige', $removed, false))->assertStatus(410);
    }

    public function test_old_object_addresses_redirect_to_the_property_or_answer_410(): void
    {
        $realty = Realty::create(['title' => 'Wohnung Objekt', 'slug' => 'wohnung-objekt', 'objektnr_intern' => '17241397', 'data' => []]);

        $this->get('/objekt/17241397?from=787391&p=2')->assertStatus(301)->assertRedirect(route('makler.immobilie', $realty));
        $this->get('/objekt/9177616?from=787256')->assertStatus(410)->assertSee(self::NOT_FOUND_TITLE, false);
        $this->get('/en/objekt/9177616')->assertStatus(410);
        $this->get('/objekt/abc')->assertNotFound();
    }

    public function test_old_addresses_are_redirected_permanently(): void
    {
        $this->get('/ueber-uns')->assertStatus(301)->assertRedirect($this->root().'/');
        $this->get('/en/ueber-uns')->assertStatus(301)->assertRedirect($this->root().'/en');
        $this->get('/leistung/alias-qui-vel-ea-repellendus')->assertStatus(301)->assertRedirect($this->root().'/verwaltung/leistung/bauverwaltung');
        $this->get('/service?tab=aliquam-repudiandae-expedita-rerum')->assertStatus(301)->assertRedirect($this->root().'/verwaltung/service?tab=sepa-mandat');
    }

    public function test_unlisted_addresses_and_other_methods_are_not_redirected(): void
    {
        $this->get('/verwaltung/service?tab=sepa-mandat')->assertOk();
        $this->get('/ueber-uns-xyz')->assertNotFound();
        $this->post('/ueber-uns')->assertStatus(405);
    }

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    public static function addressesBeforeTheMoveBelowVerwaltung(): array
    {
        return [
            'services' => ['/leistungen', '/verwaltung/leistungen'],
            'services with trailing slash' => ['/leistungen/', '/verwaltung/leistungen'],
            'services in english' => ['/en/leistungen', '/en/verwaltung/leistungen'],
            'services in other letter case' => ['/Leistungen', '/verwaltung/leistungen'],
            'service page' => ['/service', '/verwaltung/service'],
            'service page in english' => ['/en/service', '/en/verwaltung/service'],
            'selected form' => ['/service?tab=meldezettel', '/verwaltung/service?tab=meldezettel'],
            'selected form in english' => ['/en/service?tab=meldezettel', '/en/verwaltung/service?tab=meldezettel'],
            'campaign' => ['/leistungen?gclid=a%20b&x=1', '/verwaltung/leistungen?gclid=a%20b&x=1'],
        ];
    }

    #[DataProvider('addressesBeforeTheMoveBelowVerwaltung')]
    public function test_pages_moved_below_verwaltung_redirect_permanently_in_one_step(string $from, string $to): void
    {
        $this->get($from)->assertStatus(301)->assertRedirect($this->root().$to);
        $this->get($to)->assertOk();
    }

    public function test_old_service_addresses_go_straight_to_the_section_of_the_service(): void
    {
        CompetenceFactory::new()->create(['company' => CompaniesEnum::Hausverwaltung, 'name' => 'Beratung Test', 'slug' => 'beratung-test']);
        CompetenceFactory::new()->create(['company' => CompaniesEnum::Technik, 'name' => 'Bauwerksbuch Test', 'slug' => 'bauwerksbuch-test']);

        $this->get('/leistung/beratung-test')->assertStatus(301)->assertRedirect($this->root().'/verwaltung/leistung/beratung-test');
        $this->get('/leistung/beratung-test?gclid=abc')->assertStatus(301)->assertRedirect($this->root().'/verwaltung/leistung/beratung-test?gclid=abc');
        $this->get('/en/leistung/beratung-test')->assertStatus(301)->assertRedirect($this->root().'/en/verwaltung/leistung/beratung-test');
        $this->get('/leistung/bauwerksbuch-test')->assertStatus(301)->assertRedirect($this->root().'/technik/leistung/bauwerksbuch-test');

        $this->get('/leistung/'.GonePages::COMPETENCE_SLUGS[0])->assertStatus(410);
        $this->get('/leistung/diese-leistung-gab-es-nie')->assertNotFound();
    }

    public function test_migration_points_stored_links_to_the_new_addresses(): void
    {
        $id = DB::table('questions')->insertGetId([
            'company' => 'Hausverwaltung',
            'question' => json_encode(['de' => 'Frage', 'en' => 'Question']),
            'answer' => json_encode([
                'de' => '<a href="https://bereal-immobilien.at/service?tab=aliquam-repudiandae-expedita-rerum">hier</a> <a href="https://example.test/service">fremd</a> <a href="/technik/leistungen">Technik</a>',
                'en' => '<a href="/en/service?tab=sepa-mandat">here</a> <a href="/en/leistungen">services</a>',
            ]),
        ]);

        $migration = require database_path('migrations/2026_12_27_190000_point_stored_links_to_the_verwaltung_addresses.php');
        $migration->up();
        $migration->up();

        $this->assertSame([
            'de' => '<a href="/verwaltung/service?tab=sepa-mandat">hier</a> <a href="https://example.test/service">fremd</a> <a href="/technik/leistungen">Technik</a>',
            'en' => '<a href="/en/verwaltung/service?tab=sepa-mandat">here</a> <a href="/en/verwaltung/leistungen">services</a>',
        ], json_decode(DB::table('questions')->where('id', $id)->value('answer'), true));
    }

    public function test_a_competence_exists_only_in_its_own_section(): void
    {
        CompetenceFactory::new()->create(['company' => CompaniesEnum::Technik, 'name' => 'Bauwerksbuch Test', 'slug' => 'bauwerksbuch-test']);
        CompetenceFactory::new()->create(['company' => CompaniesEnum::Hausverwaltung, 'name' => 'Beratung Test', 'slug' => 'beratung-test']);

        $this->get('/technik/leistung/bauwerksbuch-test')->assertOk();
        $this->get('/verwaltung/leistung/bauwerksbuch-test')->assertStatus(301)->assertRedirect($this->root().'/technik/leistung/bauwerksbuch-test');
        $this->get('/makler/leistung/bauwerksbuch-test')->assertStatus(301)->assertRedirect($this->root().'/technik/leistung/bauwerksbuch-test');
        $this->get('/en/verwaltung/leistung/bauwerksbuch-test')->assertStatus(301)->assertRedirect($this->root().'/en/technik/leistung/bauwerksbuch-test');

        $this->get('/verwaltung/leistung/beratung-test')->assertOk();
        $this->get('/technik/leistung/beratung-test')->assertStatus(301)->assertRedirect($this->root().'/verwaltung/leistung/beratung-test');
    }

    public function test_migration_renames_the_placeholder_competence_slug(): void
    {
        CompetenceFactory::new()->create(['company' => CompaniesEnum::Hausverwaltung, 'name' => 'Bauverwaltung', 'slug' => 'alias-qui-vel-ea-repellendus']);

        $migration = require database_path('migrations/2026_10_28_205616_rename_lorem_ipsum_competence_slug.php');
        $migration->up();
        $migration->up();

        $this->get('/verwaltung/leistung/bauverwaltung')->assertOk();
        $this->get('/leistung/alias-qui-vel-ea-repellendus')->assertRedirect($this->root().'/verwaltung/leistung/bauverwaltung');
    }

    public function test_migration_leaves_the_slug_alone_when_the_new_one_is_taken(): void
    {
        CompetenceFactory::new()->create(['slug' => 'alias-qui-vel-ea-repellendus']);
        CompetenceFactory::new()->create(['slug' => 'bauverwaltung']);

        (require database_path('migrations/2026_10_28_205616_rename_lorem_ipsum_competence_slug.php'))->up();

        $this->assertDatabaseHas('competences', ['slug' => 'alias-qui-vel-ea-repellendus']);
    }

    public function test_the_removed_makler_about_page_redirects_to_the_makler_start_page_with_its_content(): void
    {
        $this->get('/makler/ueber-uns')->assertStatus(301)->assertRedirect($this->root().'/makler');
        $this->get('/en/makler/ueber-uns')->assertStatus(301)->assertRedirect($this->root().'/en/makler');

        $this->get('/makler')->assertOk()->assertSee('Geschäftsführerin und Eigentümerin Tanja Bachschwöller');
        $this->get('/en/makler')->assertOk()->assertSee('Managing Director and Owner Tanja Bachschwöller');
    }

    public function test_sitemap_lists_every_page_once_with_lastmod_and_alternates(): void
    {
        $this->createSitemapContent();

        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $this->assertStringStartsWith('application/xml', $response->headers->get('Content-Type'));
        $this->assertFileDoesNotExist(public_path('sitemap.xml'));

        $xml = $this->sitemap($response->getContent());
        $locations = array_map('strval', $xml->xpath('//s:url/s:loc'));

        $this->assertSame(array_unique($locations), $locations, 'Duplicate addresses in the sitemap.');
        $this->assertCount(count($locations), $xml->xpath('//s:url/s:lastmod'), 'Every address needs a lastmod.');

        foreach (['/', '/en', '/kontakt', '/en/kontakt', '/makler', '/en/makler', '/technik/leistungen', '/datenschutz', '/unternehmensservice'] as $path) {
            $this->assertContains($this->root().($path === '/' ? '' : $path), $locations, $path);
        }

        $this->assertNotContains($this->root().'/makler/ueber-uns', $locations);
        $this->assertNotContains($this->root().'/en/makler/ueber-uns', $locations);

        foreach ($locations as $location) {
            $this->assertStringNotContainsString('/sitemap', $location);
        }
    }

    public function test_sitemap_lists_each_competence_once_under_its_own_section(): void
    {
        $this->createSitemapContent();

        $locations = array_map('strval', $this->sitemap($this->get('/sitemap.xml')->getContent())->xpath('//s:url/s:loc'));
        $competencePages = array_values(array_filter($locations, fn (string $location): bool => str_contains($location, '/leistung/')));

        sort($competencePages);

        $this->assertSame([
            $this->root().'/en/technik/leistung/bauwerksbuch-sitemap',
            $this->root().'/en/verwaltung/leistung/beratung-sitemap',
            $this->root().'/technik/leistung/bauwerksbuch-sitemap',
            $this->root().'/verwaltung/leistung/beratung-sitemap',
        ], $competencePages);
    }

    public function test_sitemap_contains_content_pages_but_only_active_job_ads(): void
    {
        $this->createSitemapContent();

        $locations = array_map('strval', $this->sitemap($this->get('/sitemap.xml')->getContent())->xpath('//s:url/s:loc'));

        $this->assertContains($this->root().'/verwaltung/service?tab=sitemap-service', $locations);
        $this->assertNotContains($this->root().'/verwaltung/service?tab=default-sitemap-service', $locations);
        $this->assertContains($this->root().'/faq/'.QuestionFactoryHelper::slug(), $locations);
        $this->assertContains($this->root().'/stellenanzeige/aktive-stelle-sitemap', $locations);
        $this->assertNotContains($this->root().'/stellenanzeige/abgelaufene-stelle-sitemap', $locations);
        $this->assertContains($this->root().'/makler/immobilie/wohnung-sitemap', $locations);
    }

    public function test_sitemap_declares_language_alternates(): void
    {
        $xml = $this->sitemap($this->get('/sitemap.xml')->getContent());

        $entry = $xml->xpath('//s:url[s:loc="'.$this->root().'/kontakt"]')[0];
        $entry->registerXPathNamespace('x', 'http://www.w3.org/1999/xhtml');
        $alternates = [];

        foreach ($entry->xpath('x:link') as $link) {
            $alternates[(string) $link['hreflang']] = (string) $link['href'];
        }

        $this->assertSame([
            'de-AT' => $this->root().'/kontakt',
            'en' => $this->root().'/en/kontakt',
            'x-default' => $this->root().'/kontakt',
        ], $alternates);
    }

    public function test_section_start_pages_live_without_the_start_suffix_and_the_old_addresses_redirect(): void
    {
        $this->assertSame($this->root().'/makler', route('makler.home'));
        $this->assertSame($this->root().'/technik', route('technik.home'));

        $this->get('/makler')->assertOk();
        $this->get('/technik')->assertOk();
        $this->get('/en/makler')->assertOk();
        $this->get('/en/technik')->assertOk();

        $this->get('/makler/start')->assertStatus(301)->assertRedirect($this->root().'/makler');
        $this->get('/technik/start')->assertStatus(301)->assertRedirect($this->root().'/technik');
        $this->get('/makler/start/')->assertStatus(301)->assertRedirect($this->root().'/makler');
        $this->get('/en/makler/start')->assertStatus(301)->assertRedirect($this->root().'/en/makler');
        $this->get('/en/technik/start')->assertStatus(301)->assertRedirect($this->root().'/en/technik');
    }

    public function test_old_resident_service_page_of_the_bontus_eybel_site_redirects_to_the_service_page(): void
    {
        $this->get('/bewohnerservice')->assertStatus(301)->assertRedirect($this->root().'/verwaltung/service');
        $this->get('/bewohnerservice/')->assertStatus(301)->assertRedirect($this->root().'/verwaltung/service');
        $this->get('/en/bewohnerservice')->assertStatus(301)->assertRedirect($this->root().'/en/verwaltung/service');
        $this->get('/bewohnerservice-xyz')->assertNotFound();
    }

    public function test_the_other_indexed_pages_of_the_old_site_exist_under_the_same_path(): void
    {
        foreach (['/impressum', '/team'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_the_old_sitemap_generator_address_is_gone(): void
    {
        $this->get('/sitemap')->assertNotFound();
    }

    private function createSitemapContent(): void
    {
        CompetenceFactory::new()->create(['company' => CompaniesEnum::Technik, 'name' => 'Bauwerksbuch Sitemap', 'slug' => 'bauwerksbuch-sitemap']);
        CompetenceFactory::new()->create(['company' => CompaniesEnum::Hausverwaltung, 'name' => 'Beratung Sitemap', 'slug' => 'beratung-sitemap']);

        Service::withoutEvents(fn () => Service::create([
            'slug' => 'default-sitemap-service', 'order' => 0, 'company' => 'Hausverwaltung',
            'name' => ['de' => 'Standard Service', 'en' => 'Default service'],
            'description' => ['de' => 'Beschreibung', 'en' => 'Description'], 'links' => [], 'list' => [],
        ]));

        Service::withoutEvents(fn () => Service::create([
            'slug' => 'sitemap-service', 'order' => 1, 'company' => 'Hausverwaltung',
            'name' => ['de' => 'Sitemap Service', 'en' => 'Sitemap service'],
            'description' => ['de' => 'Beschreibung', 'en' => 'Description'], 'links' => [], 'list' => [],
        ]));

        QuestionFactory::new()->create(['company' => CompaniesEnum::Hausverwaltung, 'question' => QuestionFactoryHelper::QUESTION]);

        JobVacancyFactory::new()->create(['title' => 'Aktive Stelle Sitemap', 'slug' => 'aktive-stelle-sitemap', 'from' => now()->subDay(), 'to' => now()->addMonth()]);
        JobVacancyFactory::new()->create(['title' => 'Abgelaufene Stelle Sitemap', 'slug' => 'abgelaufene-stelle-sitemap', 'from' => now()->subMonths(3), 'to' => now()->subMonth()]);

        Realty::create(['title' => 'Wohnung Sitemap', 'slug' => 'wohnung-sitemap', 'data' => []]);
    }

    private function sitemap(string $content): SimpleXMLElement
    {
        $xml = new SimpleXMLElement($content);
        $xml->registerXPathNamespace('s', 'http://www.sitemaps.org/schemas/sitemap/0.9');

        return $xml;
    }

    private function root(): string
    {
        return rtrim(config('app.url'), '/');
    }
}

class QuestionFactoryHelper
{
    public const QUESTION = 'Wie funktioniert die Sitemap';

    public static function slug(): string
    {
        return 'wie-funktioniert-die-sitemap';
    }
}
