<?php
/**
 * Data layer: one article shape and one set of URLs for WordPress and the preview.
 */
if (!defined('ABSPATH') && !defined('TRT_LOCAL_PREVIEW')) {
    exit;
}

function trt_is_preview() {
    return defined('TRT_LOCAL_PREVIEW');
}

/** Read a query parameter as a string; arrays and missing values become ''. */
function trt_request($key) {
    return isset($_GET[$key]) && is_string($_GET[$key]) ? trim($_GET[$key]) : '';
}

/** home | single | page | archive | search | latest | saved | 404 */
function trt_view() {
    if (trt_is_preview()) {
        if (!empty($GLOBALS['trt_preview_404'])) {
            return '404';
        }
        foreach (['p' => 'single', 'cat' => 'archive', 's' => 'search', 'page' => 'page'] as $key => $view) {
            if (isset($_GET[$key])) {
                return $view;
            }
        }
        $view = trt_request('trt_view');
        return in_array($view, ['latest', 'saved'], true) ? $view : 'home';
    }

    if (is_404()) return '404';
    if (is_search()) return 'search';
    if (is_page() && !is_front_page()) return 'page';
    if (is_singular()) return is_front_page() ? 'home' : 'single';
    if (is_archive()) return 'archive';
    if (get_query_var('trt_view') === 'saved') return 'saved';
    if (get_query_var('trt_view') || !is_front_page()) return 'latest';
    return 'home';
}

/* ---------- URLs ---------- */

function trt_view_url($view) {
    return home_url('/?trt_view=' . $view);
}

function trt_search_url($term) {
    return home_url('/?s=' . rawurlencode($term));
}

/** The WordPress term for one of our category slugs, matched by slug, then by Tamil name. */
function trt_category_term($slug) {
    static $terms = [];
    if (!array_key_exists($slug, $terms)) {
        $term = get_category_by_slug($slug);
        $known = trt_get_all_categories();
        if (!$term && isset($known[$slug])) {
            $term = get_term_by('name', $known[$slug]['name'], 'category');
        }
        $terms[$slug] = $term ?: null;
    }
    return $terms[$slug];
}

/** URL of a category, or '' when the site does not have it. */
function trt_category_url($slug) {
    if (trt_is_preview()) {
        return isset(trt_get_all_categories()[$slug]) ? home_url('/?cat=' . $slug) : '';
    }
    $term = trt_category_term($slug);
    return $term ? get_category_link($term) : '';
}

/** Our slug for a term. Terms created from a Tamil name have percent-encoded slugs. */
function trt_category_slug($term) {
    foreach (trt_get_all_categories() as $slug => $category) {
        if ($term->slug === $slug || $term->name === $category['name']) {
            return $slug;
        }
    }
    return $term->slug;
}

/**
 * Categories to show in the menu, footer and front page: the theme's own, then any other
 * top-level category that has posts (for example, ones created by the news import).
 */
function trt_site_categories() {
    static $list = null;
    if ($list !== null) {
        return $list;
    }
    $list = [];
    $shown = [];
    foreach (trt_get_all_categories() as $slug => $category) {
        $url = trt_category_url($slug);
        if ($url) {
            $list[$slug] = ['name' => $category['name'], 'url' => $url];
            if (!trt_is_preview()) {
                $shown[] = trt_category_term($slug)->term_id;
            }
        }
    }
    if (!trt_is_preview()) {
        $others = get_categories([
            'parent' => 0, 'hide_empty' => true, 'orderby' => 'count', 'order' => 'DESC', 'number' => 6,
            'exclude' => array_merge($shown, [(int) get_option('default_category')]),
        ]);
        foreach ($others as $term) {
            $list[$term->slug] = ['name' => trt_plain_text($term->name), 'url' => get_category_link($term)];
        }
    }
    return $list;
}

function trt_find_page($key) {
    static $found = [];
    if (!array_key_exists($key, $found)) {
        $ids = get_option('trt_page_ids', []);
        $page = !empty($ids[$key]) ? get_post($ids[$key]) : null;
        $page = $page ?: get_page_by_path($key);
        if ($page && ($page->post_type !== 'page' || $page->post_status !== 'publish')) {
            $page = null;
        }
        $found[$key] = $page;
    }
    return $found[$key];
}

