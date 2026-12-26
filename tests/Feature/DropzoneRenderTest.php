<?php

namespace Tests\Feature;

use Dasundev\LivewireDropzone\Http\Livewire\Dropzone;
use Livewire\Livewire;
use Tests\TestCase;

class DropzoneRenderTest extends TestCase
{
    public function test_render_skips_malformed_file_entries_instead_of_crashing(): void
    {
        $validFile = [
            'tmpFilename' => 'tmp-abc.png',
            'name' => 'photo.png',
            'extension' => 'png',
            'path' => '/tmp/tmp-abc.png',
            'temporaryUrl' => null,
            'size' => 1024,
        ];

        Livewire::test(Dropzone::class, [
            'multiple' => true,
            'files' => [123, $validFile],
        ])
            ->assertOk()
            ->assertSee('photo.png');
    }

    public function test_the_contact_form_offers_jpg_files_and_knows_the_messages_for_failed_uploads(): void
    {
        app()->setLocale('de');

        Livewire::test(Dropzone::class, ['rules' => ['mimes:png,jpg,jpeg,pdf', 'max:5120'], 'multiple' => true])
            ->assertSeeHtml('accept=".png,.jpg,.jpeg,.pdf"')
            ->assertSeeHtml('maxBytes: 5242880')
            ->assertSee('5 MB')
            // The box uploads the files itself, one request each; wire:model would send all of them in one request.
            ->assertSeeHtml('@change="onChoose($event)"')
            ->assertDontSeeHtml('wire:model="upload"');

        $this->assertStringContainsString("'mimes:png,jpg,jpeg,pdf'", file_get_contents(resource_path('views/livewire/contact-form.blade.php')));

        foreach (['de', 'en'] as $locale) {
            $this->assertNotSame('dropzone.too_large', __('dropzone.too_large', [], $locale));
            $this->assertNotSame('dropzone.upload_failed', __('dropzone.upload_failed', [], $locale));
            $this->assertNotSame('dropzone.refused', __('dropzone.refused', [], $locale));
        }
    }
}
