<?php
/**
 * Reader comments (WordPress only).
 */
if (!defined('ABSPATH') || post_password_required()) {
    return;
}
?>
<section id="comments" class="block comments">
    <?php trt_section_header(get_comments_number() ? 'கருத்துகள் (' . get_comments_number() . ')' : 'கருத்துகள்'); ?>
    <?php if (have_comments()) : ?>
        <ol class="comment-list"><?php wp_list_comments(['style' => 'ol', 'short_ping' => true, 'avatar_size' => 40]); ?></ol>
        <?php the_comments_pagination(['prev_text' => 'முந்தைய', 'next_text' => 'அடுத்த']); ?>
    <?php endif; ?>
    <?php
    comment_form([
        'class_form'           => 'form',
        'class_submit'         => 'button',
        'title_reply'          => 'உங்கள் கருத்து',
        'title_reply_to'       => '%s அவர்களுக்குப் பதில்',
        'cancel_reply_link'    => 'ரத்து செய்',
        'label_submit'         => 'கருத்தை அனுப்பு',
        'comment_notes_before' => '<p class="form-note">உங்கள் மின்னஞ்சல் வெளியிடப்படாது.</p>',
        'comment_field'        => '<p><label for="comment">கருத்து</label><textarea id="comment" name="comment" rows="5" maxlength="65525" required></textarea></p>',
        'fields'               => [
            'author' => '<p><label for="author">பெயர்</label><input id="author" name="author" type="text" maxlength="245" autocomplete="name" required></p>',
            'email'  => '<p><label for="email">மின்னஞ்சல்</label><input id="email" name="email" type="email" maxlength="100" autocomplete="email" required></p>',
        ],
    ]);
    ?>
</section>
