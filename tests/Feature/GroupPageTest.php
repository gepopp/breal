<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GroupPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_group_page_links_to_the_three_company_pages(): void
    {
        $response = $this->get('/gruppe')->assertOk();

        $response->assertSee('href="'.route('hausverwaltung.home').'"', false);
        $response->assertSee('href="'.route('makler.home').'"', false);
        $response->assertSee('href="'.route('technik.home').'"', false);

        $response->assertSeeInOrder(['be real Verwaltung', 'be real Makler', 'be real Technik']);
    }

    public function test_group_page_names_each_company_by_its_registered_name(): void
    {
        $response = $this->get('/gruppe')->assertOk();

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
        $content = $this->get('/gruppe')->assertOk()->getContent();

        $this->assertSame(1, preg_match_all('/<h1\b/', $content));
        $this->assertStringContainsString('<title>be real Immobilien – Verwaltung, Makler und Technik</title>', $content);
        $this->assertStringContainsString('rel="canonical" href="'.route('gruppe').'"', $content);
    }

    public function test_group_page_is_a_draft_that_search_engines_do_not_index(): void
    {
        $this->get('/gruppe')->assertOk()->assertSee('<meta name="robots" content="noindex">', false);

        $this->get('/sitemap.xml')->assertOk()->assertDontSee('/gruppe');
    }

    public function test_group_page_exists_in_english(): void
    {
        $this->get('/en/gruppe')
            ->assertOk()
            ->assertSee('Three companies, one group')
            ->assertSee('href="'.url('/en/makler').'"', false);
    }

    public function test_start_page_is_still_the_property_management_page(): void
    {
        $this->get('/')->assertOk()->assertDontSee('Drei Gesellschaften, eine Gruppe');
    }
}
