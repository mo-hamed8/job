<?php

namespace App\Enums;

enum OrganizationType: string
{
    case Company = 'company';
    case Government = 'government';
    case Bank = 'bank';
    case University = 'university';
    case Hospital = 'hospital';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Company => 'شركة',
            self::Government => 'جهة حكومية',
            self::Bank => 'بنك',
            self::University => 'جامعة',
            self::Hospital => 'مستشفى',
            self::Other => 'أخرى',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Company => 'blue',
            self::Government => 'violet',
            self::Bank => 'emerald',
            self::University => 'amber',
            self::Hospital => 'rose',
            self::Other => 'slate',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Company => 'building-office-2',
            self::Government => 'building-library',
            self::Bank => 'banknotes',
            self::University => 'academic-cap',
            self::Hospital => 'heart',
            self::Other => 'ellipsis-horizontal-circle',
        };
    }

    public static function options(): array
    {
        return array_map(
            fn (self $case) => ['value' => $case->value, 'label' => $case->label()],
            self::cases()
        );
    }

    public static function fromLabelOrValue(string $value): ?self
    {
        $value = trim($value);

        foreach (self::cases() as $case) {
            if ($case->value === $value || $case->label() === $value) {
                return $case;
            }
        }

        return null;
    }
}
