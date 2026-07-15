<?php

namespace App\Enums;

enum ApplicationStatus: string
{
    case NotApplied = 'not_applied';
    case Applied = 'applied';
    case UnderReview = 'under_review';
    case Test = 'test';
    case Interview = 'interview';
    case Accepted = 'accepted';
    case Rejected = 'rejected';
    case Withdrawn = 'withdrawn';

    public function label(): string
    {
        return match ($this) {
            self::NotApplied => 'لم يتم التقديم',
            self::Applied => 'تم التقديم',
            self::UnderReview => 'تحت المراجعة',
            self::Test => 'اختبار',
            self::Interview => 'مقابلة',
            self::Accepted => 'مقبول',
            self::Rejected => 'مرفوض',
            self::Withdrawn => 'منسحب',
        };
    }

    /**
     * Tailwind color token used for badges, dots, and chart series.
     */
    public function color(): string
    {
        return match ($this) {
            self::NotApplied => 'slate',
            self::Applied => 'blue',
            self::UnderReview => 'amber',
            self::Test => 'violet',
            self::Interview => 'indigo',
            self::Accepted => 'emerald',
            self::Rejected => 'rose',
            self::Withdrawn => 'zinc',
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
