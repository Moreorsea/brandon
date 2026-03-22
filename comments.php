<?php
/**
 * The template for displaying comments
 *
 * This is the template that displays the area of the page that contains both the current comments
 * and the comment form.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Your_Theme_Name
 */

if ( post_password_required() ) {
    return;
}
?>

<div id="comments" class="comments-area">

    <?php
    // Выводим заголовок с количеством комментариев
    if ( have_comments() ) :
        ?>
        <h2 class="comments-title">
            <?php
            $comments_number = get_comments_number();
            if ( '1' === $comments_number ) {
                printf(
                    /* translators: 1: title. */
                    esc_html_x( 'Один комментарий к &ldquo;%s&rdquo;', 'comments title', 'your-theme-textdomain' ),
                    '<span>' . get_the_title() . '</span>'
                );
            } else {
                printf(
                    esc_html( _nx(
                        'Комментарии к &ldquo;%2$s&rdquo; (%1$s)',
                        'Комментарии к &ldquo;%2$s&rdquo; (%1$s)',
                        $comments_number,
                        'comments title',
                        'your-theme-textdomain'
                    ) ),
                    number_format_i18n( $comments_number ),
                    '<span>' . get_the_title() . '</span>'
                );
            }
            ?>
        </h2><!-- .comments-title -->

        <?php the_comments_navigation(); ?>

        <ol class="comment-list">
            <?php
                wp_list_comments( array(
                    'style'       => 'ol',
                    'short_ping'  => true,
                    'avatar_size' => 50,
                ) );
            ?>
        </ol><!-- .comment-list -->

        <?php the_comments_navigation(); ?>

        <?php
        // Если комментарии закрыты и есть комментарии — показываем сообщение
        if ( ! comments_open() ) :
            ?>
            <p class="no-comments"><?php esc_html_e( 'Комментарии закрыты.', 'your-theme-textdomain' ); ?></p>
            <?php
        endif;

    endif; // have_comments()
    ?>

    <?php
    // Форма добавления комментария
    comment_form( array(
        'title_reply_before' => '<h2 id="reply-title" class="comment-reply-title">',
        'title_reply_after'  => '</h2>',
        'title_reply'        => __( 'Оставить комментарий', 'your-theme-textdomain' ),
        'title_reply_to'     => __( 'Ответить %s', 'your-theme-textdomain' ),
        'cancel_reply_before'=> ' <small>',
        'cancel_reply_after' => '</small>',
        'cancel_reply_link'  => __( 'Отменить ответ', 'your-theme-textdomain' ),
    ) );
    ?>

</div><!-- #comments -->