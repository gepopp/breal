<?php

namespace Tests\Feature;

use App\Livewire\Parts\About;
use App\Livewire\Parts\Competences;
use App\Livewire\Parts\LandingHero;
use App\Livewire\Parts\References;
use App\Livewire\Parts\ServiceV2;
use App\Livewire\Parts\Timeline;
use App\Livewire\Parts\TwoColumnText;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The start page is the page of the group; the page of the Verwaltung, the start page until 2026-12, is /verwaltung.
 */
class GroupPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_group_page_links_to_the_three_company_pages(): void
    {
        $response = $this->get('/')->assertOk();

        $response->assertSee('href="'.url('/verwaltung').'"', false);
        $response->assertSee('href="'.url('/makler').'"', false);
        $response->assertSee('href="'.url('/technik').'"', false);

        $response->assertSeeInOrder(['be real Verwaltung', 'be real Makler', 'be real Technik']);
    }

    public function test_group_page_names_each_company_by_its_registered_name(): void
    {
        $response = $this->get('/')->assertOk();

        foreach ([
            'be real Immobilienmanagement GmbH', 'FN 152672 v',
            'be real Immobilienmakler GmbH', 'FN 556967 w',
            'be real Baumanagement GmbH', 'FN 660246 a',
        ] as $fact) {
            $response->assertSee($fact, false);
        }
    }

    public function test_group_page_has_one_heading_and_its_own_title(): void
    {
        $content = $this->get('/')->assertOk()->getContent();

        $this->assertSame(1, preg_match_all('/<h1\b/', $content));
        $this->assertStringContainsString('<title>be real Immobilien – Hausverwaltung, Makler und Technik in Wien</title>', $content);
        $this->assertStringContainsString('rel="canonical" href="'.url('/').'"', $content);
    }

    public function test_both_pages_can_be_indexed_and_are_in_the_sitemap(): void
    {
        foreach (['/', '/verwaltung', '/en', '/en/verwaltung'] as $path) {
            $this->get($path)->assertOk()->assertDontSee('<meta name="robots" content="noindex">', false);
        }

        $sitemap = $this->get('/sitemap.xml')->assertOk();

        foreach (['/', '/verwaltung', '/en', '/en/verwaltung'] as $path) {
            $sitemap->assertSee('<loc>'.url($path).'</loc>', false);
        }

        $sitemap->assertDontSee('/gruppe');
    }

    public function test_group_page_exists_in_english(): void
    {
        $this->get('/en')
            ->assertOk()
            ->assertSee('Three companies, one group')
            ->assertSee('href="'.url('/en/verwaltung').'"', false)
            ->assertSee('href="'.url('/en/makler').'"', false);
    }

    public function test_the_former_start_page_is_the_page_of_the_verwaltung(): void
    {
        $content = $this->get('/verwaltung')->assertOk()->assertDontSee('Drei Gesellschaften, eine Gruppe')->getContent();

        $this->assertStringContainsString('<title>be real Verwaltung – Ihre Hausverwaltung in Wien</title>', $content);
        $this->assertStringContainsString('rel="canonical" href="'.url('/verwaltung').'"', $content);
        $this->assertStringContainsString('href="'.route('hausverwaltung.leistungen').'"', $content);
    }

    public function test_values_and_history_are_on_the_start_page_only(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeLivewire(About::class)
            ->assertSeeLivewire(Timeline::class)
            ->assertSeeInOrder(['Drei Gesellschaften, eine Gruppe', 'Warum be real?', 'Unsere Geschichte', 'FN 152672 v']);

        $this->get('/verwaltung')
            ->assertOk()
            ->assertDontSeeLivewire(About::class)
            ->assertDontSeeLivewire(Timeline::class)
            ->assertDontSee('Unsere Geschichte');

        $this->get('/en')->assertOk()->assertSeeInOrder(['Why be real?', 'Our Story']);
    }

    public function test_the_verwaltung_page_shows_its_services_right_after_the_welcome(): void
    {
        $this->get('/verwaltung')
            ->assertOk()
            ->assertSeeLivewire(LandingHero::class)
            ->assertSeeLivewire(Competences::class)
            ->assertSeeLivewire(TwoColumnText::class)
            ->assertSeeLivewire(ServiceV2::class)
            ->assertSeeLivewire(References::class)
            ->assertSeeInOrder(['Willkommen bei be real Immobilien', 'Unsere Leistungen', 'Unser Ziel ist es, den Wert', 'Unser Versprechen', 'Innovation']);
    }

    public function test_old_addresses_redirect_permanently(): void
    {
        $this->get('/gruppe')->assertStatus(301)->assertRedirect(url('/').'/');
        $this->get('/en/gruppe')->assertStatus(301)->assertRedirect(url('/en'));
        $this->get('/ueber-uns')->assertStatus(301)->assertRedirect(url('/').'/');
    }

    public function test_the_company_logos_lead_to_the_start_page_and_to_the_company(): void
    {
        $pages = [
            '/verwaltung' => ['hausverwaltung.home', 'be real Verwaltung'],
            '/kontakt' => ['hausverwaltung.home', 'be real Verwaltung'],
            '/makler' => ['makler.home', 'be real Makler'],
            '/technik' => ['technik.home', 'be real Technik'],
        ];

        foreach ($pages as $path => [$route, $name]) {
            $this->get($path)->assertOk()->assertSeeInOrder([
                '<a href="'.route('gruppe').'" aria-label="be real – zur Startseite"',
                '<a href="'.route($route).'" aria-label="'.$name.'"',
            ], false);
        }

        $this->get('/en/makler')->assertSeeInOrder([
            '<a href="'.url('/en').'" aria-label="be real – home page"',
            '<a href="'.url('/en/makler').'" aria-label="be real Makler"',
        ], false);
    }

    public function test_the_logos_of_the_group_lead_to_the_start_page(): void
    {
        $home = preg_quote(route('gruppe'), '#');

        $this->assertMatchesRegularExpression('#<a href="'.$home.'">\s*<img src="[^"]*bereal_immobilien\.svg"#', $this->get('/')->getContent());
        $this->assertMatchesRegularExpression('#<a href="'.$home.'">\s*<img src="[^"]*be_Logo_RGB_white_400\.svg"#', $this->get('/makler')->getContent());
    }
}
