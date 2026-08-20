<!DOCTYPE html>
<html <?php if (function_exists('language_attributes')) language_attributes(); else echo 'lang="ta"'; ?>>
<head>
    <meta charset="<?php if (function_exists('bloginfo')) bloginfo('charset'); else echo 'UTF-8'; ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php if (function_exists('wp_title')) wp_title('|', true, 'right'); else echo 'TRT தமிழ் ஒலி | TRT Tamil Olli — நம்பகமான செய்தித் தளம்'; ?></title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Tamil:wght@400;500;600;700&family=Noto+Serif+Tamil:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <link rel="stylesheet" href="/wp-content/themes/trt-tamil-olli/style.css">

    <!-- Open Graph & Social Media Sharing Previews -->
    <meta property="og:site_name" content="TRT தமிழ் ஒலி | TRT Tamil Olli">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo isset($article['title']) ? esc_attr($article['title']) : 'TRT தமிழ் ஒலி | TRT Tamil Olli'; ?>">
    <meta property="og:description" content="<?php echo isset($article['excerpt']) ? esc_attr($article['excerpt']) : 'இலங்கை, தமிழ்நாடு மற்றும் உலகத் தமிழர்களுக்கான நம்பகமான டிஜிட்டல் செய்தித் தளம்.'; ?>">
    <meta property="og:image" content="<?php echo isset($article['image']) ? esc_url($article['image']) : '/wp-content/themes/trt-tamil-olli/assets/images/sri_lanka.jpg'; ?>">
    
    <!-- Twitter Card Meta -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="TRT தமிழ் ஒலி | TRT Tamil Olli">
    <meta name="twitter:description" content="இலங்கை, தமிழ்நாடு மற்றும் உலகத் தமிழர்களுக்கான நம்பகமான செய்தித் தளம்.">
    <meta name="twitter:image" content="/wp-content/themes/trt-tamil-olli/assets/images/sri_lanka.jpg">

    <?php if (function_exists('wp_head')) wp_head(); ?>
</head>
<body <?php if (function_exists('body_class')) body_class(); ?>>

<!-- Top Utility Bar -->
<div class="top-bar">
    <div class="container top-bar-flex">
        <div class="top-date">
            <i class="far fa-calendar-alt"></i>
            <span><?php 
                $days = ['ஞாயிறு', 'திங்கள்', 'செவ்வாய்', 'புதன்', 'வியாழன்', 'வெள்ளி', 'சனி'];
                $months = ['', 'ஜனவரி', 'பிப்ரவரி', 'மார்ச்', 'ஏப்ரல்', 'மே', 'ஜூன்', 'ஜூலை', 'ஆகஸ்ட்', 'செப்டம்பர்', 'அக்டோபர்', 'நவம்பர்', 'டிசம்பர்'];
                echo $days[date('w')] . ', ' . date('j') . ' ' . $months[date('n')] . ' ' . date('Y');
            ?></span>
        </div>
        <div class="top-social">
            <a href="https://facebook.com" target="_blank" title="Facebook" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="https://whatsapp.com" target="_blank" title="WhatsApp" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
            <a href="https://x.com" target="_blank" title="X (Twitter)" aria-label="X"><i class="fab fa-x-twitter"></i></a>
            <a href="https://telegram.org" target="_blank" title="Telegram" aria-label="Telegram"><i class="fab fa-telegram-plane"></i></a>
            <a href="https://youtube.com" target="_blank" title="YouTube" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
        </div>
    </div>
</div>

<!-- Main Newspaper Header Banner -->
<header class="header-banner">
    <div class="container header-banner-flex">
        <div class="brand-logo">
            <a href="/" class="brand-title">
                <span class="trt-prefix">TRT</span>
                <span>தமிழ் ஒலி</span>
            </a>
            <span class="brand-tagline">நம்பகமான செய்தி. தெளிவான பார்வை. உலகத் தமிழர்களுக்காக.</span>
        </div>
        <div class="header-ad-placeholder">
            <span>— விளம்பரம் / ADVERTISEMENT (728 x 90) —</span>
        </div>
    </div>
</header>

