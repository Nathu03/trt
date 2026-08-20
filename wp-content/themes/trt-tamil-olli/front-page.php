<?php
/**
 * TRT Tamil Olli Front Page Template
 */
include __DIR__ . '/header.php';

$all_articles = trt_get_articles();
$lead_article = $all_articles[0] ?? null; // Primary Lead Story
$secondary_heroes = array_slice($all_articles, 1, 3); // 3 Secondary Stories
$latest_articles = array_slice($all_articles, 0, 6);

$sri_lanka_articles = array_values(array_filter($all_articles, fn($a) => $a['category'] === 'sri-lanka'));
$tn_articles = array_values(array_filter($all_articles, fn($a) => $a['category'] === 'tamil-nadu'));
$world_articles = array_values(array_filter($all_articles, fn($a) => $a['category'] === 'world'));
?>

<main class="site-main container">
    <!-- Hero News Section -->
    <section class="hero-section">
        <div class="hero-grid">
            <!-- Lead Featured News Card -->
            <article class="lead-card">
                <div class="card-image-wrap">
                    <a href="/?p=<?php echo $lead_article['id']; ?>">
                        <img src="<?php echo esc_url($lead_article['image']); ?>" alt="<?php echo esc_attr($lead_article['title']); ?>" loading="eager">
                    </a>
                </div>
                <div class="card-content">
                    <span class="category-badge badge-red"><?php echo esc_html($lead_article['category_name']); ?></span>
                    <h1 class="card-title">
                        <a href="/?p=<?php echo $lead_article['id']; ?>">
                            <?php echo esc_html($lead_article['title']); ?>
                        </a>
                    </h1>
                    <p class="card-excerpt"><?php echo esc_html($lead_article['excerpt']); ?></p>
                    <div class="meta-info">
                        <span class="author-name"><i class="fas fa-user-edit"></i> <?php echo esc_html($lead_article['author']); ?></span>
                        <span>•</span>
                        <span><i class="far fa-clock"></i> <?php echo esc_html($lead_article['time']); ?></span>
                    </div>
                </div>
            </article>

            <!-- Secondary Hero Stories Stack -->
            <div class="hero-secondary-stack">
                <?php foreach ($secondary_heroes as $sec) : ?>
                    <article class="secondary-card">
                        <div class="card-image-wrap">
                            <a href="/?p=<?php echo $sec['id']; ?>">
                                <img src="<?php echo esc_url($sec['image']); ?>" alt="<?php echo esc_attr($sec['title']); ?>">
                            </a>
                        </div>
                        <div class="card-content">
                            <div>
                                <span class="category-badge" style="font-size: 0.7rem; padding: 2px 6px; margin-bottom: 4px;"><?php echo esc_html($sec['category_name']); ?></span>
                                <h3 class="card-title">
                                    <a href="/?p=<?php echo $sec['id']; ?>">
                                        <?php echo esc_html($sec['title']); ?>
                                    </a>
                                </h3>
                            </div>
                            <div class="meta-info" style="font-size: 0.78rem;">
                                <span><i class="far fa-clock"></i> <?php echo esc_html($sec['time']); ?></span>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>

                <!-- Small Native Ad Placement -->
                <div class="ad-slot-box" style="padding: 12px; margin-top: 4px;">
                    <span>விளம்பரம் / ADVERTISEMENT</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content & Sidebar Layout -->
    <div class="main-layout">
        <div class="main-content-column">
            
            <!-- Latest News Section -->
            <section style="margin-bottom: 44px;">
                <div class="section-header">
                    <h2 class="section-title">சமீபத்திய செய்திகள்</h2>
                    <a href="/?cat=all" class="section-more-link">அனைத்து செய்திகளும் <i class="fas fa-arrow-right"></i></a>
                </div>

                <div class="latest-grid">
                    <?php foreach ($latest_articles as $art) : ?>
                        <article class="medium-card">
                            <div class="card-image-wrap">
                                <a href="/?p=<?php echo $art['id']; ?>">
                                    <img src="<?php echo esc_url($art['image']); ?>" alt="<?php echo esc_attr($art['title']); ?>" loading="lazy">
                                </a>
                            </div>
                            <div class="card-content">
                                <div>
                                    <span class="category-badge"><?php echo esc_html($art['category_name']); ?></span>
                                    <h3 class="card-title">
                                        <a href="/?p=<?php echo $art['id']; ?>"><?php echo esc_html($art['title']); ?></a>
                                    </h3>
                                </div>
                                <p class="card-excerpt"><?php echo esc_html($art['excerpt']); ?></p>
                                <div class="meta-info">
                                    <span><i class="far fa-clock"></i> <?php echo esc_html($art['time']); ?></span>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Horizontal Ad Banner -->
            <div style="margin-bottom: 40px;">
                <div class="ad-slot-box" style="height: 100px; display: flex; align-items: center; justify-content: center;">
                    <span>— விளம்பரம் / ADVERTISEMENT (728 x 90 Leaderboard) —</span>
                </div>
            </div>

            <!-- Sri Lanka News Section -->
            <section class="category-block-section">
                <div class="section-header">
                    <h2 class="section-title">இலங்கை செய்திகள்</h2>
                    <a href="/?cat=sri-lanka" class="section-more-link">மேலும் செய்திகள் <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="category-block-grid">
                    <?php foreach ($sri_lanka_articles as $art) : ?>
                        <article class="secondary-card" style="padding: 16px;">
                            <div class="card-image-wrap" style="width: 140px; height: 100px;">
                                <a href="/?p=<?php echo $art['id']; ?>">
                                    <img src="<?php echo esc_url($art['image']); ?>" alt="<?php echo esc_attr($art['title']); ?>">
                                </a>
                            </div>
                            <div class="card-content">
                                <h3 class="card-title">
                                    <a href="/?p=<?php echo $art['id']; ?>"><?php echo esc_html($art['title']); ?></a>
                                </h3>
                                <div class="meta-info" style="margin-top: 8px;">
                                    <span><i class="far fa-clock"></i> <?php echo esc_html($art['time']); ?></span>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Tamil Nadu News Section -->
            <section class="category-block-section">
                <div class="section-header">
                    <h2 class="section-title">தமிழ்நாடு செய்திகள்</h2>
                    <a href="/?cat=tamil-nadu" class="section-more-link">மேலும் செய்திகள் <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="category-block-grid">
                    <?php foreach ($tn_articles as $art) : ?>
                        <article class="secondary-card" style="padding: 16px;">
                            <div class="card-image-wrap" style="width: 140px; height: 100px;">
                                <a href="/?p=<?php echo $art['id']; ?>">
                                    <img src="<?php echo esc_url($art['image']); ?>" alt="<?php echo esc_attr($art['title']); ?>">
                                </a>
                            </div>
                            <div class="card-content">
                                <h3 class="card-title">
                                    <a href="/?p=<?php echo $art['id']; ?>"><?php echo esc_html($art['title']); ?></a>
                                </h3>
                                <div class="meta-info" style="margin-top: 8px;">
                                    <span><i class="far fa-clock"></i> <?php echo esc_html($art['time']); ?></span>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

        </div>

        <!-- Editorial Sidebar -->
        <?php include __DIR__ . '/sidebar.php'; ?>
    </div>
</main>

<?php include __DIR__ . '/footer.php'; ?>
