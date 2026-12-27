<?php

namespace App\Models;

use App\Enums\BlogTagEnum;
use App\Services\BlogLinks;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use Spatie\Translatable\HasTranslations;

class BlogPost extends Model
{
    use HasSlug;
    use HasTranslations;
    use SoftDeletes;

    private const PLACEHOLDER = 'Lorem ipsum';

    public array $translatable = ['title', 'body'];

    protected function casts(): array
    {
        return [
            'tags' => 'array',
            'related' => 'array',
            'published_at' => 'datetime',
        ];
    }

    /**
     * @param  Builder<BlogPost>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('published_at', '<=', now())->orderByDesc('published_at')->orderBy('id');
    }

    /**
     * Published entries that already have a real text, the only ones search engines get to see.
     *
     * @param  Builder<BlogPost>  $query
     */
    public function scopeIndexable(Builder $query): void
    {
        $query->published()->where('body', 'not like', '%'.self::PLACEHOLDER.'%');
    }

    public function isPlaceholder(): bool
    {
        return collect($this->getTranslations('body'))
            ->contains(fn (?string $body): bool => str_contains((string) $body, self::PLACEHOLDER));
    }

    /**
     * @return list<BlogTagEnum>
     */
    public function tagList(): array
    {
        return array_values(array_filter(array_map(BlogTagEnum::tryFrom(...), $this->tags ?? [])));
    }

    /**
     * Two or three links to other entries, FAQ answers and service pages.
     *
     * @return list<array{type: string, title: string, url: string}>
     */
    public function relatedLinks(): array
    {
        return BlogLinks::for($this);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->usingLanguage('de')
            ->doNotGenerateSlugsOnUpdate()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug');
    }
}