<!-- Main Navigation Bar -->
<nav class="main-navigation">
    <div class="container nav-flex">
        <button class="mobile-menu-btn" id="openMobileDrawer" aria-label="Open Navigation Menu">
            <i class="fas fa-bars"></i>
        </button>

        <ul class="nav-links">
            <li class="<?php echo (!isset($_GET['cat']) && !isset($_GET['p']) && !isset($_GET['page']) && !isset($_GET['s'])) ? 'active' : ''; ?>">
                <a href="/">முகப்பு</a>
            </li>
            <li class="<?php echo (isset($_GET['cat']) && $_GET['cat'] === 'sri-lanka') ? 'active' : ''; ?>">
                <a href="/?cat=sri-lanka">இலங்கை</a>
            </li>
            <li class="<?php echo (isset($_GET['cat']) && $_GET['cat'] === 'tamil-nadu') ? 'active' : ''; ?>">
                <a href="/?cat=tamil-nadu">தமிழ்நாடு</a>
            </li>
            <li class="<?php echo (isset($_GET['cat']) && $_GET['cat'] === 'world') ? 'active' : ''; ?>">
                <a href="/?cat=world">உலகம்</a>
            </li>
            <li class="<?php echo (isset($_GET['cat']) && $_GET['cat'] === 'politics') ? 'active' : ''; ?>">
                <a href="/?cat=politics">அரசியல்</a>
            </li>
            <li class="<?php echo (isset($_GET['cat']) && $_GET['cat'] === 'economy') ? 'active' : ''; ?>">
                <a href="/?cat=economy">பொருளாதாரம்</a>
            </li>
            <li class="<?php echo (isset($_GET['cat']) && $_GET['cat'] === 'sports') ? 'active' : ''; ?>">
                <a href="/?cat=sports">விளையாட்டு</a>
            </li>
            <li class="<?php echo (isset($_GET['cat']) && $_GET['cat'] === 'technology') ? 'active' : ''; ?>">
                <a href="/?cat=technology">தொழில்நுட்பம்</a>
            </li>
            <li class="<?php echo (isset($_GET['cat']) && $_GET['cat'] === 'entertainment') ? 'active' : ''; ?>">
                <a href="/?cat=entertainment">பொழுதுபோக்கு</a>
            </li>
            <li class="<?php echo (isset($_GET['cat']) && $_GET['cat'] === 'opinion') ? 'active' : ''; ?>">
                <a href="/?cat=opinion">கருத்து</a>
            </li>
        </ul>

        <div class="nav-actions">
            <button class="search-toggle-btn" id="openSearchModal" aria-label="Search">
                <i class="fas fa-search"></i>
            </button>
        </div>
    </div>
</nav>

<!-- Breaking News Ticker Bar -->
<div class="breaking-bar">
    <div class="container breaking-flex">
        <div class="breaking-badge">
            <i class="fas fa-bolt"></i> பிரேக்கிங் நியூஸ்
        </div>
        <div class="breaking-ticker">
            <?php 
                $breaking_items = trt_get_breaking_news_list();
                $random_item = $breaking_items[array_rand($breaking_items)];
            ?>
            <a href="/?p=101"><?php echo esc_html($random_item); ?></a>
        </div>
    </div>
</div>

<!-- Mobile Off-Canvas Drawer Navigation -->
<div class="mobile-drawer-overlay" id="mobileDrawerOverlay"></div>
<div class="mobile-drawer" id="mobileDrawer">
    <div class="mobile-drawer-header">
        <div class="brand-title" style="font-size: 1.4rem;">
            <span class="trt-prefix" style="font-size: 1.1rem;">TRT</span>
            <span style="color: #FFFFFF;">தமிழ் ஒலி</span>
        </div>
        <button class="drawer-close-btn" id="closeMobileDrawer">&times;</button>
    </div>
    <ul class="drawer-nav">
        <li><a href="/">முகப்பு</a></li>
        <li><a href="/?cat=sri-lanka">இலங்கை</a></li>
        <li><a href="/?cat=tamil-nadu">தமிழ்நாடு</a></li>
        <li><a href="/?cat=world">உலகம்</a></li>
        <li><a href="/?cat=politics">அரசியல்</a></li>
        <li><a href="/?cat=economy">பொருளாதாரம்</a></li>
        <li><a href="/?cat=sports">விளையாட்டு</a></li>
        <li><a href="/?cat=technology">தொழில்நுட்பம்</a></li>
        <li><a href="/?cat=entertainment">பொழுதுபோக்கு</a></li>
        <li><a href="/?cat=opinion">கருத்து</a></li>
    </ul>
</div>

<!-- Search Modal Overlay -->
<div class="search-modal" id="searchModal">
    <div class="search-modal-box">
        <button class="search-modal-close" id="closeSearchModal">&times;</button>
        <form action="/" method="GET">
            <input type="text" name="s" class="search-modal-input" placeholder="செய்திகளைத் தேடுக... (எ.கா. இலங்கை, தமிழ்நாடு)" required autofocus>
            <button type="submit" class="search-modal-submit">தேடு</button>
        </form>
    </div>
</div>
