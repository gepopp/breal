<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Lang;

/**
 * The proposed texts of the pages (lang/de/drafts.php and lang/en/drafts.php, FAQ articles in drafts_faq.php), shown instead of the current ones while
 * the switch at the bottom of the screen is on "new". Only available where config('drafts.enabled') is set.
 */
class TextDrafts
{
    public const PARAMETER = 'texte';

    public const PROPOSED = 'neu';

    public const CURRENT = 'bisher';

    private const PAGES = ['gruppe', 'hausverwaltung.home', 'makler.home', 'technik.home', 'hausverwaltung.faq', 'makler.faq', 'technik.faq'];

    public static function enabled(): bool
    {
        return (bool) config('drafts.enabled');
    }

    /**
     * Whether the visitor sees the proposed texts; they are the first thing shown until the switch is used.
     */
    public static function active(): bool
    {
        return self::enabled() && session(self::PARAMETER, self::PROPOSED) === self::PROPOSED;
    }

    /**
     * The proposed text, or null if there is none or the visitor looks at the current texts.
     */
    public static function text(string $key): ?string
    {
        return self::active() && Lang::hasForLocale('drafts.'.$key) ? __('drafts.'.$key) : null;
    }

    /**
     * The proposed article for an FAQ question, or null if there is none or the visitor looks at the current texts.
     *
     * @return array{stand: ?string, excerpt: string, answer: string}|null
     */
    public static function faq(?string $slug): ?array
    {
        return self::active() && self::hasFaq($slug) ? __('drafts_faq.'.$slug) : null;
    }

    private static function hasFaq(mixed $slug): bool
    {
        return is_string($slug) && $slug !== '' && Lang::hasForLocale('drafts_faq.'.$slug);
    }

    /**
     * Remembers the choice made with the switch, or sent along in a link ("/verwaltung?texte=neu").
     */
    public static function remember(Request $request): void
    {
        $version = $request->query(self::PARAMETER);

        if (self::enabled() && in_array($version, [self::PROPOSED, self::CURRENT], true)) {
            $request->session()->put(self::PARAMETER, $version);
        }
    }

    /**
     * Whether the page being viewed has proposed texts, so that the switch does something.
     */
    public static function onCurrentPage(): bool
    {
        if (! self::enabled()) {
            return false;
        }

        $competence = request()->route()?->parameter('competence');
        $slug = is_object($competence) ? $competence->slug : $competence;

        return request()->routeIs(...self::PAGES)
            || (request()->routeIs('faq.single') && self::hasFaq(request()->route('slug')))
            || (is_string($slug) && Lang::hasForLocale('drafts.competence.'.$slug));
    }
}
