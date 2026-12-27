<?php

namespace App\Livewire\Pages;

use App\Models\BlogPost;
use App\Services\PageMeta;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class BlogEntry extends Component
{
    public BlogPost $post;

    public function mount(string $slug): void
    {
        $this->post = BlogPost::query()->published()->where('slug', $slug)->first() ?? abort(404);
    }

    public function render(): View
    {
        return view('livewire.pages.blog-entry', ['links' => $this->post->relatedLinks()])
            ->title(PageMeta::compose($this->post->title, 'be real Immobilien'))
            ->layout('components.layouts.site')
            ->layoutData([
                'canonical' => route('blog.entry', $this->post),
                'description' => PageMeta::excerpt($this->post->body),
                'noindex' => $this->post->isPlaceholder(),
            ]);
    }
}
