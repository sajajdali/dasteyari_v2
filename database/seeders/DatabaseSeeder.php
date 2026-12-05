<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Campaign;
use App\Models\CaseRequest;
use App\Models\Donor;
use App\Models\LedgerEntry;
use App\Models\Menu;
use App\Models\NeedGroup;
use App\Models\Needy;
use App\Models\Pledge;
use App\Models\Reason;
use App\Models\Setting;
use App\Models\Support;
use App\Models\Supporter;
use App\Models\User;
use App\Models\WithdrawOption;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedPermissionsAndRoles();
        $this->seedSettings();
        $this->seedMenus();
        $this->seedReasons();
        $this->seedAccounts();
        $this->seedGroups();
        $this->seedDemoData();
    }

    private function seedPermissionsAndRoles(): void
    {
        $sections = [
            'cases', 'intake', 'queue', 'donors', 'supporters', 'payments', 'overdue',
            'campaigns', 'news', 'fund', 'reports', 'tickets', 'users', 'settings',
        ];
        $actions = ['view', 'create', 'edit', 'delete'];
        foreach ($sections as $section) {
            foreach ($actions as $action) {
                Permission::findOrCreate("$section.$action", 'admin');
            }
        }

        $admin = Role::findOrCreate('مدیر کل', 'admin');
        $admin->syncPermissions(Permission::where('guard_name', 'admin')->get());
        \Illuminate\Support\Facades\DB::table('staff_role_meta')->updateOrInsert(
            ['role_id' => $admin->id],
            ['cases_scope' => 'all', 'locked' => true]
        );

        $worker = Role::findOrCreate('مددکار/کارشناس', 'admin');
        $worker->syncPermissions(
            Permission::where('guard_name', 'admin')
                ->whereIn('name', [
                    'cases.view', 'cases.edit', 'cases.create',
                    'intake.view', 'intake.edit', 'intake.create',
                    'queue.view', 'donors.view', 'tickets.view', 'tickets.edit', 'overdue.view',
                ])
                ->get()
        );
        \Illuminate\Support\Facades\DB::table('staff_role_meta')->updateOrInsert(
            ['role_id' => $worker->id],
            ['cases_scope' => 'own', 'locked' => false]
        );

        $finance = Role::findOrCreate('مدیر مالی', 'admin');
        $finance->syncPermissions(
            Permission::where('guard_name', 'admin')
                ->where(function ($q) {
                    $q->where('name', 'like', 'payments.%')
                        ->orWhere('name', 'like', 'fund.%')
                        ->orWhere('name', 'like', 'reports.%')
                        ->orWhere('name', 'like', 'overdue.%')
                        ->orWhereIn('name', ['donors.view', 'cases.view', 'campaigns.view']);
                })
                ->get()
        );
        \Illuminate\Support\Facades\DB::table('staff_role_meta')->updateOrInsert(
            ['role_id' => $finance->id],
            ['cases_scope' => 'all', 'locked' => false]
        );

        $content = Role::findOrCreate('روابط عمومی', 'admin');
        $content->syncPermissions(
            Permission::where('guard_name', 'admin')
                ->where(function ($q) {
                    $q->where('name', 'like', 'news.%')
                        ->orWhere('name', 'like', 'campaigns.%')
                        ->orWhere('name', 'like', 'supporters.%')
                        ->orWhereIn('name', ['cases.view', 'reports.view']);
                })
                ->get()
        );
        \Illuminate\Support\Facades\DB::table('staff_role_meta')->updateOrInsert(
            ['role_id' => $content->id],
            ['cases_scope' => 'all', 'locked' => false]
        );

        $staff = [
            [
                'phone' => '09120000000',
                'email' => 'admin@dasteyari.local',
                'name' => 'سارا محمدی',
                'first' => 'سارا',
                'last' => 'محمدی',
                'title' => 'مدیر کل',
                'role' => $admin,
                'password' => 'password',
            ],
            [
                'phone' => '09120000001',
                'email' => 'worker@dasteyari.local',
                'name' => 'مریم کریمی',
                'first' => 'مریم',
                'last' => 'کریمی',
                'title' => 'مددکار/کارشناس',
                'role' => $worker,
                'password' => 'password',
            ],
            [
                'phone' => '09120000002',
                'email' => 'finance@dasteyari.local',
                'name' => 'حسین نوری',
                'first' => 'حسین',
                'last' => 'نوری',
                'title' => 'مدیر مالی',
                'role' => $finance,
                'password' => 'password',
            ],
            [
                'phone' => '09120000003',
                'email' => 'pr@dasteyari.local',
                'name' => 'نگار احمدی',
                'first' => 'نگار',
                'last' => 'احمدی',
                'title' => 'روابط عمومی',
                'role' => $content,
                'password' => 'password',
            ],
        ];

        foreach ($staff as $row) {
            $user = User::query()->updateOrCreate(
                ['phone' => $row['phone'], 'kind' => 'staff'],
                [
                    'name' => $row['name'],
                    'first_name' => $row['first'],
                    'last_name' => $row['last'],
                    'email' => $row['email'],
                    'password' => Hash::make($row['password']),
                    'active' => true,
                    'title' => $row['title'],
                ]
            );
            $user->syncRoles([$row['role']]);
            $user->syncPermissions($row['role']->permissions);
        }
    }

    private function seedSettings(): void
    {
        $defaults = [
            'money_unit' => 'toman',
            'stale_days' => 50,
            'stale_min' => 1,
            'queue_capacity' => 60,
            'queue_a_stale_days' => 14,
            'followup_short_days' => 2,
            'receipt_required_above' => 100_000_000, // rial (=10m toman)
            'fund_withdraw_doc_above' => 100_000_000,
            'opex_cap_percent' => 5,
            'monthly_goal' => 12_000_000_000, // rial
            'show_supporters' => true,
            'support_phone' => '021-91002233',
            'support_hours' => '۹ تا ۱۷',
            'org_reg_no' => '۱۲۳۴۵',
            'transparency_cache' => 3600,
            'sms' => [
                'daily_cap' => 20,
                'window_from' => '08:00',
                'window_to' => '22:00',
            ],
            'notice' => [
                'title' => '',
                'text' => '',
            ],
            'footer_blurb' => 'مجمع خیریه دست یاری — کمک‌های پرونده‌ای جدا از صندوق هزینه‌های جاری نگهداری می‌شوند.',
        ];
        foreach ($defaults as $key => $value) {
            Setting::putValue($key, $value);
        }
    }

    private function seedMenus(): void
    {
        Menu::query()->delete();
        $order = 0;
        foreach (config('nav.admin') as $item) {
            Menu::query()->create([
                'panel' => 'admin',
                'key' => $item['key'],
                'label' => $item['label'],
                'icon' => $item['icon'],
                'link' => $item['route'],
                'permission' => $item['permission'] ?? null,
                'order' => $order++,
                'active' => true,
            ]);
        }
        foreach (['donor', 'needy', 'site'] as $panel) {
            $order = 0;
            foreach (config("nav.$panel") as $item) {
                Menu::query()->create([
                    'panel' => $panel,
                    'key' => $item['key'],
                    'label' => $item['label'],
                    'icon' => $item['icon'] ?? null,
                    'link' => $item['route'],
                    'order' => $order++,
                    'active' => true,
                    'from_groups' => $item['from_groups'] ?? false,
                ]);
            }
        }
    }

    private function seedReasons(): void
    {
        $lists = [
            'intake_reject' => ['مدارک ناقص است', 'اطلاعات هویتی نادرست است', 'نیاز خارج از حوزه مجمع است', 'تکراری بودن درخواست'],
            'request_halt' => ['نیاز به بررسی بیشتر', 'مشکل در راستی‌آزمایی', 'درخواست نیازمند'],
            'request_close' => ['تأمین کامل و تحویل', 'انصراف نیازمند', 'عدم امکان ادامه'],
            'queue_move' => ['فوریت بالاتر', 'هماهنگی با کمپین', 'درخواست مدیریت'],
            'urgent_publish' => ['فوریت بحرانی', 'مهلت کوتاه تأمین', 'هماهنگی رسانه‌ای'],
            'public_publish' => ['خیر انصراف داده', 'نیاز به جذب حامی جدید', 'انتقال به سایت'],
            'handover_close' => ['حامی جدید پیدا شد', 'بازگشت خیر قبلی', 'انتشار در سایت'],
            'stopped_donor' => ['مشکل مالی موقت', 'عدم پاسخگویی', 'درخواست خود خیر'],
            'donor_block' => ['تخلف جدی', 'درخواست مجمع', 'سوءاستفاده'],
            'donor_suspend' => ['تأخیر مکرر پرداخت', 'درخواست موقت خیر'],
            'support_transfer' => ['انصراف خیر', 'جابه‌جایی ظرفیت', 'درخواست مدیریت'],
            'supporter_end' => ['پایان تفاهم‌نامه', 'عدم فعالیت', 'درخواست پشتیبان'],
            'campaign_action' => ['تمدید برای تکمیل هدف', 'نیاز به بازنگری', 'اتمام دوره'],
            'broadcast_action' => ['خطا در مخاطبان', 'اصلاح متن', 'توقف موقت'],
            'user_suspend' => ['ترک همکاری', 'تخلف دسترسی', 'درخواست مدیریت'],
        ];
        foreach ($lists as $key => $items) {
            foreach ($items as $i => $text) {
                Reason::query()->create([
                    'list_key' => $key,
                    'text' => $text,
                    'order' => $i + 1,
                    'active' => true,
                ]);
            }
        }

        foreach ([
            ['label' => 'فشار مالی موقت', 'follow_up' => 'پیشنهاد کاهش مبلغ'],
            ['label' => 'تغییر اولویت‌های زندگی', 'follow_up' => 'پیشنهاد جابه‌جایی موعد'],
            ['label' => 'نارضایتی از پیگیری', 'follow_up' => 'پیشنهاد تماس مدیر'],
        ] as $i => $opt) {
            WithdrawOption::query()->create([
                'label' => $opt['label'],
                'follow_up' => $opt['follow_up'],
                'order' => $i + 1,
                'active' => true,
            ]);
        }
    }

    private function seedAccounts(): void
    {
        Account::query()->updateOrCreate(['key' => 'case_funds'], [
            'title' => 'کمک‌های پرونده‌ای',
            'bank' => 'ملی',
            'iban_masked' => 'IR**-****-****-1234',
            'active' => true,
        ]);
        Account::query()->updateOrCreate(['key' => 'admin_fund'], [
            'title' => 'صندوق هزینه‌های جاری مجمع',
            'bank' => 'ملت',
            'iban_masked' => 'IR**-****-****-5678',
            'active' => true,
        ]);
    }

    private function seedGroups(): void
    {
        $groups = [
            ['key' => 'medical', 'title' => 'درمان و دارو', 'icon' => '✚'],
            ['key' => 'housing', 'title' => 'اجاره و مسکن', 'icon' => '⌂'],
            ['key' => 'education', 'title' => 'تحصیل', 'icon' => '✎'],
            ['key' => 'livelihood', 'title' => 'معیشت', 'icon' => '◍'],
            ['key' => 'legal', 'title' => 'حقوقی', 'icon' => '⚖'],
        ];
        foreach ($groups as $i => $g) {
            NeedGroup::query()->updateOrCreate(['key' => $g['key']], [
                'title' => $g['title'],
                'icon' => $g['icon'],
                'description' => 'گروه '.$g['title'],
                'order' => $i + 1,
                'active' => true,
                'plans' => ['once', 'monthly', 'period'],
                'presets' => [5_000_000, 10_000_000, 20_000_000],
            ]);
        }
    }

    private function seedDemoData(): void
    {
        $group = NeedGroup::query()->first();
        $admin = User::query()->where('kind', 'staff')->first();

        $needyUser = User::query()->updateOrCreate(
            ['phone' => '09121112233', 'kind' => 'needy'],
            ['name' => 'زهرا رستمی', 'first_name' => 'زهرا', 'last_name' => 'رستمی', 'active' => true, 'province' => 'تهران', 'city' => 'تهران']
        );
        $needy = Needy::query()->updateOrCreate(
            ['code' => 'DY-2531'],
            [
                'user_id' => $needyUser->id,
                'name' => 'زهرا رستمی',
                'national_id' => '0012345678',
                'phone' => '09121112233',
                'province' => 'تهران',
                'city' => 'تهران',
                'public_name' => 'خانواده ر.',
                'marital' => 'head',
                'dependents' => 3,
                'joined_at' => now()->subMonths(2),
                'created_by' => $admin->id,
            ]
        );

        $request = CaseRequest::query()->updateOrCreate(
            ['code' => 'DY-2604'],
            [
                'needy_id' => $needy->id,
                'need_group_id' => $group->id,
                'title' => 'کمک هزینه درمان و دارو',
                'public_subtitle' => 'نیاز فوری خانواده ر. به داروهای تخصصی',
                'urgency' => 'urgent',
                'plan' => 'monthly',
                'amount' => 1_400_000_000, // 140m تومان → ریال
                'amount_funded' => 420_000_000,
                'deadline_at' => now()->addDays(40),
                'monthly_day' => 5,
                'months_count' => 6,
                'monthly_start_at' => now(),
                'story_summary' => 'خانواده نیازمند حمایت ماهانه برای درمان هستند.',
                'story_need' => 'داروهای تخصصی ماهانه.',
                'story_field_review' => 'بازدید انجام و نیاز تأیید شد.',
                'priority_letter' => 'A',
                'status' => 'published',
                'source' => 'admin',
                'requested_at' => now()->subDays(12),
                'published_at' => now()->subDays(5),
                'created_by' => $admin->id,
            ]
        );

        for ($i = 1; $i <= 8; $i++) {
            CaseRequest::query()->updateOrCreate(
                ['code' => 'DY-26'.str_pad((string) (10 + $i), 2, '0', STR_PAD_LEFT)],
                [
                    'needy_id' => $needy->id,
                    'need_group_id' => $group->id,
                    'title' => 'پرونده نمونه '.$i,
                    'urgency' => $i % 3 === 0 ? 'critical' : 'normal',
                    'plan' => $i % 2 ? 'once' : 'monthly',
                    'amount' => (10 + $i) * 100_000_000,
                    'amount_funded' => ($i % 4) * 50_000_000,
                    'status' => ['pending_review', 'queued', 'published', 'funding', 'approved'][$i % 5],
                    'source' => 'admin',
                    'requested_at' => now()->subDays(20 - $i),
                    'priority_letter' => chr(65 + ($i % 5)),
                    'queue_position' => $i,
                    'created_by' => $admin->id,
                ]
            );
        }

        $donorUser = User::query()->updateOrCreate(
            ['phone' => '09123334455', 'kind' => 'donor'],
            ['name' => 'علی رضایی', 'first_name' => 'علی', 'last_name' => 'رضایی', 'active' => true, 'province' => 'تهران', 'city' => 'تهران']
        );
        $donor = Donor::query()->updateOrCreate(
            ['code' => 'DN-1024'],
            [
                'user_id' => $donorUser->id,
                'kind' => 'person',
                'level' => 'طلایی',
                'province' => 'تهران',
                'city' => 'تهران',
                'money_unit' => 'toman',
                'account_state' => 'active',
                'joined_at' => now()->subYear(),
                'notify' => ['remind_24h' => true, 'case_done' => true, 'new_case_suggest' => true],
            ]
        );

        $support = Support::query()->updateOrCreate(
            ['donor_id' => $donor->id, 'request_id' => $request->id],
            [
                'plan' => 'monthly',
                'amount' => 200_000_000, // 20m تومان
                'started_at' => now()->subMonths(2),
                'status' => 'active',
                'given_total' => 400_000_000,
                'payments_count' => 2,
                'months_count' => 2,
            ]
        );

        Pledge::query()->updateOrCreate(
            ['support_id' => $support->id, 'n' => 3],
            [
                'donor_id' => $donor->id,
                'request_id' => $request->id,
                'amount' => 200_000_000,
                'due_at' => now()->subDays(3),
                'status' => 'late',
                'paid_amount' => 0,
            ]
        );

        Campaign::query()->updateOrCreate(
            ['code' => 'CP-104'],
            [
                'title' => 'پویش درمان زمستان',
                'slug' => 'winter-care',
                'state' => 'running',
                'goal' => 5_000_000_000,
                'raised' => 1_200_000_000,
                'starts_at' => now()->subDays(10),
                'ends_at' => now()->addDays(20),
                'owner_id' => $admin->id,
                'about' => 'کمپین حمایت درمانی زمستان',
            ]
        );

        $fund = Account::query()->where('key', 'admin_fund')->first();
        LedgerEntry::query()->firstOrCreate(
            ['account_id' => $fund->id, 'amount' => 4_125_000_000, 'direction' => 'credit', 'balance_after' => 4_125_000_000],
            ['created_at' => now()]
        );

        Supporter::query()->updateOrCreate(
            ['ref_code' => 'SP-ARIA'],
            [
                'name' => 'آریا حامی',
                'handle' => '@aria_hami',
                'phone' => '09125556677',
                'reach' => 120000,
                'coop_type' => 'blogger',
                'public_bio' => 'پشتیبان نمونه برای تست بسته رسانه‌ای',
                'owner_id' => $admin->id,
                'state' => 'active',
                'permissions' => [
                    'site' => true,
                    'insta' => true,
                    'sms' => true,
                    'blog' => true,
                    'link' => true,
                    'media' => true,
                    'report' => true,
                ],
                'last_activity_at' => now(),
            ]
        );
    }
}