function trt_page_url($key) {
    if (trt_is_preview()) {
        return home_url('/?page=' . $key);
    }
    $page = trt_find_page($key);
    return $page ? get_permalink($page) : '';
}

/** Absolute form of a URL, for metadata and share links. */
function trt_absolute_url($url) {
    return strpos($url, '/') === 0 && strpos($url, '//') !== 0 ? 'https://trttamiloli.com' . $url : $url;
}

/* ---------- Articles ---------- */

function trt_placeholder_image() {
    return get_template_directory_uri() . '/assets/images/placeholder.svg';
}

function trt_plain_text($html) {
    return trim(html_entity_decode(wp_strip_all_tags($html), ENT_QUOTES, 'UTF-8'));
}

/** Convert a WP_Post into the theme's article array. Text fields are plain text, not HTML. */
function trt_article_from_post($post, $with_content = false) {
    $categories = get_the_category($post->ID);
    $category = $categories ? $categories[0] : null;
    if ($category && $category->slug === 'uncategorized') {
        $category = null; // Readers see the general label instead.
    }
    $tags = get_the_tags($post->ID);
    $time = get_post_timestamp($post);

    $article = [
        'id'            => $post->ID,
        'url'           => get_permalink($post),
        'title'         => trt_plain_text(get_the_title($post)),
        'slug'          => $post->post_name,
        'category'      => $category ? trt_category_slug($category) : 'all',
        'category_name' => $category ? trt_plain_text($category->name) : 'செய்திகள்',
        'is_hero'       => is_sticky($post->ID),
        'is_breaking'   => trt_is_breaking($post->ID),
        'image'         => get_the_post_thumbnail_url($post, 'trt-hero-large') ?: trt_placeholder_image(),
        'image_card'    => get_the_post_thumbnail_url($post, 'trt-card-medium') ?: trt_placeholder_image(),
        'image_caption' => trt_plain_text(get_the_post_thumbnail_caption($post)),
        'excerpt'       => trt_plain_text(get_the_excerpt($post)),
        'author'        => get_post_meta($post->ID, '_trt_source_author', true) ?: get_the_author_meta('display_name', $post->post_author),
        'source_url'    => trt_source_url($post->ID),
        'date'          => wp_date('Y-m-d', $time),
        'time'          => wp_date('g:i A', $time),
        'published'     => wp_date('c', $time),
        'modified'      => wp_date('c', get_post_timestamp($post, 'modified')),
        'views'         => trt_get_post_views($post->ID),
        'tags'          => is_array($tags) ? wp_list_pluck($tags, 'name') : [],
    ];

    if ($with_content) {
        // Blocks and shortcodes expect the global post to be set.
        $previous = $GLOBALS['post'] ?? null;
        $GLOBALS['post'] = $post;
        setup_postdata($post);
        $article['content'] = post_password_required($post) ? '' : apply_filters('the_content', $post->post_content);
        $GLOBALS['post'] = $previous;
        if ($previous) {
            setup_postdata($previous);
        }
    }
    return $article;
}

function trt_demo_articles_full() {
    static $articles = null;
    if ($articles === null) {
        $articles = array_map(function ($article) {
            $time = strtotime($article['date'] . ' ' . $article['time']);
            return [
                'url'        => home_url('/?p=' . $article['id']),
                'image_card' => str_replace('.jpg', '-640.jpg', $article['image']),
                'published'  => date('c', $time),
                'modified'   => date('c', $time),
            ] + $article;
        }, trt_get_demo_articles());
        usort($articles, function ($a, $b) {
            return strcmp($b['published'], $a['published']);
        });
    }
    return $articles;
}

/**
 * Query articles.
 *
 * Args: category, s, posts_per_page, paged, exclude (IDs), orderby ('date'|'views'),
 * since (strtotime string), breaking (bool), with_content (bool).
 *
 * @return array{items: array, total: int, pages: int}
 */
