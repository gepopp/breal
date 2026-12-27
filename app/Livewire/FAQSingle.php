<?php

namespace App\Livewire;

use App\Models\Question;
use App\Services\PageMeta;
use App\Services\StructuredData;
use App\Services\TextDrafts;
use Illuminate\Support\Carbon;
use Livewire\Component;

class FAQSingle extends Component
{
    public Question $faq;

    public function mount(string $slug)
    {
        $this->faq = Question::findBySlug($slug) ?? abort(404);
    }

    public function render()
    {
        $draft = TextDrafts::faq($this->faq->slug);
        $answer = $draft['answer'] ?? $this->faq->answer;

        return view('livewire.f-a-q-single', [
            'answer' => $answer,
            'stand' => $draft === null ? $this->faq->stand : ($draft['stand'] ? Carbon::parse($draft['stand']) : null),
            'related' => $this->faq->related(),
        ])
            ->title(PageMeta::compose($this->faq->question, 'be real Immobilien'))
            ->layout('components.layouts.site')
            ->layoutData([
                'canonical' => route('faq.single', $this->faq->slug),
                'description' => PageMeta::excerpt($draft['excerpt'] ?? ($this->faq->excerpt ?: $this->faq->answer)),
                'schema' => [StructuredData::faqPage([['question' => $this->faq->question, 'answer' => $answer]])],
            ]);
    }
}
