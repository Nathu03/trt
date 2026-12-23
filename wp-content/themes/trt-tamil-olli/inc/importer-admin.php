<?php
/**
 * Dashboard screen: Posts > News Import.
 */
if (!defined('ABSPATH')) {
    exit;
}

add_action('admin_menu', function () {
    add_posts_page('News Import', 'News Import', 'manage_options', 'trt-import', 'trt_import_screen');
});

function trt_import_screen() {
    $settings = trt_import_settings();
    $state = trt_import_state();
    $count = (new WP_Query(['post_type' => 'post', 'post_status' => 'any', 'meta_key' => '_trt_source_id', 'posts_per_page' => 1, 'fields' => 'ids']))->found_posts;
    $error = get_transient('trt_import_error');
    delete_transient('trt_import_error');
    ?>
    <div class="wrap">
        <h1>News Import</h1>
        <p>Copies news from another WordPress site into this one. Your own articles are not touched: write them under Posts &gt; Add New as usual.</p>
        <?php if ($error) : ?><div class="notice notice-error"><p><?php echo esc_html($error); ?></p></div><?php endif; ?>
        <?php if (isset($_GET['saved'])) : ?><div class="notice notice-success"><p>Settings saved.</p></div><?php endif; ?>

        <h2>Status</h2>
        <p>
            Imported stories on this site: <strong><?php echo (int) $count; ?></strong><?php if ($state['total']) echo ' of about ' . (int) $state['total']; ?>.
            <?php if ($state['last_run']) : ?>
                Last run <?php echo esc_html(human_time_diff($state['last_run'])); ?> ago: <?php echo (int) $state['created']; ?> added, <?php echo (int) $state['updated']; ?> updated.
                <?php echo $state['complete'] ? 'All older stories have been read.' : 'Older stories are still being imported.'; ?>
            <?php endif; ?>
        </p>
        <?php if ($state['errors']) : ?>
            <ul class="ul-disc"><?php foreach ($state['errors'] as $message) echo '<li>' . esc_html($message) . '</li>'; ?></ul>
        <?php endif; ?>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="trt_import_now">
            <?php wp_nonce_field('trt_import_now'); submit_button($state['complete'] || !$state['last_run'] ? 'Import now' : 'Import the next batch', 'secondary', 'submit', false); ?>
        </form>

        <h2>Settings</h2>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="trt_import_save">
            <?php wp_nonce_field('trt_import_save'); ?>
            <table class="form-table">
                <tr><th><label for="trt-source">Source site</label></th><td><input id="trt-source" class="regular-text" type="url" name="source" value="<?php echo esc_attr($settings['source']); ?>" placeholder="https://" required>
                    <p class="description">Must be a WordPress site with its REST API open. Import only from sites you own or have permission to republish.</p></td></tr>
                <tr><th>Automatic import</th><td><label><input type="checkbox" name="enabled" value="1" <?php checked($settings['enabled']); ?>> Check for news every 15 minutes</label></td></tr>
                <tr><th><label for="trt-status">New stories</label></th><td><select id="trt-status" name="status">
                    <option value="publish" <?php selected($settings['status'], 'publish'); ?>>Publish immediately</option>
                    <option value="draft" <?php selected($settings['status'], 'draft'); ?>>Save as drafts for review</option>
                </select></td></tr>
                <tr><th>Credit</th><td><label><input type="checkbox" name="credit" value="1" <?php checked($settings['credit']); ?>> Link to the original story, and name it as the original for search engines</label>
                    <p class="description">Turn this off if this site replaces the source site.</p></td></tr>
            </table>
            <?php submit_button('Save settings'); ?>
        </form>
    </div>
    <?php
}

add_action('admin_post_trt_import_save', function () {
    if (!current_user_can('manage_options')) {
        wp_die('Not allowed', 403);
    }
    check_admin_referer('trt_import_save');
    $old = trt_import_settings();
    $source = esc_url_raw(is_string($_POST['source'] ?? null) ? wp_unslash($_POST['source']) : '', ['http', 'https']);
    update_option('trt_import_settings', [
        'source'  => $source ?: $old['source'],
        'enabled' => !empty($_POST['enabled']),
        'status'  => ($_POST['status'] ?? '') === 'draft' ? 'draft' : 'publish',
        'credit'  => !empty($_POST['credit']),
    ]);
    if ($source && $source !== $old['source']) {
        delete_option('trt_import_state');
    }
    wp_safe_redirect(admin_url('edit.php?page=trt-import&saved=1'));
    exit;
});

add_action('admin_post_trt_import_now', function () {
    if (!current_user_can('manage_options')) {
        wp_die('Not allowed', 403);
    }
    check_admin_referer('trt_import_now');
    $result = trt_import_run(20);
    if (is_wp_error($result)) {
        set_transient('trt_import_error', $result->get_error_message(), MINUTE_IN_SECONDS);
    }
    wp_safe_redirect(admin_url('edit.php?page=trt-import'));
    exit;
});