function trt_query_articles($args = []) {
    $args += [
        'category' => '', 's' => '', 'posts_per_page' => 20, 'paged' => 1, 'exclude' => [],
        'orderby' => 'date', 'since' => '', 'breaking' => false, 'with_content' => false,
    ];
    $per_page = max(1, (int) $args['posts_per_page']);
    $paged = max(1, (int) $args['paged']);
    $category = $args['category'] === 'all' ? '' : $args['category'];

    if (!trt_is_preview()) {
        $query_args = [
            'post_type'           => 'post',
            'post_status'         => 'publish',
            'has_password'        => false,
            'posts_per_page'      => $per_page,
            'paged'               => $paged,
            'post__not_in'        => $args['exclude'],
            'ignore_sticky_posts' => true,
        ];
        if ($category !== '') {
            $term = trt_category_term($category);
            if (!$term) {
                return ['items' => [], 'total' => 0, 'pages' => 0];
            }
            $query_args['cat'] = $term->term_id;
        }
        if ($args['s'] !== '') {
            $query_args['s'] = $args['s'];
        }
        if ($args['since']) {
            $query_args['date_query'] = [['after' => $args['since']]];
        }
        if ($args['orderby'] === 'views') {
            $query_args['meta_key'] = 'trt_post_views_count';
            $query_args['orderby'] = ['meta_value_num' => 'DESC', 'date' => 'DESC'];
        }
        if ($args['breaking']) {
            $query_args['meta_query'] = [['key' => 'trt_is_breaking', 'value' => '1']];
        }
        $query = new WP_Query($query_args);
        return [
            'items' => array_map(function ($post) use ($args) {
                return trt_article_from_post($post, $args['with_content']);
            }, $query->posts),
            'total' => (int) $query->found_posts,
            'pages' => (int) $query->max_num_pages,
        ];
    }

    $items = array_filter(trt_demo_articles_full(), function ($article) use ($args, $category) {
        if (in_array($article['id'], $args['exclude'], true)) return false;
        if ($category !== '' && $article['category'] !== $category) return false;
        if ($args['breaking'] && !$article['is_breaking']) return false;
        if ($args['s'] !== '') {
            $text = implode(' ', array_merge([$article['title'], $article['excerpt'], $article['category_name']], $article['tags']));
            return mb_stripos($text, $args['s'], 0, 'UTF-8') !== false;
        }
        return true;
    });
    $items = array_values($items);
    if ($args['orderby'] === 'views') {
        usort($items, function ($a, $b) {
            return $b['views'] <=> $a['views'];
        });
    }
    $total = count($items);
    $items = array_slice($items, ($paged - 1) * $per_page, $per_page);
    if (!$args['with_content']) {
        $items = array_map(function ($article) {
            unset($article['content']);
            return $article;
        }, $items);
    }
    return ['items' => $items, 'total' => $total, 'pages' => (int) ceil($total / $per_page)];
}

function trt_get_articles($args = []) {
    return trt_query_articles($args)['items'];
}

/** The newest pinned ("sticky") post leads the front page; otherwise the newest post. */
function trt_get_lead_article() {
    if (trt_is_preview()) {
        foreach (trt_get_articles() as $article) {
            if ($article['is_hero']) {
                return $article;
            }
        }
    } else {
        $sticky = get_option('sticky_posts');
        if ($sticky) {
            $posts = get_posts(['post__in' => $sticky, 'posts_per_page' => 1, 'has_password' => false]);
            if ($posts) {
                return trt_article_from_post($posts[0]);
            }
        }
    }
    return trt_get_articles(['posts_per_page' => 1])[0] ?? null;
}

/** Most read in the last week, topped up with all-time and then newest articles. */
function trt_get_trending($count = 5, $with_content = false) {
    $items = [];
    $sources = [
        ['orderby' => 'views', 'since' => '7 days ago'],
        ['orderby' => 'views'],
        [],
    ];
    foreach ($sources as $source) {
        $missing = $count - count($items);
        if ($missing < 1) {
            break;
        }
        $items = array_merge($items, trt_get_articles($source + [
            'posts_per_page' => $missing,
            'exclude'        => array_column($items, 'id'),
            'with_content'   => $with_content,
        ]));
    }
    return $items;
}

