<?php

namespace Tests\Feature;

use App\Enums\CompaniesEnum;
use App\Livewire\Parts\Competences;
use Database\Factories\CompetenceFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * What the homepage loads before the visitor scrolls (Lighthouse, 2026-12-04).
 */
class HomepageLoadingTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_contact_form_is_only_loaded_when_it_scrolls_into_view(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringNotContainsString('x-init="$wire.__lazyLoad', $html);
        $this->assertStringContainsString('x-intersect="$wire.__lazyLoad', $html);
    }

    public function test_the_pictures_in_the_competence_letters_are_only_loaded_near_the_viewport(): void
    {
        CompetenceFactory::new()->create(['company' => CompaniesEnum::Hausverwaltung, 'on_landing' => true, 'name' => 'Verwaltung']);

        Livewire::test(Competences::class)
            ->assertSeeHtml('x-intersect.once.margin.300px="$el.style.backgroundImage')
            ->assertDontSeeHtml('style="background-image');
    }

    public function test_the_maps_loader_is_not_part_of_every_page(): void
    {
        $script = file_get_contents(resource_path('js/app.js'));

        $this->assertStringNotContainsString('import {Loader} from "@googlemaps/js-api-loader"', $script);
        $this->assertStringContainsString("import('@googlemaps/js-api-loader')", $script);
        $this->assertStringNotContainsString("from 'swiper/bundle'", $script);
    }
}
