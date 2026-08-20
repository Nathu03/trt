<?php
/**
 * TRT Tamil Olli Static Page Template
 */
include __DIR__ . '/header.php';

$page_key = isset($_GET['page']) ? $_GET['page'] : 'about';

$pages = [
    'about' => [
        'title' => 'எங்களைப் பற்றி | About Us',
        'subtitle' => 'TRT தமிழ் ஒலி - சர்வதேச டிஜிட்டல் செய்தி ஊடகம்',
        'content' => '
            <p><strong>TRT தமிழ் ஒலி (TRT Tamil Olli)</strong> என்பது இலங்கை, தமிழ்நாடு மற்றும் சர்வதேச அளவில் வாழும் தமிழ் பேசும் மக்களுக்கான முன்னணி நடுநிலையான டிஜிட்டல் செய்தி ஊடகமாகும்.</p>
            <h3>எங்கள் நோக்கம் (Our Mission)</h3>
            <p>உலகெங்கும் பரந்து வாழும் தமிழர்களுக்கு துல்லியமான, உடனுக்குடனான மற்றும் நம்பகத்தன்மை வாய்ந்த செய்திகளை வழங்குவதே எங்கள் முதன்மை நோக்கமாகும்.</p>
            <h3>எங்கள் கொள்கை (Editorial Values)</h3>
            <ul>
                <li><strong>நடுநிலைமை:</strong> எவ்வித அரசியல் அல்லது மத சார்பின்றி நடுநிலையாக செய்திகளை வெளிப்படுத்துதல்.</li>
                <li><strong>உண்மைத்தன்மை:</strong> செய்திகளை பல ஆதாரங்கள் மூலம் உறுதிசெய்த பின்னரே பிரசுரித்தல்.</li>
                <li><strong>மக்களின் குரல்:</strong> எளிய மக்களின் பிரச்சனைகள் மற்றும் சமூக நேர்மைக்கான செய்திகளுக்கு முன்னுரிமை அளித்தல்.</li>
            </ul>
        '
    ],
    'team' => [
        'title' => 'ஆசிரியர் குழு | Editorial Team',
        'subtitle' => 'TRT தமிழ் ஒலியின் மூத்த இதழியாளர்கள் மற்றும் கள நிருபர்கள்',
        'content' => '
            <p>எமது செய்திப் பிரிவு சர்வதேச அளவில் அனுபவம் வாய்ந்த மூத்த ஊடகவியலாளர்களையும், கொழும்பு, யாழ்ப்பாணம், சென்னை, லண்டன், ரொறன்ரோ மற்றும் பாரிஸ் ஆகிய நகரங்களின் கள நிருபர்களையும் கொண்டுள்ளது.</p>
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-top: 24px;">
                <div style="background: var(--color-secondary-bg); padding: 16px; border: 1px solid var(--color-border); border-radius: var(--radius-sm);">
                    <h4 style="color: var(--color-primary); font-family: var(--font-serif); font-size: 1.1rem;">தலைமை ஆசிரியர்</h4>
                    <p style="color: var(--color-text-muted); font-size: 0.9rem;">TRT தமிழ் ஒலி செய்திப் பிரிவு</p>
                    <p style="font-size: 0.85rem; margin-top: 8px;">editor@trttamiloli.com</p>
                </div>
                <div style="background: var(--color-secondary-bg); padding: 16px; border: 1px solid var(--color-border); border-radius: var(--radius-sm);">
                    <h4 style="color: var(--color-primary); font-family: var(--font-serif); font-size: 1.1rem;">சர்வதேச செய்திகள் பிரிவு</h4>
                    <p style="color: var(--color-text-muted); font-size: 0.9rem;">ஐரோப்பா & வட அமெரிக்க நிருபர்கள்</p>
                    <p style="font-size: 0.85rem; margin-top: 8px;">world@trttamiloli.com</p>
                </div>
            </div>
        '
    ],
    'contact' => [
        'title' => 'தொடர்பு கொள்ள | Contact Us',
        'subtitle' => 'செய்திப் பிரிவு மற்றும் நிறுவன அலுவலகங்களை தொடர்பு கொள்ளவும்',
        'content' => '
            <p>செய்தி குறிப்புகள், செய்தி வெளியீடுகள் மற்றும் உங்கள் கருத்துக்களை எமக்கு அனுப்ப கீழ்க்காணும் படிவத்தைப் பயன்படுத்தவும்.</p>
            <form action="#" method="POST" style="background: var(--color-secondary-bg); padding: 24px; border-radius: var(--radius-sm); border: 1px solid var(--color-border); margin-top: 20px;" onsubmit="alert(\'உங்கள் செய்தி அனுப்பப்பட்டது! / Message Sent Successfully!\'); return false;">
                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-weight: 700; margin-bottom: 6px;">பெயர் (Name)</label>
                    <input type="text" required style="width: 100%; padding: 12px; border: 1px solid var(--color-border-dark); border-radius: var(--radius-sm);">
                </div>
                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-weight: 700; margin-bottom: 6px;">மின்னஞ்சல் (Email)</label>
                    <input type="email" required style="width: 100%; padding: 12px; border: 1px solid var(--color-border-dark); border-radius: var(--radius-sm);">
                </div>
                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-weight: 700; margin-bottom: 6px;">செய்தி / கருத்து (Message)</label>
                    <textarea rows="5" required style="width: 100%; padding: 12px; border: 1px solid var(--color-border-dark); border-radius: var(--radius-sm);"></textarea>
                </div>
                <button type="submit" style="background: var(--color-accent); color: #FFF; border: none; padding: 12px 28px; font-weight: 700; border-radius: var(--radius-sm); cursor: pointer;">
                    செய்தி அனுப்பு
                </button>
            </form>
        '
    ],
    'advertise' => [
        'title' => 'விளம்பரம் செய்ய | Advertise With Us',
        'subtitle' => 'உலகளாவிய தமிழ் வாசகர்களை எட்டும் சிறந்த டிஜிட்டல் விளம்பரத் தளம்',
        'content' => '
            <p>TRT தமிழ் ஒலி தளத்தில் தினமும் ஆயிரக்கணக்கான தமிழ் வாசகர்கள் வருகை தருகின்றனர். உங்கள் வர்த்தகம், சேவைகள் மற்றும் நிகழ்வுகளுக்கான விளம்பரங்களுக்கு எங்களைத் தொடர்பு கொள்ளவும்.</p>
            <h3>விளம்பர வடிவங்கள் (Ad Formats)</h3>
            <ul>
                <li>Header Leaderboard (728x90)</li>
                <li>Medium Rectangle Sidebar Banner (300x250)</li>
                <li>Article In-body Banner (728x90 / Mobile Responsive)</li>
                <li>Sponsored News Posts (ஆதரவு பெற்ற செய்திக் கட்டுரைகள்)</li>
            </ul>
            <p style="margin-top: 16px;">மின்னஞ்சல்: <strong>ads@trttamiloli.com</strong></p>
        '
    ],
    'privacy' => [
        'title' => 'தனியுரிமைக் கொள்கை | Privacy Policy',
        'subtitle' => 'வாசகர்களின் தரவு பாதுகாப்பு குறித்த TRT தமிழ் ஒலியின் கொள்கை',
        'content' => '<p>TRT தமிழ் ஒலி உங்கள் தனியுரிமையைப் பாதுகாப்பதில் முழுமையாகக் கடமைப்பட்டுள்ளது. எங்களது செய்தித் தளத்தைப் பயன்படுத்தும்போது வாசகர்களின் தனிப்பட்டத் தகவல்கள் எதுவும் வணிக நோக்கங்களுக்காகப் பகிரப்படாது.</p>'
    ],
    'terms' => [
        'title' => 'விதிமுறைகள் மற்றும் நிபந்தனைகள் | Terms & Conditions',
        'subtitle' => 'இணையத்தள பயன்பாட்டு விதிமுறைகள்',
        'content' => '<p>TRT தமிழ் ஒலி தளத்தில் உள்ள கட்டுரைகள், புகைப்படங்கள் மற்றும் செய்திகளின் பதிப்புரிமை TRT தமிழ் ஒலி நிறுவனத்திற்குரியது. அனுமதி இன்றி மறுபிரசுரம் செய்ய தடை செய்யப்பட்டுள்ளது.</p>'
    ],
    'disclaimer' => [
        'title' => 'மறுப்புறுதி | Disclaimer',
        'subtitle' => 'செய்திப் பொறுப்புறுதி கொள்கை',
        'content' => '<p>TRT தமிழ் ஒலி தளத்தில் வெளியிடப்படும் செய்திகள் மற்றும் கட்டுரைகளின் கருத்துக்கள் ஆசிரியர்கள் மற்றும் நிருபர்களின் ஆய்வுகளுக்கு உட்பட்டவை. விளம்பரதாரர்களின் தயாரிப்புகளுக்கு தளம் பொறுப்பேற்காது.</p>'
    ],
    'cookie' => [
        'title' => 'குக்கி கொள்கை | Cookie Policy',
        'subtitle' => 'குக்கீகள் பயன்பாடு',
        'content' => '<p>வாசகர்களின் தள அனுபவத்தை மேம்படுத்தவும், புள்ளிவிவரங்களை பகுப்பாய்வு செய்யவும் எங்களது தளம் நிலையான குக்கீகளைப் பயன்படுத்துகிறது.</p>'
    ]
];

