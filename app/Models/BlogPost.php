<?php

namespace App\Models;

use App\Enums\BlogTagEnum;
use App\Services\BlogLinks;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use Spatie\Translatable\HasTranslations;

class BlogPost extends Model
{
    use HasSlug;
    use HasTranslations;
    use SoftDeletes;

    /**
     * A placeholder text, or a point marked for checking ("<mark>[Prüfen: …]</mark>").
     */
    private const UNFINISHED = ['Lorem ipsum', '<mark'];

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
     * Published entries with a finished text, the only ones search engines get to see.
     *
     * @param  Builder<BlogPost>  $query
     */
    public function scopeIndexable(Builder $query): void
    {
        $query->published();

        foreach (self::UNFINISHED as $text) {
            $query->where('body', 'not like', '%'.$text.'%');
        }
    }

    public function isUnfinished(): bool
    {
        return collect($this->getTranslations('body'))
            ->contains(fn (?string $body): bool => Str::contains((string) $body, self::UNFINISHED));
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
