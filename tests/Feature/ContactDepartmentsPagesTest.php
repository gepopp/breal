<?php

namespace Tests\Feature;

use App\Enums\CompaniesEnum;
use Database\Factories\ContactpersonFactory;
use Database\Factories\DepartmentFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ContactDepartmentsPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->createDepartmentWithPerson(CompaniesEnum::Hausverwaltung, 'Verwaltung Spezialteam', 'Anna Beispiel');
        $this->createDepartmentWithPerson(CompaniesEnum::Makler, 'Makler Vermittlungsteam', 'Berta Muster');
    }

    #[DataProvider('contactPagesWithoutPersons')]
    public function test_the_contact_pages_list_no_contact_persons(string $uri, string $heading): void
    {
        $this->get($uri)
            ->assertOk()
            ->assertDontSee($heading)
            ->assertDontSee('Verwaltung Spezialteam')
            ->assertDontSee('Anna Beispiel')
            ->assertDontSee('Makler Vermittlungsteam')
            ->assertDontSee('Berta Muster');
    }

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    public static function contactPagesWithoutPersons(): array
    {
        return [
            'verwaltung' => ['/kontakt', 'Ihre Ansprechpartner!'],
            'verwaltung english' => ['/en/kontakt', 'Your Contact Persons!'],
            'makler' => ['/makler/kontakt', 'Ihre Ansprechpartner!'],
            'makler english' => ['/en/makler/kontakt', 'Your Contact Persons!'],
            'technik' => ['/technik/kontakt', 'Ihre Ansprechpartner!'],
            'technik english' => ['/en/technik/kontakt', 'Your Contact Persons!'],
        ];
    }

    public function test_the_team_page_shows_the_departments_of_all_companies(): void
    {
        $this->get('/team')
            ->assertOk()
            ->assertSee('Verwaltung Spezialteam')
            ->assertSee('Anna Beispiel')
            ->assertSee('Makler Vermittlungsteam')
            ->assertSee('Berta Muster')
            ->assertSee('rel="canonical" href="'.route('team').'"', false);
    }

    public function test_contact_page_contains_the_form_in_the_initial_html(): void
    {
        $response = $this->get('/kontakt');

        $response->assertSee(__('contact.form.firstname'));
        $response->assertSee(__('contact.form.message'));
        $response->assertSee(__('form.required'));
    }

    private function createDepartmentWithPerson(CompaniesEnum $company, string $department, string $person): void
    {
        $departmentModel = DepartmentFactory::new()->create(['name' => $department, 'company' => $company]);

        ContactpersonFactory::new()->create(['name' => $person, 'department_id' => $departmentModel->id]);
    }
}
