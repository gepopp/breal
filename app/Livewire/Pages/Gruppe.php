<?php

namespace App\Livewire\Pages;

use App\Enums\CompaniesEnum;
use App\Services\CompanyInfo;
use App\Services\PageMeta;
use App\Services\StructuredData;
use App\Settings\HausverwaltungLandingpageSettings;
use App\Settings\MaklerLandingpageSettings;
use App\Settings\TechnikLandingpageSettings;
use Illuminate\Support\Arr;
use Illuminate\View\View;
use Livewire\Component;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * Page of the group be real Immobilien that leads to its three companies.
 * Not yet the start page and not yet indexed: it lives at /gruppe as a draft.
 */
class Gruppe extends Component
{
    public function render(): View
    {
        return view('livewire.pages.gruppe', ['companies' => $this->companies()])
            ->title(PageMeta::title('gruppe'))
            ->layout('components.layouts.site')
            ->layoutData([
                'canonical' => route('gruppe'),
                'description' => PageMeta::description('gruppe'),
                'noindex' => true,
                'schema' => [StructuredData::organizations()],
            ]);
    }

    /**
     * @return array<int, array{key: string, name: string, legal_name: string, firmenbuch: string, logo: string, route: string, image: ?Media, image_alt: string, accent: string}>
     */
    private function companies(): array
    {
        $heroImages = [
            CompaniesEnum::Hausverwaltung->name => [app(HausverwaltungLandingpageSettings::class)->hero_image, app(HausverwaltungLandingpageSettings::class)->hero_image_alt],
            CompaniesEnum::Makler->name => [app(MaklerLandingpageSettings::class)->hero_images, null],
            CompaniesEnum::Technik->name => [app(TechnikLandingpageSettings::class)->hero_image, app(TechnikLandingpageSettings::class)->hero_image_alt],
        ];

        $routes = [
            CompaniesEnum::Hausverwaltung->name => 'hausverwaltung.home',
            CompaniesEnum::Makler->name => 'makler.home',
            CompaniesEnum::Technik->name => 'technik.home',
        ];

        $accents = [
            CompaniesEnum::Hausverwaltung->name => 'logo',
            CompaniesEnum::Makler->name => 'makler',
            CompaniesEnum::Technik->name => 'technik',
        ];

        return array_map(function (CompaniesEnum $company) use ($heroImages, $routes, $accents): array {
            $section = CompanyInfo::section($company->name);
            [$imageIds, $imageAlt] = $heroImages[$company->name];
            $imageId = Arr::first(Arr::wrap($imageIds));

            return [
                'key' => strtolower($company->name),
                'name' => $section['name'],
                'legal_name' => $section['legal_name'],
                'firmenbuch' => $section['firmenbuch'],
                'logo' => $section['logo'],
                'route' => route($routes[$company->name]),
                'image' => $imageId ? Media::find($imageId) : null,
                'image_alt' => $imageAlt ?: $section['name'],
                'accent' => $accents[$company->name],
            ];
        }, CompaniesEnum::cases());
    }
}
