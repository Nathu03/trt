<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <!-- Brand Column -->
            <div class="footer-col footer-brand">
                <a href="/" class="brand-title">
                    <span class="trt-prefix">TRT</span>
                    <span>தமிழ் ஒலி</span>
                </a>
                <p class="footer-desc">
                    இலங்கை, தமிழ்நாடு மற்றும் உலகத் தமிழர்களுக்கான நம்பகமான செய்தித் தளம். நடுநிலையான செய்திகள், உடனுக்குடனான தகவல்கள் மற்றும் ஆழமான அரசியல் ஆய்வுகள்.
                </p>
                <div class="top-social" style="justify-content: flex-start;">
                    <a href="https://facebook.com" target="_blank" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://whatsapp.com" target="_blank" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                    <a href="https://x.com" target="_blank" aria-label="X"><i class="fab fa-x-twitter"></i></a>
                    <a href="https://telegram.org" target="_blank" aria-label="Telegram"><i class="fab fa-telegram-plane"></i></a>
                    <a href="https://youtube.com" target="_blank" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <!-- Categories Column -->
            <div class="footer-col">
                <h4>செய்திகள்</h4>
                <ul class="footer-links">
                    <li><a href="/?cat=sri-lanka">இலங்கை</a></li>
                    <li><a href="/?cat=tamil-nadu">தமிழ்நாடு</a></li>
                    <li><a href="/?cat=world">உலகம்</a></li>
                    <li><a href="/?cat=politics">அரசியல்</a></li>
                    <li><a href="/?cat=sports">விளையாட்டு</a></li>
                    <li><a href="/?cat=technology">தொழில்நுட்பம்</a></li>
                </ul>
            </div>

            <!-- Company Column -->
            <div class="footer-col">
                <h4>TRT தமிழ் ஒலி</h4>
                <ul class="footer-links">
                    <li><a href="/?page=about">எங்களைப் பற்றி</a></li>
                    <li><a href="/?page=team">ஆசிரியர் குழு</a></li>
                    <li><a href="/?page=contact">தொடர்பு கொள்ள</a></li>
                    <li><a href="/?page=advertise">விளம்பரம் செய்ய</a></li>
                </ul>
            </div>

            <!-- Legal Column -->
            <div class="footer-col">
                <h4>சட்டம் & கொள்கைகள்</h4>
                <ul class="footer-links">
                    <li><a href="/?page=privacy">தனியுரிமைக் கொள்கை</a></li>
                    <li><a href="/?page=terms">விதிமுறைகள்</a></li>
                    <li><a href="/?page=disclaimer">மறுப்புறுதி</a></li>
                    <li><a href="/?page=cookie">குக்கி கொள்கை</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container footer-bottom-flex">
            <div>
                &copy; <?php echo date('Y'); ?> TRT தமிழ் ஒலி | TRT Tamil Olli. அனைத்து உரிமைகளும் பாதுகாக்கப்பட்டவை.
            </div>
            <div>
                <a href="#top" style="color: #94A3B8; text-decoration: none;"><i class="fas fa-arrow-up"></i> மேல் செல்ல</a>
            </div>
        </div>
    </div>
</footer>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mobile Drawer Toggle
    const openDrawerBtn = document.getElementById('openMobileDrawer');
    const closeDrawerBtn = document.getElementById('closeMobileDrawer');
    const mobileDrawer = document.getElementById('mobileDrawer');
    const drawerOverlay = document.getElementById('mobileDrawerOverlay');

    if (openDrawerBtn && mobileDrawer && drawerOverlay) {
        openDrawerBtn.addEventListener('click', function() {
            mobileDrawer.classList.add('open');
            drawerOverlay.classList.add('open');
        });
        
        function closeDrawer() {
            mobileDrawer.classList.remove('open');
            drawerOverlay.classList.remove('open');
        }

        if (closeDrawerBtn) closeDrawerBtn.addEventListener('click', closeDrawer);
        drawerOverlay.addEventListener('click', closeDrawer);
    }

    // Search Modal Toggle
    const openSearchBtn = document.getElementById('openSearchModal');
    const closeSearchBtn = document.getElementById('closeSearchModal');
    const searchModal = document.getElementById('searchModal');

    if (openSearchBtn && searchModal) {
        openSearchBtn.addEventListener('click', function() {
            searchModal.classList.add('active');
        });

        if (closeSearchBtn) {
            closeSearchBtn.addEventListener('click', function() {
                searchModal.classList.remove('active');
            });
        }

        searchModal.addEventListener('click', function(e) {
            if (e.target === searchModal) {
                searchModal.classList.remove('active');
            }
        });
    }
});
</script>

<?php if (function_exists('wp_footer')) wp_footer(); ?>
</body>
</html>
