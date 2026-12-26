<?php

namespace App\Services;

use App\Models\Realty;
use Illuminate\Support\Facades\Route;

/**
 * The links of the main navigation, shared by the desktop bar and the mobile menu so both always offer the same pages.
 */
class MainNavigation
{
    /**
     * @return array{company: string, items: list<array{route: string, label: string, active: string|list<string>, desktop: bool, mobile: bool, dropdown: ?string}>}
     */
    public static function forCurrentPage(): array
    {
        $company = match (true) {
            Route::is('makler.*') => 'makler',
            Route::is('technik.*') => 'technik',
            Route::is('hausverwaltung.*', 'verwalterservice') => 'hausverwaltung',
            default => 'gruppe',
        };

        return ['company' => $company, 'items' => self::items($company)];
    }

    /**
     * @return list<array{route: string, label: string, active: string|list<string>, desktop: bool, mobile: bool, dropdown: ?string}>
     */
    public static function items(string $company): array
    {
        return match ($company) {
            'makler' => array_values(array_filter([
                Realty::count() ? self::item('makler.immobiliensuche', __('navigation.property_search')) : null,
                self::item('karriere', __('navigation.careers')),
                self::item('makler.kontakt', __('navigation.contact'), desktop: false),
                self::item('team', __('navigation.team')),
            ])),
            'technik' => [
                self::item('technik.leistungen', __('navigation.services'), mobile: false),
                self::item('karriere', __('navigation.careers')),
                self::item('technik.kontakt', __('navigation.contact'), desktop: false),
                self::item('team', __('navigation.team')),
            ],
            'hausverwaltung' => [
                self::item('hausverwaltung.leistungen', __('navigation.services'), dropdown: 'parts.competence-dropdown'),
                self::item('hausverwaltung.service', __('navigation.service'), dropdown: 'parts.menu-service-dropdown'),
                self::item('karriere', __('navigation.careers')),
                self::item('hausverwaltung.kontakt', __('navigation.contact'), desktop: false),
                self::item('team', __('navigation.team')),
                self::item('hausverwaltung.faq', 'FAQ'),
                self::item('verwalterservice', __('Corporate Service'), desktop: false),
            ],
            // Pages of the whole group. The mobile menu shows the three companies as logos below the links.
            default => [
                self::item('hausverwaltung.home', __('navigation.property_management_short'), mobile: false),
                self::item('makler.home', __('footer.broker'), mobile: false),
                self::item('technik.home', __('navigation.technology_short'), mobile: false),
                self::item('karriere', __('navigation.careers'), active: ['karriere', 'stellenanzeige']),
                self::item('hausverwaltung.kontakt', __('navigation.contact'), desktop: false),
                self::item('team', __('navigation.team')),
                self::item('hausverwaltung.faq', 'FAQ', active: ['hausverwaltung.faq', 'faq.single']),
            ],
        };
    }

    /**
     * @param  string|list<string>|null  $active  route names on which the item is marked, its own route by default
     * @return array{route: string, label: string, active: string|list<string>, desktop: bool, mobile: bool, dropdown: ?string}
     */
    private static function item(string $route, string $label, bool $desktop = true, bool $mobile = true, ?string $dropdown = null, string|array|null $active = null): array
    {
        return [
            'route' => $route,
            'label' => $label,
            'active' => $active ?? $route,
            'desktop' => $desktop,
            'mobile' => $mobile,
            'dropdown' => $dropdown,
        ];
    }
}
