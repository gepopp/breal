<?php

namespace App\Services;

use App\Models\BlogPost;
use App\Models\Competence;
use App\Models\Question;
use App\Models\Service;

/**
 * The related links below a blog entry. They are stored as "<type>:<slug>" (blog, faq, leistung, service) or
 * "page:<route name>". A target that no longer exists is left out, other entries fill the gap.
 */
class BlogLinks
{
    public const MIN = 2;

    public const MAX = 3;

    private const PAGES = [
        'hausverwaltung.home' => 'blog.page.verwaltung',
        'makler.home' => 'blog.page.makler',
        'makler.kontakt' => 'blog.page.makler_contact',
        'technik.home' => 'blog.page.technik',
    ];

    /**
     * @return list<array{type: string, title: string, url: string}>
     */
    public static function for(BlogPost $post): array
    {
        $links = collect($post->related ?? [])
            ->unique()
            ->reject(fn (string $target): bool => $target === 'blog:'.$post->slug)
            ->map(self::resolve(...))
            ->filter()
            ->take(self::MAX)
            ->values();

        if ($links->count() < self::MIN) {
            $tags = $post->tags ?? [];

            $fill = BlogPost::query()->published()->whereKeyNot($post->getKey())->get()
                ->sortByDesc(fn (BlogPost $other): int => count(array_intersect($tags, $other->tags ?? [])))
                ->toBase()
                ->map(self::postLink(...))
                ->reject(fn (array $link): bool => $links->contains('url', $link['url']))
                ->take(self::MAX - $links->count());

            $links = $links->concat($fill);
        }

        return $links->values()->all();
    }

    /**
     * Every possible target for the select field in the admin panel.
     *
     * @return array<string, array<string, string>>
     */
    public static function options(?BlogPost $except = null): array
    {
        return [
            'Blog' => BlogPost::query()->whereKeyNot($except?->getKey() ?? 0)->get()
                ->mapWithKeys(fn (BlogPost $post): array => ['blog:'.$post->slug => $post->title])->all(),
            'FAQ' => Question::all()
                ->mapWithKeys(fn (Question $question): array => ['faq:'.$question->slug => $question->question])->all(),
            'Leistungen' => Competence::all()
                ->mapWithKeys(fn (Competence $competence): array => ['leistung:'.$competence->slug => $competence->name])->all(),
            'Service' => Service::all()
                ->mapWithKeys(fn (Service $service): array => ['service:'.$service->slug => $service->name])->all(),
            'Seiten' => collect(self::PAGES)
                ->mapWithKeys(fn (string $label, string $route): array => ['page:'.$route => __($label)])->all(),
        ];
    }

    /**
     * @return array{type: string, title: string, url: string}|null
     */
    private static function resolve(string $target): ?array
    {
        [$type, $key] = array_pad(explode(':', $target, 2), 2, '');

        return match ($type) {
            'blog' => ($post = BlogPost::query()->published()->where('slug', $key)->first())
                ? self::postLink($post) : null,
            'faq' => ($question = Question::query()->where('slug', $key)->first())
                ? self::link('faq', $question->question, route('faq.single', $question->slug)) : null,
            'leistung' => ($competence = Competence::query()->where('slug', $key)->first())
                ? self::link('service', $competence->name, route(SitemapBuilder::competenceRoute($competence), $competence)) : null,
            'service' => ($service = Service::query()->where('slug', $key)->first())
                ? self::link('service', $service->name, $service->link) : null,
            'page' => isset(self::PAGES[$key]) ? self::link('service', __(self::PAGES[$key]), route($key)) : null,
            default => null,
        };
    }

    /**
     * @return array{type: string, title: string, url: string}
     */
    private static function postLink(BlogPost $post): array
    {
        return self::link('blog', $post->title, route('blog.entry', $post));
    }

    /**
     * @return array{type: string, title: string, url: string}
     */
    private static function link(string $type, string $title, string $url): array
    {
        return ['type' => __('blog.type.'.$type), 'title' => strip_tags($title), 'url' => $url];
    }
}
