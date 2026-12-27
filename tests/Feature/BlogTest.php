<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use Database\Factories\BlogPostFactory;
use Database\Factories\CompetenceFactory;
use Database\Factories\QuestionFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_overview_lists_all_entries(): void
    {
        $response = $this->get('/blog')->assertOk();

        $this->assertSame(21, BlogPost::count());
        foreach (BlogPost::all() as $post) {
            $response->assertSee($post->title);
        }
    }

    public function test_the_overview_can_be_filtered_by_tag(): void
    {
        $this->get('/blog?tag=technik')->assertOk()
            ->assertSee('Altbau sanieren in Wien')
            ->assertDontSee('Wohnung verkaufen in Wien')
            ->assertSee('aria-current="true"', false);

        foreach (['verwaltung' => 9, 'makler' => 7, 'technik' => 4, 'gruppe' => 1] as $tag => $count) {
            $this->assertSame($count, substr_count($this->get('/blog?tag='.$tag)->getContent(), '<article'), $tag);
        }
    }

    public function test_an_unknown_tag_shows_all_entries(): void
    {
        $this->assertSame(21, substr_count($this->get('/blog?tag=xyz')->assertOk()->getContent(), '<article'));
        $this->get('/blog?tag[]=makler')->assertOk();
    }

    public function test_every_entry_opens_in_both_languages_and_has_two_to_three_related_links(): void
    {
        foreach (BlogPost::all() as $post) {
            $this->get('/blog/'.$post->slug)->assertOk()->assertSee($post->title)->assertSee('Lorem ipsum');
            $this->get('/en/blog/'.$post->slug)->assertOk()->assertSee($post->getTranslation('title', 'en'));
            app()->setLocale('de');

            $links = $post->relatedLinks();
            $this->assertGreaterThanOrEqual(2, count($links), $post->slug);
            $this->assertLessThanOrEqual(3, count($links), $post->slug);
            $this->assertNotContains(route('blog.entry', $post), array_column($links, 'url'));
        }
    }

    public function test_related_links_lead_to_faq_and_service_pages(): void
    {
        $question = QuestionFactory::new()->create();
        $competence = CompetenceFactory::new()->create(['company' => 'Technik']);
        $post = BlogPostFactory::new()->create(['related' => ['faq:'.$question->slug, 'leistung:'.$competence->slug, 'faq:gone']]);

        $this->assertSame(
            [route('faq.single', $question->slug), route('technik.leistung', $competence)],
            array_column($post->relatedLinks(), 'url'),
        );
    }

    public function test_drafts_and_unknown_entries_are_not_found(): void
    {
        $draft = BlogPostFactory::new()->create(['published_at' => null]);
        $scheduled = BlogPostFactory::new()->create(['published_at' => now()->addDay()]);

        $this->get('/blog/'.$draft->slug)->assertNotFound();
        $this->get('/blog/'.$scheduled->slug)->assertNotFound();
        $this->get('/blog/gibt-es-nicht')->assertNotFound();
        $this->get('/blog')->assertDontSee($draft->title)->assertDontSee($scheduled->title);
    }

    public function test_placeholder_entries_are_kept_from_search_engines(): void
    {
        $noindex = '<meta name="robots" content="noindex">';

        $this->get('/blog')->assertSee($noindex, false);
        $this->get('/blog/raus-aus-gas')->assertSee($noindex, false);
        $this->assertStringNotContainsString('/blog', $this->get('/sitemap.xml')->getContent());

        $post = BlogPostFactory::new()->create();

        $this->get('/blog')->assertDontSee($noindex, false);
        $this->get('/blog/'.$post->slug)->assertDontSee($noindex, false);

        $sitemap = $this->get('/sitemap.xml')->getContent();
        $this->assertStringContainsString('/blog/'.$post->slug.'<', $sitemap);
        $this->assertStringContainsString('/blog<', $sitemap);
        $this->assertStringNotContainsString('raus-aus-gas', $sitemap);
    }

    public function test_the_blog_is_linked_in_the_footer_only(): void
    {
        $html = $this->get('/impressum')->assertOk()->getContent();
        $footerStart = strpos($html, '<footer');

        $this->assertStringContainsString('href="'.route('blog').'"', substr($html, $footerStart));
        $this->assertStringNotContainsString('href="'.route('blog').'"', substr($html, 0, $footerStart));
    }
}
