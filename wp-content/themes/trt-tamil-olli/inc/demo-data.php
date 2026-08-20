<?php
/**
 * TRT Tamil Olli - Demo Data Repository & Polyfills
 * Package: TRT Tamil Olli
 */

// WordPress Core Function Polyfills for Standalone Preview Environment
if (!function_exists('add_action')) {
    function add_action($tag, $function_to_add, $priority = 10, $accepted_args = 1) {}
}
if (!function_exists('add_theme_support')) {
    function add_theme_support($feature, $args = null) {}
}
if (!function_exists('register_nav_menus')) {
    function register_nav_menus($locations = []) {}
}
if (!function_exists('wp_enqueue_style')) {
    function wp_enqueue_style($handle, $src = '', $deps = [], $ver = false, $media = 'all') {}
}
if (!function_exists('esc_html__')) {
    function esc_html__($text, $domain = 'default') { return $text; }
}
if (!function_exists('get_stylesheet_uri')) {
    function get_stylesheet_uri() { return '/wp-content/themes/trt-tamil-olli/style.css'; }
}
if (!function_exists('get_post_meta')) {
    function get_post_meta($post_id, $key = '', $single = false) { return 1420; }
}
if (!function_exists('delete_post_meta')) {
    function delete_post_meta($post_id, $key, $value = '') {}
}
if (!function_exists('add_post_meta')) {
    function add_post_meta($post_id, $key, $value, $unique = false) {}
}
if (!function_exists('update_post_meta')) {
    function update_post_meta($post_id, $key, $value, $prev_value = '') {}
}
if (!function_exists('get_option')) {
    function get_option($option, $default = false) { return false; }
}
if (!function_exists('update_option')) {
    function update_option($option, $value, $autoload = null) {}
}
if (!function_exists('set_post_thumbnail_size')) {
    function set_post_thumbnail_size($width, $height, $crop = false) {}
}
if (!function_exists('add_image_size')) {
    function add_image_size($name, $width = 0, $height = 0, $crop = false) {}
}
if (!function_exists('esc_html')) {
    function esc_html($text) {
        return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
    }
}
if (!function_exists('esc_attr')) {
    function esc_attr($text) {
        return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
    }
}
if (!function_exists('esc_url')) {
    function esc_url($url) {
        return filter_var((string)$url, FILTER_SANITIZE_URL);
    }
}
if (!function_exists('is_single')) {
    function is_single() {
        return isset($_GET['p']);
    }
}
if (!function_exists('body_class')) {
    function body_class() {
        echo 'class="trt-tamil-olli-newsroom"';
    }
}
if (!function_exists('wp_head')) {
    function wp_head() {}
}
if (!function_exists('wp_footer')) {
    function wp_footer() {}
}
if (!function_exists('language_attributes')) {
    function language_attributes() {
        echo 'lang="ta"';
    }
}

function trt_get_all_categories() {
    return [
        'sri-lanka' => ['name' => 'இலங்கை', 'slug' => 'sri-lanka', 'color' => '#C8102E'],
        'tamil-nadu' => ['name' => 'தமிழ்நாடு', 'slug' => 'tamil-nadu', 'color' => '#0B1F3A'],
        'world' => ['name' => 'உலகம்', 'slug' => 'world', 'color' => '#0B1F3A'],
        'politics' => ['name' => 'அரசியல்', 'slug' => 'politics', 'color' => '#C8102E'],
        'economy' => ['name' => 'பொருளாதாரம்', 'slug' => 'economy', 'color' => '#0B1F3A'],
        'sports' => ['name' => 'விளையாட்டு', 'slug' => 'sports', 'color' => '#0B1F3A'],
        'technology' => ['name' => 'தொழில்நுட்பம்', 'slug' => 'technology', 'color' => '#0B1F3A'],
        'entertainment' => ['name' => 'பொழுதுபோக்கு', 'slug' => 'entertainment', 'color' => '#0B1F3A'],
        'opinion' => ['name' => 'கருத்து', 'slug' => 'opinion', 'color' => '#C8102E'],
    ];
}

