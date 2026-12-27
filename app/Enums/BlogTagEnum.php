<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum BlogTagEnum: string implements HasLabel
{
    case Verwaltung = 'verwaltung';
    case Makler = 'makler';
    case Technik = 'technik';
    case Gruppe = 'gruppe';

    public function getLabel(): string
    {
        return __('blog.tag.'.$this->value);
    }
}
