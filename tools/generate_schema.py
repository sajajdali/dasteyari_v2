#!/usr/bin/env python3
"""Generate migrations, enums, models for Dasteyari (spec §4)."""
from __future__ import annotations

import textwrap
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]


def write(rel: str, content: str) -> None:
    path = ROOT / rel
    path.parent.mkdir(parents=True, exist_ok=True)
    path.write_text(textwrap.dedent(content).lstrip("\n"), encoding="utf-8")
    print("wrote", rel)


ENUMS = {
    "UserKind": ["staff", "donor", "needy"],
    "RequestStatus": [
        "draft", "pending_review", "need_docs", "approved", "queued",
        "published", "funding", "funded", "closed", "rejected", "halted",
    ],
    "SupportStatus": ["active", "paused", "ending_requested", "ended", "transferred"],
    "PledgeStatus": ["pending", "paid", "partial", "late", "canceled", "moved"],
    "DonorAccountState": ["active", "muted", "paused", "suspended", "closed_by_self", "blocked"],
    "CampaignState": ["draft", "soon", "running", "paused", "completed", "closed"],
    "SupporterState": ["active", "renewal", "paused", "ended"],
    "BroadcastState": ["scheduled", "queued", "running", "paused", "done", "deleted"],
    "TicketState": ["open", "answered", "waiting", "closed"],
    "HandoverState": ["open", "temp_resolved", "closed"],
    "Urgency": ["normal", "urgent", "critical"],
    "PlanType": ["once", "monthly", "period"],
    "TransactionKind": ["in", "out", "refund"],
    "TransactionStatus": ["pending", "pending_second_approval", "ok", "failed", "refunded", "rejected"],
    "PaymentWay": ["gateway", "card", "cash", "cheque", "deposit", "pos"],
    "ActorType": ["staff", "donor", "needy", "system"],
}

# Labels/colors from design conventions
REQUEST_LABELS = {
    "draft": ("پیش‌نویس", "#94a3b8"),
    "pending_review": ("در نوبت بررسی", "#f59e0b"),
    "need_docs": ("در انتظار مدرک", "#f97316"),
    "approved": ("تأیید شده", "#22c55e"),
    "queued": ("در صف انتشار", "#3b82f6"),
    "published": ("منتشر شده", "#0ea5e9"),
    "funding": ("در حال تأمین", "#6366f1"),
    "funded": ("تکمیل شده", "#16a34a"),
    "closed": ("بسته شده", "#64748b"),
    "rejected": ("رد شده", "#ef4444"),
    "halted": ("⏸ متوقف شده توسط مدیریت", "#dc2626"),
}


def enum_php(name: str, cases: list[str]) -> str:
    case_lines = "\n".join(f"    case {c} = '{c}';" for c in cases)
    label_map = ""
    if name == "RequestStatus":
        arms = "\n".join(
            f"            self::{k} => '{v[0]}'," for k, v in REQUEST_LABELS.items()
        )
        colors = "\n".join(
            f"            self::{k} => '{v[1]}'," for k, v in REQUEST_LABELS.items()
        )
        allowed = """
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
"""
        return f"""<?php

namespace App\\Enums;

enum {name}: string
{{
{case_lines}

    public function label(): string
    {{
        return match ($this) {{
{arms}
        }};
    }}

    public function colors(): string
    {{
        return match ($this) {{
{colors}
        }};
    }}
{allowed}}}
"""
    return f"""<?php

namespace App\\Enums;

enum {name}: string
{{
{case_lines}

    public function label(): string
    {{
        return $this->value;
    }}

    public function colors(): array
    {{
        return ['bg' => '#eef2ff', 'fg' => '#3730a3'];
    }}
}}
"""


