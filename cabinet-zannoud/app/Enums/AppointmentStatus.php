<?php

namespace App\Enums;

enum AppointmentStatus: string
{
    case Pending = 'pending';
    case Accepted = 'accepted';
    case Refused = 'refused';

    public function label(?string $locale = null): string
    {
        return __('messages.status.'.$this->value, [], $locale);
    }
}
