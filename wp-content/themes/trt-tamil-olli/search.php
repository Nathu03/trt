<?php
/**
 * Search results.
 */
get_header();
$term = trt_is_preview() ? trt_request('s') : get_search_query(false);
$listing = trt_get_listing();
?>
<main id="main" class="container">
    <header class="page-header">
        <?php trt_breadcrumb([['தேடல்', '']]); ?>
        <h1><?php echo $term === '' ? 'செய்திகளைத் தேடுக' : esc_html('"' . $term . '" தேடல் முடிவுகள்'); ?></h1>
        <?php trt_search_form('page-search', $term); ?>
        <?php if ($term !== '') : ?><p><?php echo (int) $listing['total']; ?> செய்திகள் கிடைத்தன</p><?php endif; ?>
    </header>
    <div class="layout">
        <div>
            <?php if ($listing['items']) : ?>
                <div class="grid">
                    <?php foreach ($listing['items'] as $article) trt_card($article, 'stack', 'h2'); ?>
                </div>
                <?php trt_pagination($listing); ?>
            <?php elseif ($term !== '') : ?>
                <?php trt_empty_state('பொருத்தமான செய்திகள் இல்லை', 'எழுத்துப்பிழையைச் சரிபார்க்கவும், அல்லது குறுகிய சொல்லால் மீண்டும் தேடவும்.'); ?>
            <?php endif; ?>
        </div>
        <?php get_sidebar(); ?>
    </div>
</main>
<?php get_footer();