$page_info = isset($pages[$page_key]) ? $pages[$page_key] : $pages['about'];
?>

<main class="site-main container">
    <div class="main-layout">
        <article class="main-content-column" style="background: #FFF; padding: 32px; border: 1px solid var(--color-border); border-radius: var(--radius-sm);">
            <nav class="breadcrumb" style="margin-bottom: 12px;">
                <a href="/">முகப்பு</a> &rsaquo; <span>பக்கம் (Page)</span>
            </nav>

            <h1 style="font-family: var(--font-serif); font-size: 2.2rem; font-weight: 800; color: var(--color-primary); margin-bottom: 8px;">
                <?php echo esc_html($page_info['title']); ?>
            </h1>

            <p style="font-size: 1.05rem; color: var(--color-accent); font-weight: 600; margin-bottom: 24px; border-bottom: 2px solid var(--color-border); padding-bottom: 12px;">
                <?php echo esc_html($page_info['subtitle']); ?>
            </p>

            <div class="article-content" style="font-size: 1.05rem; line-height: 1.8;">
                <?php echo $page_info['content']; ?>
            </div>
        </article>

        <!-- Sidebar -->
        <?php include __DIR__ . '/sidebar.php'; ?>
    </div>
</main>

<?php include __DIR__ . '/footer.php'; ?>
