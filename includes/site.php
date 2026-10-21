<?php
/**
 * Site identity and appearance, edited by the administrator under
 * Site Settings (admin/settings.php) and stored in tblsettings.
 * Every value has a default, so the site renders correctly before
 * anything has been saved and on installations without the table.
 */

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

const SITE_DEFAULTS = [
    'site_name'        => 'Two Brothers',
    'site_tagline'     => 'Refrigeration Repairing Center',
    'logo'             => '',
    'favicon'          => '',
    'brand_color'      => '#0d6efd',
    'hero_title'       => 'Cool comfort, expertly repaired and tracked online.',
    'hero_highlight'   => 'expertly repaired',
    'hero_lead'        => 'Book a repair or service from any device, get a qualified technician assigned, and follow every step until the job is done — with the full record kept for you.',
    'footer_about'     => 'Air conditioning and refrigeration repair, servicing, installation and preventive maintenance for homes, businesses and institutions in Liberia.',
    'social_facebook'  => '',
    'social_whatsapp'  => '',
    'social_instagram' => '',
];

/** All settings, merged over the defaults (loaded once per request). */
function siteSettings(): array
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $cache = SITE_DEFAULTS;
    try {
        foreach (fetchAll('SELECT settingkey, settingvalue FROM tblsettings') as $row) {
            if (array_key_exists($row['settingkey'], SITE_DEFAULTS) && $row['settingvalue'] !== null) {
                $cache[$row['settingkey']] = (string) $row['settingvalue'];
            }
        }
    } catch (Throwable) {
        // Table absent before upgrade-v5: defaults apply.
    }
    return $cache;
}

function site(string $key): string
{
    return siteSettings()[$key] ?? (SITE_DEFAULTS[$key] ?? '');
}

/** Save one setting (administrator only; the caller validates the value). */
function saveSetting(string $key, string $value): void
{
    q('INSERT INTO tblsettings (settingkey, settingvalue) VALUES (?, ?)
       ON DUPLICATE KEY UPDATE settingvalue = VALUES(settingvalue)', [$key, $value]);
}

/** URL of an uploaded logo or favicon, or null when none is set. */
function siteFileUrl(string $key): ?string
{
    $file = site($key);
    return $file !== '' && preg_match('/^[a-f0-9]{32}\.[a-z]{3,4}$/', $file) === 1
        ? url('uploads/media/' . rawurlencode($file)) : null;
}

/**
 * The brand block used in the navigation bar, footer, sign-in screens and
 * panel sidebar: the uploaded logo, or the snowflake mark, beside the name.
 */
function siteBrand(string $line1 = '', string $line2 = ''): string
{
    $line1 = $line1 !== '' ? $line1 : site('site_name');
    $line2 = $line2 !== '' ? $line2 : site('site_tagline');
    $logo  = siteFileUrl('logo');
    $mark  = $logo
        ? '<img class="brand-logo" src="' . e($logo) . '" alt="' . e(site('site_name')) . ' logo">'
        : '<span class="brand-mark"><i class="bi bi-snow2"></i></span>';
    return $mark . '<span class="brand-text"><strong>' . e($line1) . '</strong><small>' . e($line2) . '</small></span>';
}

/** <link> tags for the favicon. */
function siteFaviconTags(): string
{
    $icon = siteFileUrl('favicon') ?? siteFileUrl('logo');
    return $icon ? '<link rel="icon" href="' . e($icon) . '">' : '<link rel="icon" href="' . e(url('favicon.svg')) . '" type="image/svg+xml">';
}

/** Mix a hex colour with white (amount > 0) or black (amount < 0). */
function shadeHex(string $hex, float $amount): string
{
    $hex = ltrim($hex, '#');
    [$r, $g, $b] = array_map('hexdec', str_split($hex, 2));
    $mix = static fn(int $c): int => (int) round($amount >= 0 ? $c + (255 - $c) * $amount : $c * (1 + $amount));
    return sprintf('#%02x%02x%02x', $mix($r), $mix($g), $mix($b));
}

/**
 * A <style> block that re-colours the interface with the brand colour, or ''
 * when the default blue is in use.
 */
function siteThemeStyle(): string
{
    $c = strtolower(site('brand_color'));
    if (!preg_match('/^#[0-9a-f]{6}$/', $c) || $c === SITE_DEFAULTS['brand_color']) {
        return '';
    }
    [$r, $g, $b] = array_map('hexdec', str_split(substr($c, 1), 2));
    return '<style>:root{--ac-primary:' . $c . ';--ac-primary-600:' . shadeHex($c, -.12) . ';--ac-primary-700:' . shadeHex($c, -.28)
         . ';--ac-primary-50:' . shadeHex($c, .93) . ';--ac-primary-100:' . shadeHex($c, .84)
         . ";--bs-primary-rgb:$r,$g,$b;--bs-link-color:" . shadeHex($c, -.12) . '}</style>';
}
