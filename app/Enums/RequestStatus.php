<?php

namespace App\Enums;

enum RequestStatus: string
{
    case draft = 'draft';
    case pending_review = 'pending_review';
    case need_docs = 'need_docs';
    case approved = 'approved';
    case queued = 'queued';
    case published = 'published';
    case funding = 'funding';
    case funded = 'funded';
    case closed = 'closed';
    case rejected = 'rejected';
    case halted = 'halted';

    public function label(): string
    {
        return match ($this) {
            self::draft => 'پیش‌نویس',
            self::pending_review => 'در نوبت بررسی',
            self::need_docs => 'در انتظار مدرک',
            self::approved => 'تأیید شده',
            self::queued => 'در صف انتشار',
            self::published => 'منتشر شده',
            self::funding => 'در حال تأمین',
            self::funded => 'تکمیل شده',
            self::closed => 'بسته شده',
            self::rejected => 'رد شده',
            self::halted => '⏸ متوقف شده توسط مدیریت',
        };
    }

    public function colors(): string
    {
        return match ($this) {
            self::draft => '#94a3b8',
            self::pending_review => '#f59e0b',
            self::need_docs => '#f97316',
            self::approved => '#22c55e',
            self::queued => '#3b82f6',
            self::published => '#0ea5e9',
            self::funding => '#6366f1',
            self::funded => '#16a34a',
            self::closed => '#64748b',
            self::rejected => '#ef4444',
            self::halted => '#dc2626',
        };
    }

    public function allowed(): array
    {
        return match ($this) {
            self::draft => [self::pending_review],
            self::pending_review => [self::need_docs, self::approved, self::rejected, self::halted],
            self::need_docs => [self::pending_review, self::rejected, self::halted],
            self::rejected => [self::pending_review],
            self::approved => [self::queued, self::halted],
            self::queued => [self::published, self::halted],
            self::published => [self::funding, self::halted, self::closed],
            self::funding => [self::funded, self::closed, self::halted],
            self::funded => [self::closed],
            self::halted => [], // restore via previous snapshot
            self::closed => [],
        };
    }
}
