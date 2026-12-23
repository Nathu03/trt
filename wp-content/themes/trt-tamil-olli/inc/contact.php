<?php
/**
 * Contact form: shortcode [trt_contact_form] and its mail handler.
 */
if (!defined('ABSPATH') && !defined('TRT_LOCAL_PREVIEW')) {
    exit;
}

const TRT_CONTACT_EMAIL = 'news@trttamiloli.com';

function trt_contact_form() {
    if (trt_is_preview()) {
        // No mail handler without WordPress, so offer the address instead of a form that goes nowhere.
        return '<p><a class="button" href="mailto:' . esc_attr(TRT_CONTACT_EMAIL) . '">' . trt_icon('mail') . ' ' . esc_html(TRT_CONTACT_EMAIL) . '</a></p>';
    }

    $messages = [
        'sent'    => ['success', 'உங்கள் செய்தி அனுப்பப்பட்டது. நன்றி!'],
        'invalid' => ['error', 'பெயர், சரியான மின்னஞ்சல், செய்தி ஆகிய மூன்றையும் நிரப்பவும்.'],
        'wait'    => ['error', 'சற்று முன்பே ஒரு செய்தி அனுப்பியுள்ளீர்கள். ஒரு நிமிடம் கழித்து முயலவும்.'],
        'failed'  => ['error', 'செய்தியை அனுப்ப முடியவில்லை. ' . TRT_CONTACT_EMAIL . ' முகவரிக்கு நேரடியாக மின்னஞ்சல் அனுப்பவும்.'],
        'expired' => ['error', 'படிவம் காலாவதியானது. மீண்டும் முயலவும்.'],
    ];
    $status = $messages[trt_request('trt_contact')] ?? null;

    ob_start(); ?>
    <form id="contact-form" class="form" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
        <?php if ($status) : ?>
            <p class="form-status form-status-<?php echo esc_attr($status[0]); ?>" role="status"><?php echo esc_html($status[1]); ?></p>
        <?php endif; ?>
        <input type="hidden" name="action" value="trt_contact">
        <?php wp_nonce_field('trt_contact', 'trt_nonce'); ?>
        <p class="form-trap" aria-hidden="true"><label>Website <input type="text" name="trt_website" tabindex="-1" autocomplete="off"></label></p>
        <p><label for="trt-name">பெயர்</label><input id="trt-name" type="text" name="trt_name" autocomplete="name" maxlength="100" required></p>
        <p><label for="trt-email">மின்னஞ்சல்</label><input id="trt-email" type="email" name="trt_email" autocomplete="email" maxlength="200" required></p>
        <p><label for="trt-message">செய்தி</label><textarea id="trt-message" name="trt_message" rows="6" maxlength="5000" required></textarea></p>
        <button type="submit" class="button">செய்தி அனுப்பு</button>
    </form>
    <?php
    return ob_get_clean();
}
add_shortcode('trt_contact_form', 'trt_contact_form');

function trt_handle_contact() {
    $field = function ($key) {
        return isset($_POST[$key]) && is_string($_POST[$key]) ? wp_unslash($_POST[$key]) : '';
    };
    $finish = function ($status) {
        $back = remove_query_arg('trt_contact', wp_get_referer() ?: home_url('/'));
        wp_safe_redirect(add_query_arg('trt_contact', $status, $back) . '#contact-form');
        exit;
    };

    if (!wp_verify_nonce($field('trt_nonce'), 'trt_contact')) {
        $finish('expired');
    }
    if ($field('trt_website') !== '') {
        $finish('sent'); // Spam trap: only bots fill the hidden field.
    }

    $name = sanitize_text_field($field('trt_name'));
    $email = sanitize_email($field('trt_email'));
    $message = sanitize_textarea_field($field('trt_message'));
    if ($name === '' || !is_email($email) || $message === '') {
        $finish('invalid');
    }

    $key = 'trt_c_' . substr(wp_hash($_SERVER['REMOTE_ADDR'] ?? ''), 0, 20);
    if (get_transient($key)) {
        $finish('wait');
    }

    $sent = wp_mail(
        get_theme_mod('trt_contact_email') ?: get_option('admin_email'),
        '[TRT தமிழ் ஒலி] ' . $name,
        $message . "\n\n" . $name . ' <' . $email . '>',
        ['Reply-To: ' . $email]
    );
    if ($sent) {
        set_transient($key, 1, MINUTE_IN_SECONDS);
    }
    $finish($sent ? 'sent' : 'failed');
}
add_action('admin_post_trt_contact', 'trt_handle_contact');
add_action('admin_post_nopriv_trt_contact', 'trt_handle_contact');
