<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\BlogPostResource\Pages\EditBlogPost;
use App\Filament\Resources\BlogPostResource\Pages\ListBlogPosts;
use App\Models\BlogPost;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class EditBlogPostTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_entry_can_be_edited_in_the_admin_panel(): void
    {
        Filament::setCurrentPanel('admin');
        $this->actingAs(User::factory()->create(['admin' => true]));
        $post = BlogPost::query()->where('slug', 'raus-aus-gas')->firstOrFail();

        Livewire::test(ListBlogPosts::class)->assertOk()->assertCountTableRecords(21);

        Livewire::test(EditBlogPost::class, ['record' => $post->getRouteKey()])
            ->fillForm([
                'title.de' => 'Neuer Titel',
                'body.de' => '<p>Fertig.</p>',
                'body.en' => '<p>Done.</p>',
                'tags' => ['technik', 'verwaltung'],
                'related' => ['page:makler.home', 'blog:zinshaus-geerbt'],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $post->refresh();
        $this->assertSame('Neuer Titel', $post->getTranslation('title', 'de'));
        $this->assertSame(['technik', 'verwaltung'], $post->tags);
        $this->assertFalse($post->isUnfinished());
        $this->assertCount(2, $post->relatedLinks());
    }

    public function test_a_marked_point_and_a_numbered_list_survive_saving(): void
    {
        Filament::setCurrentPanel('admin');
        $this->actingAs(User::factory()->create(['admin' => true]));
        $post = BlogPost::query()->where('slug', 'raus-aus-gas')->firstOrFail();
        $post->setTranslation('body', 'de', '<h2>Titel</h2><ol><li>Eins</li></ol><p><mark>[Prüfen: ein Punkt.]</mark></p>')->save();

        Livewire::test(EditBlogPost::class, ['record' => $post->getRouteKey()])
            ->fillForm(['related' => ['page:makler.home', 'blog:zinshaus-geerbt']])
            ->call('save')
            ->assertHasNoFormErrors();

        $post->refresh();
        $this->assertStringContainsString('<ol', $post->getTranslation('body', 'de'));
        $this->assertStringContainsString('[Prüfen: ein Punkt.]</mark>', $post->getTranslation('body', 'de'));
        $this->assertStringContainsString('<mark', $post->getTranslation('body', 'en'));
        $this->assertTrue($post->isUnfinished());
    }
}
