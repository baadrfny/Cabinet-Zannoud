<?php

namespace App\Enums;

enum Insurance: string
{
    case None = 'none';
    case Cnss = 'cnss';
    case Cnops = 'cnops';
    case Amo = 'amo';
    case Other = 'other';

    public function label(?string $locale = null): string
    {
        return __('messages.insurance.'.$this->value, [], $locale);
    }
}
