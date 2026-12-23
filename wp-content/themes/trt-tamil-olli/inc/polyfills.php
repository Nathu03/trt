<?php
/**
 * The small part of the WordPress API this theme needs, for the standalone preview.
 * Never loaded when WordPress is running.
 */
if (!defined('TRT_LOCAL_PREVIEW') || defined('ABSPATH')) {
    exit;
}

date_default_timezone_set('Asia/Colombo');

$GLOBALS['trt_hooks'] = [];
$GLOBALS['trt_assets'] = ['style' => [], 'script' => []];
$GLOBALS['trt_routes'] = [];

function add_filter($tag, $callback, $priority = 10, $accepted_args = 1) {
    $GLOBALS['trt_hooks'][$tag][$priority][] = [$callback, $accepted_args];
}
function add_action($tag, $callback, $priority = 10, $accepted_args = 1) {
    add_filter($tag, $callback, $priority, $accepted_args);
}
function apply_filters($tag, $value, ...$args) {
    $hooks = $GLOBALS['trt_hooks'][$tag] ?? [];
    ksort($hooks);
    foreach ($hooks as $callbacks) {
        foreach ($callbacks as [$callback, $count]) {
            $value = $callback(...array_slice(array_merge([$value], $args), 0, $count));
        }
    }
    return $value;
}
function do_action($tag, ...$args) {
    $hooks = $GLOBALS['trt_hooks'][$tag] ?? [];
    ksort($hooks);
    foreach ($hooks as $callbacks) {
        foreach ($callbacks as [$callback, $count]) {
            $callback(...array_slice($args, 0, $count));
        }
    }
}

function add_theme_support(...$args) {}
function add_editor_style(...$args) {}
function register_nav_menus(...$args) {}
function set_post_thumbnail_size(...$args) {}
function add_image_size(...$args) {}
function add_shortcode(...$args) {}

function esc_html($text) {
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8', false);
}
function esc_attr($text) {
    return esc_html($text);
}
function esc_html__($text, $domain = 'default') {
    return esc_html($text);
}
function esc_url($url) {
    $url = trim((string) $url);
    $scheme = parse_url($url, PHP_URL_SCHEME);
    if ($scheme && !in_array(strtolower($scheme), ['http', 'https', 'mailto', 'tel'], true)) {
        return '';
    }
    return esc_html($url);
}
function wp_json_encode($data, $flags = 0) {
    return json_encode($data, $flags);
}
function wp_strip_all_tags($text) {
    return trim(strip_tags((string) $text));
}
function wp_date($format, $timestamp = null) {
    return date($format, $timestamp ?? time());
}
function home_url($path = '') {
    return $path === '' ? '/' : $path;
}
function get_template_directory() {
    return dirname(__DIR__);
}
function get_template_directory_uri() {
    return '/wp-content/themes/trt-tamil-olli';
}
function get_stylesheet_uri() {
    return get_template_directory_uri() . '/style.css';
}
function get_theme_mod($name, $default = false) {
    return $default;
}

function wp_enqueue_style($handle, $src = '', $deps = [], $ver = false) {
    $GLOBALS['trt_assets']['style'][$handle] = $src . ($ver ? '?ver=' . $ver : '');
}
function wp_enqueue_script($handle, $src = '', $deps = [], $ver = false, $args = []) {
    $GLOBALS['trt_assets']['script'][$handle] = $src . ($ver ? '?ver=' . $ver : '');
}
function wp_head() {
    do_action('wp_enqueue_scripts');
    echo '<title>' . esc_html(trt_document_title()) . "</title>\n";
    do_action('wp_head');
    foreach ($GLOBALS['trt_assets']['style'] as $src) {
        echo '<link rel="stylesheet" href="' . esc_url($src) . '">' . "\n";
    }
}
function wp_body_open() {}
function wp_footer() {
    foreach ($GLOBALS['trt_assets']['script'] as $src) {
        echo '<script src="' . esc_url($src) . '"></script>' . "\n";
    }
    do_action('wp_footer');
}

function language_attributes() {
    echo 'lang="ta"';
}
function bloginfo($show = '') {
    echo $show === 'charset' ? 'UTF-8' : 'TRT தமிழ் ஒலி';
}
function body_class($class = '') {
    echo 'class="' . esc_attr($class) . '"';
}
function get_header() {
    require get_template_directory() . '/header.php';
}
function get_footer() {
    require get_template_directory() . '/footer.php';
}
function get_sidebar() {
    require get_template_directory() . '/sidebar.php';
}

/* REST: just enough to serve trt/v1 routes. */
class WP_REST_Request implements ArrayAccess {
    private $params;
    public function __construct($params) { $this->params = $params; }
    public function get_param($key) { return $this->params[$key] ?? null; }
    public function offsetExists($key): bool { return isset($this->params[$key]); }
    #[\ReturnTypeWillChange]
    public function offsetGet($key) { return $this->get_param($key); }
    public function offsetSet($key, $value): void { $this->params[$key] = $value; }
    public function offsetUnset($key): void { unset($this->params[$key]); }
}
class WP_REST_Response {
    public $data;
    public $status;
    public function __construct($data = null, $status = 200) {
        $this->data = $data;
        $this->status = $status;
    }
}
function register_rest_route($namespace, $route, $args) {
    $GLOBALS['trt_routes']['/' . $namespace . $route] = $args;
}
function trt_preview_rest($path) {
    do_action('rest_api_init');
    $response = new WP_REST_Response(['status' => 'error', 'message' => 'No route'], 404);
    foreach ($GLOBALS['trt_routes'] as $route => $args) {
        if ($args['methods'] === ($_SERVER['REQUEST_METHOD'] ?? 'GET') && preg_match('@^' . $route . '$@u', $path, $match)) {
            $params = array_filter($match, 'is_string', ARRAY_FILTER_USE_KEY) + array_filter($_GET, 'is_string');
            $response = $args['callback'](new WP_REST_Request($params));
            break;
        }
    }
    http_response_code($response->status);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode($response->data, JSON_UNESCAPED_UNICODE);
}
