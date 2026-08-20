<?php
/**
 * TRT Tamil Olli Theme Functions and Definitions
 * Package: TRT Tamil Olli
 */

if (!defined('ABSPATH') && !defined('TRT_LOCAL_PREVIEW')) {
    exit; // Exit if accessed directly
}

require_once __DIR__ . '/inc/demo-data.php';

if (!function_exists('trt_setup')) :
    /**
     * Sets up theme defaults and registers support for various WordPress features.
     */
    function trt_setup() {
        // Add default posts and comments RSS feed links to head.
        add_theme_support('automatic-feed-links');

        // Let WordPress manage the document title.
        add_theme_support('title-tag');

        // Enable support for Post Thumbnails on posts and pages.
        add_theme_support('post-thumbnails');
        set_post_thumbnail_size(800, 450, true);
        add_image_size('trt-hero-large', 1200, 675, true);
        add_image_size('trt-card-medium', 600, 375, true);
        add_image_size('trt-thumb-small', 150, 100, true);

        // Register navigation menus.
        register_nav_menus([
            'primary-menu' => esc_html__('Primary Header Navigation', 'trt-tamil-olli'),
            'footer-menu'  => esc_html__('Footer Quick Links', 'trt-tamil-olli'),
        ]);

        // Switch default core markup to output valid HTML5.
        add_theme_support('html5', [
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        ]);

        // Add theme support for selective refresh for widgets.
        add_theme_support('customize-selective-refresh-widgets');
    }
endif;
add_action('after_setup_theme', 'trt_setup');

/**
 * Enqueue scripts and styles.
 */
function trt_scripts() {
    // Google Fonts
    wp_enqueue_style('trt-google-fonts', 'https://fonts.googleapis.com/css2?family=Noto+Sans+Tamil:wght@400;500;600;700&family=Noto+Serif+Tamil:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap', [], null);

    // Theme stylesheet
    wp_enqueue_style('trt-style', get_stylesheet_uri(), [], '1.0.0');

    // FontAwesome icons for social & UI elements
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css', [], '6.5.1');
}
add_action('wp_enqueue_scripts', 'trt_scripts');

/**
 * Calculate estimated reading time for Tamil articles
 */
function trt_reading_time($content) {
    $word_count = mb_strlen(strip_tags($content), 'UTF-8') / 5;
    $reading_time = ceil($word_count / 150); // Average Tamil reading speed ~150 wpm
    return ($reading_time < 1) ? '1 நிமிடம் வாசிப்பு' : $reading_time . ' நிமிடங்கள் வாசிப்பு';
}

/**
 * Get and Track Post Views
 */
function trt_get_post_views($post_id) {
    $count_key = 'trt_post_views_count';
    $count = get_post_meta($post_id, $count_key, true);
    if ($count === '') {
        delete_post_meta($post_id, $count_key);
        add_post_meta($post_id, $count_key, '0');
        return "0";
    }
    return $count;
}

function trt_set_post_views($post_id) {
    $count_key = 'trt_post_views_count';
    $count = get_post_meta($post_id, $count_key, true);
    if ($count === '') {
        $count = 0;
        delete_post_meta($post_id, $count_key);
        add_post_meta($post_id, $count_key, '0');
    } else {
        $count++;
        update_post_meta($post_id, $count_key, $count);
    }
}

/**
 * Output Schema.org JSON-LD for SEO & NewsArticle Search Engine Indexing
 */
function trt_render_schema_jsonld($article = null) {
    if (!$article && function_exists('is_single') && is_single()) {
        global $post;
        $article = [
            'title' => get_the_title(),
            'excerpt' => get_the_excerpt(),
            'image' => get_the_post_thumbnail_url($post->ID, 'full'),
            'date' => get_the_date('c'),
            'updated' => get_the_modified_date('c'),
            'author' => get_the_author(),
            'url' => get_permalink()
        ];
    }

    $schema = [
        "@context" => "https://schema.org",
        "@type" => "NewsArticle",
        "mainEntityOfPage" => [
            "@type" => "WebPage",
            "@id" => $article['url'] ?? 'https://trttamiloli.com'
        ],
        "headline" => $article['title'] ?? 'TRT தமிழ் ஒலி | TRT Tamil Olli',
        "description" => $article['excerpt'] ?? 'இலங்கை, தமிழ்நாடு மற்றும் உலகத் தமிழர்களுக்கான நம்பகமான செய்தித் தளம்.',
        "image" => [
            $article['image'] ?? 'https://trttamiloli.com/wp-content/themes/trt-tamil-olli/assets/images/sri_lanka.jpg'
        ],
        "datePublished" => $article['date'] ?? '2026-08-20T10:30:00+05:30',
        "dateModified" => $article['updated'] ?? '2026-08-20T10:30:00+05:30',
        "author" => [
            "@type" => "Person",
            "name" => $article['author'] ?? 'TRT தமிழ் ஒலி செய்தியாளர்'
        ],
        "publisher" => [
            "@type" => "Organization",
            "name" => "TRT தமிழ் ஒலி | TRT Tamil Olli",
            "url" => "https://trttamiloli.com",
            "logo" => [
                "@type" => "ImageObject",
                "url" => "https://trttamiloli.com/assets/logo.png"
            ]
        ]
    ];

    echo '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>' . "\n";
}