MIGRATION = r'''<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Replace default users with kind-based schema
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');

        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('kind', 16); // staff|donor|needy
            $t->string('name')->nullable();
            $t->string('first_name')->nullable();
            $t->string('last_name')->nullable();
            $t->string('phone', 20)->nullable();
            $t->string('phone_country', 8)->nullable()->default('IR');
            $t->string('email')->nullable();
            $t->string('national_id', 20)->nullable();
            $t->string('password')->nullable();
            $t->string('avatar_path')->nullable();
            $t->string('title')->nullable();
            $t->text('bio')->nullable();
            $t->string('education')->nullable();
            $t->string('province')->nullable();
            $t->string('city')->nullable();
            $t->boolean('active')->default(true);
            $t->text('two_factor_secret')->nullable();
            $t->boolean('must_change_password')->default(false);
            $t->timestamp('last_login_at')->nullable();
            $t->string('last_login_ip', 45)->nullable();
            $t->jsonb('meta')->nullable();
            $t->rememberToken();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['phone', 'kind']);
        });

        Schema::create('password_reset_tokens', function (Blueprint $t) {
            $t->string('email')->primary();
            $t->string('token');
            $t->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $t) {
            $t->string('id')->primary();
            $t->foreignId('user_id')->nullable()->index();
            $t->string('ip_address', 45)->nullable();
            $t->text('user_agent')->nullable();
            $t->longText('payload');
            $t->integer('last_activity')->index();
        });

        Schema::create('otp_codes', function (Blueprint $t) {
            $t->id();
            $t->string('phone', 20);
            $t->string('purpose', 32);
            $t->string('code_hash');
            $t->timestamp('expires_at');
            $t->unsignedTinyInteger('attempts')->default(0);
            $t->timestamp('consumed_at')->nullable();
            $t->string('ip', 45)->nullable();
            $t->timestamps();
            $t->index(['phone', 'purpose']);
        });

        Schema::create('staff_role_meta', function (Blueprint $t) {
            $t->unsignedBigInteger('role_id')->primary();
            $t->string('cases_scope', 8)->default('own');
            $t->boolean('locked')->default(false);
        });

        Schema::create('password_resets_approvals', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained('users');
            $t->foreignId('approved_by')->constrained('users');
            $t->timestamp('created_at')->useCurrent();
        });

        Schema::create('settings', function (Blueprint $t) {
            $t->string('key')->primary();
            $t->jsonb('value')->nullable();
            $t->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('updated_at')->nullable();
        });

        Schema::create('settings_history', function (Blueprint $t) {
            $t->id();
            $t->string('key');
            $t->jsonb('old_value')->nullable();
            $t->jsonb('new_value')->nullable();
            $t->foreignId('by_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('created_at')->useCurrent();
        });

        Schema::create('reasons', function (Blueprint $t) {
            $t->id();
            $t->string('list_key');
            $t->string('text');
            $t->unsignedInteger('order')->default(0);
            $t->boolean('active')->default(true);
            $t->string('follow_up')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index('list_key');
        });

        Schema::create('need_groups', function (Blueprint $t) {
            $t->id();
            $t->string('key')->unique();
            $t->string('title');
            $t->string('icon')->nullable();
            $t->text('description')->nullable();
            $t->unsignedInteger('order')->default(0);
            $t->boolean('active')->default(true);
            $t->jsonb('plans')->nullable();
            $t->jsonb('presets')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('need_group_forms', function (Blueprint $t) {
            $t->id();
            $t->foreignId('need_group_id')->constrained('need_groups')->cascadeOnDelete();
            $t->text('note')->nullable();
            $t->timestamps();
        });

        Schema::create('form_fields', function (Blueprint $t) {
            $t->id();
            $t->foreignId('need_group_id')->constrained('need_groups')->cascadeOnDelete();
            $t->string('section', 16); // question|doc
            $t->string('key');
            $t->string('label');
            $t->string('type', 32);
            $t->boolean('required')->default(false);
            $t->string('hint')->nullable();
            $t->string('unit')->nullable();
            $t->jsonb('options')->nullable();
            $t->unsignedInteger('max_files')->nullable();
            $t->unsignedInteger('order')->default(0);
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('menus', function (Blueprint $t) {
            $t->id();
            $t->string('panel', 16);
            $t->foreignId('parent_id')->nullable()->constrained('menus')->nullOnDelete();
            $t->string('key');
            $t->string('label');
            $t->string('icon')->nullable();
            $t->string('link')->nullable();
            $t->string('permission')->nullable();
            $t->boolean('from_groups')->default(false);
            $t->unsignedInteger('order')->default(0);
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('withdraw_options', function (Blueprint $t) {
            $t->id();
            $t->string('label');
            $t->string('follow_up')->nullable();
            $t->unsignedInteger('order')->default(0);
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('needies', function (Blueprint $t) {
            $t->id();
            $t->string('code')->unique();
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('name');
            $t->string('national_id', 20)->nullable();
            $t->string('phone', 20)->nullable();
            $t->string('province')->nullable();
            $t->string('city')->nullable();
            $t->text('address')->nullable();
            $t->string('marital', 32)->nullable();
            $t->unsignedInteger('dependents')->default(0);
            $t->string('referrer')->nullable();
            $t->string('public_name')->nullable();
            $t->string('status', 32)->default('active');
            $t->timestamp('joined_at')->nullable();
            $t->jsonb('meta')->nullable();
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('supporters', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('handle')->nullable();
            $t->string('phone', 20)->nullable();
            $t->unsignedBigInteger('reach')->default(0);
            $t->string('photo_path')->nullable();
            $t->string('coop_type')->nullable();
            $t->jsonb('platforms')->nullable();
            $t->text('public_bio')->nullable();
            $t->text('internal_note')->nullable();
            $t->string('coop_model')->nullable();
            $t->jsonb('interest_groups')->nullable();
            $t->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('mou_validity', 16)->nullable();
            $t->string('mou_path')->nullable();
            $t->timestamp('mou_expires_at')->nullable();
            $t->string('ref_code')->unique();
            $t->string('state', 16)->default('active');
            $t->jsonb('permissions')->nullable();
            $t->timestamp('last_activity_at')->nullable();
            $t->foreignId('ended_reason_id')->nullable()->constrained('reasons')->nullOnDelete();
            $t->string('ended_reason_text')->nullable();
            $t->text('ended_description')->nullable();
            $t->foreignId('ended_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('ended_at')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('campaigns', function (Blueprint $t) {
            $t->id();
            $t->string('code')->unique();
            $t->string('title');
            $t->string('slug')->unique();
            $t->unsignedBigInteger('category_id')->nullable();
            $t->string('state', 16)->default('draft');
            $t->decimal('goal', 18, 0)->default(0);
            $t->decimal('raised', 18, 0)->default(0);
            $t->timestamp('starts_at')->nullable();
            $t->timestamp('ends_at')->nullable();
            $t->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $t->text('about')->nullable();
            $t->string('cover_path')->nullable();
            $t->jsonb('target_groups')->nullable();
            $t->jsonb('channels')->nullable();
            $t->text('sms_invite_text')->nullable();
            $t->string('remainder_dest')->nullable();
            $t->timestamp('closed_at')->nullable();
            $t->jsonb('meta')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('requests', function (Blueprint $t) {
            $t->id();
            $t->string('code')->unique();
            $t->foreignId('needy_id')->constrained('needies')->cascadeOnDelete();
            $t->foreignId('need_group_id')->nullable()->constrained('need_groups')->nullOnDelete();
            $t->string('title');
            $t->string('public_subtitle')->nullable();
            $t->string('urgency', 16)->default('normal');
            $t->string('plan', 16)->default('once');
            $t->decimal('amount', 18, 0)->default(0);
            $t->decimal('amount_min', 18, 0)->nullable();
            $t->decimal('amount_funded', 18, 0)->default(0);
            $t->timestamp('deadline_at')->nullable();
            $t->unsignedTinyInteger('monthly_day')->nullable();
            $t->unsignedInteger('months_count')->nullable();
            $t->timestamp('monthly_start_at')->nullable();
            $t->boolean('auto_renew')->default(false);
            $t->unsignedInteger('period_length_days')->nullable();
            $t->unsignedInteger('period_installments')->nullable();
            $t->unsignedInteger('period_gap_days')->nullable();
            $t->timestamp('period_start_at')->nullable();
            $t->text('story_summary')->nullable();
            $t->text('story_need')->nullable();
            $t->text('story_field_review')->nullable();
            $t->text('story_full')->nullable();
            $t->text('if_not_funded')->nullable();
            $t->text('internal_note')->nullable();
            $t->string('priority_letter', 2)->nullable();
            $t->unsignedInteger('publish_priority')->nullable();
            $t->unsignedInteger('queue_position')->nullable();
            $t->string('status', 32)->default('draft');
            $t->string('source', 16)->default('site');
            $t->timestamp('requested_at')->nullable();
            $t->timestamp('published_at')->nullable();
            $t->timestamp('publish_scheduled_at')->nullable();
            $t->timestamp('halted_until')->nullable();
            $t->foreignId('campaign_id')->nullable()->constrained('campaigns')->nullOnDelete();
            $t->foreignId('supporter_id')->nullable()->constrained('supporters')->nullOnDelete();
            $t->jsonb('visibility')->nullable();
            $t->jsonb('answers')->nullable();
            $t->jsonb('meta')->nullable();
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['status', 'published_at']);
            $t->index('needy_id');
            $t->index('requested_at');
            $t->index(['need_group_id', 'status']);
            $t->index('queue_position');
        });

        foreach ([
            'request_media' => function (Blueprint $t) {
                $t->id();
                $t->foreignId('request_id')->constrained('requests')->cascadeOnDelete();
                $t->string('kind', 16);
                $t->string('path')->nullable();
                $t->string('url')->nullable();
                $t->boolean('is_cover')->default(false);
                $t->unsignedInteger('order')->default(0);
                $t->boolean('blurred')->default(false);
                $t->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
                $t->timestamps();
            },
            'request_docs' => function (Blueprint $t) {
                $t->id();
                $t->foreignId('request_id')->constrained('requests')->cascadeOnDelete();
                $t->unsignedBigInteger('doc_request_item_id')->nullable();
                $t->string('form_doc_key')->nullable();
                $t->string('title');
                $t->string('path')->nullable();
                $t->boolean('confidential')->default(true);
                $t->string('state', 16)->default('pending');
                $t->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
                $t->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
                $t->timestamp('verified_at')->nullable();
                $t->text('note')->nullable();
                $t->timestamps();
            },
            'request_costs' => function (Blueprint $t) {
                $t->id();
                $t->foreignId('request_id')->constrained('requests')->cascadeOnDelete();
                $t->string('title');
                $t->decimal('amount', 18, 0);
                $t->unsignedInteger('order')->default(0);
                $t->timestamps();
            },
            'request_faqs' => function (Blueprint $t) {
                $t->id();
                $t->foreignId('request_id')->constrained('requests')->cascadeOnDelete();
                $t->string('question');
                $t->text('answer');
                $t->unsignedInteger('order')->default(0);
                $t->timestamps();
            },
            'request_updates' => function (Blueprint $t) {
                $t->id();
                $t->foreignId('request_id')->constrained('requests')->cascadeOnDelete();
                $t->string('title');
                $t->text('body');
                $t->timestamp('published_at')->nullable();
                $t->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
                $t->timestamps();
            },
            'household_facts' => function (Blueprint $t) {
                $t->id();
                $t->foreignId('request_id')->constrained('requests')->cascadeOnDelete();
                $t->string('label');
                $t->string('value');
                $t->unsignedInteger('order')->default(0);
                $t->timestamps();
            },
        ] as $table => $cb) {
            Schema::create($table, $cb);
        }

        Schema::create('visits', function (Blueprint $t) {
            $t->id();
            $t->foreignId('request_id')->constrained('requests')->cascadeOnDelete();
            $t->foreignId('officer_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('visited_at')->nullable();
            $t->string('place')->nullable();
            $t->text('report')->nullable();
            $t->decimal('amount_suggested', 18, 0)->nullable();
            $t->string('priority_suggested')->nullable();
            $t->string('result')->nullable();
            $t->jsonb('photos')->nullable();
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('doc_requests', function (Blueprint $t) {
            $t->id();
            $t->foreignId('request_id')->constrained('requests')->cascadeOnDelete();
            $t->unsignedInteger('n');
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->text('note_for_user')->nullable();
            $t->unsignedInteger('due_days')->nullable();
            $t->timestamp('due_at')->nullable();
            $t->boolean('hold_case')->default(true);
            $t->string('state', 16)->default('open');
            $t->timestamp('sent_at')->nullable();
            $t->timestamps();
        });

        Schema::create('doc_request_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('doc_request_id')->constrained('doc_requests')->cascadeOnDelete();
            $t->string('title');
            $t->string('hint')->nullable();
            $t->string('type', 16);
            $t->unsignedInteger('max_files')->nullable();
            $t->boolean('required')->default(true);
            $t->unsignedInteger('order')->default(0);
            $t->text('value_text')->nullable();
            $t->timestamp('filled_at')->nullable();
            $t->timestamps();
        });

        Schema::create('keepers', function (Blueprint $t) {
            $t->id();
            $t->morphs('subject');
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('assigned_at')->nullable();
            $t->foreignId('removed_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('removed_at')->nullable();
            $t->timestamps();
        });

        Schema::create('referrals', function (Blueprint $t) {
            $t->id();
            $t->morphs('subject');
            $t->unsignedInteger('n');
            $t->foreignId('to_user_id')->constrained('users');
            $t->foreignId('by_user_id')->constrained('users');
            $t->string('priority')->nullable();
            $t->timestamp('due_at')->nullable();
            $t->text('description')->nullable();
            $t->string('state', 16)->default('open');
            $t->timestamp('done_at')->nullable();
            $t->foreignId('done_by')->nullable()->constrained('users')->nullOnDelete();
            $t->text('done_note')->nullable();
            $t->timestamps();
        });

        Schema::create('tasks', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->text('description')->nullable();
            $t->string('priority')->nullable();
            $t->timestamp('due_at')->nullable();
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->string('state', 16)->default('open');
            $t->timestamp('done_at')->nullable();
            $t->timestamp('reopened_at')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('task_assignees', function (Blueprint $t) {
            $t->foreignId('task_id')->constrained('tasks')->cascadeOnDelete();
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->primary(['task_id', 'user_id']);
        });

        Schema::create('staff_messages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('from_id')->constrained('users');
            $t->string('level', 16)->default('info');
            $t->string('subject')->nullable();
            $t->text('body');
            $t->boolean('broadcast')->default(false);
            $t->timestamp('created_at')->useCurrent();
        });

        Schema::create('staff_message_recipients', function (Blueprint $t) {
            $t->foreignId('message_id')->constrained('staff_messages')->cascadeOnDelete();
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->timestamp('read_at')->nullable();
            $t->primary(['message_id', 'user_id']);
        });

        Schema::create('notes', function (Blueprint $t) {
            $t->id();
            $t->morphs('subject');
            $t->foreignId('author_id')->constrained('users');
            $t->text('body');
            $t->string('audience', 16)->default('internal');
            $t->timestamp('created_at')->useCurrent();
        });

        Schema::create('saved_searches', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->string('screen');
            $t->string('name');
            $t->jsonb('query')->nullable();
            $t->timestamps();
        });

        Schema::create('queue_moves', function (Blueprint $t) {
            $t->id();
            $t->foreignId('request_id')->constrained('requests')->cascadeOnDelete();
            $t->unsignedInteger('from_pos')->nullable();
            $t->unsignedInteger('to_pos')->nullable();
            $t->foreignId('reason_id')->nullable()->constrained('reasons')->nullOnDelete();
            $t->string('reason_text')->nullable();
            $t->text('description')->nullable();
            $t->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('created_at')->useCurrent();
        });

        Schema::create('donors', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->string('code')->unique();
            $t->string('kind', 16)->default('person');
            $t->string('level')->nullable();
            $t->string('province')->nullable();
            $t->string('city')->nullable();
            $t->text('address')->nullable();
            $t->string('contact_pref', 16)->nullable();
            $t->string('display_mode', 16)->default('full');
            $t->string('money_unit', 8)->default('toman');
            $t->decimal('monthly_cap', 18, 0)->nullable();
            $t->string('referral_channel')->nullable();
            $t->text('internal_note')->nullable();
            $t->string('account_state', 32)->default('active');
            $t->timestamp('muted_until')->nullable();
            $t->timestamp('paused_until')->nullable();
            $t->timestamp('suspended_until')->nullable();
            $t->jsonb('close_rule')->nullable();
            $t->jsonb('notify')->nullable();
            $t->timestamp('joined_at')->nullable();
            $t->jsonb('meta')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('donor_interests', function (Blueprint $t) {
            $t->foreignId('donor_id')->constrained('donors')->cascadeOnDelete();
            $t->foreignId('need_group_id')->constrained('need_groups')->cascadeOnDelete();
            $t->primary(['donor_id', 'need_group_id']);
        });

        Schema::create('donor_attachments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('donor_id')->constrained('donors')->cascadeOnDelete();
            $t->string('title');
            $t->string('path');
            $t->text('note')->nullable();
            $t->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('supports', function (Blueprint $t) {
            $t->id();
            $t->foreignId('donor_id')->constrained('donors')->cascadeOnDelete();
            $t->foreignId('request_id')->constrained('requests')->cascadeOnDelete();
            $t->string('plan', 16)->default('once');
            $t->decimal('amount', 18, 0);
            $t->timestamp('started_at')->nullable();
            $t->timestamp('ended_at')->nullable();
            $t->string('status', 32)->default('active');
            $t->decimal('given_total', 18, 0)->default(0);
            $t->unsignedInteger('payments_count')->default(0);
            $t->unsignedInteger('months_count')->default(0);
            $t->foreignId('end_reason_id')->nullable()->constrained('reasons')->nullOnDelete();
            $t->string('end_reason_text')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['request_id', 'status']);
            $t->index(['donor_id', 'status']);
        });

        Schema::create('pledges', function (Blueprint $t) {
            $t->id();
            $t->foreignId('support_id')->constrained('supports')->cascadeOnDelete();
            $t->foreignId('donor_id')->constrained('donors')->cascadeOnDelete();
            $t->foreignId('request_id')->constrained('requests')->cascadeOnDelete();
            $t->unsignedInteger('n');
            $t->decimal('amount', 18, 0);
            $t->timestamp('due_at');
            $t->string('status', 16)->default('pending');
            $t->decimal('paid_amount', 18, 0)->default(0);
            $t->timestamp('moved_from_due_at')->nullable();
            $t->timestamps();
            $t->index(['status', 'due_at']);
            $t->index(['donor_id', 'due_at']);
        });

        Schema::create('support_withdrawals', function (Blueprint $t) {
            $t->id();
            $t->foreignId('support_id')->constrained('supports')->cascadeOnDelete();
            $t->foreignId('donor_id')->constrained('donors')->cascadeOnDelete();
            $t->foreignId('reason_option_id')->nullable()->constrained('withdraw_options')->nullOnDelete();
            $t->string('reason_text')->nullable();
            $t->text('note')->nullable();
            $t->jsonb('offered_alternatives')->nullable();
            $t->string('chosen_alternative')->nullable();
            $t->string('state', 16)->default('pending');
            $t->foreignId('decided_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('decided_at')->nullable();
            $t->timestamps();
        });

        Schema::create('support_followups', function (Blueprint $t) {
            $t->id();
            $t->foreignId('support_id')->constrained('supports')->cascadeOnDelete();
            $t->unsignedInteger('n');
            $t->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('result')->nullable();
            $t->unsignedInteger('grace_days')->nullable();
            $t->timestamp('due_at')->nullable();
            $t->text('note')->nullable();
            $t->timestamp('created_at')->useCurrent();
            $t->index(['support_id', 'due_at']);
        });

        Schema::create('transfers', function (Blueprint $t) {
            $t->id();
            $t->foreignId('support_id')->constrained('supports')->cascadeOnDelete();
            $t->foreignId('request_id')->constrained('requests')->cascadeOnDelete();
            $t->foreignId('from_donor_id')->constrained('donors');
            $t->foreignId('to_donor_id')->nullable()->constrained('donors')->nullOnDelete();
            $t->string('mode', 16);
            $t->string('slot')->nullable();
            $t->foreignId('reason_id')->nullable()->constrained('reasons')->nullOnDelete();
            $t->string('reason_text')->nullable();
            $t->text('description')->nullable();
            $t->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();
            $t->decimal('given_snapshot', 18, 0)->default(0);
            $t->unsignedInteger('months_snapshot')->default(0);
            $t->unsignedInteger('payments_snapshot')->default(0);
            $t->timestamp('created_at')->useCurrent();
        });

        Schema::create('handovers', function (Blueprint $t) {
            $t->id();
            $t->foreignId('donor_id')->constrained('donors')->cascadeOnDelete();
            $t->string('kind', 32);
            $t->timestamp('opened_at');
            $t->string('state', 16)->default('open');
            $t->foreignId('closed_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('closed_at')->nullable();
            $t->foreignId('reason_id')->nullable()->constrained('reasons')->nullOnDelete();
            $t->string('reason_text')->nullable();
            $t->text('description')->nullable();
            $t->boolean('send_to_orphans')->default(false);
            $t->timestamps();
        });

        Schema::create('donor_calls', function (Blueprint $t) {
            $t->id();
            $t->foreignId('donor_id')->constrained('donors')->cascadeOnDelete();
            $t->foreignId('handover_id')->nullable()->constrained('handovers')->nullOnDelete();
            $t->unsignedInteger('n');
            $t->foreignId('by_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('method')->nullable();
            $t->string('result')->nullable();
            $t->text('note')->nullable();
            $t->timestamp('next_at')->nullable();
            $t->timestamp('created_at')->useCurrent();
        });

        Schema::create('supporter_option_lists', function (Blueprint $t) {
            $t->id();
            $t->string('list');
            $t->string('label');
            $t->unsignedInteger('order')->default(0);
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('supporter_publications', function (Blueprint $t) {
            $t->id();
            $t->foreignId('supporter_id')->constrained('supporters')->cascadeOnDelete();
            $t->foreignId('campaign_id')->nullable()->constrained('campaigns')->nullOnDelete();
            $t->foreignId('request_id')->nullable()->constrained('requests')->nullOnDelete();
            $t->string('url')->nullable();
            $t->timestamp('published_at')->nullable();
            $t->unsignedBigInteger('reach')->nullable();
            $t->text('feedback')->nullable();
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('campaign_cases', function (Blueprint $t) {
            $t->id();
            $t->foreignId('campaign_id')->constrained('campaigns')->cascadeOnDelete();
            $t->foreignId('request_id')->constrained('requests')->cascadeOnDelete();
            $t->decimal('share', 18, 0)->nullable();
            $t->foreignId('added_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('added_at')->nullable();
            $t->boolean('after_start')->default(false);
            $t->text('note')->nullable();
            $t->timestamps();
        });

        Schema::create('campaign_supporters', function (Blueprint $t) {
            $t->foreignId('campaign_id')->constrained('campaigns')->cascadeOnDelete();
            $t->foreignId('supporter_id')->constrained('supporters')->cascadeOnDelete();
            $t->foreignId('added_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('added_at')->nullable();
            $t->primary(['campaign_id', 'supporter_id']);
        });

        Schema::create('campaign_updates', function (Blueprint $t) {
            $t->id();
            $t->foreignId('campaign_id')->constrained('campaigns')->cascadeOnDelete();
            $t->string('title');
            $t->text('text');
            $t->timestamp('published_at')->nullable();
            $t->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('campaign_faqs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('campaign_id')->constrained('campaigns')->cascadeOnDelete();
            $t->string('question');
            $t->text('answer');
            $t->unsignedInteger('order')->default(0);
            $t->timestamps();
        });

        Schema::create('accounts', function (Blueprint $t) {
            $t->id();
            $t->string('key')->unique();
            $t->string('title');
            $t->string('bank')->nullable();
            $t->string('iban_masked')->nullable();
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('gateways', function (Blueprint $t) {
            $t->id();
            $t->string('key')->unique();
            $t->string('title');
            $t->boolean('active')->default(false);
            $t->text('config')->nullable(); // encrypted json
            $t->timestamps();
        });

        Schema::create('transactions', function (Blueprint $t) {
            $t->id();
            $t->string('code')->unique();
            $t->string('kind', 16);
            $t->foreignId('account_id')->constrained('accounts');
            $t->foreignId('donor_id')->nullable()->constrained('donors')->nullOnDelete();
            $t->string('guest_phone', 20)->nullable();
            $t->string('payer_name')->nullable();
            $t->string('display_name')->nullable();
            $t->boolean('anon')->default(false);
            $t->string('target_type', 32)->nullable();
            $t->foreignId('request_id')->nullable()->constrained('requests')->nullOnDelete();
            $t->foreignId('campaign_id')->nullable()->constrained('campaigns')->nullOnDelete();
            $t->foreignId('need_group_id')->nullable()->constrained('need_groups')->nullOnDelete();
            $t->foreignId('supporter_id')->nullable()->constrained('supporters')->nullOnDelete();
            $t->foreignId('pledge_id')->nullable()->constrained('pledges')->nullOnDelete();
            $t->decimal('amount', 18, 0);
            $t->string('way', 16)->nullable();
            $t->foreignId('gateway_id')->nullable()->constrained('gateways')->nullOnDelete();
            $t->string('ref')->nullable();
            $t->string('card_last4', 4)->nullable();
            $t->string('status', 32)->default('pending');
            $t->timestamp('paid_at')->nullable();
            $t->foreignId('registered_by')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $t->boolean('manual')->default(false);
            $t->string('receipt_path')->nullable();
            $t->text('description')->nullable();
            $t->text('finance_note')->nullable();
            $t->boolean('recurring')->default(false);
            $t->timestamp('reconciled_at')->nullable();
            $t->foreignId('reconciled_by')->nullable()->constrained('users')->nullOnDelete();
            $t->jsonb('meta')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['gateway_id', 'ref']);
            $t->index(['request_id', 'paid_at']);
            $t->index(['campaign_id', 'paid_at']);
            $t->index(['donor_id', 'paid_at']);
        });

        Schema::create('allocations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('transaction_id')->constrained('transactions')->cascadeOnDelete();
            $t->foreignId('request_id')->nullable()->constrained('requests')->nullOnDelete();
            $t->foreignId('campaign_id')->nullable()->constrained('campaigns')->nullOnDelete();
            $t->boolean('fund')->default(false);
            $t->decimal('amount', 18, 0);
            $t->string('rule', 32)->default('direct');
            $t->timestamp('created_at')->useCurrent();
            $t->index('request_id');
            $t->index('campaign_id');
        });

        Schema::create('ledger_entries', function (Blueprint $t) {
            $t->id();
            $t->foreignId('account_id')->constrained('accounts');
            $t->foreignId('transaction_id')->nullable()->constrained('transactions')->nullOnDelete();
            $t->unsignedBigInteger('payout_id')->nullable();
            $t->unsignedBigInteger('fund_entry_id')->nullable();
            $t->string('direction', 8);
            $t->decimal('amount', 18, 0);
            $t->decimal('balance_after', 18, 0);
            $t->timestamp('created_at')->useCurrent();
        });

        Schema::create('payouts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('request_id')->constrained('requests')->cascadeOnDelete();
            $t->foreignId('needy_id')->constrained('needies')->cascadeOnDelete();
            $t->decimal('amount', 18, 0);
            $t->timestamp('paid_at')->nullable();
            $t->string('recipient_kind', 32);
            $t->string('recipient_name');
            $t->string('way', 16)->nullable();
            $t->string('ref')->nullable();
            $t->string('doc_path')->nullable();
            $t->string('delivery_doc_path')->nullable();
            $t->foreignId('by_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('fund_categories', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->unsignedInteger('order')->default(0);
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('fund_entries', function (Blueprint $t) {
            $t->id();
            $t->string('direction', 8);
            $t->string('title');
            $t->string('source')->nullable();
            $t->foreignId('category_id')->nullable()->constrained('fund_categories')->nullOnDelete();
            $t->decimal('amount', 18, 0);
            $t->timestamp('happened_at')->nullable();
            $t->string('ref')->nullable();
            $t->string('doc_path')->nullable();
            $t->foreignId('approver_id')->nullable()->constrained('users')->nullOnDelete();
            $t->text('description')->nullable();
            $t->foreignId('by_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('recurring_plans', function (Blueprint $t) {
            $t->id();
            $t->foreignId('donor_id')->constrained('donors')->cascadeOnDelete();
            $t->string('target_type');
            $t->unsignedBigInteger('target_id');
            $t->decimal('amount', 18, 0);
            $t->unsignedTinyInteger('day');
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('audits', function (Blueprint $t) {
            $t->id();
            $t->string('period_title');
            $t->string('auditor')->nullable();
            $t->timestamp('published_at')->nullable();
            $t->string('opinion')->nullable();
            $t->text('summary')->nullable();
            $t->string('pdf_path')->nullable();
            $t->timestamps();
        });

        Schema::create('licenses', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('issuer')->nullable();
            $t->string('number')->nullable();
            $t->string('doc_path')->nullable();
            $t->unsignedInteger('order')->default(0);
            $t->timestamps();
        });

        Schema::create('discrepancy_reports', function (Blueprint $t) {
            $t->id();
            $t->string('reporter_phone')->nullable();
            $t->foreignId('reporter_donor_id')->nullable()->constrained('donors')->nullOnDelete();
            $t->foreignId('transaction_id')->nullable()->constrained('transactions')->nullOnDelete();
            $t->foreignId('request_id')->nullable()->constrained('requests')->nullOnDelete();
            $t->text('body');
            $t->string('state', 16)->default('open');
            $t->timestamp('due_at')->nullable();
            $t->text('answer')->nullable();
            $t->foreignId('answered_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('answered_at')->nullable();
            $t->timestamps();
        });

        Schema::create('ticket_categories', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->unsignedInteger('sla_minutes')->default(1440);
            $t->unsignedInteger('order')->default(0);
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('tickets', function (Blueprint $t) {
            $t->id();
            $t->string('code')->unique();
            $t->string('subject');
            $t->string('from_type', 16);
            $t->unsignedBigInteger('from_id');
            $t->foreignId('category_id')->nullable()->constrained('ticket_categories')->nullOnDelete();
            $t->string('priority', 16)->default('normal');
            $t->string('state', 16)->default('open');
            $t->foreignId('assignee_id')->nullable()->constrained('users')->nullOnDelete();
            $t->nullableMorphs('related');
            $t->timestamp('sla_due_at')->nullable();
            $t->timestamp('first_response_at')->nullable();
            $t->string('closed_result')->nullable();
            $t->text('closed_note')->nullable();
            $t->foreignId('closed_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('closed_at')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['state', 'sla_due_at']);
        });

        Schema::create('ticket_messages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('ticket_id')->constrained('tickets')->cascadeOnDelete();
            $t->string('author_type', 16);
            $t->unsignedBigInteger('author_id');
            $t->text('body');
            $t->string('file_path')->nullable();
            $t->boolean('internal')->default(false);
            $t->boolean('sms_notified')->default(false);
            $t->timestamp('created_at')->useCurrent();
        });

        Schema::create('ticket_referrals', function (Blueprint $t) {
            $t->id();
            $t->foreignId('ticket_id')->constrained('tickets')->cascadeOnDelete();
            $t->foreignId('from_id')->constrained('users');
            $t->foreignId('to_id')->constrained('users');
            $t->string('urgency')->nullable();
            $t->text('note')->nullable();
            $t->timestamp('created_at')->useCurrent();
        });

        Schema::create('quick_reply_groups', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->unsignedInteger('order')->default(0);
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('quick_replies', function (Blueprint $t) {
            $t->id();
            $t->foreignId('group_id')->constrained('quick_reply_groups')->cascadeOnDelete();
            $t->text('text');
            $t->unsignedInteger('order')->default(0);
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('broadcasts', function (Blueprint $t) {
            $t->id();
            $t->string('mode', 16);
            $t->unsignedBigInteger('subject_id')->nullable();
            $t->string('title');
            $t->text('body');
            $t->string('audience_key');
            $t->jsonb('audience_params')->nullable();
            $t->jsonb('channels')->nullable();
            $t->string('schedule', 16)->default('now');
            $t->timestamp('scheduled_at')->nullable();
            $t->unsignedInteger('total')->default(0);
            $t->unsignedInteger('sent')->default(0);
            $t->unsignedInteger('delivered')->default(0);
            $t->unsignedInteger('failed')->default(0);
            $t->unsignedInteger('opened')->default(0);
            $t->string('state', 16)->default('scheduled');
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('broadcast_recipients', function (Blueprint $t) {
            $t->id();
            $t->foreignId('broadcast_id')->constrained('broadcasts')->cascadeOnDelete();
            $t->foreignId('donor_id')->nullable()->constrained('donors')->nullOnDelete();
            $t->string('phone', 20)->nullable();
            $t->string('channel', 16);
            $t->string('state', 16)->default('queued');
            $t->timestamp('sent_at')->nullable();
            $t->timestamp('delivered_at')->nullable();
            $t->timestamp('opened_at')->nullable();
            $t->text('error')->nullable();
            $t->timestamps();
            $t->index(['broadcast_id', 'state']);
        });

        Schema::create('broadcast_templates', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('title');
            $t->text('body');
            $t->jsonb('channels')->nullable();
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('sms_event_templates', function (Blueprint $t) {
            $t->id();
            $t->string('event_key');
            $t->string('to_side', 16);
            $t->text('text');
            $t->boolean('active')->default(true);
            $t->unsignedInteger('order')->default(0);
            $t->timestamps();
        });

        Schema::create('sms_quick_templates', function (Blueprint $t) {
            $t->id();
            $t->string('group_key');
            $t->text('text');
            $t->unsignedInteger('order')->default(0);
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('sms_log', function (Blueprint $t) {
            $t->id();
            $t->string('to_name')->nullable();
            $t->string('phone', 20);
            $t->string('side', 16)->nullable();
            $t->string('kind', 16)->nullable();
            $t->string('source')->nullable();
            $t->nullableMorphs('subject');
            $t->text('text')->nullable();
            $t->unsignedInteger('parts')->default(1);
            $t->decimal('cost', 18, 0)->default(0);
            $t->string('state', 16)->default('queued');
            $t->timestamp('held_until')->nullable();
            $t->string('provider')->nullable();
            $t->string('template')->nullable();
            $t->jsonb('params')->nullable();
            $t->jsonb('request_payload')->nullable();
            $t->boolean('is_sandbox')->default(false);
            $t->string('provider_id')->nullable();
            $t->unsignedInteger('http_status')->nullable();
            $t->text('error')->nullable();
            $t->foreignId('sent_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('sent_at')->nullable();
            $t->timestamps();
            $t->index(['phone', 'sent_at']);
        });

        Schema::create('posts', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('category', 32);
            $t->string('state', 16)->default('draft');
            $t->timestamp('published_at')->nullable();
            $t->string('cover_path')->nullable();
            $t->text('excerpt')->nullable();
            $t->longText('body')->nullable();
            $t->jsonb('tags')->nullable();
            $t->foreignId('request_id')->nullable()->constrained('requests')->nullOnDelete();
            $t->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $t->unsignedBigInteger('views')->default(0);
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('pages', function (Blueprint $t) {
            $t->id();
            $t->string('key')->unique();
            $t->string('name');
            $t->string('file')->nullable();
            $t->boolean('active')->default(true);
            $t->string('slug')->nullable();
            $t->string('title')->nullable();
            $t->text('description')->nullable();
            $t->string('keywords')->nullable();
            $t->string('h1')->nullable();
            $t->string('sub')->nullable();
            $t->string('cta')->nullable();
            $t->string('cta_link')->nullable();
            $t->boolean('noindex')->default(false);
            $t->boolean('in_sitemap')->default(true);
            $t->timestamps();
        });

        Schema::create('page_texts', function (Blueprint $t) {
            $t->id();
            $t->string('page_key');
            $t->string('field_key');
            $t->string('label');
            $t->string('type', 16)->default('text');
            $t->text('value')->nullable();
            $t->timestamps();
            $t->unique(['page_key', 'field_key']);
        });

        Schema::create('newsletter_subscribers', function (Blueprint $t) {
            $t->id();
            $t->string('email')->unique();
            $t->timestamp('created_at')->useCurrent();
            $t->timestamp('unsubscribed_at')->nullable();
        });

        Schema::create('case_events', function (Blueprint $t) {
            $t->id();
            $t->morphs('subject');
            $t->string('action_key');
            $t->foreignId('reason_id')->nullable()->constrained('reasons')->nullOnDelete();
            $t->string('reason_text')->nullable();
            $t->text('description')->nullable();
            $t->string('actor_type', 16)->default('staff');
            $t->unsignedBigInteger('actor_id')->nullable();
            $t->string('actor_name')->nullable();
            $t->string('actor_role')->nullable();
            $t->string('ip', 45)->nullable();
            $t->text('user_agent')->nullable();
            $t->string('source')->nullable();
            $t->jsonb('before')->nullable();
            $t->jsonb('after')->nullable();
            $t->jsonb('payload')->nullable();
            $t->timestamp('created_at')->useCurrent();
            $t->index(['action_key', 'created_at']);
        });

        Schema::create('activity_log', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('role')->nullable();
            $t->string('ip', 45)->nullable();
            $t->string('category')->nullable();
            $t->string('subject_type')->nullable();
            $t->unsignedBigInteger('subject_id')->nullable();
            $t->text('description');
            $t->timestamp('created_at')->useCurrent();
        });

        Schema::create('notifications', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->string('type');
            $t->morphs('notifiable');
            $t->text('data');
            $t->string('category')->nullable();
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
        });

        // Append-only triggers (PostgreSQL)
        if (DB::getDriverName() === 'pgsql') {
            DB::unprepared(<<<'SQL'
CREATE OR REPLACE FUNCTION dy_forbid_mutation() RETURNS trigger AS $$
BEGIN
  RAISE EXCEPTION 'append-only table: UPDATE/DELETE forbidden on %', TG_TABLE_NAME;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER case_events_append_only
BEFORE UPDATE OR DELETE ON case_events
FOR EACH ROW EXECUTE FUNCTION dy_forbid_mutation();

CREATE TRIGGER activity_log_append_only
BEFORE UPDATE OR DELETE ON activity_log
FOR EACH ROW EXECUTE FUNCTION dy_forbid_mutation();

CREATE TRIGGER ledger_entries_append_only
BEFORE UPDATE OR DELETE ON ledger_entries
FOR EACH ROW EXECUTE FUNCTION dy_forbid_mutation();

CREATE EXTENSION IF NOT EXISTS pg_trgm;
CREATE INDEX needies_name_trgm ON needies USING GIN (name gin_trgm_ops);
CREATE INDEX needies_code_trgm ON needies USING GIN (code gin_trgm_ops);
CREATE INDEX requests_title_trgm ON requests USING GIN (title gin_trgm_ops);
CREATE INDEX supporters_name_trgm ON supporters USING GIN (name gin_trgm_ops);
SQL);
        }
    }

    public function down(): void
    {
        $tables = [
            'notifications', 'activity_log', 'case_events', 'newsletter_subscribers', 'page_texts', 'pages', 'posts',
            'sms_log', 'sms_quick_templates', 'sms_event_templates', 'broadcast_templates', 'broadcast_recipients', 'broadcasts',
            'quick_replies', 'quick_reply_groups', 'ticket_referrals', 'ticket_messages', 'tickets', 'ticket_categories',
            'discrepancy_reports', 'licenses', 'audits', 'recurring_plans', 'fund_entries', 'fund_categories', 'payouts',
            'ledger_entries', 'allocations', 'transactions', 'gateways', 'accounts',
            'campaign_faqs', 'campaign_updates', 'campaign_supporters', 'campaign_cases',
            'supporter_publications', 'supporter_option_lists', 'donor_calls', 'handovers', 'transfers',
            'support_followups', 'support_withdrawals', 'pledges', 'supports', 'donor_attachments', 'donor_interests', 'donors',
            'queue_moves', 'saved_searches', 'notes', 'staff_message_recipients', 'staff_messages', 'task_assignees', 'tasks',
            'referrals', 'keepers', 'doc_request_items', 'doc_requests', 'visits',
            'household_facts', 'request_updates', 'request_faqs', 'request_costs', 'request_docs', 'request_media',
            'requests', 'campaigns', 'supporters', 'needies', 'withdraw_options', 'menus', 'form_fields', 'need_group_forms',
            'need_groups', 'reasons', 'settings_history', 'settings', 'password_resets_approvals', 'staff_role_meta',
            'otp_codes', 'sessions', 'password_reset_tokens', 'users',
        ];
        foreach ($tables as $table) {
            Schema::dropIfExists($table);
        }
    }
};
'''


