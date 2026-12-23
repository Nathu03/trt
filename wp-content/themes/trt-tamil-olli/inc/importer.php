<?php
/**
 * News import: mirrors posts from another WordPress site through its public REST API.
 *
 * Imported stories become ordinary posts, so they mix with articles written here.
 * Two passes share each run: new and changed posts first, then older posts, newest to oldest.
 * A story edited on this site is never overwritten.
 */
if (!defined('ABSPATH')) {
    exit;
}

const TRT_IMPORT_HOOK = 'trt_import_run';
const TRT_IMPORT_PER_PAGE = 20;

function trt_import_settings() {
    return wp_parse_args(get_option('trt_import_settings', []), [
        'source'  => '',
        'enabled' => false,
        'status'  => 'publish',
        'credit'  => true,
    ]);
}

function trt_import_state() {
    return wp_parse_args(get_option('trt_import_state', []), [
        'started'  => '',    // Posts published before this moment belong to the older-posts pass.
        'cursor'   => '',    // Newest change already imported (UTC).
        'page'     => 1,     // Next page of older posts.
        'complete' => false, // True once every older post has been read.
        'total'    => 0,
        'last_run' => 0,
        'created'  => 0,
        'updated'  => 0,
        'errors'   => [],
    ]);
}

/* ---------- Schedule ---------- */

add_filter('cron_schedules', function ($schedules) {
    $schedules['trt_15min'] = ['interval' => 15 * MINUTE_IN_SECONDS, 'display' => 'Every 15 minutes'];
    return $schedules;
});

add_action('init', function () {
    $enabled = trt_import_settings()['enabled'] && trt_import_settings()['source'] !== '';
    $next = wp_next_scheduled(TRT_IMPORT_HOOK);
    if ($enabled && !$next) {
        wp_schedule_event(time() + 60, 'trt_15min', TRT_IMPORT_HOOK);
    } elseif (!$enabled && $next) {
        wp_clear_scheduled_hook(TRT_IMPORT_HOOK);
    }
});
add_action('switch_theme', function () {
    wp_clear_scheduled_hook(TRT_IMPORT_HOOK);
});
add_action(TRT_IMPORT_HOOK, function () {
    trt_import_run(45);
});

/* ---------- Run ---------- */

/**
 * Import for up to $seconds. Returns the state, or WP_Error when the source cannot be read
 * or another run is in progress.
 */
function trt_import_run($seconds = 20) {
    if (trt_import_settings()['source'] === '') {
        return new WP_Error('trt_source', 'Enter the address of the source site first.');
    }
    // add_option fails when the row exists, which makes it a safe lock between processes.
    $locked = (int) get_option('trt_import_lock');
    if ($locked && $locked < time() - 10 * MINUTE_IN_SECONDS) {
        delete_option('trt_import_lock');
    }
    if (!add_option('trt_import_lock', time(), '', false)) {
        return new WP_Error('trt_busy', 'Another import is already running. Try again in a few minutes.');
    }
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';

    $deadline = time() + $seconds;
    if (function_exists('set_time_limit')) {
        @set_time_limit($seconds + 120);
    }

    $state = trt_import_state();
    $state['errors'] = [];
    $state['created'] = $state['updated'] = 0;
    $result = trt_import_passes($state, $deadline);

    if (is_wp_error($result)) {
        $state['errors'][] = $result->get_error_message();
    } else {
        trt_import_retry_images($deadline);
    }
    $state['last_run'] = time();
    $state['errors'] = array_slice($state['errors'], 0, 10);
    update_option('trt_import_state', $state, false);
    delete_option('trt_import_lock');
    return is_wp_error($result) ? $result : $state;
}

