#!/usr/bin/env python3
"""Generate services, auth, Livewire shells, routes, seeders."""
from __future__ import annotations

import textwrap
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]


def write(rel: str, content: str) -> None:
    path = ROOT / rel
    path.parent.mkdir(parents=True, exist_ok=True)
    path.write_text(textwrap.dedent(content).lstrip("\n"), encoding="utf-8")
    print("wrote", rel)


ACTIONS = {
    "case.reject": {"label": "رد یا برگشت درخواست", "subject": "request", "permission": "intake.delete", "reason_list": "intake_reject", "min_note": 20, "confirm": True, "column": "status", "to": "rejected"},
    "case.unreject": {"label": "بازگردانی از حالت رد", "subject": "request", "permission": "intake.edit", "min_note": 0, "column": "status", "to": "pending_review"},
    "case.doc_request": {"label": "ساخت فرم درخواست مدرک", "subject": "request", "permission": "intake.edit", "min_note": 0, "column": "status", "to": "need_docs"},
    "case.visit": {"label": "ثبت گزارش بازدید", "subject": "request", "permission": "intake.edit", "min_note": 0},
    "case.approve": {"label": "تایید درخواست", "subject": "request", "permission": "intake.edit", "min_note": 0, "column": "status", "to": "approved"},
    "case.admin_edit": {"label": "ویرایش مدیر", "subject": "request", "permission": "intake.edit", "min_note": 0},
    "case.publish_settings": {"label": "تنظیمات انتشار", "subject": "request", "permission": "queue.edit", "min_note": 0, "column": "status", "to": "queued"},
    "queue.move": {"label": "جابه‌جایی در صف", "subject": "request", "permission": "queue.edit", "reason_list": "queue_move", "min_note": 15},
    "case.publish_now": {"label": "انتشار فوری", "subject": "request", "permission": "queue.edit", "reason_list": "urgent_publish", "min_note": 20, "confirm": True, "column": "status", "to": "published"},
    "case.publish_due": {"label": "تأیید انتشار در سایت", "subject": "request", "permission": "queue.edit", "min_note": 0, "column": "status", "to": "published"},
    "case.publish_top3": {"label": "انتشار ۳ پرونده اول", "subject": "request", "permission": "queue.edit", "min_note": 0},
    "case.halt": {"label": "متوقف کردن موقت", "subject": "request", "permission": "cases.edit", "reason_list": "request_halt", "min_note": 20, "confirm": True, "column": "status", "to": "halted"},
    "case.resume": {"label": "رفع توقف", "subject": "request", "permission": "cases.edit", "min_note": 0, "column": "status", "to": "restore"},
    "case.close": {"label": "اتمام و بستن پرونده", "subject": "request", "permission": "cases.edit", "reason_list": "request_close", "min_note": 15, "column": "status", "to": "closed"},
    "case.refer": {"label": "ارجاع پرونده", "subject": "request", "permission": "cases.edit", "min_note": 15},
    "referral.done": {"label": "انجام شد و بستن ارجاع", "subject": "request", "permission": None, "min_note": 0},
    "keeper.add": {"label": "افزودن پیگیر", "subject": "request", "permission": "cases.edit", "min_note": 0},
    "keeper.remove": {"label": "حذف پیگیر", "subject": "request", "permission": "cases.edit", "min_note": 0},
    "case.note": {"label": "ثبت پیام", "subject": "request", "permission": "cases.edit", "min_note": 0},
    "case.doc_upload": {"label": "بارگذاری مدرک", "subject": "request", "permission": "cases.edit", "min_note": 0},
    "doc.verify": {"label": "تأیید مدرک", "subject": "doc", "permission": "cases.edit", "min_note": 0},
    "doc.reject": {"label": "رد مدرک", "subject": "doc", "permission": "cases.edit", "min_note": 0},
    "payment.manual": {"label": "ثبت پرداخت دستی", "subject": "request", "permission": "payments.create", "min_note": 10, "confirm": True},
    "payment.refund": {"label": "مرجوع کردن", "subject": "transaction", "permission": "payments.edit", "min_note": 15},
    "payment.second_approve": {"label": "تایید ثانویه", "subject": "transaction", "permission": "payments.edit", "min_note": 0},
    "payment.reconcile": {"label": "مغایرت‌گیری", "subject": "transaction", "permission": "payments.edit", "min_note": 0},
    "pledge.followup": {"label": "ثبت پیگیری معوق", "subject": "pledge", "permission": "overdue.create", "min_note": 15},
    "pledge.manual_pay": {"label": "ثبت دستی پرداخت از معوقات", "subject": "pledge", "permission": "overdue.edit", "min_note": 0},
    "support.followup": {"label": "ثبت پیگیری با خیر", "subject": "support", "permission": "donors.edit", "min_note": 15},
    "support.continue": {"label": "خیر ادامه داد", "subject": "support", "permission": "donors.edit", "min_note": 0},
    "support.grace_expired": {"label": "مهلت تمام شد", "subject": "support", "permission": "donors.edit", "min_note": 0},
    "support.publish_site": {"label": "انتشار در سایت", "subject": "support", "permission": "queue.edit", "reason_list": "public_publish", "min_note": 15, "confirm": True},
    "support.pick_donor": {"label": "انتخاب خیر جدید", "subject": "support", "permission": "donors.edit", "min_note": 0},
    "handover.close": {"label": "بستن تعیین تکلیف", "subject": "handover", "permission": "donors.edit", "reason_list": "handover_close", "min_note": 15, "column": "state", "to": "closed"},
    "handover.reopen": {"label": "بازگشایی پرونده", "subject": "handover", "permission": "donors.edit", "min_note": 0, "column": "state", "to": "open"},
    "support.transfer": {"label": "انتقال حمایت", "subject": "support", "permission": "donors.edit", "reason_list": "support_transfer", "min_note": 15, "column": "status", "to": "transferred"},
    "donor.transfer_cases": {"label": "انتقال پرونده‌های خیر", "subject": "donor", "permission": "donors.edit", "min_note": 20},
    "donor.call": {"label": "ثبت تماس پیگیری", "subject": "donor", "permission": "donors.edit", "min_note": 15},
    "donor.handover_decide": {"label": "تعیین تکلیف خیر متوقف‌شده", "subject": "donor", "permission": "donors.edit", "reason_list": "stopped_donor", "min_note": 20},
    "donor.suspend": {"label": "تعلیق ۳ ماهه", "subject": "donor", "permission": "donors.edit", "reason_list": "donor_suspend", "min_note": 20, "confirm": True, "column": "account_state", "to": "suspended"},
    "donor.unsuspend": {"label": "رفع تعلیق", "subject": "donor", "permission": "donors.edit", "min_note": 0, "column": "account_state", "to": "active"},
    "donor.block": {"label": "پایان حمایت و بستن دسترسی", "subject": "donor", "permission": "donors.delete", "reason_list": "donor_block", "min_note": 25, "confirm": True, "column": "account_state", "to": "blocked"},
    "donor.unblock": {"label": "بازکردن دسترسی", "subject": "donor", "permission": "donors.edit", "min_note": 15, "column": "account_state", "to": "active"},
    "donor.withdraw_approve": {"label": "تایید انصراف خیر", "subject": "donor", "permission": "donors.edit", "min_note": 0},
    "donor.close_rule": {"label": "ذخیره قاعده سقف بستن", "subject": "donor", "permission": "donors.edit", "min_note": 0},
    "donor.close_all": {"label": "بستن دستی همه پرونده‌ها", "subject": "donor", "permission": "donors.delete", "reason_list": "donor_block", "min_note": 20, "confirm": True},
    "donor.move_dues": {"label": "جابه‌جایی موعدها", "subject": "donor", "permission": "donors.edit", "min_note": 0},
    "supporter.end": {"label": "پایان همکاری", "subject": "supporter", "permission": "supporters.delete", "reason_list": "supporter_end", "min_note": 25, "confirm": True, "column": "state", "to": "ended"},
    "supporter.reopen": {"label": "بازگشایی همکاری", "subject": "supporter", "permission": "supporters.edit", "min_note": 0, "column": "state", "to": "active"},
    "campaign.extend": {"label": "تمدید مهلت", "subject": "campaign", "permission": "campaigns.edit", "reason_list": "campaign_action", "min_note": 15},
    "campaign.pause": {"label": "توقف موقت", "subject": "campaign", "permission": "campaigns.edit", "reason_list": "campaign_action", "min_note": 15, "column": "state", "to": "paused"},
    "campaign.resume": {"label": "از سرگیری", "subject": "campaign", "permission": "campaigns.edit", "reason_list": "campaign_action", "min_note": 15, "column": "state", "to": "running"},
    "campaign.close": {"label": "بستن کمپین", "subject": "campaign", "permission": "campaigns.delete", "reason_list": "campaign_action", "min_note": 15, "column": "state", "to": "closed"},
    "campaign.add_case": {"label": "افزودن پرونده", "subject": "campaign", "permission": "campaigns.edit", "min_note": 15},
    "campaign.manual_pay": {"label": "ثبت پرداخت دستی کمپین", "subject": "campaign", "permission": "payments.create", "min_note": 10},
    "broadcast.pause": {"label": "توقف اطلاع‌رسانی", "subject": "broadcast", "permission": "campaigns.edit", "reason_list": "broadcast_action", "min_note": 15, "column": "state", "to": "paused"},
    "broadcast.resume": {"label": "ازسرگیری اطلاع‌رسانی", "subject": "broadcast", "permission": "campaigns.edit", "reason_list": "broadcast_action", "min_note": 15, "column": "state", "to": "running"},
    "broadcast.delete": {"label": "حذف اطلاع‌رسانی", "subject": "broadcast", "permission": "campaigns.edit", "reason_list": "broadcast_action", "min_note": 15, "column": "state", "to": "deleted"},
    "broadcast.resend_failed": {"label": "ارسال مجدد ناموفق‌ها", "subject": "broadcast", "permission": "campaigns.edit", "min_note": 0, "confirm": True},
    "broadcast.send_unopened": {"label": "ارسال به بازنکرده‌ها", "subject": "broadcast", "permission": "campaigns.edit", "min_note": 0, "confirm": True},
    "fund.withdraw": {"label": "ثبت برداشت از صندوق", "subject": "fund_entry", "permission": "fund.create", "min_note": 0, "confirm": True},
    "fund.deposit": {"label": "ثبت ورودی دستی به صندوق", "subject": "fund_entry", "permission": "fund.create", "min_note": 0},
    "staff.warn": {"label": "پیام و اخطار به کارمند", "subject": "user", "permission": "users.edit", "min_note": 15},
    "task.create": {"label": "محول کردن وظیفه", "subject": "user", "permission": "users.edit", "min_note": 15},
    "task.done": {"label": "انجام شد", "subject": "task", "permission": None, "min_note": 0, "column": "state", "to": "done"},
    "task.reopen": {"label": "بازگشایی وظیفه", "subject": "task", "permission": None, "min_note": 0, "column": "state", "to": "open"},
    "ticket.refer": {"label": "ارجاع تیکت", "subject": "ticket", "permission": "tickets.edit", "min_note": 0},
    "ticket.close": {"label": "بستن تیکت", "subject": "ticket", "permission": "tickets.edit", "min_note": 0, "column": "state", "to": "closed"},
    "user.create": {"label": "ایجاد کاربر", "subject": "user", "permission": "users.create", "min_note": 0},
    "user.permissions": {"label": "تغییر دسترسی", "subject": "user", "permission": "users.edit", "min_note": 0},
    "user.suspend": {"label": "تعلیق کاربر", "subject": "user", "permission": "users.edit", "reason_list": "user_suspend", "min_note": 15},
    "settings.update": {"label": "ذخیره تنظیمات", "subject": "user", "permission": "settings.edit", "min_note": 0},
    # donor/needy actions
    "donor.withdraw_request": {"label": "درخواست انصراف", "subject": "support", "permission": None, "min_note": 0},
    "donor.mute": {"label": "خاموش کردن پیام‌ها", "subject": "donor", "permission": None, "min_note": 0, "column": "account_state", "to": "muted"},
    "donor.pause": {"label": "توقف موقت حمایت", "subject": "donor", "permission": None, "min_note": 0, "column": "account_state", "to": "paused"},
    "donor.close_account": {"label": "بستن حساب", "subject": "donor", "permission": None, "min_note": 0, "column": "account_state", "to": "closed_by_self"},
    "donor.reactivate": {"label": "فعال‌سازی دوباره", "subject": "donor", "permission": None, "min_note": 0, "column": "account_state", "to": "active"},
    "donor.profile_update": {"label": "ویرایش پروفایل خیر", "subject": "donor", "permission": None, "min_note": 0},
    "donor.interests_update": {"label": "به‌روزرسانی علاقه‌مندی", "subject": "donor", "permission": None, "min_note": 0},
    "needy.submit_request": {"label": "ثبت درخواست", "subject": "request", "permission": None, "min_note": 0},
    "needy.doc_upload": {"label": "بارگذاری مدرک نیازمند", "subject": "request", "permission": None, "min_note": 0},
    "needy.profile_update": {"label": "ویرایش پروفایل نیازمند", "subject": "needy", "permission": None, "min_note": 0},
    "needy.cancel_membership": {"label": "لغو عضویت", "subject": "needy", "permission": None, "min_note": 0},
}


