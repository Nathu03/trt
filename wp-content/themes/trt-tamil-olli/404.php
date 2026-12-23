<?php
/**
 * Page not found.
 */
get_header();
?>
<main id="main" class="container">
    <header class="page-header">
        <h1>இந்தப் பக்கம் கிடைக்கவில்லை</h1>
        <p>இணைப்பு மாறியிருக்கலாம் அல்லது செய்தி நீக்கப்பட்டிருக்கலாம். தேடிப் பாருங்கள், அல்லது கீழே உள்ள புதிய செய்திகளைப் படியுங்கள்.</p>
        <?php trt_search_form('page-search'); ?>
    </header>
    <div class="grid grid-wide">
        <?php foreach (trt_get_articles(['posts_per_page' => 4]) as $article) trt_card($article, 'stack', 'h2'); ?>
    </div>
</main>
<?php get_footer();
