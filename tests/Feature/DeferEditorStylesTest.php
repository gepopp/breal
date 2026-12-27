<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class DeferEditorStylesTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_editor_stylesheet_is_no_longer_on_a_real_page(): void
    {
        // The contact form uses a plain textarea now, so Flux adds no editor assets to the page at all.
        $html = $this->get('/verwaltung')->assertOk()->getContent();

        $this->assertStringNotContainsString('/flux/editor.css', $html);
    }

    public function test_other_stylesheets_and_non_html_responses_stay_untouched(): void
    {
        Route::get('/_test/html', fn () => response('<link rel="stylesheet" href="https://x.test/build/app.css"><link rel="stylesheet" href="https://x.test/flux/editor.css?id=abc">'));
        Route::get('/_test/css', fn () => response('/* flux/editor.css */', 200, ['Content-Type' => 'text/css']));

        $html = $this->get('/_test/html')->getContent();
        $this->assertStringContainsString('<link rel="stylesheet" href="https://x.test/build/app.css">', $html);
        $this->assertStringContainsString('<link rel="preload" as="style" href="https://x.test/flux/editor.css?id=abc" onload=', $html);

        $this->get('/_test/css')->assertSee('/* flux/editor.css */', false);
    }
}