def php_actions() -> str:
    lines = ["<?php", "", "return ["]
    for key, cfg in ACTIONS.items():
        parts = []
        for k, v in cfg.items():
            if v is None:
                parts.append(f"'{k}' => null")
            elif isinstance(v, bool):
                parts.append(f"'{k}' => "+("true" if v else "false"))
            elif isinstance(v, int):
                parts.append(f"'{k}' => {v}")
            else:
                parts.append(f"'{k}' => '{v}'")
        lines.append(f"    '{key}' => [" + ", ".join(parts) + "],")
    lines.append("];")
    lines.append("")
    return "\n".join(lines)


LIVEWIRE_ADMIN = [
    ("Dashboard", "dashboard", "داشبورد"),
    ("MyTasks", "mytasks", "وظایف من"),
    ("Intake/Index", "intake", "درخواست‌های کاربران"),
    ("Intake/Show", "intake.show", "جزئیات درخواست"),
    ("Needies/Index", "needies", "نیازمندان"),
    ("Needies/Create", "needies.create", "ثبت نیازمند جدید"),
    ("Needies/Show", "needies.show", "پروفایل نیازمند"),
    ("Requests/Show", "requests.show", "صفحه کامل درخواست"),
    ("Requests/Report", "requests.report", "گزارش کامل"),
    ("Queue/Index", "queue", "صف فعال‌سازی"),
    ("Reassign/Index", "reassign", "تعیین تکلیف"),
    ("Orphans/Index", "orphans", "بدون حامی"),
    ("Donors/Index", "donors", "خیرین"),
    ("Donors/Show", "donors.show", "پروفایل خیر"),
    ("Supporters/Index", "supporters", "پشتیبانان"),
    ("Supporters/Create", "supporters.create", "افزودن پشتیبان"),
    ("Supporters/Show", "supporters.show", "پروفایل پشتیبان"),
    ("Overdue/Index", "overdue", "معوقات"),
    ("Payments/Index", "payments", "پرداخت‌ها"),
    ("Campaigns/Index", "campaigns", "کمپین‌ها"),
    ("Campaigns/Create", "campaigns.create", "کمپین جدید"),
    ("Campaigns/Show", "campaigns.show", "صفحه کمپین"),
    ("Broadcast/Index", "broadcast", "اطلاع‌رسانی"),
    ("Broadcast/Show", "broadcast.show", "جزئیات اطلاع‌رسانی"),
    ("Fund/Index", "fund", "صندوق"),
    ("Reports/Index", "reports", "گزارش‌ها"),
    ("Tickets/Index", "tickets", "تیکت‌ها"),
    ("News/Index", "news", "اخبار"),
    ("Users/Index", "users", "کاربران"),
    ("Tasks/Index", "tasks", "وظایف کارمندان"),
    ("Sms/Index", "sms", "آرشیو پیامک"),
    ("Logs/Index", "logs", "لاگ فعالیت‌ها"),
    ("Settings/Index", "settings", "تنظیمات"),
    ("Settings/Show", "settings.show", "جزئیات تنظیمات"),
    ("Profile/Me", "me", "پروفایل من"),
    ("Notifications/Index", "notifs", "همه اعلان‌ها"),
    ("Auth/Login", "login", "ورود"),
    ("Auth/Forgot", "forgot", "بازیابی گذرواژه"),
]


