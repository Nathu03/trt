<?php
/**
 * Dashboard: breaking-news checkbox and the site setup screen.
 */
if (!defined('ABSPATH')) {
    exit;
}

/* ---------- Breaking news checkbox ---------- */

add_action('add_meta_boxes_post', function () {
    add_meta_box('trt-breaking', 'பிரேக்கிங் நியூஸ் (Breaking news)', function ($post) {
        wp_nonce_field('trt_breaking', 'trt_breaking_nonce');
        printf(
            '<label><input type="checkbox" name="trt_is_breaking" value="1" %s> Show in the breaking news bar</label>
            <p class="description">Shown for 48 hours after publishing. To lead the front page, mark the post as sticky.</p>',
            checked(trt_is_breaking($post->ID), true, false)
        );
    }, 'post', 'side', 'high');
});

add_action('save_post_post', function ($post_id) {
    $nonce = $_POST['trt_breaking_nonce'] ?? '';
    if (!is_string($nonce) || !wp_verify_nonce($nonce, 'trt_breaking')
        || (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE)
        || !current_user_can('edit_post', $post_id)) {
        return;
    }
    if (empty($_POST['trt_is_breaking'])) {
        delete_post_meta($post_id, 'trt_is_breaking');
    } else {
        update_post_meta($post_id, 'trt_is_breaking', '1');
    }
});

/* ---------- Setup screen: Appearance > TRT Setup ---------- */

add_action('admin_menu', function () {
    add_theme_page('TRT Setup', 'TRT Setup', 'manage_options', 'trt-setup', 'trt_setup_screen');
});

add_action('admin_notices', function () {
    $screen = get_current_screen();
    if (!current_user_can('manage_options') || !$screen || $screen->id !== 'dashboard' || trt_category_term('sri-lanka')) {
        return;
    }
    printf(
        '<div class="notice notice-info"><p>TRT Tamil Olli needs its news categories and pages. <a href="%s">Open TRT Setup</a></p></div>',
        esc_url(admin_url('themes.php?page=trt-setup'))
    );
});

function trt_setup_screen() {
    $tasks = [
        'structure' => ['Create categories and pages', 'Adds the news categories and the About, Contact and policy pages. Anything that already exists is left as it is.'],
        'demo'      => ['Import demo articles', 'Publishes 8 sample articles with images. They are invented stories: use them on a test site, and remove them before launch.'],
        'cleanup'   => ['Move demo articles to trash', 'Trashes the sample articles, including those added automatically by version 1 of this theme. You can restore them from the trash.'],
    ];
    echo '<div class="wrap"><h1>TRT Setup</h1>';
    if (isset($_GET['trt_done'])) {
        printf('<div class="notice notice-success"><p>Done. Items changed: %d.</p></div>', (int) $_GET['trt_done']);
    }
    foreach ($tasks as $task => [$label, $description]) {
        echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '" style="margin:24px 0">';
        echo '<input type="hidden" name="action" value="trt_setup"><input type="hidden" name="task" value="' . esc_attr($task) . '">';
        wp_nonce_field('trt_setup');
        echo '<p>' . esc_html($description) . '</p>';
        submit_button($label, $task === 'structure' ? 'primary' : 'secondary', 'submit', false);
        echo '</form>';
    }
    echo '</div>';
}

add_action('admin_post_trt_setup', function () {
    if (!current_user_can('manage_options')) {
        wp_die('Not allowed', 403);
    }
    check_admin_referer('trt_setup');
    $task = $_POST['task'] ?? '';
    $changed = 0;
    if ($task === 'structure') {
        $changed = trt_create_structure();
    } elseif ($task === 'demo') {
        $changed = trt_create_structure() + trt_import_demo();
    } elseif ($task === 'cleanup') {
        foreach (trt_find_demo_posts() as $id) {
            $changed += wp_trash_post($id) ? 1 : 0;
        }
    }
    wp_safe_redirect(admin_url('themes.php?page=trt-setup&trt_done=' . $changed));
    exit;
});

