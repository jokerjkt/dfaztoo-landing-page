<?php
/**
 * The comments template
 *
 * @package D_Faztoo
 */

if (post_password_required()) {
    return;
}
?>

<div id="comments" class="comments-area">

    <?php if (have_comments()) : ?>
        <h2 class="comments-title">
            <?php
            $dfaztoo_comment_count = get_comments_number();
            if ('1' === $dfaztoo_comment_count) {
                printf(
                    /* translators: 1: title */
                    esc_html__('One comment on &ldquo;%1$s&rdquo;', 'dfaztoo'),
                    '<span>' . wp_kses_post(get_the_title()) . '</span>'
                );
            } else {
                printf(
                    /* translators: 1: comment count, 2: title */
                    esc_html(_nx('%1$s comment on &ldquo;%2$s&rdquo;', '%1$s comments on &ldquo;%2$s&rdquo;', $dfaztoo_comment_count, 'comments title', 'dfaztoo')),
                    number_format_i18n($dfaztoo_comment_count),
                    '<span>' . wp_kses_post(get_the_title()) . '</span>'
                );
            }
            ?>
        </h2>

        <ol class="comment-list">
            <?php
            wp_list_comments(array(
                'style'      => 'ol',
                'short_ping' => true,
                'avatar_size'=> 50,
            ));
            ?>
        </ol>

        <?php
        the_comments_navigation(array(
            'prev_text' => '<i class="fas fa-chevron-left"></i> Older comments',
            'next_text' => 'Newer comments <i class="fas fa-chevron-right"></i>',
        ));

        if (!comments_open()) :
        ?>
            <p class="no-comments"><?php esc_html_e('Comments are closed.', 'dfaztoo'); ?></p>
        <?php endif; ?>

    <?php endif; ?>

    <?php comment_form(array(
        'class_form'    => 'comment-form',
        'title_reply'   => 'Leave a Comment',
        'comment_field' => '<div class="comment-form-comment"><textarea id="comment" name="comment" cols="45" rows="6" placeholder="Your comment..." required></textarea></div>',
        'label_submit'  => 'Post Comment',
        'class_submit'  => 'submit btn btn-primary',
    )); ?>

</div>

<style>
/* Comments Styles */
.comments-area {
    margin-top: 60px;
    padding-top: 40px;
    border-top: 1px solid #eee;
}

.comments-title {
    font-family: 'Playfair Display', serif;
    font-size: 2rem;
    color: #1a1a1a;
    margin-bottom: 40px;
}

.comment-list {
    list-style: none;
    padding: 0;
    margin: 0 0 40px;
}

.comment-list .comment {
    margin-bottom: 30px;
    padding: 25px;
    background: #fafafa;
    border-radius: 15px;
}

.comment-list .comment .comment-author {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 15px;
}

.comment-list .comment .comment-author img {
    border-radius: 50%;
    width: 50px;
    height: 50px;
}

.comment-list .comment .comment-author .fn {
    font-weight: 600;
    color: #1a1a1a;
}

.comment-list .comment .comment-meta {
    display: flex;
    gap: 20px;
    margin-bottom: 15px;
    font-size: 0.9rem;
    color: #666;
}

.comment-list .comment .comment-meta a {
    color: #c9a227;
    text-decoration: none;
}

.comment-list .comment .comment-content {
    color: #666;
    line-height: 1.8;
}

.comment-list .comment .reply a {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #c9a227;
    text-decoration: none;
    font-weight: 500;
    margin-top: 15px;
    transition: all 0.3s ease;
}

.comment-list .comment .reply a:hover {
    color: #a8871c;
    gap: 12px;
}

/* Comment Form */
.comment-respond {
    margin-top: 40px;
}

.comment-respond .comment-reply-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.8rem;
    color: #1a1a1a;
    margin-bottom: 30px;
}

.comment-form {
    display: grid;
    gap: 20px;
}

.comment-form .comment-form-comment textarea {
    width: 100%;
    padding: 15px 20px;
    border: 2px solid #eee;
    border-radius: 15px;
    font-size: 1rem;
    font-family: inherit;
    resize: vertical;
    transition: all 0.3s ease;
}

.comment-form .comment-form-comment textarea:focus {
    outline: none;
    border-color: #c9a227;
}

.comment-form .comment-form-author,
.comment-form .comment-form-email,
.comment-form .comment-form-url {
    display: grid;
    gap: 8px;
}

.comment-form .comment-form-author label,
.comment-form .comment-form-email label,
.comment-form .comment-form-url label {
    font-weight: 500;
    color: #1a1a1a;
}

.comment-form .comment-form-author input,
.comment-form .comment-form-email input,
.comment-form .comment-form-url input {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #eee;
    border-radius: 10px;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.comment-form .comment-form-author input:focus,
.comment-form .comment-form-email input:focus,
.comment-form .comment-form-url input:focus {
    outline: none;
    border-color: #c9a227;
}

.comment-form .form-submit {
    margin-top: 10px;
}

.comment-form .form-submit .submit {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 15px 35px;
    background: #c9a227;
    color: white;
    border: none;
    border-radius: 50px;
    font-size: 1rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
}

.comment-form .form-submit .submit:hover {
    background: #a8871c;
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(201, 162, 39, 0.3);
}

.no-comments {
    text-align: center;
    color: #666;
    font-style: italic;
    padding: 30px;
    background: #fafafa;
    border-radius: 10px;
}

/* Pagination */
.comments-pagination {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-top: 30px;
}

.comments-pagination .nav-links {
    display: flex;
    gap: 10px;
}

.comments-pagination .nav-links a,
.comments-pagination .nav-links span {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    background: white;
    color: #1a1a1a;
    border-radius: 8px;
    text-decoration: none;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.comments-pagination .nav-links a:hover,
.comments-pagination .nav-links span.current {
    background: #c9a227;
    color: white;
}
</style>
