<?php
/**
 * TRT Tamil Olli Single Article Template
 */
require_once __DIR__ . '/inc/demo-data.php';
require_once __DIR__ . '/functions.php';

$articles = trt_get_articles();
$article_id = isset($_GET['p']) ? intval($_GET['p']) : (function_exists('get_the_ID') ? get_the_ID() : 101);
$article = null;
foreach ($articles as $a) {
    if ($a['id'] === $article_id) {
        $article = $a;
        break;
    }
}
if (!$article) {
    $article = $articles[0] ?? null;
}

include __DIR__ . '/header.php';
if (function_exists('trt_render_schema_jsonld')) {
    trt_render_schema_jsonld($article);
}

// Get Related Stories from same category
$related_articles = array_filter($articles, function($item) use ($article) {
    return $item['category'] === $article['category'] && $item['id'] !== $article['id'];
});
if (empty($related_articles)) {
    $related_articles = array_slice($articles, 0, 3);
}
?>

<main class="site-main container">
    <div class="main-layout">
        <article class="main-content-column">
            <!-- Article Header & Breadcrumbs -->
            <header class="article-header">
                <nav class="breadcrumb">
                    <a href="/">முகப்பு</a> &rsaquo; 
                    <a href="/?cat=<?php echo $article['category']; ?>"><?php echo esc_html($article['category_name']); ?></a> &rsaquo; 
                    <span>செய்தி</span>
                </nav>

                <span class="category-badge badge-red"><?php echo esc_html($article['category_name']); ?></span>

                <h1 class="article-title"><?php echo esc_html($article['title']); ?></h1>

                <p class="article-standfirst"><?php echo esc_html($article['excerpt']); ?></p>

                <!-- Article Meta Bar -->
                <div class="article-meta-bar">
                    <div class="author-meta">
                        <div class="author-avatar">
                            <i class="fas fa-user-nib"></i>
                        </div>
                        <div class="author-details">
                            <span class="name"><?php echo esc_html($article['author']); ?></span>
                            <span class="date">
                                <i class="far fa-calendar-alt"></i> வெளியிடப்பட்டது: <?php echo date('d F Y', strtotime($article['date'])); ?> 
                                &nbsp;•&nbsp; <i class="far fa-clock"></i> <?php echo trt_reading_time($article['content']); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Social Sharing Buttons -->
                    <div class="share-buttons">
                        <a href="https://api.whatsapp.com/send?text=<?php echo urlencode($article['title'] . ' - ' . 'https://trttamiloli.com/?p=' . $article['id']); ?>" target="_blank" class="share-btn share-whatsapp" aria-label="Share on WhatsApp">
                            <i class="fab fa-whatsapp"></i> WhatsApp
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode('https://trttamiloli.com/?p=' . $article['id']); ?>" target="_blank" class="share-btn share-facebook" aria-label="Share on Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://twitter.com/intent/tweet?text=<?php echo urlencode($article['title']); ?>&url=<?php echo urlencode('https://trttamiloli.com/?p=' . $article['id']); ?>" target="_blank" class="share-btn share-x" aria-label="Share on X">
                            <i class="fab fa-x-twitter"></i>
                        </a>
                        <a href="https://t.me/share/url?url=<?php echo urlencode('https://trttamiloli.com/?p=' . $article['id']); ?>&text=<?php echo urlencode($article['title']); ?>" target="_blank" class="share-btn share-telegram" aria-label="Share on Telegram">
                            <i class="fab fa-telegram-plane"></i>
                        </a>
                        <button class="share-btn share-copy" id="copyArticleLink" onclick="navigator.clipboard.writeText(window.location.href); alert('இணைப்பு பிரதி செய்யப்பட்டது! / Link copied to clipboard!');" aria-label="Copy Link">
                            <i class="fas fa-link"></i>
                        </button>
                    </div>
                </div>
            </header>

            <!-- Featured Image -->
            <figure class="featured-image-container">
                <img src="<?php echo esc_url($article['image']); ?>" alt="<?php echo esc_attr($article['title']); ?>" style="width:100%; border-radius: var(--radius-sm);">
                <?php if (!empty($article['image_caption'])) : ?>
                    <figcaption class="image-caption">
                        <i class="fas fa-camera"></i> <?php echo esc_html($article['image_caption']); ?>
                    </figcaption>
                <?php endif; ?>
            </figure>

            <!-- Article Body Content -->
            <div class="article-content">
                <?php echo $article['content']; ?>
            </div>

            <!-- Tags List -->
            <div style="margin-bottom: 32px; padding-top: 16px; border-top: 1px dashed var(--color-border);">
                <strong style="font-size: 0.9rem; color: var(--color-primary);"><i class="fas fa-tags"></i> தலைப்புகள்: </strong>
                <div class="tag-cloud" style="display: inline-flex; margin-left: 8px;">
                    <?php foreach ($article['tags'] as $tg) : ?>
                        <a href="/?s=<?php echo urlencode($tg); ?>">#<?php echo esc_html($tg); ?></a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Author Bio Card -->
            <div style="background-color: var(--color-secondary-bg); border: 1px solid var(--color-border); border-left: 4px solid var(--color-primary); padding: 20px; border-radius: var(--radius-sm); margin-bottom: 40px; display: flex; gap: 16px; align-items: center;">
                <div class="author-avatar" style="width: 60px; height: 60px; font-size: 1.5rem;">
                    <i class="fas fa-user-edit"></i>
                </div>
                <div>
                    <h4 style="font-family: var(--font-serif); font-size: 1.15rem; color: var(--color-primary); font-weight: 700; margin-bottom: 4px;">
                        <?php echo esc_html($article['author']); ?>
                    </h4>
                    <p style="font-size: 0.88rem; color: var(--color-text-muted);">
                        TRT தமிழ் ஒலி டிஜிட்டல் செய்திப் பிரிவின் மூத்த ஊடகவியலாளர். இலங்கை, தமிழ்நாடு மற்றும் சர்வதேச நிகழ்வுகளை உடனுக்குடன் வழங்கும் களப் பணியாளர்.
                    </p>
                </div>
            </div>

            <!-- Inline Advertisement Banner -->
            <div style="margin-bottom: 40px;">
                <div class="ad-slot-box" style="height: 120px; display: flex; align-items: center; justify-content: center;">
                    <span>— விளம்பரம் / ADVERTISEMENT (Article Bottom Banner) —</span>
                </div>
            </div>

            <!-- Related Stories Section -->
            <section class="related-stories-section">
                <div class="section-header">
                    <h2 class="section-title">தொடர்புடைய செய்திகள்</h2>
                </div>
                <div class="latest-grid" style="grid-template-columns: repeat(3, 1fr);">
                    <?php foreach (array_slice($related_articles, 0, 3) as $rel) : ?>
                        <article class="medium-card">
                            <div class="card-image-wrap">
                                <a href="/?p=<?php echo $rel['id']; ?>">
                                    <img src="<?php echo esc_url($rel['image']); ?>" alt="<?php echo esc_attr($rel['title']); ?>">
                                </a>
                            </div>
                            <div class="card-content">
                                <span class="category-badge" style="font-size: 0.7rem; padding: 2px 6px;"><?php echo esc_html($rel['category_name']); ?></span>
                                <h3 class="card-title" style="font-size: 1rem;">
                                    <a href="/?p=<?php echo $rel['id']; ?>"><?php echo esc_html($rel['title']); ?></a>
                                </h3>
                                <div class="meta-info" style="margin-top: 8px;">
                                    <span><i class="far fa-clock"></i> <?php echo esc_html($rel['time']); ?></span>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Comments Section -->
            <section style="margin-top: 40px; border-top: 1px solid var(--color-border); padding-top: 24px;">
                <div class="section-header">
                    <h2 class="section-title" style="font-size: 1.25rem;"><i class="far fa-comments"></i> கருத்துரைகள் (Comments)</h2>
                </div>
                <form action="#" method="POST" style="background: var(--color-secondary-bg); padding: 20px; border-radius: var(--radius-sm); border: 1px solid var(--color-border);" onsubmit="alert('உங்கள் கருத்து ஆய்வுக்கு சமர்ப்பிக்கப்பட்டது! / Comment submitted for moderation.'); return false;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <input type="text" placeholder="உங்கள் பெயர் (Your Name)" required style="padding: 10px; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-family: var(--font-sans);">
                        <input type="email" placeholder="மின்னஞ்சல் (Your Email)" required style="padding: 10px; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-family: var(--font-sans);">
                    </div>
                    <textarea rows="4" placeholder="உங்கள் கருத்தைப் பதிவு செய்யுங்கள்..." required style="width: 100%; padding: 10px; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-family: var(--font-sans); margin-bottom: 16px;"></textarea>
                    <button type="submit" style="background: var(--color-accent); color: #FFF; border: none; padding: 10px 24px; font-weight: 700; border-radius: var(--radius-sm); cursor: pointer;">
                        கருத்தைச் சமர்ப்பி
                    </button>
                </form>
            </section>
        </article>

        <!-- Sidebar -->
        <?php include __DIR__ . '/sidebar.php'; ?>
    </div>
</main>

<?php include __DIR__ . '/footer.php'; ?>