/**
 * Auto-Seeder for WordPress Admin Import
 */
function trt_seed_demo_content_wp() {
    if (get_option('trt_demo_seeded')) return;

    $articles = trt_get_demo_articles();
    foreach ($articles as $art) {
        $cat_id = wp_create_category($art['category_name']);
        
        $post_data = [
            'post_title'    => $art['title'],
            'post_content'  => $art['content'],
            'post_excerpt'  => $art['excerpt'],
            'post_status'   => 'publish',
            'post_author'   => 1,
            'post_category' => [$cat_id],
            'tags_input'    => $art['tags']
        ];
        $post_id = wp_insert_post($post_data);
        if ($post_id && !is_wp_error($post_id)) {
            update_post_meta($post_id, 'trt_post_views_count', $art['views']);
        }
    }

    // Create Mandatory Static Pages
    $pages = [
        'எங்களைப் பற்றி' => 'TRT தமிழ் ஒலி (TRT Tamil Olli) என்பது இலங்கை, தமிழ்நாடு மற்றும் உலகெங்கும் வாழும் தமிழ் பேசும் மக்களுக்கான முன்னணி டிஜிட்டல் செய்தி இணையத்தளமாகும்.',
        'ஆசிரியர் குழு' => 'எமது ஆசிரியர் குழு நடுநிலைமை, துல்லியம் மற்றும் மக்கள் சார்ந்த செய்தி சேவையை வழங்கும் வல்லுநர்களைக் கொண்டுள்ளது.',
        'தொடர்பு' => 'மின்னஞ்சல்: news@trttamiloli.com | தொலைபேசி: +94 11 234 5678 / +91 44 876 54321',
        'விளம்பரம்' => 'எமது செய்தித் தளத்தில் உங்கள் வர்த்தக விளம்பரங்களை வெளியிட தொடர்பு கொள்ளவும்: ads@trttamiloli.com',
        'தனியுரிமைக் கொள்கை' => 'TRT தமிழ் ஒலி வாசகர்களின் தனியுரிமைக்கு முன்னுரிமை அளிக்கிறது.',
        'விதிமுறைகள் மற்றும் நிபந்தனைகள்' => 'எமது இணையத்தளத்தைப் பயன்படுத்தும் விதிமுறைகள் பற்றிய தகவல்கள்.',
        'மறுப்புறுதி' => 'TRT தமிழ் ஒலி தளத்தில் வெளியிடப்படும் தகவல்களின் பொறப்புறுதி சார்ந்த அறிவிப்பு.',
        'குக்கி கொள்கை' => 'எங்கள் தளம் வாசக அனுபவத்தை மேம்படுத்த குக்கீகளைப் பயன்படுத்துகிறது.'
    ];

    foreach ($pages as $p_title => $p_content) {
        wp_insert_post([
            'post_title'   => $p_title,
            'post_content' => $p_content,
            'post_status'  => 'publish',
            'post_type'    => 'page'
        ]);
    }

    update_option('trt_demo_seeded', true);
}
add_action('admin_init', 'trt_seed_demo_content_wp');

/**
 * Register Custom REST API Endpoints for TRT Tamil Oli Frontend & Mobile Apps
 * Namespace: trt/v1
 */