function trt_get_demo_articles() {
    $img_base = '/wp-content/themes/trt-tamil-olli/assets/images/';
    
    return [
        [
            'id' => 101,
            'title' => 'இலங்கையின் புதிய பொருளாதார மறுசீரமைப்பு நடவடிக்கைகள் குறித்து மத்திய வங்கி முக்கிய அறிவிப்பு',
            'slug' => 'sri-lanka-economic-reform-announcement',
            'category' => 'sri-lanka',
            'category_name' => 'இலங்கை',
            'is_hero' => true,
            'is_breaking' => true,
            'image' => $img_base . 'sri_lanka.jpg',
            'image_caption' => 'கொழும்பில் நடைபெற்ற விசேட ஊடகவியலாளர் மாநாட்டில் உரையாற்றும் நிதியமைச்சு மற்றும் மத்திய வங்கி அதிகாரிகள்.',
            'excerpt' => 'இலங்கையின் நீண்டகால பொருளாதார ஸ்திரத்தன்மையை உறுதிசெய்யும் வகையில் புதிய முதலீட்டு திட்டங்கள் மற்றும் கடன் மறுசீரமைப்பு உடன்பாடுகள் நிறைவடைந்துள்ளதாக அறிவிக்கப்பட்டுள்ளது.',
            'content' => '
                <p><strong>கொழும்பு:</strong> இலங்கையின் பொருளாதார வளர்ச்சியை சீரமைக்கவும், சர்வதேச நிதியத்தின் வழிகாட்டலின்படி மேற்கொள்ளப்பட்டு வரும் பொருளாதார சீர்திருத்தங்களின் அடுத்த கட்டம் குறித்த முக்கிய அறிவிப்பு வெளியாகியுள்ளது.</p>
                <p>இன்று காலை கொழும்பில் நடைபெற்ற விசேட செய்தியாளர் சந்திப்பில் பேசிய மத்திய வங்கி ஆளுநர் மற்றும் நிதியமைச்சின் மூத்த அதிகாரிகள், நாட்டின் அந்நிய செலாவணி கையிருப்பு உயர்வடைந்து வருவதாகவும், ஏற்றுமதி வர்த்தகம் 12 சதவீத வளர்ச்சி கண்டுள்ளதாகவும் தெரிவித்தனர்.</p>
                <h2>முதலீட்டாளர்களுக்கான புதிய சலுகைகள்</h2>
                <p>கொழும்பு துறைமுக நகரத் திட்டம் மற்றும் கொழும்பு தெற்கு துறைமுக விரிவாக்கப் பணிகளில் சர்வதேச முதலீடுகளை ஈர்க்க புதிய வரிச் சலுகைகள் அறிவிக்கப்பட்டுள்ளன. இது தெற்காசிய பிராந்தியத்தில் இலங்கையை ஒரு முக்கியமான வர்த்தக மையமாக மாற்ற உதவும் என எதிர்பார்க்கப்படுகிறது.</p>
                <blockquote>"நாட்டின் வர்த்தக பற்றாக்குறை படிப்படியாக குறைந்து வருகிறது. உலகத் தமிழர்கள் மற்றும் சர்வதேச முதலீட்டாளர்கள் இலங்கையில் முதலீடு செய்ய உகந்த சூழல் உருவாகியுள்ளது." - நிதியமைச்சு அறிக்கை</blockquote>
                <p>அத்துடன், சிறு மற்றும் நடுத்தர தொழில்முனைவோருக்கு குறைந்த வட்டியில் கடன் வழங்கும் புதிய திட்டமும் அடுத்த மாதம் முதல் நடைமுறைக்கு வரவுள்ளது.</p>
            ',
            'author' => 'TRT தமிழ் ஒலி செய்தியாளர்',
            'date' => '2026-08-20',
            'time' => '10:30 AM',
            'views' => 1420,
            'tags' => ['இலங்கை', 'பொருளாதாரம்', 'கொழும்பு', 'மத்திய வங்கி']
        ],
        [
            'id' => 102,
            'title' => 'தமிழ்நாட்டில் புதிய உள்கட்டமைப்பு மற்றும் சென்னை மெட்ரோ திட்டங்களை துவங்கி வைத்தார் முதலமைச்சர்',
            'slug' => 'tamil-nadu-infrastructure-metro-expansion',
            'category' => 'tamil-nadu',
            'category_name' => 'தமிழ்நாடு',
            'is_hero' => false,
            'is_breaking' => true,
            'image' => $img_base . 'tamil_nadu.jpg',
            'image_caption' => 'சென்னையில் புதிய மேம்பாலம் மற்றும் மெட்ரோ ரயில் சேவை விரிவாக்க தொடக்க விழா.',
            'excerpt' => 'சென்னையின் போக்குவரத்து நெரிசலைக் குறைக்கும் வகையில் ரூ. 4,500 கோடி மதிப்பிலான புதிய உள்கட்டமைப்பு திட்டங்கள் மற்றும் வழித்தடங்கள் பயன்பாட்டுக்கு வந்தன.',
            'content' => '
                <p><strong>சென்னை:</strong> தமிழ்நாட்டின் தலைநகரான சென்னையில் அதிகரித்து வரும் போக்குவரத்து தேவைகளை பூர்த்தி செய்ய பல்வேறு நவீன உள்கட்டமைப்பு திட்டங்கள் இன்று அதிகாரப்பூர்வமாக தொடங்கி வைக்கப்பட்டன.</p>
                <p>சென்னை மெட்ரோ ரயிலின் இரண்டாம் கட்ட விரிவாக்க பணிகளில் முக்கியமான புதிய சுரங்கப்பாதை வழித்தடம் மற்றும் உயர்மட்ட மேம்பால பணிகளுக்கு அடிக்கல் நாட்டப்பட்டது.</p>
                <h2>தொழில்துறை வளர்ச்சிக்கு முன்னுரிமை</h2>
                <p>விழாவில் உரையாற்றிய அரசுப் பிரதிநிதிகள், ஓசூர்,கோவை மற்றும் மதுரை ஆகிய நகரங்களிலும் தொழில்நுட்ப பூங்காக்கள் மற்றும் புதிய விரைவுச் சாலைகள் அமைக்கப்பட்டு வருவதாகக் குறிப்பிட்டனர்.</p>
                <p>இதன் மூலம் அடுத்த 5 ஆண்டுகளில் தமிழ்நாட்டின் பொருளாதார வளர்ச்சி இலக்கான 1 டிரில்லியன் டாலர் இலக்கை எட்டுவது எளிதாகும் என தெரிவிக்கப்பட்டுள்ளது.</p>
            ',
            'author' => 'சென்னை செய்தியாளர்',
            'date' => '2026-08-20',
            'time' => '09:15 AM',
            'views' => 1890,
            'tags' => ['தமிழ்நாடு', 'சென்னை', 'மெட்ரோ', 'வளர்ச்சி']
        ],
        [
            'id' => 103,
            'title' => 'ஐக்கிய நாடுகள் சபையில் உலகளாவிய காலநிலை மாற்றம் குறித்த அவசர மாநாடு',
            'slug' => 'un-global-climate-diplomacy-summit',
            'category' => 'world',
            'category_name' => 'உலகம்',
            'is_hero' => false,
            'is_breaking' => false,
            'image' => $img_base . 'world.jpg',
            'image_caption' => 'ஐ.நா பாதுகாப்பு கவுன்சிலில் நடைபெற்ற சர்வதேச தலைவர்களின் காலநிலை உச்சிமாநாடு.',
            'excerpt' => 'சுற்றுச்சூழல் பாதுகாப்பு மற்றும் கார்பன் உமிழ்வைக் குறைக்க 150க்கும் மேற்பட்ட நாடுகள் புதிய வரலாற்றுச் சிறப்புமிக்க ஒப்பந்தத்தில் கையெழுத்திட்டன.',
            'content' => '
                <p><strong>நியூயார்க்:</strong> உலகளவில் அதிகரித்து வரும் காலநிலை மாற்றத்தின் பாதிப்புகளை கட்டுப்படுத்த ஐக்கிய நாடுகள் சபையின் நியூயார்க் தலைமையகத்தில் அவசர உச்சிமாநாடு நடைபெற்றது.</p>
                <p>இந்த மாநாட்டில் உரையாற்றிய சர்வதேச தலைவர்கள், ஆசிய மற்றும் தீவு நாடுகளுக்கு நிதியுதவி வழங்கும் காலநிலை நிதியத்தை உடனடியாக செயல்பாட்டுக்கு கொண்டு வர ஒப்புக்கொண்டனர்.</p>
            ',
            'author' => 'சர்வதேச விவகாரங்கள் பிரிவு',
            'date' => '2026-08-19',
            'time' => '08:45 PM',
            'views' => 1250,
            'tags' => ['உலகம்', 'ஐநா', 'காலநிலை', 'சர்வதேசம்']
        ],
        [
            'id' => 104,
            'title' => 'செயற்கை நுண்ணறிவு மற்றும் தமிழ் மொழி நுட்பத்தில் புதிய மைல்கல் சாதனை',
            'slug' => 'ai-tamil-language-processing-breakthrough',
            'category' => 'technology',
            'category_name' => 'தொழில்நுட்பம்',
            'is_hero' => false,
            'is_breaking' => false,
            'image' => $img_base . 'tech.jpg',
            'image_caption' => 'செயற்கை நுண்ணறிவு மாநாட்டில் அறிமுகப்படுத்தப்பட்ட புதிய தமிழ் பெரிய மொழி மாதிரி (LLM).',
            'excerpt' => 'தமிழ் மொழியில் துல்லியமாக உரையாடக்கூடிய மற்றும் உரை உருவாக்கம் செய்யக்கூடிய மேம்பட்ட AI மாடல் உலகளாவிய தமிழ் பொறியாளர்களால் உருவாக்கப்பட்டது.',
            'content' => '
                <p><strong>தொழில்நுட்ப உலகம்:</strong> கணினித் தமிழில் புதிய புரட்சியாக, தமிழ் இலக்கணம் மற்றும் பழமொழிகளை துல்லியமாக புரிந்துகொள்ளும் நவீன AI தொழில்நுட்பம் வெளியிடப்பட்டுள்ளது.</p>
                <p>இந்த புதிய அமைப்பின் மூலம் தமிழ் வழிக் கல்வி பயிலும் மாணவர்களுக்கும் ஆராய்ச்சிகளுக்கும் பெரும் நன்மைகள் கிடைக்கும் என வல்லுநர்கள் கணித்துள்ளனர்.</p>
            ',
            'author' => 'தொழில்நுட்ப பிரிவு',
            'date' => '2026-08-19',
            'time' => '05:20 PM',
            'views' => 2100,
            'tags' => ['தொழில்நுட்பம்', 'AI', 'தமிழ்', 'கணினி']
        ],
        [
            'id' => 105,
            'title' => 'ஆசிய கோப்பை கிரிக்கெட் தொடரில் த்ரில் வெற்றி பெற்ற அணி - உற்சாகத்தில் ரசிகர்கள்',
            'slug' => 'asia-cup-cricket-thrilling-victory',
            'category' => 'sports',
            'category_name' => 'விளையாட்டு',
            'is_hero' => false,
            'is_breaking' => false,
            'image' => $img_base . 'sports.jpg',
            'image_caption' => 'இறுதி ஓவரில் வெற்றி இலக்கை எட்டிய கிரிக்கெட் வீரர்களின் உற்சாகக் கொண்டாட்டம்.',
            'excerpt' => 'கடைசி பந்து வரை பரபரப்பாக நடைபெற்ற போட்டியில் சிறப்பான பந்துவீச்சு மற்றும் பேட்டிங் திறமையால் அணி அபார வெற்றி பெற்றது.',
            'content' => '
                <p><strong>விளையாட்டு செய்தி:</strong> நேற்றிரவு நடைபெற்ற பரபரப்பான சர்வதேச போட்டியின் இறுதி ஓவரில் சிக்ஸர் அடித்து அணி வெற்றி இலக்கை அடைந்தது.</p>
                <p>ஆட்டநாயகன் விருது பெற்ற வீரர் கூறுகையில், அணியின் கூட்டு முயற்சியே இந்த வெற்றிக்குக் காரணம் என்று கூறினார்.</p>
            ',
            'author' => 'விளையாட்டு நிருபர்',
            'date' => '2026-08-20',
            'time' => '07:30 AM',
            'views' => 2450,
            'tags' => ['விளையாட்டு', 'கிரிக்கெட்', 'ஆசிய கோப்பை']
        ],
        [
            'id' => 106,
            'title' => 'இலங்கை தேர்தல் களத்தில் புதிய கூட்டணிகள்: அரசியல் ஆய்வாளர்கள் கருத்து',
            'slug' => 'sri-lanka-political-coalitions-analysis',
            'category' => 'politics',
            'category_name' => 'அரசியல்',
            'is_hero' => false,
            'is_breaking' => false,
            'image' => $img_base . 'sri_lanka.jpg',
            'image_caption' => 'நாடாளுமன்ற தேர்தல் நகர்வுகள் குறித்த அரசியல் கலந்தாய்வு கூட்டம்.',
            'excerpt' => 'வரவிருக்கும் நாடாளுமன்றத் தேர்தலை முன்னிட்டு பிரதான கட்சிகள் தங்களுக்குள் புதிய வியூகங்களை வகுத்து வருகின்றன.',
            'content' => '
                <p><strong>அரசியல் களம்:</strong> இலங்கையின் தற்போதைய அரசியல் சூழலில் தமிழ் கட்சிகள் மற்றும் பிரதான கூட்டணிகளின் நகர்வுகள் முக்கியத்துவம் பெற்றுள்ளன.</p>
            ',
            'author' => 'அரசியல் ஆய்வாளர்',
            'date' => '2026-08-18',
            'time' => '04:00 PM',
            'views' => 1120,
            'tags' => ['அரசியல்', 'இலங்கை', 'தேர்தல்']
        ],
        [
            'id' => 107,
            'title' => 'உலகளாவிய தமிழ் புலம்பெயர் மக்களின் முதலீட்டு மாநாடு விரைவில்',
            'slug' => 'global-tamil-diaspora-investment-summit',
            'category' => 'economy',
            'category_name' => 'பொருளாதாரம்',
            'is_hero' => false,
            'is_breaking' => false,
            'image' => $img_base . 'world.jpg',
            'image_caption' => 'கனடா, ஐரோப்பா மற்றும் லண்டன் வாழ் தமிழ் வர்த்தக அமைப்புகளின் சந்திப்பு.',
            'excerpt' => 'தாயகத்தில் புதிய தொழிற்சாலைகள் மற்றும் கல்வி நிறுவனங்களை அமைக்க சர்வதேச தமிழ் வர்த்தகர்கள் நிதியுதவி அளிக்க முன்வந்துள்ளனர்.',
            'content' => '
                <p><strong>பொருளாதாரப் பிரிவு:</strong> உலகெங்கும் வாழும் தமிழ் டயஸ்போரா மக்களின் பொருளாதார பங்களிப்பு குறித்த சர்வதேச மாநாடு லண்டனில் நடைபெறவுள்ளது.</p>
            ',
            'author' => 'TRT தமிழ் ஒலி செய்தியாளர்',
            'date' => '2026-08-18',
            'time' => '02:30 PM',
            'views' => 980,
            'tags' => ['பொருளாதாரம்', 'புலம்பெயர்', 'முதலீடு']
        ],
        [
            'id' => 108,
            'title' => 'டிஜிட்டல் ஊடக சூழலில் தமிழ் இதழியலின் எதிர்காலம் - சிறப்புப் பார்வை',
            'slug' => 'future-of-tamil-journalism-in-digital-era',
            'category' => 'opinion',
            'category_name' => 'கருத்து',
            'is_hero' => false,
            'is_breaking' => false,
            'image' => $img_base . 'tech.jpg',
            'image_caption' => 'TRT தமிழ் ஒலி செய்திப் பிரிவின் ஆசிரியர் தலையங்கம்.',
            'excerpt' => 'சமூக ஊடகங்களின் அலைகளுக்கு இடையே நடுநிலையான, துல்லியமான மற்றும் பொறுப்புள்ள செய்திகளை வழங்குவதே TRT தமிழ் ஒலியின் முதன்மை நோக்கம்.',
            'content' => '
                <p><strong>ஆசிரியர் தலையங்கம்:</strong> இக்கால டிஜிட்டல் செய்தி அலைவரிசையில் வாசகர்களின் நம்பிக்கையை பெறுவதே ஊடகங்களின் தலையாய கடமையாகும்.</p>
                <p>TRT தமிழ் ஒலி எப்போதும் நடுநிலைமையுடன் செய்திகளை வெளிக்கொண்டுவரும்.</p>
            ',
            'author' => 'தலைமை ஆசிரியர்',
            'date' => '2026-08-20',
            'time' => '06:00 AM',
            'views' => 3100,
            'tags' => ['கருத்து', 'இதழியல்', 'TRT']
        ]
    ];
}

