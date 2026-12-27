<?php

namespace App\Livewire\Pages;

use App\Enums\BlogTagEnum;
use App\Models\BlogPost;
use App\Services\PageMeta;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;

class Blog extends Component
{
    public ?string $tag = null;

    public function mount(): void
    {
        $tag = request()->query('tag');

        $this->tag = is_string($tag) ? BlogTagEnum::tryFrom($tag)?->value : null;
    }

    public function render(): View
    {
        return view('livewire.pages.blog', [
            'posts' => BlogPost::query()->published()
                ->when($this->tag, fn (Builder $query, string $tag) => $query->whereJsonContains('tags', $tag))
                ->get(),
            'tags' => BlogTagEnum::cases(),
        ])
            ->title(PageMeta::title('blog'))
            ->layout('components.layouts.site')
            ->layoutData([
                'canonical' => route('blog'),
                'description' => PageMeta::description('blog'),
                'noindex' => BlogPost::query()->indexable()->doesntExist(),
            ]);
    }
}
