<?php

namespace App\Enums;

enum OpportunityType: string
{
    case Job = 'job';
    case Internship = 'internship';
    case Tamheer = 'tamheer';
    case Coop = 'coop';

    public function label(): string
    {
        return match ($this) {
            self::Job => 'وظيفة',
            self::Internship => 'تدريب',
            self::Tamheer => 'تمهير',
            self::Coop => 'تعاوني',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Job => 'blue',
            self::Internship => 'violet',
            self::Tamheer => 'amber',
            self::Coop => 'emerald',
        };
    }

    public static function options(): array
    {
        return array_map(
            fn (self $case) => ['value' => $case->value, 'label' => $case->label()],
            self::cases()
        );
    }
}
