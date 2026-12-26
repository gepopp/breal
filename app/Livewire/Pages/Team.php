<?php

namespace App\Livewire\Pages;

use App\Services\PageMeta;
use App\Settings\TeamSettings;
use App\Traits\SplitsHtmlText;
use Livewire\Component;

class Team extends Component
{
    use SplitsHtmlText;

    public string $text = '';

    public function mount(TeamSettings $pagesSettings)
    {
        $this->text = $pagesSettings->team_introtext;
    }

    public function render(TeamSettings $pagesSettings)
    {
        $preparedText = $this->prepareText();

        return view('livewire.pages.team',
            compact('pagesSettings', 'preparedText'))
            ->title(PageMeta::title('team'))
            ->layout('components.layouts.site')
            ->layoutData([
                'canonical' => route('team'),
                'description' => PageMeta::description('team'),
            ]);
    }
}