function trt_post_id_by_title($title, $type) {
    $ids = get_posts(['post_type' => $type, 'title' => $title, 'post_status' => 'publish', 'posts_per_page' => 1, 'fields' => 'ids']);
    return $ids[0] ?? 0;
}

function trt_create_structure() {
    $created = 0;
    foreach (trt_get_all_categories() as $slug => $category) {
        if (!get_category_by_slug($slug) && !get_term_by('name', $category['name'], 'category')) {
            $created += is_wp_error(wp_insert_term($category['name'], 'category', ['slug' => $slug])) ? 0 : 1;
        }
    }

    // Titles used by version 1, where they differ from the current ones.
    $old_titles = ['contact' => 'தொடர்பு', 'advertise' => 'விளம்பரம்', 'cookie' => 'குக்கி கொள்கை'];
    $page_ids = get_option('trt_page_ids', []);
    foreach (trt_get_static_pages() as $key => $page) {
        $title = trim(explode('|', $page['title'])[0]);
        $existing = trt_find_page($key);
        $id = $existing ? $existing->ID : trt_post_id_by_title($title, 'page');
        if (!$id && isset($old_titles[$key])) {
            $id = trt_post_id_by_title($old_titles[$key], 'page');
        }
        if (!$id) {
            $id = wp_insert_post([
                'post_type'    => 'page',
                'post_status'  => 'publish',
                'post_name'    => $key,
                'post_title'   => $title,
                'post_excerpt' => $page['subtitle'],
                'post_content' => trim($page['content']),
            ]);
            $created++;
        }
        $page_ids[$key] = $id;
    }
    update_option('trt_page_ids', $page_ids);
    return $created;
}

function trt_find_demo_posts() {
    $ids = [];
    foreach (trt_get_demo_articles() as $article) {
        $ids[] = trt_post_id_by_title($article['title'], 'post');
    }
    return array_filter($ids);
}

function trt_import_demo() {
    $changed = 0;
    foreach (trt_get_demo_articles() as $article) {
        $id = trt_post_id_by_title($article['title'], 'post');
        if (!$id) {
            $term = get_category_by_slug($article['category']) ?: get_term_by('name', $article['category_name'], 'category');
            $id = wp_insert_post([
                'post_title'    => $article['title'],
                'post_name'     => $article['slug'],
                'post_content'  => trim($article['content']),
                'post_excerpt'  => $article['excerpt'],
                'post_status'   => 'publish',
                'post_date'     => date('Y-m-d H:i:s', strtotime($article['date'] . ' ' . $article['time'])),
                'post_category' => $term ? [$term->term_id] : [],
                'tags_input'    => $article['tags'],
            ]);
            if (!$id) {
                continue;
            }
            update_post_meta($id, 'trt_post_views_count', $article['views']);
            if ($article['is_breaking']) {
                update_post_meta($id, 'trt_is_breaking', '1');
            }
            $changed++;
        }
        if (!has_post_thumbnail($id)) {
            trt_attach_demo_image($id, basename($article['image']), $article['image_caption']);
        }
    }
    return $changed;
}

function trt_attach_demo_image($post_id, $file, $caption) {
    $upload = wp_upload_bits($file, null, file_get_contents(get_template_directory() . '/assets/images/' . $file));
    if (!empty($upload['error'])) {
        return;
    }
    $attachment = wp_insert_attachment([
        'post_mime_type' => 'image/jpeg',
        'post_title'     => pathinfo($file, PATHINFO_FILENAME),
        'post_excerpt'   => $caption,
        'post_status'    => 'inherit',
    ], $upload['file'], $post_id);
    wp_update_attachment_metadata($attachment, wp_generate_attachment_metadata($attachment, $upload['file']));
    set_post_thumbnail($post_id, $attachment);
}
