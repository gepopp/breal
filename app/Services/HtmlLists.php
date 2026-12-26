<?php

namespace App\Services;

/**
 * Turns the hand-typed "• item<br>• item" or one-paragraph-per-"· item" texts
 * and bold-only "Heading:" paragraphs of admin texts into real lists and
 * headings. The texts sit directly below the page's <h1>, so those headings
 * are <h2> (no skipped level).
 */
class HtmlLists
{
    private const BULLET = '[•·]';

    private const SPACE = '(?:\s|&nbsp;)';

    private const BLANK = '(?:\s|&nbsp;|<br\s*/?>)';

    /**
     * Imported texts (e.g. from the property feed) bring their own <h1>,
     * the page template already has one, so they become <h2>.
     */
    public static function demoteH1(string $html): string
    {
        return preg_replace(['#<h1(?=[\s>])#i', '#</h1>#i'], ['<h2', '</h2>'], $html);
    }

    /**
     * Property texts often link a booking page with the bare web address as link text. Such a link gets a
     * descriptive label instead; links that already have a readable text are left alone.
     */
    public static function labelBookingLinks(string $html, string $label): string
    {
        return preg_replace_callback(
            '#(<a\b[^>]*\bhref=["\']https?://(?:[a-z0-9-]+\.)*calendly\.com[/"\'][^>]*>)(.*?)</a>#is',
            fn (array $link): string => preg_match('#^\s*(?:https?://|www\.)#i', html_entity_decode(strip_tags($link[2])))
                ? $link[1].e($label).'</a>'
                : $link[0],
            $html
        );
    }

    public static function normalize(string $html): string
    {
        // Empty paragraphs at the end of a text only push the next section away.
        $html = preg_replace('#(?:<p>'.self::BLANK.'*</p>'.self::SPACE.'*)+$#iu', '', $html);

        if (! preg_match('/<h2[\s>]/i', $html)) {
            $html = preg_replace(['#<h3(?=[\s>])#i', '#</h3>#i'], ['<h2', '</h2>'], $html);
        }

        if (! preg_match('/[•·]|<strong>/u', $html)) {
            return $html;
        }

        $html = preg_replace_callback(
            '#(?:<p>'.self::SPACE.'*'.self::BULLET.'.*?</p>'.self::SPACE.'*)+#su',
            function (array $run): string {
                preg_match_all('#<p>'.self::SPACE.'*'.self::BULLET.'(.*?)</p>#su', $run[0], $paragraphs);

                $items = [];

                foreach ($paragraphs[1] as $paragraph) {
                    foreach (preg_split('#<br\s*/?>'.self::SPACE.'*'.self::BULLET.'#u', $paragraph) as $item) {
                        // Line breaks after the last item would become empty lines inside the list.
                        $item = preg_replace('#'.self::BLANK.'+$#iu', '', $item);
                        $item = trim(preg_replace('/^'.self::SPACE.'+|'.self::SPACE.'+$|\.$/u', '', $item));

                        if ($item !== '') {
                            $items[] = '<li>'.$item.'</li>';
                        }
                    }
                }

                return '<ul>'.implode('', $items).'</ul>';
            },
            $html
        );

        $html = preg_replace('#<p>'.self::SPACE.'*</p>#u', '', $html);

        return preg_replace('#<p>\s*<strong>([^<]+:)\s*</strong>\s*</p>#u', '<h2><strong>$1</strong></h2>', $html);
    }
}