/** Breaking stories, or the newest headlines when nothing is breaking. */
function trt_get_ticker() {
    $breaking = trt_get_articles(['breaking' => true, 'posts_per_page' => 5, 'since' => '2 days ago']);
    return [
        'is_breaking' => (bool) $breaking,
        'items'       => $breaking ?: trt_get_articles(['posts_per_page' => 5]),
    ];
}

function trt_get_related($article, $count = 3) {
    $items = trt_get_articles(['category' => $article['category'], 'exclude' => [$article['id']], 'posts_per_page' => $count]);
    if (count($items) < $count) {
        $items = array_merge($items, trt_get_articles([
            'exclude'        => array_merge([$article['id']], array_column($items, 'id')),
            'posts_per_page' => $count - count($items),
        ]));
    }
    return $items;
}

function trt_get_popular_tags($count = 10) {
    if (!trt_is_preview()) {
        $tags = get_tags(['orderby' => 'count', 'order' => 'DESC', 'number' => $count]);
        return is_array($tags) ? array_map(function ($tag) {
            return ['name' => $tag->name, 'url' => get_tag_link($tag)];
        }, $tags) : [];
    }
    $counts = array_count_values(array_merge(...array_column(trt_get_demo_articles(), 'tags')));
    arsort($counts);
    return array_map(function ($name) {
        return ['name' => (string) $name, 'url' => trt_search_url($name)];
    }, array_slice(array_keys($counts), 0, $count));
}

/** The article being viewed on a single page, or null. */
function trt_get_current_article() {
    if (trt_view() !== 'single') {
        return null;
    }
    if (!trt_is_preview()) {
        $post = get_queried_object();
        return $post instanceof WP_Post ? trt_article_from_post($post) : null;
    }
    foreach (trt_demo_articles_full() as $article) {
        if ((string) $article['id'] === trt_request('p')) {
            return $article;
        }
    }
    return null;
}

/** Articles for the current archive, search or latest page. */
function trt_get_listing() {
    if (!trt_is_preview()) {
        global $wp_query;
        return [
            'items'   => array_map('trt_article_from_post', $wp_query->posts),
            'total'   => (int) $wp_query->found_posts,
            'pages'   => (int) $wp_query->max_num_pages,
            'current' => max(1, (int) get_query_var('paged')),
        ];
    }
    $paged = max(1, (int) trt_request('paged'));
    if (trt_view() === 'search' && trt_request('s') === '') {
        return ['items' => [], 'total' => 0, 'pages' => 0, 'current' => 1];
    }
    return trt_query_articles([
        'category' => trt_request('cat'), 's' => trt_request('s'), 'paged' => $paged, 'posts_per_page' => 6,
    ]) + ['current' => $paged];
}

/* ---------- Per-post values ---------- */

function trt_get_post_views($post_id) {
    return (int) get_post_meta($post_id, 'trt_post_views_count', true);
}

function trt_is_breaking($post_id) {
    return get_post_meta($post_id, 'trt_is_breaking', true) === '1';
}

/** Estimated reading time: about 150 Tamil words a minute, five characters a word. */
function trt_reading_time($content) {
    $words = mb_strlen(wp_strip_all_tags($content), 'UTF-8') / 5;
    $minutes = max(1, (int) ceil($words / 150));
    return $minutes === 1 ? '1 நிமிட வாசிப்பு' : $minutes . ' நிமிட வாசிப்பு';
}

function trt_tamil_date($timestamp, $with_weekday = false) {
    $days = ['ஞாயிறு', 'திங்கள்', 'செவ்வாய்', 'புதன்', 'வியாழன்', 'வெள்ளி', 'சனி'];
    $months = ['ஜனவரி', 'பிப்ரவரி', 'மார்ச்', 'ஏப்ரல்', 'மே', 'ஜூன்', 'ஜூலை', 'ஆகஸ்ட்', 'செப்டம்பர்', 'அக்டோபர்', 'நவம்பர்', 'டிசம்பர்'];
    [$weekday, $day, $month, $year] = explode(' ', wp_date('w j n Y', $timestamp));
    $date = $day . ' ' . $months[$month - 1] . ' ' . $year;
    return $with_weekday ? $days[$weekday] . ', ' . $date : $date;
}
