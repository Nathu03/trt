<?php
/**
 * Single article.
 */
if (!trt_is_preview()) {
    the_post();
}
$article = trt_get_current_article();
$category_url = trt_category_url($article['category']);
$has_image = $article['image'] !== trt_placeholder_image();
$related = trt_get_related($article);
get_header();
?>
<div class="reading-progress" data-reading-progress aria-hidden="true"></div>
<main id="main" class="container">
    <div class="layout">
        <article class="article" data-article-id="<?php echo (int) $article['id']; ?>">
            <header>
                <?php trt_breadcrumb([[$article['category_name'], $category_url]]); ?>
                <h1><?php echo esc_html($article['title']); ?></h1>
                <?php if ($article['excerpt'] !== '' && (trt_is_preview() || has_excerpt())) : ?>
                    <p class="standfirst"><?php echo esc_html($article['excerpt']); ?></p>
                <?php endif; ?>
                <p class="byline">
                    <strong><?php echo esc_html($article['author']); ?></strong>
                    <?php echo trt_time($article); ?>
                    <span><?php echo esc_html(trt_reading_time(trt_is_preview() ? $article['content'] : get_the_content())); ?></span>
                </p>
                <div class="article-tools">
                    <button type="button" class="listen-button" data-listen-article hidden><?php echo trt_icon('listen') . trt_icon('stop'); ?><span data-label="செய்தியைக் கேளுங்கள்">செய்தியைக் கேளுங்கள்</span><?php echo trt_wave(); ?></button>
                    <?php echo trt_save_button($article, true); ?>
                    <div class="text-size" role="group" aria-label="எழுத்து அளவு">
                        <button type="button" data-text-size="-1" aria-label="எழுத்தைச் சிறிதாக்கு">அ−</button>
                        <button type="button" data-text-size="1" aria-label="எழுத்தைப் பெரிதாக்கு">அ+</button>
                    </div>
                    <?php trt_share_links($article); ?>
                </div>
            </header>

            <?php if ($has_image) : ?>
                <figure class="article-image">
                    <img src="<?php echo esc_url($article['image']); ?>" alt="<?php echo esc_attr($article['image_caption'] ?: $article['title']); ?>" width="1200" height="675" fetchpriority="high">
                    <?php if ($article['image_caption'] !== '') : ?><figcaption><?php echo esc_html($article['image_caption']); ?></figcaption><?php endif; ?>
                </figure>
            <?php endif; ?>

            <div class="prose" data-article-body>
                <?php if (trt_is_preview()) {
                    echo $article['content'];
                } else {
                    the_content();
                    wp_link_pages(['before' => '<nav class="pagination">', 'after' => '</nav>']);
                } ?>
            </div>

            <?php if (!empty($article['source_url'])) : ?>
                <p class="source-credit">மூலம்: <a href="<?php echo esc_url($article['source_url']); ?>" rel="noopener"><?php echo esc_html(preg_replace('/^www\./', '', parse_url($article['source_url'], PHP_URL_HOST))); ?></a></p>
            <?php endif; ?>

            <?php if ($article['tags']) : ?>
                <div class="tags" aria-label="தலைப்புகள்">
                    <?php if (trt_is_preview()) :
                        foreach ($article['tags'] as $tag) : ?>
                            <a href="<?php echo esc_url(trt_search_url($tag)); ?>"><?php echo esc_html($tag); ?></a>
                        <?php endforeach;
                    else :
                        the_tags('', '', '');
                    endif; ?>
                </div>
            <?php endif; ?>

            <?php if (!trt_is_preview() && empty($article['source_url']) && get_the_author_meta('description')) : ?>
                <section class="author-bio">
                    <h2><?php the_author_posts_link(); ?></h2>
                    <p><?php echo esc_html(get_the_author_meta('description')); ?></p>
                </section>
            <?php endif; ?>

            <?php trt_ad_slot('article', '728 × 90'); ?>

            <?php if ($related) : ?>
                <section class="block">
                    <?php trt_section_header('தொடர்புடைய செய்திகள்'); ?>
                    <div class="grid">
                        <?php foreach ($related as $item) trt_card($item); ?>
                    </div>
                </section>
            <?php endif; ?>

            <?php if (!trt_is_preview() && (comments_open() || get_comments_number())) {
                comments_template();
            } ?>
        </article>
        <?php get_sidebar(); ?>
    </div>
</main>
<?php get_footer();