function trt_register_rest_routes() {
    register_rest_route('trt/v1', '/home', [
        'methods'  => 'GET',
        'callback' => 'trt_rest_get_home_data',
        'permission_callback' => '__return_true'
    ]);

    register_rest_route('trt/v1', '/breaking-news', [
        'methods'  => 'GET',
        'callback' => 'trt_rest_get_breaking_news',
        'permission_callback' => '__return_true'
    ]);

    register_rest_route('trt/v1', '/latest-news', [
        'methods'  => 'GET',
        'callback' => 'trt_rest_get_latest_news',
        'permission_callback' => '__return_true'
    ]);

    register_rest_route('trt/v1', '/trending', [
        'methods'  => 'GET',
        'callback' => 'trt_rest_get_trending_news',
        'permission_callback' => '__return_true'
    ]);

    register_rest_route('trt/v1', '/category/(?P<slug>[a-zA-Z0-9-]+)', [
        'methods'  => 'GET',
        'callback' => 'trt_rest_get_category_news',
        'permission_callback' => '__return_true'
    ]);

    register_rest_route('trt/v1', '/search', [
        'methods'  => 'GET',
        'callback' => 'trt_rest_search_news',
        'permission_callback' => '__return_true'
    ]);
}
if (function_exists('add_action')) {
    add_action('rest_api_init', 'trt_register_rest_routes');
}

function trt_rest_get_home_data() {
    $articles = trt_get_articles();
    $lead_article = $articles[0] ?? null;
    $secondary_heroes = array_slice($articles, 1, 3);
    $latest_articles = array_slice($articles, 0, 6);

    $sri_lanka = array_values(array_filter($articles, fn($a) => $a['category'] === 'sri-lanka'));
    $tamil_nadu = array_values(array_filter($articles, fn($a) => $a['category'] === 'tamil-nadu'));
    $world = array_values(array_filter($articles, fn($a) => $a['category'] === 'world'));

    usort($articles, fn($a, $b) => $b['views'] - $a['views']);
    $trending = array_slice($articles, 0, 5);

    $response = [
        'status' => 'success',
        'brand' => 'TRT தமிழ் ஒலி | TRT Tamil Olli',
        'breaking_news' => trt_get_breaking_news_list(),
        'hero' => [
            'lead' => $lead_article,
            'secondary' => $secondary_heroes
        ],
        'latest' => $latest_articles,
        'categories' => [
            'sri_lanka' => array_slice($sri_lanka, 0, 4),
            'tamil_nadu' => array_slice($tamil_nadu, 0, 4),
            'world' => array_slice($world, 0, 4)
        ],
        'trending' => $trending
    ];

    if (function_exists('rest_ensure_response')) {
        return rest_ensure_response($response);
    }
    return $response;
}

function trt_rest_get_breaking_news() {
    $response = [
        'status' => 'success',
        'items'  => trt_get_breaking_news_list()
    ];
    return function_exists('rest_ensure_response') ? rest_ensure_response($response) : $response;
}

function trt_rest_get_latest_news($request = null) {
    $per_page = 10;
    $page     = 1;
    if ($request && method_exists($request, 'get_param')) {
        $per_page = intval($request->get_param('per_page') ?: 10);
        $page     = intval($request->get_param('page') ?: 1);
    }
    $articles = trt_get_articles(['posts_per_page' => 50]);

    $total = count($articles);
    $offset = ($page - 1) * $per_page;
    $paged_items = array_slice($articles, $offset, $per_page);

    $response = [
        'status'      => 'success',
        'page'        => $page,
        'per_page'    => $per_page,
        'total'       => $total,
        'total_pages' => (int)ceil($total / $per_page),
        'items'       => $paged_items
    ];
    return function_exists('rest_ensure_response') ? rest_ensure_response($response) : $response;
}

function trt_rest_get_trending_news() {
    $articles = trt_get_articles();
    usort($articles, fn($a, $b) => $b['views'] - $a['views']);
    $response = [
        'status' => 'success',
        'items'  => array_slice($articles, 0, 5)
    ];
    return function_exists('rest_ensure_response') ? rest_ensure_response($response) : $response;
}

function trt_rest_get_category_news($request = null) {
    $slug = is_array($request) ? ($request['slug'] ?? 'sri-lanka') : ($request ? $request['slug'] : 'sri-lanka');
    $all_cats = trt_get_all_categories();
    $cat_info = $all_cats[$slug] ?? ['name' => ucfirst($slug), 'slug' => $slug];
    $articles = trt_get_articles(['category' => $slug]);

    $response = [
        'status'   => 'success',
        'category' => $cat_info,
        'items'    => $articles
    ];
    return function_exists('rest_ensure_response') ? rest_ensure_response($response) : $response;
}

function trt_rest_search_news($request = null) {
    $query = '';
    if ($request && method_exists($request, 'get_param')) {
        $query = $request->get_param('s') ?: $request->get_param('search') ?: '';
    }
    $articles = trt_get_articles(['s' => $query]);

    $response = [
        'status' => 'success',
        'query'  => $query,
        'total'  => count($articles),
        'items'  => $articles
    ];
    return function_exists('rest_ensure_response') ? rest_ensure_response($response) : $response;
}

