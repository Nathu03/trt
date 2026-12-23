<?php
/**
 * Titles, social sharing tags, structured data and the early theme script.
 */
if (!defined('ABSPATH') && !defined('TRT_LOCAL_PREVIEW')) {
    exit;
}

const TRT_SITE_NAME = 'TRT தமிழ் ஒலி | TRT Tamil Olli';
const TRT_SITE_DESCRIPTION = 'இலங்கை, தமிழ்நாடு மற்றும் உலகத் தமிழர்களுக்கான நம்பகமான செய்தித் தளம்.';

/** Title for the standalone preview. WordPress builds its own through title-tag. */
function trt_document_title() {
    $article = trt_get_current_article();
    $titles = [
        'home'    => 'TRT தமிழ் ஒலி: நம்பகமான செய்தித் தளம்',
        'single'  => $article['title'] ?? '',
        'archive' => (trt_get_all_categories()[trt_request('cat')]['name'] ?? '') . ' செய்திகள்',
        'search'  => 'தேடல்: ' . trt_request('s'),
        'page'    => trt_get_static_pages()[trt_request('page')]['title'] ?? '',
        'latest'  => 'அனைத்து செய்திகள்',
        'saved'   => 'சேமித்த செய்திகள்',
        '404'     => 'பக்கம் கிடைக்கவில்லை',
    ];
    $view = trt_view();
    return $titles[$view] . ($view === 'home' ? '' : ' | TRT தமிழ் ஒலி');
}

function trt_seo_plugin_active() {
    return defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || defined('AIOSEO_VERSION') || defined('SEOPRESS_VERSION');
}

function trt_head_meta() {
    $assets = get_template_directory_uri() . '/assets';
    echo '<meta name="theme-color" content="#0B1F3A">' . "\n";
    echo '<link rel="manifest" href="' . esc_url($assets . '/manifest.json') . '">' . "\n";
    if (trt_is_preview() || !has_site_icon()) {
        echo '<link rel="icon" href="' . esc_url($assets . '/images/icon-192.png') . '">' . "\n";
        echo '<link rel="apple-touch-icon" href="' . esc_url($assets . '/images/icon-192.png') . '">' . "\n";
    }

    // Set the saved theme before first paint so dark mode never flashes white.
    $rest = trt_is_preview() ? '/?rest_route=/trt/v1/' : rest_url('trt/v1/');
    echo '<script>window.TRT=' . wp_json_encode(['rest' => $rest], JSON_HEX_TAG) . ';'
        . '(function(){var t;try{t=localStorage.getItem("trt-theme")}catch(e){}'
        . 'document.documentElement.dataset.theme=t||(matchMedia("(prefers-color-scheme: dark)").matches?"dark":"light")})()</script>' . "\n";

    if (trt_seo_plugin_active()) {
        return;
    }

    $article = trt_get_current_article();
    $is_home = trt_view() === 'home';
    $image = $assets . '/images/share.png';
    if ($article && $article['image'] !== trt_placeholder_image()) {
        $image = $article['image'];
    }
    $image = trt_absolute_url($image);
    $title = $article ? $article['title'] : (trt_is_preview() ? trt_document_title() : wp_get_document_title());
    $description = $article && $article['excerpt'] ? $article['excerpt'] : TRT_SITE_DESCRIPTION;

    $meta = [
        ['name', 'description', $description],
        ['property', 'og:site_name', TRT_SITE_NAME],
        ['property', 'og:locale', 'ta_IN'],
        ['property', 'og:type', $article ? 'article' : 'website'],
        ['property', 'og:title', $title],
        ['property', 'og:description', $description],
        ['property', 'og:image', $image],
        ['name', 'twitter:card', 'summary_large_image'],
        ['name', 'twitter:title', $title],
        ['name', 'twitter:description', $description],
        ['name', 'twitter:image', $image],
    ];
    if ($article) {
        $url = trt_absolute_url($article['url']);
        $meta[] = ['property', 'og:url', $url];
        $meta[] = ['property', 'article:published_time', $article['published']];
        $meta[] = ['property', 'article:modified_time', $article['modified']];
        if (trt_is_preview()) {
            echo '<link rel="canonical" href="' . esc_url($url) . '">' . "\n";
        }
    } elseif ($is_home) {
        $meta[] = ['property', 'og:url', trt_absolute_url(home_url('/'))];
    }
    foreach ($meta as [$attribute, $name, $content]) {
        echo '<meta ' . $attribute . '="' . $name . '" content="' . esc_attr($content) . '">' . "\n";
    }

    if ($article) {
        trt_render_schema([
            '@type'            => 'NewsArticle',
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $url],
            'headline'         => $title,
            'description'      => $description,
            'image'            => [$image],
            'datePublished'    => $article['published'],
            'dateModified'     => $article['modified'],
            'articleSection'   => $article['category_name'],
            'inLanguage'       => 'ta',
            'author'           => ['@type' => 'Person', 'name' => $article['author']],
            'publisher'        => trt_publisher_schema(),
        ]);
    } elseif ($is_home) {
        $home = trt_absolute_url(home_url('/'));
        trt_render_schema([
            '@type'           => 'WebSite',
            'name'            => TRT_SITE_NAME,
            'url'             => $home,
            'inLanguage'      => 'ta',
            'publisher'       => trt_publisher_schema(),
            'potentialAction' => [
                '@type'       => 'SearchAction',
                'target'      => $home . '?s={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ]);
    }
}
add_action('wp_head', 'trt_head_meta', 2);

function trt_publisher_schema() {
    return [
        '@type' => 'NewsMediaOrganization',
        'name'  => TRT_SITE_NAME,
        'url'   => trt_absolute_url(home_url('/')),
        'logo'  => [
            '@type' => 'ImageObject',
            'url'   => trt_absolute_url(get_template_directory_uri() . '/assets/images/logo.png'),
        ],
    ];
}

function trt_render_schema($schema) {
    // JSON_HEX_TAG keeps a "</script>" in a headline from closing the tag.
    echo '<script type="application/ld+json">'
        . wp_json_encode(['@context' => 'https://schema.org'] + $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG)
        . "</script>\n";
}