function trt_get_breaking_news_list() {
    return [
        'இலங்கையின் பொருளாதார மறுசீரமைப்பு நடவடிக்கைகள் குறித்து மத்திய வங்கி முக்கிய அறிவிப்பு!',
        'தமிழ்நாட்டில் புதிய உள்கட்டமைப்பு மற்றும் சென்னை மெட்ரோ திட்டங்கள் துவக்கம்!',
        'ஐக்கிய நாடுகள் சபையில் உலகளாவிய காலநிலை மாநாடு கையெழுத்தானது!',
        'செயற்கை நுண்ணறிவு மற்றும் தமிழ் மொழி நுட்பத்தில் புதிய மைல்கல் சாதனை!'
    ];
}

function trt_get_articles($args = []) {
    if (function_exists('get_posts') && defined('ABSPATH')) {
        $query_args = [
            'post_type'      => 'post',
            'post_status'    => 'publish',
            'posts_per_page' => isset($args['posts_per_page']) ? intval($args['posts_per_page']) : 20,
        ];
        if (!empty($args['category']) && $args['category'] !== 'all') {
            $query_args['category_name'] = $args['category'];
        }
        if (!empty($args['s'])) {
            $query_args['s'] = $args['s'];
        }

        $wp_posts = get_posts($query_args);

        if (!empty($wp_posts)) {
            $articles = [];
            foreach ($wp_posts as $post) {
                $categories = get_the_category($post->ID);
                $cat_name = !empty($categories) ? $categories[0]->name : 'செய்திகள்';
                $cat_slug = !empty($categories) ? $categories[0]->slug : 'all';

                $tags_arr = [];
                $post_tags = get_the_tags($post->ID);
                if ($post_tags) {
                    foreach ($post_tags as $t) {
                        $tags_arr[] = $t->name;
                    }
                }

                $thumb_url = get_the_post_thumbnail_url($post->ID, 'trt-hero-large');
                if (!$thumb_url) {
                    $thumb_url = '/wp-content/themes/trt-tamil-olli/assets/images/sri_lanka.jpg';
                }

                $views = get_post_meta($post->ID, 'trt_post_views_count', true);
                if ($views === '') $views = rand(500, 2500);

                $articles[] = [
                    'id'            => $post->ID,
                    'title'         => get_the_title($post->ID),
                    'slug'          => $post->post_name,
                    'category'      => $cat_slug,
                    'category_name' => $cat_name,
                    'is_hero'       => false,
                    'is_breaking'   => false,
                    'image'         => $thumb_url,
                    'image_caption' => get_the_post_thumbnail_caption($post->ID),
                    'excerpt'       => get_the_excerpt($post->ID),
                    'content'       => apply_filters('the_content', $post->post_content),
                    'author'        => get_the_author_meta('display_name', $post->post_author),
                    'date'          => get_the_date('Y-m-d', $post->ID),
                    'time'          => get_the_date('g:i A', $post->ID),
                    'views'         => intval($views),
                    'tags'          => !empty($tags_arr) ? $tags_arr : ['செய்திகள்']
                ];
            }
            return $articles;
        }
    }

    // Fallback to Demo Repository
    $all = trt_get_demo_articles();
    if (!empty($args['category']) && $args['category'] !== 'all') {
        $all = array_values(array_filter($all, fn($a) => $a['category'] === $args['category']));
    }
    if (!empty($args['s'])) {
        $s = mb_strtolower($args['s'], 'UTF-8');
        $all = array_values(array_filter($all, function($a) use ($s) {
            return mb_stripos($a['title'], $s, 0, 'UTF-8') !== false ||
                   mb_stripos($a['excerpt'], $s, 0, 'UTF-8') !== false ||
                   mb_stripos($a['category_name'], $s, 0, 'UTF-8') !== false ||
                   in_array($s, $a['tags']);
        }));
    }
    return $all;
}

