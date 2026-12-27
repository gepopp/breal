<?php

namespace Tests\Feature;

use App\Enums\CompaniesEnum;
use App\Services\TextDrafts;
use App\Settings\HausverwaltungLandingpageSettings;
use Database\Factories\CompetenceFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Tests\TestCase;

/**
 * The switch in the header between the current and the proposed texts, for the review with the client.
 */
class TextDraftsTest extends TestCase
{
    use RefreshDatabase;

    private const SWITCH = 'aria-label="Textfassung"';

    private function enable(): void
    {
        config(['drafts.enabled' => true]);
    }

    private function zinshaus(): void
    {
        CompetenceFactory::new()->create([
            'company' => CompaniesEnum::Hausverwaltung,
            'slug' => 'hauseigentum-zinshaus',
            'name' => 'Hauseigentum & Zinshaus',
            'description' => 'Bisherige Beschreibung',
            'body' => '<p>Bisheriger Absatz</p><p><strong>Unsere Leistungen:</strong></p><p>• Mietverträge<br>• Kautionen</p>',
        ]);
    }

    /**
     * @return list<string>
     */
    private function h1s(string $path): array
    {
        preg_match_all('/<h1\b[^>]*>(.*?)<\/h1>/s', $this->get($path)->assertOk()->getContent(), $matches);

        return array_map(fn (string $html): string => trim(preg_replace('/\s+/', ' ', strip_tags($html))), $matches[1]);
    }

    public function test_without_the_setting_there_is_no_switch_and_no_proposed_text(): void
    {
        foreach (['/', '/verwaltung?texte=neu', '/makler', '/technik'] as $path) {
            $this->get($path)->assertOk()->assertDontSee(self::SWITCH, false)->assertDontSee('<mark>', false);
        }

        $this->get('/verwaltung')->assertSee('Unser Versprechen')->assertDontSee('Hausverwaltung wechseln');
    }

    public function test_the_proposed_texts_are_shown_first_and_the_switch_keeps_the_choice(): void
    {
        $this->enable();

        $this->get('/verwaltung')
            ->assertSee(self::SWITCH, false)
            ->assertSee('href="'.url('/verwaltung').'?texte=bisher"', false)
            ->assertSeeInOrder(['Hausverwaltung in Wien', 'Wählen Sie, was zu Ihrer Immobilie passt', 'So arbeiten wir', 'Hausverwaltung wechseln', 'Vom Gründerzeithaus', 'oder möchten wechseln?'])
            ->assertDontSee('Unser Versprechen');

        $this->get('/verwaltung?texte=bisher')->assertSee('Unser Versprechen')->assertDontSee('Hausverwaltung wechseln');
        $this->get('/verwaltung')->assertSee('Unser Versprechen');
        $this->get('/')->assertDontSee('Hinter be real stehen');

        $this->get('/verwaltung?texte=etwas')->assertSee('Unser Versprechen');
        $this->get('/verwaltung?texte[]=neu')->assertOk()->assertSee('Unser Versprechen');

        $this->get('/?texte=neu')->assertSee('Hinter be real stehen')->assertSee('Unsere Wurzeln liegen');
    }

    public function test_the_plain_line_is_the_only_h1_with_the_proposed_texts(): void
    {
        $this->enable();
        $this->zinshaus();

        $expected = [
            '/' => 'Hausverwaltung, Makler und Technik in Wien – unter einem Dach',
            '/verwaltung' => 'Hausverwaltung in Wien',
            '/makler' => 'Immobilienmakler in Wien',
            '/technik' => 'Baumanagement und Sanierung in Wien',
            '/verwaltung/leistung/hauseigentum-zinshaus' => 'Zinshausverwaltung in Wien',
            '/en/verwaltung' => 'Property management in Vienna',
            '/en/makler' => 'Real estate agent in Vienna',
            '/en/technik' => 'Construction management and renovation in Vienna',
        ];

        foreach ($expected as $path => $heading) {
            $this->assertSame([$heading], $this->h1s($path), $path);
        }
    }

    public function test_search_titles_follow_the_switch(): void
    {
        $this->enable();

        $this->get('/verwaltung')->assertSee('<title>Hausverwaltung in Wien – be real Verwaltung</title>', false);
        $this->get('/makler')->assertSee('<title>Immobilienmakler in Wien – be real Makler</title>', false);
        $this->get('/en/makler')->assertSee('<title>Real Estate Agent in Vienna – be real Makler</title>', false);
        $this->get('/verwaltung?texte=bisher')->assertSee('<title>be real Verwaltung – Ihre Hausverwaltung in Wien</title>', false);
    }

    public function test_the_zinshaus_page_keeps_its_list_of_services(): void
    {
        $this->enable();
        $this->zinshaus();

        $this->get('/verwaltung/leistung/hauseigentum-zinshaus')
            ->assertSee(self::SWITCH, false)
            ->assertSee('Das nehmen wir Ihnen ab')
            ->assertSee('<li>Kautionen</li>', false)
            ->assertDontSee('Bisheriger Absatz');

        $this->get('/verwaltung/leistung/hauseigentum-zinshaus?texte=bisher')->assertSee('Bisheriger Absatz')->assertSee('Bisherige Beschreibung');
    }

    public function test_only_pages_with_proposed_texts_have_the_switch(): void
    {
        $this->enable();

        foreach (['/', '/verwaltung', '/makler', '/technik', '/faq', '/makler/faq'] as $path) {
            $this->assertSame(1, substr_count($this->get($path)->getContent(), self::SWITCH), $path);
        }

        foreach (['/kontakt', '/team', '/verwaltung/leistungen'] as $path) {
            $this->get($path)->assertOk()->assertDontSee(self::SWITCH, false);
        }

        $this->get('/makler')->assertDontSee('oder möchten wechseln?');
    }

    public function test_the_admin_panel_keeps_reading_the_stored_texts(): void
    {
        $this->enable();

        $settings = app(HausverwaltungLandingpageSettings::class);

        $this->assertTrue(TextDrafts::active());
        $this->assertSame('Hausverwaltung in Wien', $settings->hero_subheader);
        $this->assertStringStartsWith('Willkommen bei be real Immobilien', $settings->hero_subheader_de);
        $this->assertStringStartsWith('Willkommen bei be real Immobilien', $settings->toArray()['hero_subheader_de']);
    }

    public function test_both_languages_have_the_same_proposed_texts(): void
    {
        $german = Arr::dot(require lang_path('de/drafts.php'));
        $english = Arr::dot(require lang_path('en/drafts.php'));

        $this->assertSame(array_keys($german), array_keys($english));

        foreach ($german as $key => $text) {
            $this->assertSame(substr_count($text, '<mark>'), substr_count($english[$key], '<mark>'), $key);
        }
    }
}