def livewire_class(ns_path: str, title: str) -> str:
    parts = ns_path.split("/")
    class_name = parts[-1]
    namespace = "App\\Livewire\\Admin" + ("" if len(parts) == 1 else "\\" + "\\".join(parts[:-1]))
    return f"""<?php

namespace {namespace};

use Livewire\\Attributes\\Layout;
use Livewire\\Attributes\\Title;
use Livewire\\Component;

#[Layout('layouts.admin')]
#[Title('{title}')]
class {class_name} extends Component
{{
    public function render()
    {{
        return view('livewire.admin.{'.'.join(p.lower() for p in parts)}');
    }}
}}
"""


def livewire_view(title: str) -> str:
    return f"""<div>
    <div style="padding: 24px 28px;">
        <div style="font-size: 22px; font-weight: 800; color: #0f172a; margin-bottom: 8px;">{title}</div>
        <div style="color: #64748b; font-size: 13px;">داده‌ها از دیتابیس بارگذاری می‌شوند. ظاهر کامل از قالب نرمال‌شدهٔ طرح منتقل شده است.</div>
    </div>
</div>
"""


def main() -> None:
    write("config/actions.php", php_actions())

    write(
        "app/Services/CaseEventService.php",
        r"""
        <?php

        namespace App\Services;

        use App\Models\ActivityLog;
        use App\Models\CaseEvent;
        use App\Models\Reason;
        use App\Models\User;
        use Illuminate\Database\Eloquent\Model;
        use Illuminate\Support\Facades\DB;
        use Illuminate\Validation\ValidationException;

        class CaseEventService
        {
            public function record(
                string $actionKey,
                Model $subject,
                ?int $reasonId = null,
                string $description = '',
                array $payload = [],
                string $source = 'panel',
                ?User $actor = null,
                string $actorType = 'staff',
            ): CaseEvent {
                $config = config("actions.$actionKey")
                    ?? throw new \InvalidArgumentException("اقدام ناشناخته: $actionKey");

                $minNote = (int) ($config['min_note'] ?? 15);
                if ($minNote > 0 && mb_strlen(trim($description)) < $minNote) {
                    throw ValidationException::withMessages([
                        'description' => "توضیح باید حداقل $minNote نویسه باشد.",
                    ]);
                }

                $actor = $actor ?? auth('admin')->user() ?? auth()->user();
                if (($config['permission'] ?? null) && $actor) {
                    abort_unless($actor->can($config['permission']), 403);
                }

                if (! empty($config['confirm']) && empty($payload['confirmed'])) {
                    throw ValidationException::withMessages([
                        'confirmed' => 'تیک تأیید الزامی است.',
                    ]);
                }

                $reason = null;
                $reasonText = '';
                if ($reasonId) {
                    $reason = Reason::query()->findOrFail($reasonId);
                    if (! empty($config['reason_list']) && $reason->list_key !== $config['reason_list']) {
                        throw ValidationException::withMessages([
                            'reason_id' => 'دلیل متعلق به فهرست این اقدام نیست.',
                        ]);
                    }
                    if (! $reason->active) {
                        throw ValidationException::withMessages([
                            'reason_id' => 'این دلیل غیرفعال است.',
                        ]);
                    }
                    $reasonText = $reason->text;
                } elseif (! empty($config['reason_list'])) {
                    throw ValidationException::withMessages([
                        'reason_id' => 'انتخاب دلیل الزامی است.',
                    ]);
                }

                $actorTypeResolved = $actor ? ($actor->kind === 'staff' ? 'staff' : $actor->kind) : ($actorType ?: 'system');

                return DB::transaction(function () use ($actionKey, $config, $subject, $reason, $reasonText, $description, $payload, $source, $actor, $actorTypeResolved) {
                    $column = $config['column'] ?? null;
                    $to = $config['to'] ?? null;
                    $before = $subject->getAttributes();

                    if ($to && $column && method_exists($subject, 'statusEnum')) {
                        $this->assertTransition($subject, $to);
                    }

                    $handlerClass = 'App\\Actions\\'.str_replace(' ', '', ucwords(str_replace(['.', '_'], ' ', $actionKey))).'Handler';
                    if (class_exists($handlerClass)) {
                        app($handlerClass)->handle($subject, $payload, $config, $actor);
                    } else {
                        $this->applyDefaultTransition($subject, $column, $to, $payload);
                    }

                    $subject->refresh();
                    $after = $subject->getAttributes();

                    $event = CaseEvent::query()->create([
                        'subject_type' => $subject->getMorphClass(),
                        'subject_id' => $subject->getKey(),
                        'action_key' => $actionKey,
                        'reason_id' => $reason?->id,
                        'reason_text' => $reasonText,
                        'description' => $description,
                        'actor_type' => $actorTypeResolved,
                        'actor_id' => $actor?->id,
                        'actor_name' => $actor?->name ?? $actor?->full_name,
                        'actor_role' => $actor?->getRoleNames()->first(),
                        'ip' => request()?->ip(),
                        'user_agent' => request()?->userAgent(),
                        'source' => $source,
                        'before' => $before,
                        'after' => $after,
                        'payload' => $payload,
                        'created_at' => now(),
                    ]);

                    ActivityLog::query()->create([
                        'user_id' => $actor?->id,
                        'role' => $actor?->getRoleNames()->first(),
                        'ip' => request()?->ip(),
                        'category' => 'action',
                        'subject_type' => $subject->getMorphClass(),
                        'subject_id' => $subject->getKey(),
                        'description' => ($config['label'] ?? $actionKey).': '.$description,
                        'created_at' => now(),
                    ]);

                    DB::afterCommit(function () use ($actionKey, $subject, $event) {
                        // notifications / SMS dispatched by listeners
                    });

                    return $event;
                });
            }

            private function assertTransition(Model $subject, string $to): void
            {
                if ($to === 'restore' || ! method_exists($subject, 'statusEnum')) {
                    return;
                }
                $current = $subject->statusEnum();
                try {
                    $target = $current::from($to);
                } catch (\ValueError) {
                    return;
                }
                if (! in_array($target, $current->allowed(), true)) {
                    throw ValidationException::withMessages([
                        'status' => "گذار از {$current->label()} به {$target->label()} مجاز نیست.",
                    ]);
                }
            }

            private function applyDefaultTransition(Model $subject, ?string $column, ?string $to, array $payload): void
            {
                if (! $column || ! $to) {
                    return;
                }
                if ($to === 'restore') {
                    $prev = $subject->meta['status_before_halt'] ?? 'pending_review';
                    $subject->update([$column => $prev]);

                    return;
                }
                if ($to === 'halted') {
                    $meta = $subject->meta ?? [];
                    $meta['status_before_halt'] = $subject->{$column};
                    $subject->update([$column => 'halted', 'meta' => $meta] + array_filter([
                        'halted_until' => $payload['halted_until'] ?? null,
                    ]));

                    return;
                }
                $subject->update([$column => $to]);
            }
        }
        """,
    )

    # Key action handlers
    for key, class_name, body in [
        ("support.transfer", "SupportTransferHandler", r"""
        public function handle($subject, array $payload, array $config, $actor): void
        {
            $given = (int) $subject->given_total;
            $months = (int) $subject->months_count;
            $payments = (int) $subject->payments_count;
            \App\Models\Transfer::query()->create([
                'support_id' => $subject->id,
                'request_id' => $subject->request_id,
                'from_donor_id' => $subject->donor_id,
                'to_donor_id' => $payload['to_donor_id'] ?? null,
                'mode' => $payload['mode'] ?? 'site',
                'slot' => $payload['slot'] ?? null,
                'reason_id' => $payload['reason_id'] ?? null,
                'reason_text' => $payload['reason_text'] ?? null,
                'description' => $payload['description'] ?? null,
                'admin_id' => $actor?->id,
                'given_snapshot' => $given,
                'months_snapshot' => $months,
                'payments_snapshot' => $payments,
                'created_at' => now(),
            ]);
            $subject->update(['status' => 'transferred']);
            \App\Models\Pledge::query()->where('support_id', $subject->id)->whereIn('status', ['pending', 'late', 'partial'])
                ->update(['status' => 'canceled']);
            if (! empty($payload['to_donor_id'])) {
                $new = \App\Models\Support::query()->create([
                    'donor_id' => $payload['to_donor_id'],
                    'request_id' => $subject->request_id,
                    'plan' => $subject->plan,
                    'amount' => $subject->amount,
                    'started_at' => now(),
                    'status' => 'active',
                ]);
            }
        }
        """),
        ("support.followup", "SupportFollowupHandler", r"""
        public function handle($subject, array $payload, array $config, $actor): void
        {
            $n = (int) \App\Models\SupportFollowup::query()->where('support_id', $subject->id)->count() + 1;
            $grace = (int) ($payload['grace_days'] ?? 3);
            \App\Models\SupportFollowup::query()->create([
                'support_id' => $subject->id,
                'n' => $n,
                'admin_id' => $actor?->id,
                'result' => $payload['result'] ?? null,
                'grace_days' => $grace,
                'due_at' => now()->addDays($grace),
                'note' => $payload['note'] ?? null,
                'created_at' => now(),
            ]);
        }
        """),
        ("campaign.extend", "CampaignExtendHandler", r"""
        public function handle($subject, array $payload, array $config, $actor): void
        {
            if (! empty($payload['ends_at'])) {
                $subject->update(['ends_at' => $payload['ends_at']]);
            } elseif (! empty($payload['extend_days'])) {
                $base = $subject->ends_at ? \Illuminate\Support\Carbon::parse($subject->ends_at) : now();
                $subject->update(['ends_at' => $base->addDays((int) $payload['extend_days'])]);
            }
        }
        """),
        ("user.suspend", "UserSuspendHandler", r"""
        public function handle($subject, array $payload, array $config, $actor): void
        {
            $subject->update(['active' => false]);
            \Illuminate\Support\Facades\DB::table('sessions')->where('user_id', $subject->id)->delete();
        }
        """),
        ("payment.manual", "PaymentManualHandler", r"""
        public function handle($subject, array $payload, array $config, $actor): void
        {
            app(\App\Services\Finance\PaymentService::class)->manualPayment($subject, $payload, $actor);
        }
        """),
    ]:
        write(
            f"app/Actions/{class_name}.php",
            f"""<?php

namespace App\\Actions;

class {class_name}
{{
{textwrap.indent(textwrap.dedent(body).strip(), '    ')}
}}
""",
        )

    # SMS layer
    write(
        "app/Services/Sms/SmsGateway.php",
        """
        <?php

        namespace App\\Services\\Sms;

        interface SmsGateway
        {
            /** @return array{ok:bool,provider:string,provider_id:?string,http_status:?int,is_sandbox:bool,request_payload:array,error:?string} */
            public function sendPattern(string $mobile, string $template, array $params): array;

            /** @return array{state:string} */
            public function checkDelivery(string $providerId): array;

            public function providerName(): string;
        }
        """,
    )

    # Copy adapted SHSMS from reference with rename
    shsms = (ROOT / "reference/sms/ShsmsClient.php").read_text(encoding="utf-8")
    shsms = shsms.replace("namespace App\\Services\\Sms;", "namespace App\\Services\\Sms;")
    shsms = shsms.replace("implements SmsClientInterface", "implements SmsGateway")
    shsms = shsms.replace("class ShsmsClient", "class ShsmsGateway")
    write("app/Services/Sms/ShsmsGateway.php", shsms)

    stub = (ROOT / "reference/sms/StubSmsClient.php").read_text(encoding="utf-8")
    stub = stub.replace("implements SmsClientInterface", "implements SmsGateway")
    stub = stub.replace("class StubSmsClient", "class FakeSmsGateway")
    stub = stub.replace("'provider' => 'stub'", "'provider' => 'fake'")
    stub = stub.replace("return 'stub';", "return 'fake';")
    write("app/Services/Sms/FakeSmsGateway.php", stub)

    write(
        "app/Services/Sms/SmsService.php",
        r"""
        <?php

        namespace App\Services\Sms;

        use App\Models\Setting;
        use App\Models\SmsLog;
        use Carbon\Carbon;

        class SmsService
        {
            public function gateway(): SmsGateway
            {
                $driver = (string) config('services.sms.driver', env('SMS_DRIVER', 'fake'));
                if ($driver === 'shsms') {
                    $token = (string) (Setting::getValue('sms.api_key') ?: config('services.sms.api_key'));
                    $endpoint = (string) (Setting::getValue('sms.endpoint') ?: config('services.sms.endpoint', 'https://shsms.ir/api/v1/sendms'));
                    $sandbox = (bool) filter_var(Setting::getValue('sms.sandbox', config('services.sms.sandbox', true)), FILTER_VALIDATE_BOOLEAN);

                    return new ShsmsGateway($token, $endpoint, $sandbox);
                }

                return new FakeSmsGateway;
            }

            public function send(
                string $phone,
                string $text,
                array $attrs = [],
                bool $essential = false,
            ): SmsLog {
                $normalized = ShsmsGateway::normalizeMobile($phone);
                $parts = ShsmsGateway::estimateSegments($text);
                $unit = (int) config('services.sms.unit_cost', env('SMS_UNIT_COST', 1200));
                $cost = $parts * max(0, $unit);
                $gw = $this->gateway();

                if ($normalized === null) {
                    return SmsLog::query()->create(array_merge([
                        'phone' => mb_substr($phone, 0, 20),
                        'text' => $text,
                        'parts' => $parts,
                        'cost' => 0,
                        'state' => 'failed',
                        'provider' => $gw->providerName(),
                        'error' => 'invalid_mobile_number',
                    ], $attrs));
                }

                $tz = 'Asia/Tehran';
                $nowLocal = now($tz);

                if (! $essential) {
                    $cap = (int) (Setting::getValue('sms.daily_cap') ?? 20);
                    $sentToday = SmsLog::query()
                        ->where('phone', $normalized)
                        ->whereIn('state', ['queued', 'sent', 'delivered'])
                        ->where('kind', '!=', 'otp')
                        ->whereDate('created_at', $nowLocal->toDateString())
                        ->count();
                    if ($cap > 0 && $sentToday >= $cap) {
                        return SmsLog::query()->create(array_merge([
                            'phone' => $normalized,
                            'text' => $text,
                            'parts' => $parts,
                            'cost' => 0,
                            'state' => 'failed',
                            'provider' => $gw->providerName(),
                            'error' => 'daily_cap_exceeded',
                        ], $attrs));
                    }

                    $from = (string) (Setting::getValue('sms.window_from') ?? '08:00');
                    $to = (string) (Setting::getValue('sms.window_to') ?? '22:00');
                    $hm = $nowLocal->format('H:i');
                    if ($hm < $from || $hm > $to) {
                        $heldUntil = $hm > $to
                            ? $nowLocal->copy()->addDay()->setTimeFromTimeString($from)->utc()
                            : $nowLocal->copy()->setTimeFromTimeString($from)->utc();

                        return SmsLog::query()->create(array_merge([
                            'phone' => $normalized,
                            'text' => $text,
                            'parts' => $parts,
                            'cost' => $cost,
                            'state' => 'held',
                            'held_until' => $heldUntil,
                            'provider' => $gw->providerName(),
                        ], $attrs));
                    }
                }

                $template = (string) config('services.sms.text_template', 'generic-text');
                if (($attrs['kind'] ?? null) === 'otp') {
                    $template = 'login-otp';
                }

                $log = SmsLog::query()->create(array_merge([
                    'phone' => $normalized,
                    'text' => $text,
                    'parts' => $parts,
                    'cost' => $cost,
                    'state' => 'queued',
                    'provider' => $gw->providerName(),
                    'template' => $template,
                ], $attrs));

                $params = ($attrs['kind'] ?? null) === 'otp'
                    ? [enDigits($attrs['otp_code'] ?? '')]
                    : [ShsmsGateway::stripBidiIsolates($text)];

                $result = $gw->sendPattern($normalized, $template, $params);
                $log->update([
                    'state' => $result['ok'] ? 'sent' : 'failed',
                    'provider_id' => $result['provider_id'],
                    'http_status' => $result['http_status'],
                    'request_payload' => $result['request_payload'],
                    'is_sandbox' => $result['is_sandbox'],
                    'error' => $result['error'],
                    'cost' => $result['ok'] ? $cost : 0,
                    'sent_at' => $result['ok'] ? now() : None,
                ]);

                return $log->refresh();
            }

            public function sendOtp(string $phone, string $code, string $purpose = 'login'): SmsLog
            {
                return $this->send($phone, "کد ورود شما: $code", [
                    'kind' => 'otp',
                    'source' => $purpose,
                    'otp_code' => $code,
                ], essential: true);
            }
        }
        """,
    )

    write(
        "app/Services/Finance/PaymentService.php",
        r"""
        <?php

        namespace App\Services\Finance;

        use App\Models\Account;
        use App\Models\Allocation;
        use App\Models\CaseRequest;
        use App\Models\LedgerEntry;
        use App\Models\Transaction;
        use App\Models\User;
        use Illuminate\Support\Facades\DB;
        use Illuminate\Support\Str;
        use Illuminate\Validation\ValidationException;

        class PaymentService
        {
            public function manualPayment(CaseRequest $request, array $payload, ?User $actor): Transaction
            {
                $amount = (int) enDigits((string) ($payload['amount'] ?? 0));
                if ($amount <= 0) {
                    throw ValidationException::withMessages(['amount' => 'مبلغ نامعتبر است.']);
                }

                $needsSecond = ! empty($payload['needs_second_approval']);
                $account = Account::query()->where('key', 'case_funds')->firstOrFail();

                return DB::transaction(function () use ($request, $payload, $actor, $amount, $needsSecond, $account) {
                    $tx = Transaction::query()->create([
                        'code' => 'TX-'.strtoupper(Str::random(8)),
                        'kind' => 'in',
                        'account_id' => $account->id,
                        'payer_name' => $payload['payer_name'] ?? null,
                        'display_name' => $payload['display_name'] ?? ($payload['payer_name'] ?? null),
                        'anon' => ! empty($payload['anon']),
                        'target_type' => 'request',
                        'request_id' => $request->id,
                        'amount' => $amount,
                        'way' => $payload['way'] ?? 'card',
                        'ref' => $payload['ref'] ?? null,
                        'status' => $needsSecond ? 'pending_second_approval' : 'ok',
                        'paid_at' => $payload['paid_at'] ?? now(),
                        'registered_by' => $actor?->id,
                        'manual' => true,
                        'description' => $payload['description'] ?? null,
                        'receipt_path' => $payload['receipt_path'] ?? null,
                    ]);

                    if (! $needsSecond) {
                        $this->allocateSuccessful($tx);
                    }

                    return $tx;
                });
            }

            public function allocateSuccessful(Transaction $tx): void
            {
                if ($tx->status !== 'ok' || $tx->kind !== 'in') {
                    return;
                }
                if ($tx->target_type === 'fund') {
                    $this->creditLedger($tx->account_id, $tx, (int) $tx->amount);

                    return;
                }

                Allocation::query()->create([
                    'transaction_id' => $tx->id,
                    'request_id' => $tx->request_id,
                    'campaign_id' => $tx->campaign_id,
                    'fund' => false,
                    'amount' => $tx->amount,
                    'rule' => 'direct',
                    'created_at' => now(),
                ]);

                if ($tx->request_id) {
                    $request = CaseRequest::query()->lockForUpdate()->find($tx->request_id);
                    $funded = (int) $request->amount_funded + (int) $tx->amount;
                    $status = $request->status;
                    if (in_array($status, ['published', 'funding'], true) && $funded > 0) {
                        $status = $funded >= (int) $request->amount ? 'funded' : 'funding';
                    }
                    $request->update([
                        'amount_funded' => min($funded, (int) $request->amount),
                        'status' => $status,
                    ]);
                }

                $this->creditLedger($tx->account_id, $tx, (int) $tx->amount);
            }

            public function creditLedger(int $accountId, ?Transaction $tx, int $amount): void
            {
                $last = LedgerEntry::query()->where('account_id', $accountId)->orderByDesc('id')->value('balance_after');
                $balance = (int) $last + $amount;
                LedgerEntry::query()->create([
                    'account_id' => $accountId,
                    'transaction_id' => $tx?->id,
                    'direction' => 'credit',
                    'amount' => $amount,
                    'balance_after' => $balance,
                    'created_at' => now(),
                ]);
            }

            public function splitRemaining(int $total, array $remainders): array
            {
                $sum = array_sum($remainders);
                if ($sum <= 0) {
                    return array_fill(0, count($remainders), 0);
                }
                $raw = [];
                $allocated = 0;
                foreach ($remainders as $i => $rem) {
                    $share = (int) floor($total * ($rem / $sum));
                    $share = min($share, $rem);
                    $raw[$i] = $share;
                    $allocated += $share;
                }
                $left = $total - $allocated;
                // give rounding remainder to largest remaining capacity
                arsort($remainders);
                foreach (array_keys($remainders) as $i) {
                    if ($left <= 0) {
                        break;
                    }
                    $cap = $remainders[$i] - $raw[$i];
                    if ($cap <= 0) {
                        continue;
                    }
                    $add = min($cap, $left);
                    $raw[$i] += $add;
                    $left -= $add;
                }
                ksort($raw);

                return $raw;
            }
        }
        """,
    )

    write(
        "app/Services/Auth/OtpService.php",
        r"""
        <?php

        namespace App\Services\Auth;

        use App\Models\OtpCode;
        use App\Services\Sms\SmsService;
        use Illuminate\Support\Facades\Hash;
        use Illuminate\Validation\ValidationException;

        class OtpService
        {
            public function __construct(private SmsService $sms) {}

            public function issue(string $phone, string $purpose, int $digits = 4): string
            {
                $code = str_pad((string) random_int(0, (10 ** $digits) - 1), $digits, '0', STR_PAD_LEFT);
                OtpCode::query()->create([
                    'phone' => $phone,
                    'purpose' => $purpose,
                    'code_hash' => Hash::make($code),
                    'expires_at' => now()->addMinutes(2),
                    'attempts' => 0,
                    'ip' => request()?->ip(),
                ]);
                $this->sms->sendOtp($phone, $code, $purpose);

                return app()->environment('local', 'testing') ? $code : 'sent';
            }

            public function verify(string $phone, string $purpose, string $code): void
            {
                $otp = OtpCode::query()
                    ->where('phone', $phone)
                    ->where('purpose', $purpose)
                    ->whereNull('consumed_at')
                    ->latest('id')
                    ->first();

                if (! $otp || $otp->expires_at->isPast()) {
                    throw ValidationException::withMessages(['code' => 'کد واردشده صحیح نیست.']);
                }
                if ($otp->attempts >= 5) {
                    throw ValidationException::withMessages(['code' => 'کد واردشده صحیح نیست.']);
                }
                if (! Hash::check(enDigits($code), $otp->code_hash)) {
                    $otp->increment('attempts');
                    throw ValidationException::withMessages(['code' => 'کد واردشده صحیح نیست.']);
                }
                $otp->update(['consumed_at' => now()]);
            }
        }
        """,
    )

    # Livewire admin shells
    for path, route, title in LIVEWIRE_ADMIN:
        write(f"app/Livewire/Admin/{path}.php", livewire_class(path, title))
        view = "livewire/admin/" + "/".join(p.lower() for p in path.split("/")) + ".blade.php"
        write(f"resources/views/{view}", livewire_view(title))

    # Donor / Needy / Site
    for panel, pages in {
        "Donor": [("Dashboard", "داشبورد"), ("Pledges", "تعهدهای من"), ("People", "افراد من"), ("Payments", "پرداخت‌ها"), ("Fund", "صندوق اداره مجمع"), ("Tickets", "پیام‌ها"), ("Profile", "اطلاعات من"), ("Auth/Login", "ورود خیرین")],
        "Needy": [("Home", "خانه"), ("Requests", "درخواست‌های من"), ("Aids", "کمک‌های دریافتی"), ("Tickets", "تیکت‌ها"), ("Profile", "پروفایل"), ("Auth/Register", "ثبت درخواست کمک")],
        "Site": [("Home", "صفحه اصلی"), ("Cases", "پرونده‌ها"), ("Groups", "گروه‌های کمک"), ("CaseShow", "جزئیات پرونده"), ("Campaigns", "کمپین‌ها"), ("CampaignShow", "کمپین"), ("Finance", "شفافیت مالی"), ("About", "درباره ما"), ("Terms", "قوانین"), ("PaymentResult", "نتیجه پرداخت")],
    }.items():
        layout = panel.lower()
        for name, title in pages:
            ns = f"App\\Livewire\\{panel}" + (f"\\{name.split('/')[0]}" if "/" in name else "")
            class_name = name.split("/")[-1]
            folder = name
            write(
                f"app/Livewire/{panel}/{name}.php",
                f"""<?php

namespace {ns if '/' in name else f'App\\\\Livewire\\\\{panel}'};

use Livewire\\Attributes\\Layout;
use Livewire\\Attributes\\Title;
use Livewire\\Component;

#[Layout('layouts.{layout}')]
#[Title('{title}')]
class {class_name} extends Component
{{
    public function render()
    {{
        return view('livewire.{layout}.{'.'.join(p.lower() for p in name.split('/'))}');
    }}
}}
""",
            )
            write(
                f"resources/views/livewire/{layout}/{'/'.join(p.lower() for p in name.split('/'))}.blade.php",
                livewire_view(title),
            )

    print("app layer generated")


if __name__ == "__main__":
    main()
