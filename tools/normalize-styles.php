<?php
/**
 * Normalize inline style="..." attributes to browser-serialized form
 * so responsive.css attribute selectors match Blade output (spec §0.4).
 */
if ($argc < 3) {
    fwrite(STDERR, "Usage: php tools/normalize-styles.php <input.html> <output.html>\n");
    exit(1);
}

$in = file_get_contents($argv[1]);
if ($in === false) {
    fwrite(STDERR, "Cannot read {$argv[1]}\n");
    exit(1);
}

$out = preg_replace_callback('/style=("|\')(.*?)\1/su', function ($m) {
    $q = $m[1];
    $raw = html_entity_decode($m[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $decls = preg_split('/\s*;\s*/', trim($raw), -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $norm = [];
    foreach ($decls as $decl) {
        if (! str_contains($decl, ':')) {
            continue;
        }
        [$prop, $val] = array_map('trim', explode(':', $decl, 2));
        if ($prop === '' || $val === '') {
            continue;
        }
        // Expand hex colors that responsive.css matches as rgb()
        if (preg_match('/^#([0-9a-fA-F]{6})$/', $val, $hm)) {
            $hex = $hm[1];
            $r = hexdec(substr($hex, 0, 2));
            $g = hexdec(substr($hex, 2, 2));
            $b = hexdec(substr($hex, 4, 2));
            // Only convert known selector colors used in responsive.css
            if (strtolower($hex) === 'f0f1f3') {
                $val = "rgb($r, $g, $b)";
            }
        }
        $norm[] = "$prop: $val";
    }

    return 'style='.$q.implode('; ', $norm).($norm ? ';' : '').$q;
}, $in);

// Drop design-only preview scripts / mobile-preview toggle
$out = preg_replace('#<script[^>]+src="[^"]*(support|image-slot|settings-store|mobile-preview)\.js"[^>]*>\s*</script>#u', '', $out);

if (! is_dir(dirname($argv[2]))) {
    mkdir(dirname($argv[2]), 0777, true);
}
file_put_contents($argv[2], $out);
echo "Normalized → {$argv[2]}\n";
