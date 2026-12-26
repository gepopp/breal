<?php

namespace App\Livewire\Pages;

use App\Models\JobVacancy;
use App\Services\PageMeta;
use App\Settings\VacanciesSettings;
use App\Traits\SplitsHtmlText;
use Livewire\Component;

class Vacancies extends Component
{
    use SplitsHtmlText;

    public string $text = '';

    public function mount(VacanciesSettings $pagesSettings)
    {
        $this->text = $pagesSettings->vacancies_introtext;
    }

    public function render(VacanciesSettings $pagesSettings)
    {
        $preparedText = $this->prepareText();
        $vacancies = JobVacancy::where('from', '<', now())->where('to', '>', now())->get();
        $description = PageMeta::description('karriere');

        return view('livewire.pages.vacancies',
            compact('pagesSettings', 'preparedText', 'vacancies', 'description'))
            ->title(PageMeta::title('karriere'))
            ->layout('components.layouts.site')
            ->layoutData([
                'canonical' => route('karriere'),
                'description' => PageMeta::description('karriere'),
            ]);
    }
}
