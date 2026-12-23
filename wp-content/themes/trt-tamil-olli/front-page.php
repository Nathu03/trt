<?php
/**
 * Front page.
 */
get_header();

$lead = trt_get_lead_article();
$used = $lead ? [$lead['id']] : [];
$secondary = trt_get_articles(['posts_per_page' => 4, 'exclude' => $used]);
$used = array_merge($used, array_column($secondary, 'id'));
$latest = trt_get_articles(['posts_per_page' => 6, 'exclude' => $used]);
?>
<main id="main" class="container">
<?php if (!$lead) : ?>
    <?php trt_empty_state('இன்னும் செய்திகள் வெளியிடப்படவில்லை', 'முதல் செய்தி வெளியானதும் இங்கே தோன்றும்.'); ?>
<?php else : ?>
    <h1 class="screen-reader-text">TRT தமிழ் ஒலி: இன்றைய செய்திகள்</h1>

    <section class="hero" aria-label="முதன்மைச் செய்திகள்">
        <?php trt_card($lead, 'lead', 'h2'); ?>
        <div class="hero-side">
            <?php foreach ($secondary as $article) trt_card($article, 'row'); ?>
        </div>
    </section>

    <section class="listen-strip" data-listen-strip hidden>
        <button type="button" class="listen-button" data-listen-headlines><?php echo trt_icon('play') . trt_icon('stop'); ?><span data-label="தலைப்புச் செய்திகளைக் கேளுங்கள்">தலைப்புச் செய்திகளைக் கேளுங்கள்</span></button>
        <?php echo trt_wave(); ?>
        <p data-listen-now><?php echo esc_html($lead['title']); ?></p>
        <script type="application/json" data-headlines><?php echo wp_json_encode(array_column(array_merge([$lead], $secondary), 'title'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG); ?></script>
    </section>

    <div class="layout">
        <div>
            <?php if ($latest) : ?>
                <section class="block">
                    <?php trt_section_header('சமீபத்திய செய்திகள்', trt_view_url('latest'), 'அனைத்தும்'); ?>
                    <div class="grid">
                        <?php foreach ($latest as $article) trt_card($article); ?>
                    </div>
                </section>
            <?php endif; ?>

            <?php trt_ad_slot('home', '728 × 90'); ?>

            <div class="category-columns">
                <?php foreach (trt_get_all_categories() as $slug => $category) :
                    $articles = trt_get_articles(['category' => $slug, 'posts_per_page' => 4]);
                    if (!$articles) {
                        continue;
                    }
                    ?>
                    <section class="block">
                        <?php trt_section_header($category['name'], trt_category_url($slug)); ?>
                        <?php foreach ($articles as $article) trt_card($article, 'row'); ?>
                    </section>
                <?php endforeach; ?>
            </div>
        </div>
        <?php get_sidebar(); ?>
    </div>
<?php endif; ?>
</main>
<?php get_footer();
