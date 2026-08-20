<?php
/**
 * TRT Tamil Olli Search Results Template
 */
include __DIR__ . '/header.php';

$search_query = isset($_GET['s']) ? trim($_GET['s']) : '';
$results = !empty($search_query) ? trt_get_articles(['s' => $search_query]) : [];
?>

<main class="site-main container">
    <div style="background-color: var(--color-secondary-bg); padding: 24px; margin-bottom: 32px; border-radius: var(--radius-sm); border: 1px solid var(--color-border);">
        <nav class="breadcrumb" style="margin-bottom: 8px;">
            <a href="/">முகப்பு</a> &rsaquo; <span>தேடல் முடிவுகள் (Search Results)</span>
        </nav>
        <h1 style="font-family: var(--font-serif); font-size: 1.8rem; font-weight: 800; color: var(--color-primary); margin-bottom: 16px;">
            "<?php echo esc_html($search_query); ?>" - தேடல் முடிவுகள்
        </h1>

        <form action="/" method="GET" style="display: flex; gap: 10px; max-width: 600px;">
            <input type="text" name="s" value="<?php echo esc_attr($search_query); ?>" placeholder="செய்திகளைத் தேடுக..." style="flex: 1; padding: 12px; border: 1px solid var(--color-border-dark); border-radius: var(--radius-sm); font-family: var(--font-sans); font-size: 1rem;">
            <button type="submit" style="background: var(--color-accent); color: #FFF; border: none; padding: 0 20px; font-weight: 700; border-radius: var(--radius-sm); cursor: pointer;">
                தேடு
            </button>
        </form>
        <p style="margin-top: 12px; font-size: 0.9rem; color: var(--color-text-muted);">
            மொத்தம் <strong><?php echo count($results); ?></strong> செய்திகள் கண்டறியப்பட்டன.
        </p>
    </div>

    <div class="main-layout">
        <div class="main-content-column">
            <?php if (!empty($results)) : ?>
                <div class="latest-grid" style="grid-template-columns: repeat(2, 1fr);">
                    <?php foreach ($results as $art) : ?>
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
            <?php else : ?>
                <div style="text-align: center; padding: 60px 20px; background: #FFF; border: 1px solid var(--color-border); border-radius: var(--radius-sm);">
                    <i class="fas fa-search-minus" style="font-size: 3rem; color: var(--color-text-muted); margin-bottom: 16px;"></i>
                    <h3 style="font-family: var(--font-serif); font-size: 1.4rem; color: var(--color-primary); margin-bottom: 8px;">
                        செய்திகள் எதுவும் கிடைக்கவில்லை
                    </h3>
                    <p style="color: var(--color-text-muted);">
                        நீங்கள் தேடிய வார்த்தைக்குப் பொருத்தமான செய்திகள் எதுவும் கிடைக்கவில்லை. வேறு சொற்களைப் பயன்படுத்தி மீண்டும் தேடவும்.
                    </p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Sidebar -->
        <?php include __DIR__ . '/sidebar.php'; ?>
    </div>
</main>

<?php include __DIR__ . '/footer.php'; ?>
