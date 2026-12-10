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
}
