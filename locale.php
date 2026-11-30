<?php
/**
 * Daily Hair interface localization. Data submitted by users is never translated or modified.
 */
if (session_status() === PHP_SESSION_NONE && PHP_SAPI !== 'cli') {
    session_start();
}
if (isset($_GET['lang']) && is_string($_GET['lang']) && in_array($_GET['lang'], ['pt', 'en'], true)) {
    $_SESSION['site_language'] = $_GET['lang'];
    if (PHP_SAPI !== 'cli' && !headers_sent()) {
        setcookie('dh_language', $_GET['lang'], ['expires'=>time()+31536000,'path'=>'/','secure'=>(!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https','httponly'=>true,'samesite'=>'Lax']);
    }
}
if (!isset($_SESSION['site_language']) || !in_array($_SESSION['site_language'], ['pt', 'en'], true)) {
    $_SESSION['site_language'] = (($_COOKIE['dh_language'] ?? '') === 'en') ? 'en' : 'pt';
}
function site_language(): string {
    return $_SESSION['site_language'] === 'en' ? 'en' : 'pt';
}
function site_text(string $pt, string $en): string {
    return site_language() === 'en' ? $en : $pt;
}
function site_language_switcher(string $returnTo = ''): string {
    $url = $returnTo !== '' ? $returnTo : ($_SERVER['REQUEST_URI'] ?? 'index.php');
    $parts = parse_url($url);
    $path = basename($parts['path'] ?? 'index.php');
    if (!preg_match('/^[a-zA-Z0-9_-]+\.php$/', $path)) $path = 'index.php';
    parse_str($parts['query'] ?? '', $params);
    unset($params['lang']);
    $cleanUrl = $path . ($params ? '?' . http_build_query($params, '', '&', PHP_QUERY_RFC3986) : '');
    $pt = $path . '?' . http_build_query(array_merge($params, ['lang' => 'pt']), '', '&', PHP_QUERY_RFC3986);
    $en = $path . '?' . http_build_query(array_merge($params, ['lang' => 'en']), '', '&', PHP_QUERY_RFC3986);
    $label = htmlspecialchars(site_text('Idioma do site', 'Website language'), ENT_QUOTES, 'UTF-8');
    $pt = htmlspecialchars($pt, ENT_QUOTES, 'UTF-8');
    $en = htmlspecialchars($en, ENT_QUOTES, 'UTF-8');
    $selectedPt = site_language() === 'pt' ? ' selected' : '';
    $selectedEn = site_language() === 'en' ? ' selected' : '';
    return '<div class="dh-language-switcher"><label for="dh-language-select" class="dh-language-label">' . $label . '</label>'
        . '<select id="dh-language-select" aria-label="' . $label . '" onchange="window.location.href=this.value">'
        . '<option value="' . $pt . '"' . $selectedPt . '>🇧🇷 Português</option>'
        . '<option value="' . $en . '"' . $selectedEn . '>🇺🇸 English</option></select></div>';
}
