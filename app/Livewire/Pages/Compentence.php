<?php

namespace App\Livewire\Pages;

use App\Models\Competence;
use App\Services\PageMeta;
use App\Services\TextDrafts;
use Livewire\Component;

class Compentence extends Component
{
    public Competence $competence;

    public string $company = '';

    public function mount(Competence $competence)
    {
        $this->competence = $competence;
        $this->company = $this->competence->company->name;
    }

    public function render()
    {
        $draft = 'competence.'.$this->competence->slug;
        $name = TextDrafts::text($draft.'.name') ?? $this->competence->name;
        $description = TextDrafts::text($draft.'.description');
        $bodyIntro = TextDrafts::text($draft.'.body_intro');
        $body = (string) $this->competence->body;

        return view('livewire.pages.compentence', [
            'name' => $name,
            'description' => $description ?? $this->competence->description,
            'body' => $bodyIntro ? $bodyIntro.preg_replace('#^\s*<p>.*?</p>#s', '', $body) : $body,
            'neighbours' => $this->competence->neighbours(),
        ])
            ->title(PageMeta::compose($name))
            ->layout('components.layouts.site')
            ->layoutData([
                'canonical' => route($this->company === 'Hausverwaltung' ? 'hausverwaltung.leistung' : ($this->company === 'Makler' ? 'makler.leistung' : 'technik.leistung'), $this->competence),
                'description' => $description ? PageMeta::excerpt($description) : $this->competence->metaDescription(),
            ]);
    }
}
