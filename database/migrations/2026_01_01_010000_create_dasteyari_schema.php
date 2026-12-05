<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $json = DB::getDriverName() === 'pgsql' ? 'jsonb' : 'json';

        // Replace default users with kind-based schema
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');

        Schema::create('users', function (Blueprint $t) use ($json) {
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
            $t->{$json}('meta')->nullable();
            $t->rememberToken();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['phone', 'kind']);
        });

        Schema::create('password_reset_tokens', function (Blueprint $t) use ($json) {
            $t->string('email')->primary();
            $t->string('token');
            $t->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $t) use ($json) {
            $t->string('id')->primary();
            $t->foreignId('user_id')->nullable()->index();
            $t->string('ip_address', 45)->nullable();
            $t->text('user_agent')->nullable();
            $t->longText('payload');
            $t->integer('last_activity')->index();
        });

        Schema::create('otp_codes', function (Blueprint $t) use ($json) {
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

        Schema::create('staff_role_meta', function (Blueprint $t) use ($json) {
            $t->unsignedBigInteger('role_id')->primary();
            $t->string('cases_scope', 8)->default('own');
            $t->boolean('locked')->default(false);
        });

        Schema::create('password_resets_approvals', function (Blueprint $t) use ($json) {
            $t->id();
            $t->foreignId('user_id')->constrained('users');
            $t->foreignId('approved_by')->constrained('users');
            $t->timestamp('created_at')->useCurrent();
        });

        Schema::create('settings', function (Blueprint $t) use ($json) {
            $t->string('key')->primary();
            $t->{$json}('value')->nullable();
            $t->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('updated_at')->nullable();
        });

        Schema::create('settings_history', function (Blueprint $t) use ($json) {
            $t->id();
            $t->string('key');
            $t->{$json}('old_value')->nullable();
            $t->{$json}('new_value')->nullable();
            $t->foreignId('by_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('created_at')->useCurrent();
        });

        Schema::create('reasons', function (Blueprint $t) use ($json) {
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

        Schema::create('need_groups', function (Blueprint $t) use ($json) {
            $t->id();
            $t->string('key')->unique();
            $t->string('title');
            $t->string('icon')->nullable();
            $t->text('description')->nullable();
            $t->unsignedInteger('order')->default(0);
            $t->boolean('active')->default(true);
            $t->{$json}('plans')->nullable();
            $t->{$json}('presets')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('need_group_forms', function (Blueprint $t) use ($json) {
            $t->id();
            $t->foreignId('need_group_id')->constrained('need_groups')->cascadeOnDelete();
            $t->text('note')->nullable();
            $t->timestamps();
        });

        Schema::create('form_fields', function (Blueprint $t) use ($json) {
            $t->id();
            $t->foreignId('need_group_id')->constrained('need_groups')->cascadeOnDelete();
            $t->string('section', 16); // question|doc
            $t->string('key');
            $t->string('label');
            $t->string('type', 32);
            $t->boolean('required')->default(false);
            $t->string('hint')->nullable();
            $t->string('unit')->nullable();
            $t->{$json}('options')->nullable();
            $t->unsignedInteger('max_files')->nullable();
            $t->unsignedInteger('order')->default(0);
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('menus', function (Blueprint $t) use ($json) {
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

        Schema::create('withdraw_options', function (Blueprint $t) use ($json) {
            $t->id();
            $t->string('label');
            $t->string('follow_up')->nullable();
            $t->unsignedInteger('order')->default(0);
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('needies', function (Blueprint $t) use ($json) {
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
            $t->{$json}('meta')->nullable();
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('supporters', function (Blueprint $t) use ($json) {
            $t->id();
            $t->string('name');
            $t->string('handle')->nullable();
            $t->string('phone', 20)->nullable();
            $t->unsignedBigInteger('reach')->default(0);
            $t->string('photo_path')->nullable();
            $t->string('coop_type')->nullable();
            $t->{$json}('platforms')->nullable();
            $t->text('public_bio')->nullable();
            $t->text('internal_note')->nullable();
            $t->string('coop_model')->nullable();
            $t->{$json}('interest_groups')->nullable();
            $t->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('mou_validity', 16)->nullable();
            $t->string('mou_path')->nullable();
            $t->timestamp('mou_expires_at')->nullable();
            $t->string('ref_code')->unique();
            $t->string('state', 16)->default('active');
            $t->{$json}('permissions')->nullable();
            $t->timestamp('last_activity_at')->nullable();
            $t->foreignId('ended_reason_id')->nullable()->constrained('reasons')->nullOnDelete();
            $t->string('ended_reason_text')->nullable();
            $t->text('ended_description')->nullable();
            $t->foreignId('ended_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('ended_at')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('campaigns', function (Blueprint $t) use ($json) {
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
            $t->{$json}('target_groups')->nullable();
            $t->{$json}('channels')->nullable();
            $t->text('sms_invite_text')->nullable();
            $t->string('remainder_dest')->nullable();
            $t->timestamp('closed_at')->nullable();
            $t->{$json}('meta')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('requests', function (Blueprint $t) use ($json) {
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
            $t->{$json}('visibility')->nullable();
            $t->{$json}('answers')->nullable();
            $t->{$json}('meta')->nullable();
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
            'request_media' => function (Blueprint $t) use ($json) {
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
            'request_docs' => function (Blueprint $t) use ($json) {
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
            'request_costs' => function (Blueprint $t) use ($json) {
                $t->id();
                $t->foreignId('request_id')->constrained('requests')->cascadeOnDelete();
                $t->string('title');
                $t->decimal('amount', 18, 0);
                $t->unsignedInteger('order')->default(0);
                $t->timestamps();
            },
            'request_faqs' => function (Blueprint $t) use ($json) {
                $t->id();
                $t->foreignId('request_id')->constrained('requests')->cascadeOnDelete();
                $t->string('question');
                $t->text('answer');
                $t->unsignedInteger('order')->default(0);
                $t->timestamps();
            },
            'request_updates' => function (Blueprint $t) use ($json) {
                $t->id();
                $t->foreignId('request_id')->constrained('requests')->cascadeOnDelete();
                $t->string('title');
                $t->text('body');
                $t->timestamp('published_at')->nullable();
                $t->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
                $t->timestamps();
            },
            'household_facts' => function (Blueprint $t) use ($json) {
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

        Schema::create('visits', function (Blueprint $t) use ($json) {
            $t->id();
            $t->foreignId('request_id')->constrained('requests')->cascadeOnDelete();
            $t->foreignId('officer_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('visited_at')->nullable();
            $t->string('place')->nullable();
            $t->text('report')->nullable();
            $t->decimal('amount_suggested', 18, 0)->nullable();
            $t->string('priority_suggested')->nullable();
            $t->string('result')->nullable();
            $t->{$json}('photos')->nullable();
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('doc_requests', function (Blueprint $t) use ($json) {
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

        Schema::create('doc_request_items', function (Blueprint $t) use ($json) {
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

        Schema::create('keepers', function (Blueprint $t) use ($json) {
            $t->id();
            $t->morphs('subject');
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('assigned_at')->nullable();
            $t->foreignId('removed_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('removed_at')->nullable();
            $t->timestamps();
        });

        Schema::create('referrals', function (Blueprint $t) use ($json) {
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

        Schema::create('tasks', function (Blueprint $t) use ($json) {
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

        Schema::create('task_assignees', function (Blueprint $t) use ($json) {
            $t->foreignId('task_id')->constrained('tasks')->cascadeOnDelete();
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->primary(['task_id', 'user_id']);
        });

        Schema::create('staff_messages', function (Blueprint $t) use ($json) {
            $t->id();
            $t->foreignId('from_id')->constrained('users');
            $t->string('level', 16)->default('info');
            $t->string('subject')->nullable();
            $t->text('body');
            $t->boolean('broadcast')->default(false);
            $t->timestamp('created_at')->useCurrent();
        });

        Schema::create('staff_message_recipients', function (Blueprint $t) use ($json) {
            $t->foreignId('message_id')->constrained('staff_messages')->cascadeOnDelete();
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->timestamp('read_at')->nullable();
            $t->primary(['message_id', 'user_id']);
        });

        Schema::create('notes', function (Blueprint $t) use ($json) {
            $t->id();
            $t->morphs('subject');
            $t->foreignId('author_id')->constrained('users');
            $t->text('body');
            $t->string('audience', 16)->default('internal');
            $t->timestamp('created_at')->useCurrent();
        });

        Schema::create('saved_searches', function (Blueprint $t) use ($json) {
            $t->id();
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->string('screen');
            $t->string('name');
            $t->{$json}('query')->nullable();
            $t->timestamps();
        });

        Schema::create('queue_moves', function (Blueprint $t) use ($json) {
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

        Schema::create('donors', function (Blueprint $t) use ($json) {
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
            $t->{$json}('close_rule')->nullable();
            $t->{$json}('notify')->nullable();
            $t->timestamp('joined_at')->nullable();
            $t->{$json}('meta')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('donor_interests', function (Blueprint $t) use ($json) {
            $t->foreignId('donor_id')->constrained('donors')->cascadeOnDelete();
            $t->foreignId('need_group_id')->constrained('need_groups')->cascadeOnDelete();
            $t->primary(['donor_id', 'need_group_id']);
        });

        Schema::create('donor_attachments', function (Blueprint $t) use ($json) {
            $t->id();
            $t->foreignId('donor_id')->constrained('donors')->cascadeOnDelete();
            $t->string('title');
            $t->string('path');
            $t->text('note')->nullable();
            $t->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('supports', function (Blueprint $t) use ($json) {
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

        Schema::create('pledges', function (Blueprint $t) use ($json) {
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

        Schema::create('support_withdrawals', function (Blueprint $t) use ($json) {
            $t->id();
            $t->foreignId('support_id')->constrained('supports')->cascadeOnDelete();
            $t->foreignId('donor_id')->constrained('donors')->cascadeOnDelete();
            $t->foreignId('reason_option_id')->nullable()->constrained('withdraw_options')->nullOnDelete();
            $t->string('reason_text')->nullable();
            $t->text('note')->nullable();
            $t->{$json}('offered_alternatives')->nullable();
            $t->string('chosen_alternative')->nullable();
            $t->string('state', 16)->default('pending');
            $t->foreignId('decided_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('decided_at')->nullable();
            $t->timestamps();
        });

        Schema::create('support_followups', function (Blueprint $t) use ($json) {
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

        Schema::create('transfers', function (Blueprint $t) use ($json) {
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

        Schema::create('handovers', function (Blueprint $t) use ($json) {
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

        Schema::create('donor_calls', function (Blueprint $t) use ($json) {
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

        Schema::create('supporter_option_lists', function (Blueprint $t) use ($json) {
            $t->id();
            $t->string('list');
            $t->string('label');
            $t->unsignedInteger('order')->default(0);
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('supporter_publications', function (Blueprint $t) use ($json) {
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

        Schema::create('campaign_cases', function (Blueprint $t) use ($json) {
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

        Schema::create('campaign_supporters', function (Blueprint $t) use ($json) {
            $t->foreignId('campaign_id')->constrained('campaigns')->cascadeOnDelete();
            $t->foreignId('supporter_id')->constrained('supporters')->cascadeOnDelete();
            $t->foreignId('added_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('added_at')->nullable();
            $t->primary(['campaign_id', 'supporter_id']);
        });

        Schema::create('campaign_updates', function (Blueprint $t) use ($json) {
            $t->id();
            $t->foreignId('campaign_id')->constrained('campaigns')->cascadeOnDelete();
            $t->string('title');
            $t->text('text');
            $t->timestamp('published_at')->nullable();
            $t->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('campaign_faqs', function (Blueprint $t) use ($json) {
            $t->id();
            $t->foreignId('campaign_id')->constrained('campaigns')->cascadeOnDelete();
            $t->string('question');
            $t->text('answer');
            $t->unsignedInteger('order')->default(0);
            $t->timestamps();
        });

        Schema::create('accounts', function (Blueprint $t) use ($json) {
            $t->id();
            $t->string('key')->unique();
            $t->string('title');
            $t->string('bank')->nullable();
            $t->string('iban_masked')->nullable();
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('gateways', function (Blueprint $t) use ($json) {
            $t->id();
            $t->string('key')->unique();
            $t->string('title');
            $t->boolean('active')->default(false);
            $t->text('config')->nullable(); // encrypted json
            $t->timestamps();
        });

        Schema::create('transactions', function (Blueprint $t) use ($json) {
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
            $t->{$json}('meta')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['gateway_id', 'ref']);
            $t->index(['request_id', 'paid_at']);
            $t->index(['campaign_id', 'paid_at']);
            $t->index(['donor_id', 'paid_at']);
        });

        Schema::create('allocations', function (Blueprint $t) use ($json) {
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

        Schema::create('ledger_entries', function (Blueprint $t) use ($json) {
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

        Schema::create('payouts', function (Blueprint $t) use ($json) {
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

        Schema::create('fund_categories', function (Blueprint $t) use ($json) {
            $t->id();
            $t->string('title');
            $t->unsignedInteger('order')->default(0);
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('fund_entries', function (Blueprint $t) use ($json) {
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

        Schema::create('recurring_plans', function (Blueprint $t) use ($json) {
            $t->id();
            $t->foreignId('donor_id')->constrained('donors')->cascadeOnDelete();
            $t->string('target_type');
            $t->unsignedBigInteger('target_id');
            $t->decimal('amount', 18, 0);
            $t->unsignedTinyInteger('day');
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('audits', function (Blueprint $t) use ($json) {
            $t->id();
            $t->string('period_title');
            $t->string('auditor')->nullable();
            $t->timestamp('published_at')->nullable();
            $t->string('opinion')->nullable();
            $t->text('summary')->nullable();
            $t->string('pdf_path')->nullable();
            $t->timestamps();
        });

        Schema::create('licenses', function (Blueprint $t) use ($json) {
            $t->id();
            $t->string('title');
            $t->string('issuer')->nullable();
            $t->string('number')->nullable();
            $t->string('doc_path')->nullable();
            $t->unsignedInteger('order')->default(0);
            $t->timestamps();
        });

        Schema::create('discrepancy_reports', function (Blueprint $t) use ($json) {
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

        Schema::create('ticket_categories', function (Blueprint $t) use ($json) {
            $t->id();
            $t->string('title');
            $t->unsignedInteger('sla_minutes')->default(1440);
            $t->unsignedInteger('order')->default(0);
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('tickets', function (Blueprint $t) use ($json) {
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

        Schema::create('ticket_messages', function (Blueprint $t) use ($json) {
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

        Schema::create('ticket_referrals', function (Blueprint $t) use ($json) {
            $t->id();
            $t->foreignId('ticket_id')->constrained('tickets')->cascadeOnDelete();
            $t->foreignId('from_id')->constrained('users');
            $t->foreignId('to_id')->constrained('users');
            $t->string('urgency')->nullable();
            $t->text('note')->nullable();
            $t->timestamp('created_at')->useCurrent();
        });

        Schema::create('quick_reply_groups', function (Blueprint $t) use ($json) {
            $t->id();
            $t->string('title');
            $t->unsignedInteger('order')->default(0);
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('quick_replies', function (Blueprint $t) use ($json) {
            $t->id();
            $t->foreignId('group_id')->constrained('quick_reply_groups')->cascadeOnDelete();
            $t->text('text');
            $t->unsignedInteger('order')->default(0);
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('broadcasts', function (Blueprint $t) use ($json) {
            $t->id();
            $t->string('mode', 16);
            $t->unsignedBigInteger('subject_id')->nullable();
            $t->string('title');
            $t->text('body');
            $t->string('audience_key');
            $t->{$json}('audience_params')->nullable();
            $t->{$json}('channels')->nullable();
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

        Schema::create('broadcast_recipients', function (Blueprint $t) use ($json) {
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

        Schema::create('broadcast_templates', function (Blueprint $t) use ($json) {
            $t->id();
            $t->string('name');
            $t->string('title');
            $t->text('body');
            $t->{$json}('channels')->nullable();
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('sms_event_templates', function (Blueprint $t) use ($json) {
            $t->id();
            $t->string('event_key');
            $t->string('to_side', 16);
            $t->text('text');
            $t->boolean('active')->default(true);
            $t->unsignedInteger('order')->default(0);
            $t->timestamps();
        });

        Schema::create('sms_quick_templates', function (Blueprint $t) use ($json) {
            $t->id();
            $t->string('group_key');
            $t->text('text');
            $t->unsignedInteger('order')->default(0);
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('sms_log', function (Blueprint $t) use ($json) {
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
            $t->{$json}('params')->nullable();
            $t->{$json}('request_payload')->nullable();
            $t->boolean('is_sandbox')->default(false);
            $t->string('provider_id')->nullable();
            $t->unsignedInteger('http_status')->nullable();
            $t->text('error')->nullable();
            $t->foreignId('sent_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('sent_at')->nullable();
            $t->timestamps();
            $t->index(['phone', 'sent_at']);
        });

        Schema::create('posts', function (Blueprint $t) use ($json) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('category', 32);
            $t->string('state', 16)->default('draft');
            $t->timestamp('published_at')->nullable();
            $t->string('cover_path')->nullable();
            $t->text('excerpt')->nullable();
            $t->longText('body')->nullable();
            $t->{$json}('tags')->nullable();
            $t->foreignId('request_id')->nullable()->constrained('requests')->nullOnDelete();
            $t->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $t->unsignedBigInteger('views')->default(0);
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('pages', function (Blueprint $t) use ($json) {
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

        Schema::create('page_texts', function (Blueprint $t) use ($json) {
            $t->id();
            $t->string('page_key');
            $t->string('field_key');
            $t->string('label');
            $t->string('type', 16)->default('text');
            $t->text('value')->nullable();
            $t->timestamps();
            $t->unique(['page_key', 'field_key']);
        });

        Schema::create('newsletter_subscribers', function (Blueprint $t) use ($json) {
            $t->id();
            $t->string('email')->unique();
            $t->timestamp('created_at')->useCurrent();
            $t->timestamp('unsubscribed_at')->nullable();
        });

        Schema::create('case_events', function (Blueprint $t) use ($json) {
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
            $t->{$json}('before')->nullable();
            $t->{$json}('after')->nullable();
            $t->{$json}('payload')->nullable();
            $t->timestamp('created_at')->useCurrent();
            $t->index(['action_key', 'created_at']);
        });

        Schema::create('activity_log', function (Blueprint $t) use ($json) {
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

        Schema::create('notifications', function (Blueprint $t) use ($json) {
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
