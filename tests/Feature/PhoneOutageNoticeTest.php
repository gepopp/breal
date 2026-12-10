<?php

namespace Tests\Feature;

use Tests\TestCase;

class PhoneOutageNoticeTest extends TestCase
{
    public function test_notice_renders_with_message_and_opens_on_load(): void
    {
        $view = $this->blade('<x-phone-outage-notice/>');

        $view->assertSee('Wichtiger Hinweis – Telefonische Erreichbarkeit');
        $view->assertSee('Aufgrund eines Wasserschadens in unseren Büroräumlichkeiten ist unsere Telefonanlage derzeit außer Betrieb.');
        $view->assertSee('bedanken uns herzlich für Ihr Verständnis');
        $view->assertSee('Ihr be real Team');
        $view->assertSee('mailto:empfang@bereal-immobilien.at', false);
        $view->assertSee('mailto:office@bereal-immobilien.at', false);
        $view->assertSee("\$flux.modal('phone-outage-notice').show()", false);
    }

    public function test_site_layout_includes_notice(): void
    {
        $layout = file_get_contents(resource_path('views/components/layouts/site.blade.php'));

        $this->assertStringContainsString('<x-phone-outage-notice/>', $layout);
    }
}
