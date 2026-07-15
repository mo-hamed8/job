<?php

namespace App\Enums;

enum OrganizationEmailType: string
{
    case Hr = 'hr';
    case Careers = 'careers';
    case Internship = 'internship';
    case General = 'general';

    public function label(): string
    {
        return match ($this) {
            self::Hr => 'الموارد البشرية',
            self::Careers => 'التوظيف',
            self::Internship => 'التدريب',
            self::General => 'عام',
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
