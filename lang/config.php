<?php
// Language configuration
$supported_languages = ['en', 'nl'];
$default_language = 'en';

// Get user's language preference from session or cookie
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check GET parameter first (for language switching)
if (isset($_GET['lang']) && in_array($_GET['lang'], $supported_languages)) {
    $_SESSION['lang'] = $_GET['lang'];
    setcookie('lang', $_GET['lang'], time() + (86400 * 30), '/'); // 30 days
    $redirect = str_replace(['?lang=en', '?lang=nl', '&lang=en', '&lang=nl'], '', $_SERVER['REQUEST_URI']);
    if (!headers_sent()) {
        header('Location: ' . $redirect);
        exit;
    }
}

// Check session, then cookie, then browser, then default
$lang = $_SESSION['lang'] ?? ($_COOKIE['lang'] ?? null);

if (!$lang && isset($_SERVER['HTTP_ACCEPT_LANGUAGE'])) {
    $browser_langs = explode(',', $_SERVER['HTTP_ACCEPT_LANGUAGE']);
    foreach ($browser_langs as $browser_lang) {
        $lang_code = substr($browser_lang, 0, 2);
        if (in_array($lang_code, $supported_languages)) {
            $lang = $lang_code;
            break;
        }
    }
}

$lang = $lang ?: $default_language;
$_SESSION['lang'] = $lang;

// Load language file
$language_file = __DIR__ . '/' . $lang . '.php';
if (file_exists($language_file)) {
    $translations = include $language_file;
} else {
    $translations = include __DIR__ . '/' . $default_language . '.php';
}

// Make translations available globally
$GLOBALS['__translations'] = $translations;

// Translation helper function
function __($key, $replace = []) {
    global $default_language;

    $translations = $GLOBALS['__translations'] ?? [];
    $translation = $translations[$key] ?? $key;

    // Replace placeholders if any
    foreach ($replace as $search => $replacement) {
        $translation = str_replace($search, $replacement, $translation);
    }

    return $translation;
}

// Get current language
function get_current_language() {
    return $_SESSION['lang'] ?? 'en';
}

// Get supported languages
function get_supported_languages() {
    return ['en', 'nl'];
}
