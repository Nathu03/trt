<?php
/**
 * Sidebar: most read, ad position, popular tags.
 */
$trending = trt_get_trending(5);
$tags = trt_get_popular_tags();
?>
<aside class="sidebar" aria-label="பக்கப்பட்டி">
    <?php if ($trending) : ?>
        <section class="block">
            <?php trt_section_header('அதிகம் வாசிக்கப்பட்டவை'); ?>
            <ol class="ranked">
                <?php foreach ($trending as $article) : ?>
                    <li><a href="<?php echo esc_url($article['url']); ?>"><?php echo esc_html($article['title']); ?></a></li>
                <?php endforeach; ?>
            </ol>
        </section>
    <?php endif; ?>

    <?php trt_ad_slot('rail', '300 × 250'); ?>

    <?php if ($tags) : ?>
        <section class="block">
            <?php trt_section_header('பிரபல தலைப்புகள்'); ?>
            <div class="tags">
                <?php foreach ($tags as $tag) : ?>
                    <a href="<?php echo esc_url($tag['url']); ?>"><?php echo esc_html($tag['name']); ?></a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</aside>
