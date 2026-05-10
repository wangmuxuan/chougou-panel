<?php
declare(strict_types=1);

require __DIR__ . '/i18n.php';
require __DIR__ . '/data.php';

function chougou_bootstrap(array $query, array $cookie): array
{
    $languages = chougou_languages();
    $requestedLang = isset($query['lang']) ? (string) $query['lang'] : ((string) ($cookie['chougou_lang'] ?? 'zh-Hans'));
    $lang = array_key_exists($requestedLang, $languages) ? $requestedLang : 'zh-Hans';

    $sections = chougou_sections();
    $requestedSection = isset($query['section']) ? (string) $query['section'] : 'overview';
    $section = array_key_exists($requestedSection, $sections) ? $requestedSection : 'overview';

    return [
        'lang' => $lang,
        'section' => $section,
        'strings' => chougou_translations($lang),
        'languages' => $languages,
        'sections' => $sections,
        'stats' => chougou_stats(),
        'panels' => chougou_panels(),
    ];
}

function chougou_t(array $strings, string $key): string
{
    return $strings[$key] ?? $key;
}
