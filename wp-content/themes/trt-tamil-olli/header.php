<?php
/**
 * Site header.
 */
$ticker = trt_get_ticker();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php wp_head(); ?>
</head>
<body <?php body_class('trt'); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">செய்திகளுக்குச் செல்</a>

<header class="masthead">
    <div class="container masthead-inner">
        <div class="masthead-brand">
            <?php trt_brand(); ?>
            <p class="masthead-date"><?php echo esc_html(trt_tamil_date(time(), true)); ?></p>
        </div>
        <?php trt_ad_slot('masthead', '728 × 90'); ?>
        <div class="masthead-actions">
            <button type="button" class="icon-button" data-open="search-dialog" aria-label="தேடு"><?php echo trt_icon('search'); ?></button>
            <a class="icon-button" href="<?php echo esc_url(trt_view_url('saved')); ?>" aria-label="சேமித்த செய்திகள்"><?php echo trt_icon('bookmark'); ?><span class="saved-count" data-saved-count hidden></span></a>
            <button type="button" class="icon-button" data-theme-toggle aria-label="இருண்ட தோற்றம்" aria-pressed="false"><?php echo trt_icon('moon') . trt_icon('sun'); ?></button>
        </div>
    </div>
</header>

<nav class="main-nav" aria-label="முதன்மை வழிசெலுத்தல்">
    <div class="container">
        <?php trt_primary_nav('nav-links'); ?>
    </div>
</nav>

<?php if ($ticker['items']) : ?>
<section class="ticker<?php echo $ticker['is_breaking'] ? ' ticker-breaking' : ''; ?>" aria-label="முக்கியச் செய்திகள்">
    <div class="container ticker-inner">
        <strong class="ticker-label"><?php echo $ticker['is_breaking'] ? trt_icon('bolt') . 'பிரேக்கிங்' : 'சமீபத்தியவை'; ?></strong>
        <ul class="ticker-items" data-ticker>
            <?php foreach ($ticker['items'] as $index => $item) : ?>
                <li<?php echo $index ? ' hidden' : ''; ?>><a href="<?php echo esc_url($item['url']); ?>"><?php echo esc_html($item['title']); ?></a></li>
            <?php endforeach; ?>
        </ul>
        <?php if (count($ticker['items']) > 1) : ?>
            <button type="button" class="ticker-pause" data-ticker-pause aria-label="நிறுத்து" aria-pressed="false"><?php echo trt_icon('pause') . trt_icon('play'); ?></button>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<dialog class="drawer" id="menu-dialog" aria-label="பட்டியல்">
    <div class="drawer-header">
        <?php trt_brand(); ?>
        <button type="button" class="icon-button" data-close aria-label="மூடு"><?php echo trt_icon('close'); ?></button>
    </div>
    <?php trt_primary_nav('drawer-links'); ?>
    <?php trt_social_links(); ?>
</dialog>

<dialog class="search-dialog" id="search-dialog" aria-label="தேடல்">
    <div class="search-dialog-top">
        <?php trt_search_form('live-search'); ?>
        <button type="button" class="icon-button" data-close aria-label="மூடு"><?php echo trt_icon('close'); ?></button>
    </div>
    <div class="live-results" data-live-results aria-live="polite"></div>
</dialog>