function trt_import_passes(&$state, $deadline) {
    $terms = trt_import_categories();
    if (is_wp_error($terms)) {
        return $terms;
    }
    if (!$state['started']) {
        $state['started'] = $state['cursor'] = gmdate('Y-m-d\TH:i:s\Z');
    }

    // New and changed posts. The hour of overlap costs little: unchanged posts are skipped.
    $after = gmdate('Y-m-d\TH:i:s\Z', strtotime($state['cursor']) - HOUR_IN_SECONDS);
    for ($page = 1; time() < $deadline; $page++) {
        $batch = trt_import_get('posts', [
            'modified_after' => $after, 'orderby' => 'modified', 'order' => 'asc', 'page' => $page,
        ]);
        if (is_wp_error($batch)) {
            return $batch;
        }
        foreach ($batch['items'] as $item) {
            if (time() >= $deadline) {
                return true;
            }
            trt_import_item($item, $terms, $state);
            $changed = $item['modified_gmt'] . 'Z';
            if (strtotime($changed) > strtotime($state['cursor'])) {
                $state['cursor'] = $changed;
            }
        }
        if ($page >= $batch['pages']) {
            break;
        }
    }

    // Older posts, newest first.
    while (!$state['complete'] && time() < $deadline) {
        $batch = trt_import_get('posts', [
            'before' => $state['started'], 'orderby' => 'date', 'order' => 'desc', 'page' => $state['page'],
        ]);
        if (is_wp_error($batch)) {
            return $batch;
        }
        $state['total'] = $batch['total'];
        foreach ($batch['items'] as $item) {
            if (time() >= $deadline) {
                return true; // The same page is read again next time; finished posts are skipped.
            }
            trt_import_item($item, $terms, $state);
        }
        if ($state['page'] >= $batch['pages']) {
            $state['complete'] = true;
        }
        $state['page']++;
        update_option('trt_import_state', $state, false);
    }
    return true;
}

/* ---------- Reading the source ---------- */

function trt_import_get($route, $params = []) {
    $params += ['per_page' => TRT_IMPORT_PER_PAGE];
    if ($route === 'posts') {
        $params['_embed'] = 'author,wp:featuredmedia,wp:term';
    }
    $url = untrailingslashit(trt_import_settings()['source']) . '/wp-json/wp/v2/' . $route;
    $response = wp_safe_remote_get(add_query_arg(array_map('rawurlencode', array_map('strval', $params)), $url), [
        'timeout'    => 20,
        'user-agent' => 'WordPress news import',
    ]);
    if (is_wp_error($response)) {
        return new WP_Error('trt_source', 'Could not reach the source site: ' . $response->get_error_message());
    }
    $code = wp_remote_retrieve_response_code($response);
    $items = json_decode(wp_remote_retrieve_body($response), true);
    if ($code === 400 && ($items['code'] ?? '') === 'rest_post_invalid_page_number') {
        return ['items' => [], 'total' => 0, 'pages' => 0];
    }
    if ($code !== 200 || !is_array($items)) {
        return new WP_Error('trt_source', sprintf('The source site answered %d for "%s".', $code, $route));
    }
    return [
        'items' => $items,
        'total' => (int) wp_remote_retrieve_header($response, 'x-wp-total'),
        'pages' => (int) wp_remote_retrieve_header($response, 'x-wp-totalpages'),
    ];
}

/** Source category ID => local term ID, creating what is missing and keeping parents. */
function trt_import_categories() {
    $source = [];
    $page = 1;
    do {
        $batch = trt_import_get('categories', ['per_page' => 100, 'page' => $page]);
        if (is_wp_error($batch)) {
            return $batch;
        }
        foreach ($batch['items'] as $item) {
            $source[$item['id']] = $item;
        }
    } while ($page++ < $batch['pages']);

    $map = [];
    foreach (array_keys($source) as $id) {
        trt_import_category($id, $source, $map);
    }
    return $map;
}

function trt_import_category($id, $source, &$map, $depth = 0) {
    if (isset($map[$id]) || !isset($source[$id]) || $depth > 10) {
        return $map[$id] ?? 0;
    }
    $item = $source[$id];
    $name = trt_plain_text($item['name']);
    $slug = trt_import_known_category(urldecode($item['slug']), $name);
    if ($slug) {
        $term = trt_category_term($slug) ?: get_category_by_slug($slug);
        $name = trt_get_all_categories()[$slug]['name'];
        $parent = 0;
    } else {
        $slug = $item['slug'];
        $term = get_category_by_slug($slug) ?: get_term_by('name', $name, 'category');
        $parent = $item['parent'] ? trt_import_category($item['parent'], $source, $map, $depth + 1) : 0;
    }
    if ($term) {
        return $map[$id] = $term->term_id;
    }
    if (empty($item['count']) && !array_filter($source, function ($other) use ($id) { return $other['parent'] === $id; })) {
        return 0; // Unused on the source: do not create it here.
    }
    $created = wp_insert_term($name, 'category', ['slug' => $slug, 'parent' => $parent]);
    return $map[$id] = is_wp_error($created) ? (int) $created->get_error_data('term_exists') : $created['term_id'];
}

