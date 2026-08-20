<?php
/**
 * TRT Tamil Olli - Production Entry Point & Standalone Preview Engine
 */
define('TRT_LOCAL_PREVIEW', true);

// Serve static assets directly if running under PHP built-in web server
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
if ($uri !== '/' && file_exists(__DIR__ . $uri) && !is_dir(__DIR__ . $uri)) {
    return false;
}

// Load Theme Data & Functions
require_once __DIR__ . '/wp-content/themes/trt-tamil-olli/inc/demo-data.php';
require_once __DIR__ . '/wp-content/themes/trt-tamil-olli/functions.php';

function get_stylesheet_uri() {
    return '/wp-content/themes/trt-tamil-olli/style.css';
}

// Route to correct theme template based on query parameters
if (isset($_GET['p'])) {
    require __DIR__ . '/wp-content/themes/trt-tamil-olli/single.php';
} elseif (isset($_GET['cat'])) {
    require __DIR__ . '/wp-content/themes/trt-tamil-olli/category.php';
} elseif (isset($_GET['s'])) {
    require __DIR__ . '/wp-content/themes/trt-tamil-olli/search.php';
} elseif (isset($_GET['page'])) {
    require __DIR__ . '/wp-content/themes/trt-tamil-olli/page.php';
} else {
    require __DIR__ . '/wp-content/themes/trt-tamil-olli/front-page.php';
}
