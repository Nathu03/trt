<?php
/**
 * All news, and the reader's saved articles (/?trt_view=saved). Also WordPress's fallback template.
 */
get_header();
$is_saved = trt_view() === 'saved';
$listing = $is_saved ? null : trt_get_listing();
?>
<main id="main" class="container">
    <header class="page-header">
        <?php trt_breadcrumb([[$is_saved ? 'சேமித்த செய்திகள்' : 'அனைத்து செய்திகள்', '']]); ?>
        <h1><?php echo $is_saved ? 'சேமித்த செய்திகள்' : 'அனைத்து செய்திகள்'; ?></h1>
        <?php if ($is_saved) : ?>
            <p>நீங்கள் சேமித்தவை இந்தச் சாதனத்தில் மட்டுமே இருக்கும்.</p>
        <?php endif; ?>
    </header>
    <div class="layout">
        <div>
            <?php if ($is_saved) : ?>
                <div class="grid" data-saved-list></div>
                <div data-saved-empty hidden>
                    <?php trt_empty_state('இன்னும் எதையும் சேமிக்கவில்லை', 'செய்தியின் அருகில் உள்ள புத்தகக்குறியை அழுத்தினால் அது இங்கே சேரும்.'); ?>
                </div>
                <noscript><p>சேமித்த செய்திகளைப் பார்க்க JavaScript தேவை.</p></noscript>
            <?php elseif ($listing['items']) : ?>
                <div class="grid">
                    <?php foreach ($listing['items'] as $article) trt_card($article, 'stack', 'h2'); ?>
                </div>
                <?php trt_pagination($listing); ?>
            <?php else : ?>
                <?php trt_empty_state('செய்திகள் இல்லை', 'புதிய செய்திகள் விரைவில் இங்கே தோன்றும்.'); ?>
            <?php endif; ?>
        </div>
        <?php get_sidebar(); ?>
    </div>
</main>
<?php get_footer();
