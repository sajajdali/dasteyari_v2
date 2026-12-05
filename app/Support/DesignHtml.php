<?php

namespace App\Support;

use Illuminate\Support\Facades\File;

/**
 * Serves design-source *.dc.html through the DC runtime (support.js + React)
 * so the browser sees the same pixel UI as the guide templates.
 */
class DesignHtml
{
    /** Prefer original design-source (has support.js boot); fall back to normalized. */
    public static function path(string $file): string
    {
        $src = base_path('design-source/'.$file);
        if (File::exists($src)) {
            return $src;
        }
        $norm = resource_path('design-normalized/'.$file);
        if (File::exists($norm)) {
            return $norm;
        }
        abort(500, 'Design file missing: '.$file);
    }

    /**
     * @param  array<string, mixed>  $previewProps  merged into data-dc-script data-props.$preview
     */
    public static function render(string $file, array $previewProps = []): string
    {
        $html = File::get(self::path($file));

        // Self-host Vazirmatn v33.003
        $html = preg_replace(
            '#https://cdn\.jsdelivr\.net/gh/rastikerdar/vazirmatn@v33\.003/Vazirmatn-font-face\.css#',
            '/fonts/vazirmatn/Vazirmatn-font-face.css',
            $html
        ) ?? $html;

        // Point relative design assets at /public
        $replacements = [
            'src="./support.js"' => 'src="/design/support.js"',
            "src='./support.js'" => "src='/design/support.js'",
            'src="./settings-store.js"' => 'src="/design/settings-store.js"',
            'src="./image-slot.js"' => 'src="/design/image-slot.js"',
            'src="./mobile-preview.js"' => 'src="/design/mobile-preview.js"',
            'src="./mobile-header.js"' => 'src="/design/mobile-header.js"',
            'src="./mobile-filters.js"' => 'src="/design/mobile-filters.js"',
            'src="./mobile-search.js"' => 'src="/design/mobile-search.js"',
            'href="./responsive.css"' => 'href="/css/responsive.css"',
            'from="./mobile-preview.js"' => 'from="/design/mobile-preview.js"',
            'from="./Sidebar.dc.html"' => 'from="/design/Sidebar.dc.html"',
            'from="./SiteHeader.dc.html"' => 'from="/design/SiteHeader.dc.html"',
            'from="./SiteFooter.dc.html"' => 'from="/design/SiteFooter.dc.html"',
            'url(assets/' => 'url(/assets/',
            'src="assets/' => 'src="/assets/',
            "src='assets/" => "src='/assets/",
            'href="assets/' => 'href="/assets/',
        ];
        $html = strtr($html, $replacements);

        // Also rewrite remaining ./xxx.js|css|dc.html in attributes
        $html = preg_replace(
            '#(src|href|from)="\./([^"]+)"#',
            '$1="/design/$2"',
            $html
        ) ?? $html;

        // Inject/override preview props so the right admin/site screen shows
        if ($previewProps !== []) {
            $payload = json_encode(
                ['$preview' => $previewProps],
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
            );
            if (preg_match('/<script([^>]*data-dc-script[^>]*)>/i', $html)) {
                $html = preg_replace(
                    '/<script([^>]*data-dc-script[^>]*)>/i',
                    '<script$1 data-props="'.e($payload).'">',
                    $html,
                    1
                ) ?? $html;
            } else {
                // Component script is the last <script> without src
                $html = preg_replace(
                    '/(<script)(?![^>]*\bsrc=)([^>]*>\s*class Component)/i',
                    '<script data-dc-script data-props="'.e($payload).'"$2',
                    $html,
                    1
                ) ?? $html;
            }
        }

        // Ensure html lang/dir for a11y
        if (! str_contains($html, 'lang="fa"')) {
            $html = preg_replace('/<html\b[^>]*>/', '<html lang="fa" dir="rtl">', $html, 1) ?? $html;
        }

        return $html;
    }

    /**
     * @param  array<string, bool>  $extra
     * @return array<string, bool>
     */
    public static function adminFlags(string $screen, array $extra = []): array
    {
        $screens = [
            'isLogin', 'isForgot', 'isDash', 'isNew', 'isList', 'isProfile', 'isIntake', 'isInDetail',
            'isReqDetail', 'isReqReport', 'isQueue', 'isReassign', 'isOrphans', 'isDonors', 'isDonorProfile',
            'isSupportersPage', 'isSupporterNew', 'isSupporterProfile', 'isOverdue', 'isPayments',
            'isCampaigns', 'isCampaignNew', 'isCampaign', 'isBroadcast', 'isBcDetail', 'isFund',
            'isReports', 'isTickets', 'isNews', 'isUsers', 'isTasks', 'isMyTasks', 'isMe', 'isNotifs',
            'isSms', 'isLogs', 'isSettings', 'isSettingsDetail',
        ];
        $flags = array_fill_keys($screens, false);
        $flags['hasShell'] = ! in_array($screen, ['isLogin', 'isForgot'], true);
        if (isset($flags[$screen])) {
            $flags[$screen] = true;
        }
        $flags['anyOverlayOpen'] = false;
        $flags['notifOpen'] = false;
        $flags['userMenuOpen'] = false;

        return array_merge($flags, $extra);
    }
}
