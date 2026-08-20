<?php
/**
 * TRT Tamil Olli Category & Archive Template
 */
include __DIR__ . '/header.php';

$cat_slug = isset($_GET['cat']) ? $_GET['cat'] : 'sri-lanka';
$all_cats = trt_get_all_categories();
$cat_info = isset($all_cats[$cat_slug]) ? $all_cats[$cat_slug] : ['name' => 'செய்திகள்', 'slug' => 'all'];

$filtered_articles = trt_get_articles(['category' => $cat_slug]);
if (empty($filtered_articles)) {
    $filtered_articles = trt_get_articles();
}
$lead_cat_article = reset($filtered_articles);
$other_cat_articles = array_slice($filtered_articles, 1);
?>

<main class="site-main container">
    <!-- Category Header -->
    <div style="background-color: var(--color-secondary-bg); border-left: 5px solid var(--color-accent); padding: 24px; margin-bottom: 32px; border-radius: var(--radius-sm); border: 1px solid var(--color-border); border-left-width: 5px;">
        <nav class="breadcrumb" style="margin-bottom: 8px;">
            <a href="/">முகப்பு</a> &rsaquo; <span>வகை (Category)</span>
        </nav>
        <h1 style="font-family: var(--font-serif); font-size: 2.2rem; font-weight: 800; color: var(--color-primary); margin-bottom: 6px;">
            <?php echo esc_html($cat_info['name']); ?> செய்திகள்
        </h1>
        <p style="color: var(--color-text-muted); font-size: 0.95rem;">
            <?php echo esc_html($cat_info['name']); ?> பிராந்தியத்தின் உடனுக்குடனான செய்திகள், அரசியல் ஆய்வுகள் மற்றும் தகவல்கள்.
        </p>
    </div>

    <div class="main-layout">
        <div class="main-content-column">
            
            <?php if ($lead_cat_article) : ?>
                <!-- Category Featured Lead Story -->
                <article class="lead-card" style="margin-bottom: 32px;">
                    <div class="card-image-wrap">
                        <a href="/?p=<?php echo $lead_cat_article['id']; ?>">
                            <img src="<?php echo esc_url($lead_cat_article['image']); ?>" alt="<?php echo esc_attr($lead_cat_article['title']); ?>">
                        </a>
                    </div>
                    <div class="card-content">
                        <span class="category-badge badge-red"><?php echo esc_html($lead_cat_article['category_name']); ?></span>
                        <h2 class="card-title" style="font-size: 1.6rem;">
                            <a href="/?p=<?php echo $lead_cat_article['id']; ?>"><?php echo esc_html($lead_cat_article['title']); ?></a>
                        </h2>
                        <p class="card-excerpt"><?php echo esc_html($lead_cat_article['excerpt']); ?></p>
                        <div class="meta-info">
                            <span><i class="fas fa-user-edit"></i> <?php echo esc_html($lead_cat_article['author']); ?></span>
                            <span>•</span>
                            <span><i class="far fa-clock"></i> <?php echo esc_html($lead_cat_article['time']); ?></span>
                        </div>
                    </div>
                </article>
            <?php endif; ?>

            <!-- Category Grid -->
            <div class="latest-grid" style="grid-template-columns: repeat(2, 1fr);">
                <?php foreach ($other_cat_articles as $art) : ?>
                    <article class="medium-card">
                        <div class="card-image-wrap">
                            <a href="/?p=<?php echo $art['id']; ?>">
                                <img src="<?php echo esc_url($art['image']); ?>" alt="<?php echo esc_attr($art['title']); ?>">
                            </a>
                        </div>
                        <div class="card-content">
                            <span class="category-badge"><?php echo esc_html($art['category_name']); ?></span>
                            <h3 class="card-title">
                                <a href="/?p=<?php echo $art['id']; ?>"><?php echo esc_html($art['title']); ?></a>
                            </h3>
                            <p class="card-excerpt"><?php echo esc_html($art['excerpt']); ?></p>
                            <div class="meta-info">
                                <span><i class="far fa-clock"></i> <?php echo esc_html($art['time']); ?></span>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <!-- Pagination Bar -->
            <div style="display: flex; justify-content: center; gap: 8px; margin: 40px 0;">
                <span style="background: var(--color-primary); color: #FFF; padding: 8px 16px; border-radius: var(--radius-sm); font-weight: 700;">1</span>
                <a href="#" style="background: var(--color-secondary-bg); border: 1px solid var(--color-border); padding: 8px 16px; border-radius: var(--radius-sm); color: var(--color-primary); font-weight: 600;">2</a>
                <a href="#" style="background: var(--color-secondary-bg); border: 1px solid var(--color-border); padding: 8px 16px; border-radius: var(--radius-sm); color: var(--color-primary); font-weight: 600;">3</a>
                <a href="#" style="background: var(--color-secondary-bg); border: 1px solid var(--color-border); padding: 8px 16px; border-radius: var(--radius-sm); color: var(--color-accent); font-weight: 700;">அடுத்த பக்கம் &rsaquo;</a>
            </div>

        </div>

        <!-- Sidebar -->
        <?php include __DIR__ . '/sidebar.php'; ?>
    </div>
</main>

<?php include __DIR__ . '/footer.php'; ?>
