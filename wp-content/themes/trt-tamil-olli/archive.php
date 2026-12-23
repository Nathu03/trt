<?php
/**
 * Category, tag, author and date archives.
 */
get_header();
$listing = trt_get_listing();
$items = $listing['items'];
$description = '';
if (trt_is_preview()) {
    $title = trt_get_all_categories()[trt_request('cat')]['name'];
} else {
    if (is_date()) {
        // "20 ஆகஸ்ட் 2026", without the day for months and only the year for years.
        $parts = explode(' ', trt_tamil_date(get_post_timestamp() ?: time()));
        $title = implode(' ', array_slice($parts, is_year() ? 2 : (is_month() ? 1 : 0)));
    } else {
        $title = trt_plain_text(is_author() ? get_the_author_meta('display_name', get_queried_object_id()) : single_term_title('', false));
    }
    $description = trt_plain_text(get_the_archive_description());
}
?>
<main id="main" class="container">
    <header class="page-header">
        <?php trt_breadcrumb([[$title, '']]); ?>
        <h1><?php echo esc_html($title); ?></h1>
        <?php if ($description) : ?><p><?php echo esc_html($description); ?></p><?php endif; ?>
    </header>
    <div class="layout">
        <div>
            <?php if ($items) : ?>
                <?php if ($listing['current'] === 1) trt_card(array_shift($items), 'lead', 'h2'); ?>
                <div class="grid">
                    <?php foreach ($items as $article) trt_card($article, 'stack', 'h2'); ?>
                </div>
                <?php trt_pagination($listing); ?>
            <?php else : ?>
                <?php trt_empty_state('இந்தப் பிரிவில் இன்னும் செய்திகள் இல்லை', 'புதிய செய்திகள் விரைவில் இங்கே தோன்றும்.'); ?>
            <?php endif; ?>
        </div>
        <?php get_sidebar(); ?>
    </div>
</main>
<?php get_footer();
