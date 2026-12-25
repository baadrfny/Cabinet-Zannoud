<?php

namespace App\Enums;

enum PreferredPeriod: string
{
    case Morning = 'morning';
    case Afternoon = 'afternoon';

    public function label(?string $locale = null): string
    {
        return __('messages.periods.'.$this->value, [], $locale);
    }
}