/** This theme's category for a source category, or '' to mirror it under its own name. */
function trt_import_known_category($slug, $name) {
    // Other spellings used for the same section. Keep these to true synonyms.
    $aliases = [
        'sri-lanka'     => ['srilanka', 'sri lanka', 'srilanka-news', 'sri-lanka-news', 'இலங்கை செய்திகள்', 'இலங்கைச் செய்திகள்'],
        'tamil-nadu'    => ['tamilnadu', 'tamil nadu', 'tamilnadu-news', 'தமிழ்நாடு செய்திகள்', 'தமிழக செய்திகள்', 'தமிழகம்'],
        'world'         => ['world-news', 'international', 'உலக செய்திகள்', 'உலகச் செய்திகள்'],
        'sports'        => ['sport', 'sports-news', 'விளையாட்டு செய்திகள்', 'விளையாட்டுச் செய்திகள்'],
        'technology'    => ['tech', 'technology-news'],
        'politics'      => ['political', 'politics-news', 'அரசியல் செய்திகள்'],
        'economy'       => ['economic', 'economy-news'],
        'entertainment' => ['entertainment-news'],
        'opinion'       => ['opinions'],
    ];
    $slug = mb_strtolower($slug);
    $label = mb_strtolower($name);
    foreach (trt_get_all_categories() as $key => $category) {
        $names = array_merge([$key, $category['name']], $aliases[$key]);
        if (in_array($slug, $names, true) || in_array($label, $names, true)) {
            return $key;
        }
    }
    return '';
}

/* ---------- Writing posts ---------- */

function trt_import_find($source_id) {
    $ids = get_posts([
        'post_type'      => 'post',
        'post_status'    => ['publish', 'draft', 'pending', 'future', 'private', 'trash'],
        'meta_key'       => '_trt_source_id',
        'meta_value'     => $source_id,
        'posts_per_page' => 1,
        'fields'         => 'ids',
    ]);
    return $ids[0] ?? 0;
}

function trt_import_item($item, $terms, &$state) {
    $settings = trt_import_settings();
    $source_id = preg_replace('/^www\./', '', wp_parse_url($settings['source'], PHP_URL_HOST)) . ':' . (int) $item['id'];
    $id = trt_import_find($source_id);
    if ($id) {
        $post = get_post($id);
        $edited_here = $post->post_modified_gmt !== get_post_meta($id, '_trt_synced_at', true);
        if ($post->post_status === 'trash' || $edited_here || get_post_meta($id, '_trt_source_modified', true) === $item['modified_gmt']) {
            return;
        }
    }

    $title = trt_plain_text($item['title']['rendered'] ?? '');
    $content = $item['content']['rendered'] ?? '';
    if (!empty($item['content']['protected']) || ($title === '' && $content === '')) {
        return;
    }
    $tags = [];
    foreach ($item['_embedded']['wp:term'] ?? [] as $group) {
        foreach ($group as $term) {
            if (($term['taxonomy'] ?? '') === 'post_tag') {
                $tags[] = trt_plain_text($term['name']);
            }
        }
    }

    $data = [
        'post_type'     => 'post',
        'post_title'    => $title,
        'post_content'  => trt_import_clean($content),
        'post_excerpt'  => preg_replace('/\s*(\[…\]|\[\.\.\.\])$/u', '…', trt_plain_text($item['excerpt']['rendered'] ?? '')),
        'post_name'     => $item['slug'],
        'post_date_gmt' => str_replace('T', ' ', $item['date_gmt']),
        'post_date'     => get_date_from_gmt(str_replace('T', ' ', $item['date_gmt'])),
        'post_category' => array_values(array_unique(array_filter(array_map(function ($term) use ($terms) {
            return $terms[$term] ?? 0;
        }, $item['categories'] ?? [])))),
        'tags_input'    => $tags,
    ];
    if ($id) {
        $data['ID'] = $id;
    } else {
        $data['post_status'] = $settings['status'];
        $data['post_author'] = trt_import_author();
    }

    // wp_update_post keeps the current status; wp_insert_post would reset it to draft.
    $saved = $id ? wp_update_post(wp_slash($data), true) : wp_insert_post(wp_slash($data), true);
    if (is_wp_error($saved)) {
        $state['errors'][] = $title . ': ' . $saved->get_error_message();
        return;
    }
    $author = trt_plain_text($item['_embedded']['author'][0]['name'] ?? '');
    $image = $item['_embedded']['wp:featuredmedia'][0] ?? [];
    $meta = [
        '_trt_source_id'       => $source_id,
        '_trt_source_url'      => esc_url_raw($item['link']),
        '_trt_source_author'   => $author,
        '_trt_source_modified' => $item['modified_gmt'],
        '_trt_synced_at'       => get_post($saved)->post_modified_gmt,
    ];
    foreach ($meta as $key => $value) {
        update_post_meta($saved, $key, wp_slash($value));
    }
    $state[$id ? 'updated' : 'created']++;

    if (!empty($image['source_url']) && get_post_meta($saved, '_trt_source_image', true) !== $image['source_url']) {
        update_post_meta($saved, '_trt_image_pending', wp_slash([
            'url'     => esc_url_raw($image['source_url']),
            'caption' => trt_plain_text($image['caption']['rendered'] ?? ''),
            'tries'   => 0,
        ]));
        trt_import_image($saved);
    }
}