def model(name: str, table: str, fillable: list[str], casts: dict[str, str] | None = None, soft=True, morph=None) -> str:
    fill = ",\n        ".join(f"'{f}'" for f in fillable)
    cast_block = ""
    if casts:
        lines = ",\n        ".join(f"'{k}' => '{v}'" for k, v in casts.items())
        cast_block = f"""
    protected function casts(): array
    {{
        return [
            {lines},
        ];
    }}
"""
    soft_use = "use SoftDeletes;\n" if soft else ""
    soft_import = "use Illuminate\\Database\\Eloquent\\SoftDeletes;\n" if soft else ""
    morph_const = f"\n    public const MORPH = '{morph}';\n" if morph else ""
    return f"""<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Factories\\HasFactory;
use Illuminate\\Database\\Eloquent\\Model;
{soft_import}
class {name} extends Model
{{
    use HasFactory;
    {soft_use}{morph_const}
    protected $table = '{table}';

    protected $guarded = [];
{cast_block}}}
"""


def main() -> None:
    for name, cases in ENUMS.items():
        write(f"app/Enums/{name}.php", enum_php(name, cases))

    write("database/migrations/2026_01_01_010000_create_dasteyari_schema.php", MIGRATION)

    # Core models (guarded for speed; relationships added in dedicated files below)
    models = [
        ("Setting", "settings", False),
        ("SettingHistory", "settings_history", False),
        ("Reason", "reasons", True),
        ("NeedGroup", "need_groups", True),
        ("NeedGroupForm", "need_group_forms", False),
        ("FormField", "form_fields", False),
        ("Menu", "menus", False),
        ("WithdrawOption", "withdraw_options", False),
        ("Needy", "needies", True),
        ("CaseRequest", "requests", True),
        ("RequestMedia", "request_media", False),
        ("RequestDoc", "request_docs", False),
        ("RequestCost", "request_costs", False),
        ("RequestFaq", "request_faqs", False),
        ("RequestUpdate", "request_updates", False),
        ("HouseholdFact", "household_facts", False),
        ("Visit", "visits", False),
        ("DocRequest", "doc_requests", False),
        ("DocRequestItem", "doc_request_items", False),
        ("Keeper", "keepers", False),
        ("Referral", "referrals", False),
        ("Task", "tasks", True),
        ("StaffMessage", "staff_messages", False),
        ("Note", "notes", False),
        ("SavedSearch", "saved_searches", False),
        ("QueueMove", "queue_moves", False),
        ("Donor", "donors", True),
        ("DonorAttachment", "donor_attachments", False),
        ("Support", "supports", True),
        ("Pledge", "pledges", False),
        ("SupportWithdrawal", "support_withdrawals", False),
        ("SupportFollowup", "support_followups", False),
        ("Transfer", "transfers", False),
        ("Handover", "handovers", False),
        ("DonorCall", "donor_calls", False),
        ("Supporter", "supporters", True),
        ("SupporterOptionList", "supporter_option_lists", False),
        ("SupporterPublication", "supporter_publications", False),
        ("Campaign", "campaigns", True),
        ("CampaignCase", "campaign_cases", False),
        ("CampaignUpdate", "campaign_updates", False),
        ("CampaignFaq", "campaign_faqs", False),
        ("Account", "accounts", False),
        ("Gateway", "gateways", False),
        ("Transaction", "transactions", True),
        ("Allocation", "allocations", False),
        ("LedgerEntry", "ledger_entries", False),
        ("Payout", "payouts", True),
        ("FundCategory", "fund_categories", False),
        ("FundEntry", "fund_entries", True),
        ("RecurringPlan", "recurring_plans", False),
        ("Audit", "audits", False),
        ("License", "licenses", False),
        ("DiscrepancyReport", "discrepancy_reports", False),
        ("TicketCategory", "ticket_categories", False),
        ("Ticket", "tickets", True),
        ("TicketMessage", "ticket_messages", False),
        ("TicketReferral", "ticket_referrals", False),
        ("QuickReplyGroup", "quick_reply_groups", False),
        ("QuickReply", "quick_replies", False),
        ("Broadcast", "broadcasts", True),
        ("BroadcastRecipient", "broadcast_recipients", False),
        ("BroadcastTemplate", "broadcast_templates", False),
        ("SmsEventTemplate", "sms_event_templates", False),
        ("SmsQuickTemplate", "sms_quick_templates", False),
        ("SmsLog", "sms_log", False),
        ("Post", "posts", True),
        ("Page", "pages", False),
        ("PageText", "page_texts", False),
        ("NewsletterSubscriber", "newsletter_subscribers", False),
        ("CaseEvent", "case_events", False),
        ("ActivityLog", "activity_log", False),
        ("OtpCode", "otp_codes", False),
    ]
    for name, table, soft in models:
        write(f"app/Models/{name}.php", model(name, table, [], soft=soft))

    # Setting helpers
    write(
        "app/Models/Setting.php",
        """
        <?php

        namespace App\\Models;

        use Illuminate\\Database\\Eloquent\\Model;
        use Illuminate\\Support\\Facades\\Cache;

        class Setting extends Model
        {
            public $timestamps = false;
            protected $primaryKey = 'key';
            public $incrementing = false;
            protected $keyType = 'string';
            protected $guarded = [];

            protected function casts(): array
            {
                return ['value' => 'array', 'updated_at' => 'datetime'];
            }

            public static function getValue(string $key, mixed $default = null): mixed
            {
                return Cache::remember("setting:$key", 60, function () use ($key, $default) {
                    $row = static::query()->find($key);
                    if (! $row) {
                        return $default;
                    }
                    $v = $row->value;

                    return is_array($v) && array_key_exists('v', $v) && count($v) === 1 ? $v['v'] : ($v ?? $default);
                });
            }

            public static function putValue(string $key, mixed $value, ?int $by = null): void
            {
                $old = static::query()->find($key);
                $stored = is_array($value) ? $value : ['v' => $value];
                static::query()->updateOrCreate(['key' => $key], [
                    'value' => $stored,
                    'updated_by' => $by,
                    'updated_at' => now(),
                ]);
                SettingHistory::query()->create([
                    'key' => $key,
                    'old_value' => $old?->value,
                    'new_value' => $stored,
                    'by_id' => $by,
                    'created_at' => now(),
                ]);
                Cache::forget("setting:$key");
            }
        }
        """,
    )

    print("schema generation done")


if __name__ == "__main__":
    main()
