<?php
/**
 * Reusable pieces of markup.
 */
if (!defined('ABSPATH') && !defined('TRT_LOCAL_PREVIEW')) {
    exit;
}

function trt_social_networks() {
    return [
        'facebook'  => 'Facebook',
        'whatsapp'  => 'WhatsApp',
        'x'         => 'X',
        'telegram'  => 'Telegram',
        'youtube'   => 'YouTube',
        'instagram' => 'Instagram',
    ];
}

/** Links to the profiles set in Customizer > TRT: Social & contact. */
function trt_social_links() {
    $links = '';
    foreach (trt_social_networks() as $key => $label) {
        $url = get_theme_mod('trt_social_' . $key, '');
        if ($url) {
            $links .= '<a href="' . esc_url($url) . '" target="_blank" rel="noopener" aria-label="' . esc_attr($label) . '">' . trt_icon($key) . '</a>';
        }
    }
    if (!trt_is_preview()) {
        $links .= '<a href="' . esc_url(get_feed_link()) . '" aria-label="RSS">' . trt_icon('rss') . '</a>';
    }
    if ($links) {
        echo '<div class="social-links">' . $links . '</div>';
    }
}

function trt_brand() {
    echo '<a href="' . esc_url(home_url('/')) . '" class="brand"><span class="brand-mark">TRT</span><span class="brand-name">தமிழ் ஒலி</span></a>';
}

/** Header navigation: the assigned menu, or the news categories this site has. */
function trt_primary_nav($class) {
    if (!trt_is_preview() && has_nav_menu('primary-menu')) {
        wp_nav_menu(['theme_location' => 'primary-menu', 'container' => false, 'menu_class' => $class, 'depth' => 1]);
        return;
    }
    $view = trt_view();
    $current = '';
    if ($view === 'archive') {
        if (trt_is_preview()) {
            $current = trt_request('cat');
        } elseif (is_category()) {
            $current = trt_category_slug(get_queried_object());
        }
    }
    $items = [[home_url('/'), 'முகப்பு', $view === 'home']];
    foreach (trt_get_all_categories() as $slug => $category) {
        $url = trt_category_url($slug);
        if ($url) {
            $items[] = [$url, $category['name'], $slug === $current];
        }
    }
    echo '<ul class="' . esc_attr($class) . '">';
    foreach ($items as [$url, $name, $active]) {
        echo '<li><a href="' . esc_url($url) . '"' . ($active ? ' aria-current="page"' : '') . '>' . esc_html($name) . '</a></li>';
    }
    echo '</ul>';
}

/** Publish date. The script turns recent ones into "2 மணி நேரத்திற்கு முன்". */
function trt_time($article) {
    return '<time datetime="' . esc_attr($article['published']) . '">' . esc_html(trt_tamil_date(strtotime($article['published']))) . '</time>';
}

function trt_save_button($article, $with_label = false) {
    $data = [
        'id'       => $article['id'],
        'url'      => $article['url'],
        'title'    => $article['title'],
        'image'    => $article['image_card'],
        'category' => $article['category_name'],
    ];
    return '<button type="button" class="save-button" data-save="' . esc_attr(wp_json_encode($data)) . '" aria-pressed="false" aria-label="' . esc_attr('சேமி: ' . $article['title']) . '">'
        . trt_icon('bookmark') . trt_icon('bookmark-filled') . ($with_label ? '<span>சேமி</span>' : '') . '</button>';
}

/**
 * Article card.
 *
 * $variant: 'lead' (front-page story), 'row' (thumbnail beside headline) or 'stack' (image on top).
 */
function trt_card($article, $variant = 'stack', $heading = 'h3') {
    $is_lead = $variant === 'lead';
    $category_url = trt_category_url($article['category']);
    ?>
    <article class="card card-<?php echo esc_attr($variant); ?>">
        <a class="card-image" href="<?php echo esc_url($article['url']); ?>" tabindex="-1" aria-hidden="true">
            <img src="<?php echo esc_url($article[$is_lead ? 'image' : 'image_card']); ?>" alt="" width="640" height="360" <?php echo $is_lead ? 'fetchpriority="high"' : 'loading="lazy"'; ?>>
        </a>
        <div class="card-body">
            <?php if ($category_url) : ?>
                <a class="card-category" href="<?php echo esc_url($category_url); ?>"><?php echo esc_html($article['category_name']); ?></a>
            <?php else : ?>
                <span class="card-category"><?php echo esc_html($article['category_name']); ?></span>
            <?php endif; ?>
            <<?php echo $heading; ?> class="card-title"><a href="<?php echo esc_url($article['url']); ?>"><?php echo esc_html($article['title']); ?></a></<?php echo $heading; ?>>
            <?php if ($variant !== 'row' && $article['excerpt'] !== '') : ?>
                <p class="card-excerpt"><?php echo esc_html($article['excerpt']); ?></p>
            <?php endif; ?>
            <div class="card-meta"><?php echo trt_time($article) . trt_save_button($article); ?></div>
        </div>
    </article>
    <?php
}