/** Imported posts belong to the first administrator; bylines show the source author. */
function trt_import_author() {
    static $author = null;
    if ($author === null) {
        $author = (int) (get_users(['role' => 'administrator', 'number' => 1, 'orderby' => 'ID', 'fields' => 'ID'])[0] ?? 0);
    }
    return $author;
}

/** Keep article markup and trusted video embeds; drop scripts, forms and everything else. */
function trt_import_clean($html) {
    $html = preg_replace('#<(script|style|noscript|form)\b[^>]*>.*?</\1>#is', '', $html);
    $allowed = wp_kses_allowed_html('post');
    $allowed['iframe'] = array_fill_keys(['src', 'width', 'height', 'title', 'allow', 'allowfullscreen', 'loading'], true);
    $html = wp_kses($html, $allowed);
    $html = preg_replace_callback('#<iframe\b[^>]*>(?:.*?</iframe>)?#is', function ($match) {
        $trusted = '#\bsrc="(?:https?:)?//(?:www\.|player\.|web\.)?(?:youtube\.com|youtube-nocookie\.com|vimeo\.com|dailymotion\.com|facebook\.com)/#i';
        return preg_match($trusted, $match[0]) ? $match[0] : '';
    }, $html);
    // Square brackets in the source are text, not shortcodes to run here.
    return trim(str_replace(['[', ']'], ['&#91;', '&#93;'], $html));
}

/** Copy the featured image into this site's media library. */
function trt_import_image($post_id) {
    $image = get_post_meta($post_id, '_trt_image_pending', true);
    if (!is_array($image)) {
        return;
    }
    $attachment = media_sideload_image($image['url'], $post_id, null, 'id');
    if (is_wp_error($attachment)) {
        if (++$image['tries'] >= 3) {
            delete_post_meta($post_id, '_trt_image_pending');
        } else {
            update_post_meta($post_id, '_trt_image_pending', wp_slash($image));
        }
        return;
    }
    if ($image['caption'] !== '') {
        wp_update_post(wp_slash(['ID' => $attachment, 'post_excerpt' => $image['caption']]));
    }
    set_post_thumbnail($post_id, $attachment);
    update_post_meta($post_id, '_trt_source_image', wp_slash($image['url']));
    delete_post_meta($post_id, '_trt_image_pending');
}

function trt_import_retry_images($deadline) {
    $ids = get_posts(['post_type' => 'post', 'post_status' => 'any', 'meta_key' => '_trt_image_pending', 'posts_per_page' => 10, 'fields' => 'ids']);
    foreach ($ids as $id) {
        if (time() >= $deadline) {
            return;
        }
        trt_import_image($id);
    }
}

/* ---------- Credit ---------- */

/** Source link for an imported post, or '' for our own posts or when credit is off. */
function trt_source_url($post_id) {
    return trt_import_settings()['credit'] ? (string) get_post_meta($post_id, '_trt_source_url', true) : '';
}

// Tell search engines where an imported story was first published.
add_filter('get_canonical_url', function ($url, $post) {
    return trt_source_url($post->ID) ?: $url;
}, 10, 2);
add_filter('aioseo_canonical_url', function ($url) {
    return is_singular('post') ? (trt_source_url(get_queried_object_id()) ?: $url) : $url;
});

/* ---------- Command line: wp trt-import ---------- */

if (defined('WP_CLI') && WP_CLI) {
    WP_CLI::add_command('trt-import', function () {
        do {
            $state = trt_import_run(60);
            if (is_wp_error($state)) {
                WP_CLI::error($state->get_error_message());
            }
            WP_CLI::log(sprintf('Added %d, updated %d', $state['created'], $state['updated']));
            foreach ($state['errors'] as $error) {
                WP_CLI::warning($error);
            }
        } while (!$state['complete']);
        WP_CLI::success('Import is up to date.');
    });
}
