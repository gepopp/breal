<?php

namespace Tests\Feature;

use App\Enums\CompaniesEnum;
use App\Models\Competence;
use Database\Factories\CompetenceFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The page of a Leistung shows the one before it and the two after it in the list; the list wraps around.
 */
class MoreServicesTest extends TestCase
{
    use RefreshDatabase;

    private function createList(int $count, CompaniesEnum $company = CompaniesEnum::Technik): void
    {
        // Created in reverse, so that the order of the list and not that of the ids counts.
        foreach (range($count, 1) as $number) {
            CompetenceFactory::new()->create([
                'company' => $company, 'order' => $number, 'name' => "Leistung {$number}", 'slug' => strtolower($company->name)."-{$number}",
            ]);
        }
    }

    /**
     * @return list<string>
     */
    private function neighboursOf(string $slug): array
    {
        return Competence::query()->where('slug', $slug)->sole()->neighbours()->pluck('slug')->all();
    }

    public function test_it_takes_the_one_before_and_the_two_after_and_wraps_around(): void
    {
        $this->createList(6);
        $this->createList(3, CompaniesEnum::Hausverwaltung);

        $this->assertSame(['technik-2', 'technik-4', 'technik-5'], $this->neighboursOf('technik-3'));
        $this->assertSame(['technik-6', 'technik-2', 'technik-3'], $this->neighboursOf('technik-1'));
        $this->assertSame(['technik-4', 'technik-6', 'technik-1'], $this->neighboursOf('technik-5'));
        $this->assertSame(['technik-5', 'technik-1', 'technik-2'], $this->neighboursOf('technik-6'));
    }

    public function test_a_short_list_shows_every_other_leistung_once(): void
    {
        $this->createList(3);
        $this->createList(1, CompaniesEnum::Hausverwaltung);

        $this->assertSame(['technik-1', 'technik-3'], $this->neighboursOf('technik-2'));
        $this->assertSame([], $this->neighboursOf('hausverwaltung-1'));
        $this->get('/verwaltung/leistung/hausverwaltung-1')->assertOk()->assertDontSee('Weitere Leistungen');
    }

    public function test_the_page_links_to_the_three_leistungen_in_the_page_language(): void
    {
        $this->createList(6);

        $this->get('/technik/leistung/technik-1')->assertOk()->assertSeeInOrder([
            'Weitere Leistungen',
            'href="'.url('/technik/leistung/technik-6').'"',
            'href="'.url('/technik/leistung/technik-2').'"',
            'href="'.url('/technik/leistung/technik-3').'"',
        ], false)->assertDontSee('href="'.url('/technik/leistung/technik-4').'" class="mt-4', false);

        $this->get('/en/technik/leistung/technik-1')->assertOk()
            ->assertSee('More services')
            ->assertSee('href="'.url('/en/technik/leistung/technik-6').'"', false);
    }
}
