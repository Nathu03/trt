<?php
/**
 * Site footer.
 */
$footer_pages = [
    'TRT தமிழ் ஒலி' => ['about' => 'எங்களைப் பற்றி', 'team' => 'ஆசிரியர் குழு', 'contact' => 'தொடர்பு கொள்ள', 'advertise' => 'விளம்பரம் செய்ய'],
    'கொள்கைகள்'     => ['privacy' => 'தனியுரிமைக் கொள்கை', 'terms' => 'விதிமுறைகள்', 'disclaimer' => 'மறுப்புறுதி', 'cookie' => 'குக்கீ கொள்கை'],
];
?>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <?php trt_brand(); ?>
            <p>நம்பகமான செய்தி. தெளிவான பார்வை. உலகத் தமிழர்களுக்காக.</p>
            <?php trt_social_links(); ?>
        </div>
        <div>
            <h2>செய்திகள்</h2>
            <ul class="footer-links footer-links-wide">
                <?php foreach (trt_get_all_categories() as $slug => $category) : ?>
                    <?php if ($url = trt_category_url($slug)) : ?>
                        <li><a href="<?php echo esc_url($url); ?>"><?php echo esc_html($category['name']); ?></a></li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php if (!trt_is_preview() && has_nav_menu('footer-menu')) : ?>
            <div>
                <h2>இணைப்புகள்</h2>
                <?php wp_nav_menu(['theme_location' => 'footer-menu', 'container' => false, 'menu_class' => 'footer-links', 'depth' => 1]); ?>
            </div>
        <?php else : ?>
            <?php foreach ($footer_pages as $heading => $links) : ?>
                <?php $links = array_filter(array_combine($links, array_map('trt_page_url', array_keys($links)))); ?>
                <?php if ($links) : ?>
                    <div>
                        <h2><?php echo esc_html($heading); ?></h2>
                        <ul class="footer-links">
                            <?php foreach ($links as $label => $url) : ?>
                                <li><a href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <div class="container footer-bottom">
        <p>&copy; <?php echo esc_html(wp_date('Y')); ?> TRT தமிழ் ஒலி. அனைத்து உரிமைகளும் பாதுகாக்கப்பட்டவை.</p>
        <a href="#top"><?php echo trt_icon('up'); ?> மேலே செல்</a>
    </div>
</footer>

<nav class="tab-bar" aria-label="விரைவு வழிசெலுத்தல்">
    <?php
    $view = trt_view();
    $tabs = [
        ['home', home_url('/'), 'home', 'முகப்பு'],
        ['latest', trt_view_url('latest'), 'news', 'புதியவை'],
        ['saved', trt_view_url('saved'), 'bookmark', 'சேமித்தவை'],
    ];
    foreach ($tabs as [$key, $url, $icon, $label]) : ?>
        <a href="<?php echo esc_url($url); ?>"<?php echo $view === $key ? ' aria-current="page"' : ''; ?>><?php echo trt_icon($icon); ?><span><?php echo esc_html($label); ?></span></a>
    <?php endforeach; ?>
    <button type="button" data-open="search-dialog"><?php echo trt_icon('search'); ?><span>தேடு</span></button>
    <button type="button" data-open="menu-dialog"><?php echo trt_icon('menu'); ?><span>பட்டியல்</span></button>
</nav>

<div class="toast" data-toast role="status" aria-live="polite"></div>
<?php wp_footer(); ?>
</body>
</html>
