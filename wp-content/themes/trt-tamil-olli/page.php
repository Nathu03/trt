<?php
/**
 * Static page.
 */
get_header();
?>
<main id="main" class="container">
    <div class="layout">
        <article>
            <?php if (trt_is_preview()) :
                $page = trt_get_static_pages()[trt_request('page')]; ?>
                <header class="page-header">
                    <?php trt_breadcrumb([[explode(' | ', $page['title'])[0], '']]); ?>
                    <h1><?php echo esc_html($page['title']); ?></h1>
                    <p><?php echo esc_html($page['subtitle']); ?></p>
                </header>
                <div class="prose"><?php echo str_replace('[trt_contact_form]', trt_contact_form(), $page['content']); ?></div>
            <?php else : ?>
                <?php while (have_posts()) : the_post(); ?>
                    <header class="page-header">
                        <?php trt_breadcrumb([[trt_plain_text(get_the_title()), '']]); ?>
                        <h1><?php the_title(); ?></h1>
                        <?php if (get_post()->post_excerpt) : ?><p><?php echo esc_html(get_post()->post_excerpt); ?></p><?php endif; ?>
                    </header>
                    <div class="prose"><?php the_content(); wp_link_pages(); ?></div>
                <?php endwhile; ?>
            <?php endif; ?>
        </article>
        <?php get_sidebar(); ?>
    </div>
</main>
<?php get_footer();
