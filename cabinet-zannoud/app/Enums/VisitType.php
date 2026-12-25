<?php

namespace App\Enums;

enum VisitType: string
{
    case Consultation = 'consultation';
    case Followup = 'followup';
    case Urgent = 'urgent';

    public function label(?string $locale = null): string
    {
        return __('messages.visit_types.'.$this->value, [], $locale);
    }
}
