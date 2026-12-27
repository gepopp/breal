<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Team and Karriere exist once for the whole group, without the logo and menu of a single company.
 */
class GroupPagesTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    public static function oldAddresses(): array
    {
        return [
            'makler team' => ['/makler/team', '/team'],
            'technik team' => ['/technik/team', '/team'],
            'makler karriere' => ['/makler/karriere', '/karriere'],
            'technik karriere' => ['/technik/karriere', '/karriere'],
            'english makler team' => ['/en/makler/team', '/en/team'],
            'english technik karriere' => ['/en/technik/karriere', '/en/karriere'],
            'other letter case' => ['/Makler/Team', '/team'],
        ];
    }

    #[DataProvider('oldAddresses')]
    public function test_the_company_addresses_redirect_permanently_to_the_group_page(string $from, string $to): void
    {
        $this->get($from)->assertStatus(301)->assertRedirect(url($to));
        $this->get($to)->assertOk();
    }

    /**
     * @return array<string, array{0: string}>
     */
    public static function groupPages(): array
    {
        return ['team' => ['/team'], 'karriere' => ['/karriere']];
    }

    #[DataProvider('groupPages')]
    public function test_a_group_page_has_the_group_logo_menu_and_its_own_canonical(string $path): void
    {
        $html = $this->get($path)->assertOk()->getContent();

        $this->assertMatchesRegularExpression('#<img src="[^"]*logos/bereal_immobilien\.svg" alt="be real Immobilien"#', $html);
        $this->assertStringContainsString('rel="canonical" href="'.url($path).'"', $html);

        [$desktop, $mobile] = explode('id="mobile-menu"', $html, 2);
        $nav = substr($desktop, strpos($desktop, '<nav'));
        $links = substr($mobile, 0, strpos($mobile, '</ul>'));

        foreach (['hausverwaltung.home', 'makler.home', 'technik.home', 'karriere', 'team'] as $route) {
            $this->assertStringContainsString('href="'.route($route).'"', $nav, $route);
        }

        $this->assertStringNotContainsString('href="'.route('hausverwaltung.leistungen').'"', $nav);
        $this->assertSame(1, substr_count($nav, 'menu-item-active'));

        foreach (['karriere', 'team', 'hausverwaltung.kontakt'] as $route) {
            $this->assertStringContainsString('href="'.route($route).'"', $links, $route);
        }

        $this->assertStringContainsString('bg-logo-900', $mobile);
    }

    public function test_the_verwaltung_pages_carry_their_own_logo(): void
    {
        $this->get('/verwaltung')
            ->assertOk()
            ->assertSee('logos/bereal_verwaltung.svg', false)
            ->assertSee('logos/bereal_verwaltung_white.svg', false)
            ->assertDontSee('alt="be real Immobilien" class="h-6', false);

        foreach (['/', '/makler', '/technik'] as $path) {
            $this->get($path)
                ->assertSee('logos/bereal_verwaltung_white.svg', false)
                ->assertSee('logos/bereal_verwaltung_vertical.svg', false);
        }

        foreach (['', '_white', '_vertical', '_vertical_white'] as $variant) {
            $this->assertFileExists(public_path("logos/bereal_verwaltung{$variant}.svg"));
        }
    }
}
