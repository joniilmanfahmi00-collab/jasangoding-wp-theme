<?php
/**
 * File: comments.php
 * Function: Displays the comment list & comment form
 */

// Jika artikel di-password, jangan tampilkan komentar
if ( post_password_required() ) {
    return;
}
?>

<section id="comments" class="mt-16 pt-12 border-t border-slate-800">

    <?php if ( have_comments() ) : ?>
        <h3 class="text-2xl font-bold text-white mb-8 border-l-4 border-cyan-500 pl-4">
            <?php
            $comment_count = get_comments_number();
            if ( '1' === $comment_count ) {
                echo '1 Response';
            } else {
                echo esc_html( $comment_count ) . ' Responses';
            }
            ?>
        </h3>

        <ol class="comment-list space-y-8 mb-16">
            <?php
            wp_list_comments( array(
                'style'       => 'ol', // List style
                'short_ping'  => true, // Short pingbacks
                'avatar_size' => 64, // Profile photo size
            ) );
            ?>
        </ol>
    <?php endif; ?>

    <?php
    $commenter = wp_get_current_commenter();
    $req       = get_option( 'require_name_email' );
    $html_req  = ( $req ? " required='required'" : '' );

    // Konfigurasi Gaya Formulir
    // Form Style Configuration
    $comments_args = array(
        // Form Box Design
        'class_form'           => 'bg-slate-900/50 backdrop-blur-md border border-slate-700/50 p-6 md:p-8 rounded-2xl shadow-xl',
        'title_reply'          => 'Leave a Message',
        'title_reply_before'   => '<h3 id="reply-title" class="text-2xl font-bold text-cyan-400 mb-2">',
        'title_reply_after'    => '</h3>',
        'comment_notes_before' => '<p class="text-sm text-slate-400 mb-8">Your email address is safe and will not be published. Required fields are marked <span class="text-cyan-500">*</span></p>',
        
        // Comment Text Box
        'comment_field' => '
            <div class="space-y-2 mb-6">
                <label for="comment" class="block text-xs font-bold text-slate-400 tracking-widest uppercase">Comment <span class="text-cyan-500">*</span></label>
                <textarea id="comment" name="comment" rows="5" required="required" class="w-full bg-slate-950 border border-slate-700 text-white px-4 py-3 rounded-lg focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all resize-none placeholder:text-slate-600" placeholder="Write your thoughts or questions here..."></textarea>
            </div>',
            
        // Name & Email Boxes (Split into 2 columns)
        'fields' => array(
            'author' => '
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="space-y-2">
                        <label for="author" class="block text-xs font-bold text-slate-400 tracking-widest uppercase">Name <span class="text-cyan-500">*</span></label>
                        <input id="author" name="author" type="text" value="' . esc_attr( $commenter['comment_author'] ) . '" size="30"' . $html_req . ' class="w-full bg-slate-950 border border-slate-700 text-white px-4 py-3 rounded-lg focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all placeholder:text-slate-600" placeholder="Your Name" />
                    </div>',
            'email'  => '
                    <div class="space-y-2">
                        <label for="email" class="block text-xs font-bold text-slate-400 tracking-widest uppercase">Email <span class="text-cyan-500">*</span></label>
                        <input id="email" name="email" type="email" value="' . esc_attr(  $commenter['comment_author_email'] ) . '" size="30"' . $html_req . ' class="w-full bg-slate-950 border border-slate-700 text-white px-4 py-3 rounded-lg focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all placeholder:text-slate-600" placeholder="email@domain.com" />
                    </div>
                </div>',
            'url'    => '', // Intentionally left empty to reduce spam links
        ),
        
        // Submit Button
        'class_submit'  => 'inline-flex items-center justify-center gap-2 px-8 py-3 bg-cyan-500 text-slate-900 font-bold uppercase tracking-wider rounded-lg hover:bg-cyan-400 hover:shadow-[0_0_20px_rgba(34,211,255,0.6)] transition-all duration-300 cursor-pointer',
        'label_submit'  => 'Post Comment',
    );

    comment_form( $comments_args );
    ?>
</section>