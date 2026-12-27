<?php

namespace Tests\Feature;

use App\Livewire\ContactForm;
use App\Models\Question;
use App\Services\PageMeta;
use Database\Factories\QuestionFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * The FAQ articles: proposed texts for the review with the client, links between the articles and the contact form
 * that only loads when it is opened.
 */
class FaqArticlesTest extends TestCase
{
    use RefreshDatabase;

    private const SLUG = 'was-zahlt-als-notfall';

    private function question(string $slug, string $text, int $order = 0): Question
    {
        $question = QuestionFactory::new()->create([
            'question' => ['de' => $text, 'en' => $text.' EN'],
            'answer' => ['de' => '<p>Bisherige Antwort.</p>', 'en' => '<p>Current answer.</p>'],
            'excerpt' => ['de' => '', 'en' => ''],
            'order' => $order,
        ]);
        $question->slug = $slug;
        $question->save();

        return $question;
    }

    public function test_without_the_setting_the_stored_answer_is_shown(): void
    {
        $this->question(self::SLUG, 'Was zählt als Notfall?');

        $this->get('/faq/'.self::SLUG.'?texte=neu')->assertOk()->assertSee('Bisherige Antwort.')->assertDontSee('Wichtige Nummern');
        $this->get('/faq')->assertOk()->assertSee('Bisherige Antwort.')->assertDontSee('Den ganzen Artikel lesen');
    }

    public function test_the_switch_chooses_between_the_stored_and_the_proposed_article(): void
    {
        config(['drafts.enabled' => true]);
        $this->question(self::SLUG, 'Was zählt als Notfall?');
        $excerpt = (require lang_path('de/drafts_faq.php'))[self::SLUG]['excerpt'];

        $this->get('/faq/'.self::SLUG)
            ->assertOk()
            ->assertSee('Wichtige Nummern')
            ->assertSee('aria-label="Textfassung"', false)
            ->assertSee('<meta name="description" content="'.e($excerpt).'"', false)
            ->assertDontSee('Bisherige Antwort.');
        $this->get('/faq')->assertSee($excerpt)->assertSee('Den ganzen Artikel lesen')->assertDontSee('Wichtige Nummern');
        $this->get('/en/faq/'.self::SLUG)->assertSee('Important numbers');

        $this->get('/faq/'.self::SLUG.'?texte=bisher')->assertSee('Bisherige Antwort.')->assertDontSee('Wichtige Nummern');
    }

    public function test_an_article_without_a_proposed_text_keeps_its_answer_and_has_no_switch(): void
    {
        config(['drafts.enabled' => true]);
        $this->question('eine-neue-frage', 'Eine neue Frage?');

        $this->get('/faq/eine-neue-frage')->assertOk()->assertSee('Bisherige Antwort.')->assertDontSee('aria-label="Textfassung"', false);
    }

    public function test_an_article_links_to_the_related_questions_in_the_chosen_order(): void
    {
        $related = config('faq.related.'.self::SLUG);
        $article = $this->question(self::SLUG, 'Was zählt als Notfall?');
        $this->question('nicht-verwandt', 'Nicht verwandt?', 1);

        foreach (array_reverse($related) as $slug) {
            $this->question($slug, 'Frage '.$slug, 5);
        }

        $this->assertSame($related, $article->related()->pluck('slug')->all());
        $this->get('/faq/'.self::SLUG)
            ->assertSeeInOrder(array_map(fn (string $slug): string => 'href="'.url('/faq/'.$slug).'"', $related), false)
            ->assertDontSee('Nicht verwandt?');
        $this->get('/en/faq/'.self::SLUG)->assertSee('href="'.url('/en/faq/'.$related[0]).'"', false);
    }

    public function test_a_new_question_links_to_its_neighbours(): void
    {
        $article = $this->question('eine-neue-frage', 'Eine neue Frage?', 10);
        $this->question('weit-weg', 'Weit weg?', 90);

        foreach (['eins' => 9, 'zwei' => 12, 'drei' => 13] as $slug => $order) {
            $this->question($slug, $slug, $order);
        }

        $this->assertSame(['eins', 'zwei', 'drei'], $article->related()->pluck('slug')->all());
    }

    public function test_a_single_question_has_no_list_of_related_questions(): void
    {
        $this->question(self::SLUG, 'Was zählt als Notfall?');

        $this->get('/faq/'.self::SLUG)->assertOk()->assertDontSee('id="faq-related"', false);
    }

    public function test_the_contact_form_is_loaded_when_opened_and_knows_the_question(): void
    {
        $question = $this->question(self::SLUG, 'Was zählt als Notfall?');

        $this->get('/faq/'.self::SLUG)->assertSee('<details', false)->assertDontSee('wire:key="contact-form"', false);

        Livewire::test(ContactForm::class, ['subject' => $question->question, 'company' => 'Hausverwaltung'])
            ->assertSet('data.subject', 'Was zählt als Notfall?')
            ->assertSet('company', 'Hausverwaltung');
    }

    public function test_both_languages_have_the_same_complete_articles(): void
    {
        $german = require lang_path('de/drafts_faq.php');
        $english = require lang_path('en/drafts_faq.php');

        $this->assertCount(19, $german);
        $this->assertSame(array_keys($german), array_keys($english));

        foreach ($german as $slug => $article) {
            $this->assertSame($article['stand'], $english[$slug]['stand'], $slug);

            foreach (['<h2>', '<li>', '<mark>', '<a href='] as $tag) {
                $this->assertSame(substr_count($article['answer'], $tag), substr_count($english[$slug]['answer'], $tag), "{$slug} {$tag}");
            }

            foreach ([$article, $english[$slug]] as $text) {
                $this->assertLessThanOrEqual(PageMeta::DESCRIPTION_LIMIT, mb_strlen($text['excerpt']), $slug);
                $this->assertDoesNotMatchRegularExpression('/\{\w+\}/', $text['answer'], $slug);
            }
        }
    }

    public function test_the_links_between_the_articles_lead_somewhere_and_reach_every_article(): void
    {
        $known = array_keys(require lang_path('de/drafts_faq.php'));
        $related = config('faq.related');

        $this->assertEqualsCanonicalizing($known, array_keys($related));

        $linked = [];

        foreach (['de' => '', 'en' => '/en'] as $locale => $prefix) {
            foreach (require lang_path($locale.'/drafts_faq.php') as $slug => $article) {
                preg_match_all('#href="(/[^"]*)"#', $article['answer'], $matches);

                foreach ($matches[1] as $path) {
                    $this->assertSame($locale === 'en', str_starts_with($path, '/en/'), "{$slug}: {$path}");

                    if (str_starts_with($path, $prefix.'/faq/')) {
                        $target = substr($path, strlen($prefix.'/faq/'));
                        $this->assertContains($target, $known, $slug);
                        $this->assertNotSame($slug, $target);
                        $linked[] = $target;
                    }
                }
            }
        }

        foreach ($related as $slug => $targets) {
            $this->assertCount(3, $targets, $slug);
            $this->assertNotContains($slug, $targets);
            $this->assertSame([], array_diff($targets, $known), $slug);
        }

        $this->assertSame([], array_diff($known, $linked, array_merge(...array_values($related))));
        $this->assertSame([], array_diff($known, array_merge(...array_values($related))), 'Without the proposed texts too.');
    }
}
