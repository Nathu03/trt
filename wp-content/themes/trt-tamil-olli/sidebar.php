<?php
/**
 * TRT Tamil Olli Sidebar Template
 */

$articles = trt_get_articles();
// Sort by views descending for Popular News
usort($articles, function($a, $b) {
    return $b['views'] - $a['views'];
});
$popular_articles = array_slice($articles, 0, 5);
?>

<aside class="sidebar">
    <!-- Popular News Widget -->
    <div class="widget">
        <h3 class="widget-title">
            <i class="fas fa-fire" style="color: var(--color-accent);"></i> மிகவும் வாசிக்கப்பட்டவை
        </h3>
        <ul class="popular-list">
            <?php 
            $i = 1;
            foreach ($popular_articles as $pop) : 
            ?>
                <li class="popular-item">
                    <span class="popular-number"><?php echo sprintf('%02d', $i++); ?></span>
                    <div>
                        <a href="/?p=<?php echo $pop['id']; ?>" class="popular-title">
                            <?php echo esc_html($pop['title']); ?>
                        </a>
                        <div class="meta-info" style="margin-top: 4px; font-size: 0.78rem;">
                            <span><i class="far fa-clock"></i> <?php echo esc_html($pop['time']); ?></span>
                        </div>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <!-- Sidebar Advertisement Banner -->
    <div class="widget" style="padding: 10px;">
        <div class="ad-slot-box" style="height: 250px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
            <i class="fas fa-ad" style="font-size: 1.8rem; margin-bottom: 8px; color: var(--color-border-dark);"></i>
            <span>விளம்பரம் / ADVERTISEMENT</span>
            <span style="font-size: 0.7rem; color: #94A3B8; margin-top: 4px;">(300 x 250 Medium Rectangle)</span>
        </div>
    </div>

    <!-- Trending Tags Widget -->
    <div class="widget">
        <h3 class="widget-title">
            <i class="fas fa-hashtag" style="color: var(--color-accent);"></i> பிரபல தலைப்புகள்
        </h3>
        <div class="tag-cloud">
            <a href="/?s=இலங்கை">#இலங்கை</a>
            <a href="/?s=தமிழ்நாடு">#தமிழ்நாடு</a>
            <a href="/?s=கொழும்பு">#கொழும்பு</a>
            <a href="/?s=சென்னை">#சென்னை</a>
            <a href="/?s=பொருளாதாரம்">#பொருளாதாரம்</a>
            <a href="/?s=மெட்ரோ">#மெட்ரோ</a>
            <a href="/?s=அரசியல்">#அரசியல்</a>
            <a href="/?s=AI">#செயற்கை நுண்ணறிவு</a>
            <a href="/?s=கிரிக்கெட்">#கிரிக்கெட்</a>
        </div>
    </div>
</aside>
