<?php
/**
 * REST API for the frontend and mobile apps. Namespace: trt/v1
 *
 * List endpoints accept per_page (max 50), page, and content=0 to leave out article bodies.
 */
if (!defined('ABSPATH') && !defined('TRT_LOCAL_PREVIEW')) {
    exit;
}

function trt_register_rest_routes() {
    $routes = [
        ['GET', '/home', 'trt_rest_home'],
        ['GET', '/breaking-news', 'trt_rest_breaking'],
        ['GET', '/latest-news', 'trt_rest_latest'],
        ['GET', '/trending', 'trt_rest_trending'],
        ['GET', '/category/(?P<slug>[\w%-]+)', 'trt_rest_category'],
        ['GET', '/search', 'trt_rest_search'],
        ['POST', '/view/(?P<id>\d+)', 'trt_rest_view'],
    ];
    foreach ($routes as [$method, $route, $callback]) {
        register_rest_route('trt/v1', $route, [
            'methods'             => $method,
            'callback'            => $callback,
            'permission_callback' => '__return_true',
        ]);
    }
}
add_action('rest_api_init', 'trt_register_rest_routes');

function trt_rest_params($request, $default_per_page = 10) {
    return [
        'posts_per_page' => min(50, max(1, (int) ($request->get_param('per_page') ?: $default_per_page))),
        'paged'          => max(1, (int) ($request->get_param('page') ?: 1)),
        'with_content'   => $request->get_param('content') !== '0',
    ];
}

function trt_rest_list($args, $extra = []) {
    $result = trt_query_articles($args);
    return new WP_REST_Response(['status' => 'success'] + $extra + [
        'page'        => $args['paged'],
        'per_page'    => $args['posts_per_page'],
        'total'       => $result['total'],
        'total_pages' => $result['pages'],
        'items'       => $result['items'],
    ]);
}

function trt_rest_home($request) {
    $content = trt_rest_params($request)['with_content'];
    $latest = trt_get_articles(['posts_per_page' => 6, 'with_content' => $content]);
    $category = function ($slug) use ($content) {
        return trt_get_articles(['category' => $slug, 'posts_per_page' => 4, 'with_content' => $content]);
    };
    return new WP_REST_Response([
        'status'        => 'success',
        'brand'         => 'TRT தமிழ் ஒலி | TRT Tamil Olli',
        'breaking_news' => array_column(trt_get_ticker()['items'], 'title'),
        'hero'          => ['lead' => $latest[0] ?? null, 'secondary' => array_slice($latest, 1, 3)],
        'latest'        => $latest,
        'categories'    => [
            'sri_lanka'  => $category('sri-lanka'),
            'tamil_nadu' => $category('tamil-nadu'),
            'world'      => $category('world'),
        ],
        'trending'      => trt_get_trending(5, $content),
    ]);
}

function trt_rest_breaking() {
    $ticker = trt_get_ticker();
    return new WP_REST_Response([
        'status'      => 'success',
        'is_breaking' => $ticker['is_breaking'],
        'items'       => array_column($ticker['items'], 'title'),
        'articles'    => $ticker['items'],
    ]);
}

function trt_rest_latest($request) {
    return trt_rest_list(trt_rest_params($request));
}

function trt_rest_trending($request) {
    return new WP_REST_Response([
        'status' => 'success',
        'items'  => trt_get_trending(5, trt_rest_params($request)['with_content']),
    ]);
}

function trt_rest_category($request) {
    $slug = $request->get_param('slug');
    $known = trt_get_all_categories();
    $term = trt_is_preview() ? null : trt_category_term($slug);
    if (!isset($known[$slug]) && !$term) {
        return new WP_REST_Response(['status' => 'error', 'message' => 'Unknown category'], 404);
    }
    $category = $known[$slug] ?? ['name' => $term->name, 'slug' => $slug];
    return trt_rest_list(['category' => $slug] + trt_rest_params($request, 20), ['category' => $category]);
}

function trt_rest_search($request) {
    $term = $request->get_param('s') ?: $request->get_param('search');
    $term = is_string($term) ? trim($term) : '';
    if ($term === '') {
        return new WP_REST_Response(['status' => 'success', 'query' => '', 'total' => 0, 'items' => []]);
    }
    return trt_rest_list(['s' => $term] + trt_rest_params($request, 20), ['query' => $term]);
}

/** Count a read. Called from the browser, so page caching does not hide views. */
function trt_rest_view($request) {
    $id = (int) $request->get_param('id');
    if (trt_is_preview()) {
        return new WP_REST_Response(['status' => 'success']);
    }
    $post = get_post($id);
    if (!$post || $post->post_type !== 'post' || $post->post_status !== 'publish') {
        return new WP_REST_Response(['status' => 'error', 'message' => 'Unknown article'], 404);
    }
    // One view per visitor per article every 30 minutes. Only a hash is stored, never the IP.
    $key = 'trt_v_' . substr(wp_hash($id . '|' . ($_SERVER['REMOTE_ADDR'] ?? '')), 0, 20);
    if (!get_transient($key)) {
        set_transient($key, 1, 30 * MINUTE_IN_SECONDS);
        update_post_meta($id, 'trt_post_views_count', trt_get_post_views($id) + 1);
    }
    return new WP_REST_Response(['status' => 'success', 'views' => trt_get_post_views($id)]);
}
