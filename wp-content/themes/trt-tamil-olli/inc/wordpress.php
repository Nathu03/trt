<?php
/**
 * Hooks that only apply when WordPress runs the site.
 */
if (!defined('ABSPATH')) {
    exit;
}

// The theme's interface is Tamil whatever language the dashboard uses.
add_filter('language_attributes', function ($output) {
    return preg_replace('/lang="[^"]*"/', 'lang="ta"', $output);
});

/* Virtual pages: /?trt_view=latest and /?trt_view=saved */
add_filter('query_vars', function ($vars) {
    $vars[] = 'trt_view';
    return $vars;
});
add_filter('template_include', function ($template) {
    return in_array(trt_view(), ['latest', 'saved'], true) ? get_theme_file_path('index.php') : $template;
});
add_filter('document_title_parts', function ($parts) {
    $titles = ['latest' => 'அனைத்து செய்திகள்', 'saved' => 'சேமித்த செய்திகள்'];
    $view = trt_view();
    if (isset($titles[$view])) {
        $parts['title'] = $titles[$view];
        $parts['site'] = get_bloginfo('name');
        unset($parts['tagline']);
    }
    return $parts;
});
add_filter('wp_robots', function ($robots) {
    if (trt_view() === 'saved') {
        $robots['noindex'] = true;
    }
    return $robots;
});

add_action('pre_get_posts', function ($query) {
    if (is_admin() || !$query->is_main_query()) {
        return;
    }
    if ($query->is_search()) {
        $query->set('post_type', 'post');
    }
    if ($query->get('trt_view') || $query->is_search()) {
        $query->set('ignore_sticky_posts', true);
        $query->set('has_password', false);
    }
});

/* Ad positions. An empty position prints nothing. */
add_action('widgets_init', function () {
    // IDs avoid "header" and "sidebar": WordPress would move a previous theme's widgets into those.
    $areas = [
        'trt-ad-masthead' => 'விளம்பரம்: Header (728x90)',
        'trt-ad-home'     => 'விளம்பரம்: Front page (728x90)',
        'trt-ad-rail'     => 'விளம்பரம்: Sidebar (300x250)',
        'trt-ad-article'  => 'விளம்பரம்: Below article (728x90)',
    ];
    foreach ($areas as $id => $name) {
        register_sidebar(['id' => $id, 'name' => $name, 'before_widget' => '<div>', 'after_widget' => '</div>']);
    }
});

/* Customizer: social links and contact address */
add_action('customize_register', function ($customizer) {
    $customizer->add_section('trt_links', ['title' => 'TRT: Social & contact', 'priority' => 30]);
    foreach (trt_social_networks() as $key => $label) {
        $customizer->add_setting('trt_social_' . $key, ['default' => '', 'sanitize_callback' => 'esc_url_raw']);
        $customizer->add_control('trt_social_' . $key, ['section' => 'trt_links', 'type' => 'url', 'label' => $label . ' URL']);
    }
    $customizer->add_setting('trt_contact_email', ['default' => '', 'sanitize_callback' => 'sanitize_email']);
    $customizer->add_control('trt_contact_email', [
        'section'     => 'trt_links',
        'type'        => 'email',
        'label'       => 'Contact form recipient',
        'description' => 'Leave empty to use the site administrator address.',
    ]);
});

// The contact page created by the 1.x theme has no form in its content.
add_filter('the_content', function ($content) {
    $contact = is_page() && in_the_loop() ? trt_find_page('contact') : null;
    if ($contact && get_the_ID() === $contact->ID && strpos($content, 'id="contact-form"') === false) {
        $content .= trt_contact_form();
    }
    return $content;
}, 20);

add_action('wp_enqueue_scripts', function () {
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
});
