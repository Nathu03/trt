<?php
/**
 * TRT Tamil Olli - site entry point.
 *
 * With WordPress core installed next to this file, WordPress runs the site.
 * Without it, the theme renders with demo data as a standalone preview.
 */
if (file_exists(__DIR__ . '/wp-blog-header.php')) {
    define('WP_USE_THEMES', true);
    require __DIR__ . '/wp-blog-header.php';
    return;
}

define('TRT_LOCAL_PREVIEW', true);

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$path = is_string($path) ? rawurldecode($path) : '/';

// PHP's built-in server: let it serve theme assets itself.
if (PHP_SAPI === 'cli-server') {
    $file = realpath(__DIR__ . $path);
    $root = realpath(__DIR__ . '/wp-content');
    if ($file && is_file($file) && strpos($file, $root . DIRECTORY_SEPARATOR) === 0 && substr($file, -4) !== '.php') {
        return false;
    }
}

$theme = __DIR__ . '/wp-content/themes/trt-tamil-olli';
require_once $theme . '/inc/polyfills.php';
require_once $theme . '/functions.php';
do_action('after_setup_theme');

$rest_route = trt_request('rest_route');
if ($rest_route === '' && strpos($path, '/wp-json/') === 0) {
    $rest_route = substr($path, strlen('/wp-json'));
}
if ($rest_route !== '') {
    trt_preview_rest($rest_route);
    return;
}

$is_home_path = $path === '/' || $path === '/index.php';
$view = $is_home_path ? trt_view() : '404';

if (($view === 'single' && !trt_get_current_article())
    || ($view === 'page' && !isset(trt_get_static_pages()[trt_request('page')]))
    || ($view === 'archive' && !isset(trt_get_all_categories()[trt_request('cat')]))) {
    $view = '404';
}
if ($view === '404') {
    http_response_code(404);
    $GLOBALS['trt_preview_404'] = true;
}

$templates = [
    'home'    => 'front-page.php',
    'single'  => 'single.php',
    'archive' => 'archive.php',
    'search'  => 'search.php',
    'page'    => 'page.php',
    'latest'  => 'index.php',
    'saved'   => 'index.php',
    '404'     => '404.php',
];
require $theme . '/' . $templates[$view];