function trt_section_header($title, $url = '', $link = 'மேலும்') {
    echo '<div class="section-header"><h2>' . esc_html($title) . '</h2>';
    if ($url) {
        echo '<a href="' . esc_url($url) . '">' . esc_html($link) . trt_icon('next') . '<span class="screen-reader-text">: ' . esc_html($title) . '</span></a>';
    }
    echo '</div>';
}

/** An ad position: its widgets, a labelled box in the preview, or nothing at all. */
function trt_ad_slot($position, $size) {
    if (trt_is_preview()) {
        echo '<div class="ad ad-empty ad-' . esc_attr($position) . '">விளம்பரம் ' . esc_html($size) . '</div>';
    } elseif (is_active_sidebar('trt-ad-' . $position)) {
        echo '<aside class="ad ad-' . esc_attr($position) . '" aria-label="விளம்பரம்">';
        dynamic_sidebar('trt-ad-' . $position);
        echo '</aside>';
    }
}

function trt_breadcrumb($trail) {
    echo '<nav class="breadcrumb" aria-label="பாதை"><a href="' . esc_url(home_url('/')) . '">முகப்பு</a>';
    foreach ($trail as [$label, $url]) {
        echo trt_icon('next');
        echo $url ? '<a href="' . esc_url($url) . '">' . esc_html($label) . '</a>' : '<span aria-current="page">' . esc_html($label) . '</span>';
    }
    echo '</nav>';
}

function trt_pagination($listing) {
    if ($listing['pages'] < 2) {
        return;
    }
    if (trt_is_preview()) {
        $links = [];
        for ($page = 1; $page <= $listing['pages']; $page++) {
            $url = '/?' . http_build_query(['paged' => $page] + array_filter($_GET, 'is_string'));
            $links[] = $page === $listing['current']
                ? '<span class="page-numbers current" aria-current="page">' . $page . '</span>'
                : '<a class="page-numbers" href="' . esc_url($url) . '">' . $page . '</a>';
        }
        $links = implode('', $links);
    } else {
        $links = paginate_links(['prev_text' => 'முந்தைய', 'next_text' => 'அடுத்த']);
    }
    echo '<nav class="pagination" aria-label="பக்கங்கள்">' . $links . '</nav>';
}

function trt_empty_state($title, $text) {
    ?>
    <div class="empty-state">
        <h2><?php echo esc_html($title); ?></h2>
        <p><?php echo esc_html($text); ?></p>
        <a class="button" href="<?php echo esc_url(home_url('/')); ?>">முகப்புக்குச் செல்</a>
    </div>
    <?php
}

function trt_search_form($id, $value = '') {
    ?>
    <form class="search-form" action="<?php echo esc_url(home_url('/')); ?>" method="get" role="search">
        <label class="screen-reader-text" for="<?php echo esc_attr($id); ?>">செய்திகளைத் தேடுக</label>
        <input type="text" enterkeyhint="search" id="<?php echo esc_attr($id); ?>" name="s" value="<?php echo esc_attr($value); ?>" placeholder="செய்திகளைத் தேடுக" autocomplete="off" required>
        <button type="submit" class="button">தேடு</button>
    </form>
    <?php
}

function trt_share_links($article) {
    $url = rawurlencode(trt_absolute_url($article['url']));
    $title = rawurlencode($article['title']);
    $targets = [
        'whatsapp' => ['WhatsApp', 'https://api.whatsapp.com/send?text=' . $title . '%20' . $url],
        'facebook' => ['Facebook', 'https://www.facebook.com/sharer/sharer.php?u=' . $url],
        'x'        => ['X', 'https://twitter.com/intent/tweet?text=' . $title . '&url=' . $url],
        'telegram' => ['Telegram', 'https://t.me/share/url?url=' . $url . '&text=' . $title],
    ];
    echo '<div class="share" role="group" aria-label="பகிர்">';
    foreach ($targets as $key => [$label, $href]) {
        echo '<a class="share-' . $key . '" href="' . esc_url($href) . '" target="_blank" rel="noopener" aria-label="' . $label . ' வழியாகப் பகிர்">' . trt_icon($key) . '</a>';
    }
    echo '<button type="button" data-copy-link aria-label="இணைப்பை நகலெடு">' . trt_icon('link') . '</button>';
    echo '<button type="button" data-native-share hidden aria-label="மற்ற செயலிகளில் பகிர்">' . trt_icon('share') . '</button>';
    echo '</div>';
}

/** Sound bars: the "ஒலி" motif on every listen control. */
function trt_wave() {
    return '<span class="wave" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></span>';
}
