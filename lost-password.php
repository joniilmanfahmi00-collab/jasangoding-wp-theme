<?php
/**
 * Template Name: Lost Password
 * Description: Halaman kanggo nyuhunkeun reset password (Lost Password)
 * Description: Page for requesting a password reset (Lost Password)
 */

if ( is_user_logged_in() ) {
    wp_redirect( home_url() );
    exit;
}

get_header(); ?>

<main class="min-h-[80vh] flex items-center justify-center px-4 py-20 bg-slate-900 relative">
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-cyan-500/10 via-transparent to-transparent pointer-events-none"></div>

    <div class="w-full max-w-md z-10">
        <div class="bg-slate-800/50 backdrop-blur-xl p-8 rounded-3xl border border-slate-700/50 shadow-2xl">
            
            <div class="text-center mb-10">
                <h1 class="text-3xl font-extrabold text-white mb-2">Forgot Your Password?</h1>
                <p class="text-slate-400 text-sm">Input your email first, then we'll send you a reset link.</p>
            </div>

            <?php 
            // Tembongkeun error upami aya
            if ( isset( $_GET['error'] ) ) : ?>
                <<!-- Handler error diperketat -->
                <div class="mb-6 p-4 bg-red-500/10 border border-red-500/30 rounded-xl text-red-500 text-xs font-bold text-center">
                    <?php 
                    if ( $_GET['error'] == 'invalid_email' || $_GET['error'] == 'invalid_username' ) {
                        echo '❌ Username or Email not found. Please try again!';
                    } elseif ( $_GET['error'] == 'empty_username' ) {
                        echo '❌ Input your email or username first.';
                    } else {
                        echo '❌ An Error Occured: Please try again!';
                    }
                    ?>
                </div>
            <?php endif; ?>

            <?php 
            // Tembongkeun talatah suksés
            if ( isset( $_GET['checkemail'] ) ) : ?>
                <div class="mb-6 p-4 bg-green-500/10 border border-green-500/30 rounded-xl text-green-400 text-xs font-bold text-center">
                    ✅ Link has been sended! Please check your (InBox/Spam) email.
                </div>
            <?php else : ?>

                <form name="lostpasswordform" id="lostpasswordform" action="<?php echo esc_url( admin_url('admin-post.php') ); ?>" method="post" hx-boost="false">
                    <input type="hidden" name="action" value="custom_lost_password">
                    <div class="space-y-6">
                        <div>
                            <label for="user_login" class="block text-xs font-bold text-slate-400 tracking-widest uppercase mb-2 ml-1">Username or Email</label>
                            <input type="text" name="user_login" id="user_login" required class="w-full bg-slate-900/50 border border-slate-700 text-white text-sm rounded-2xl focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 block p-4 transition-all placeholder-slate-600" placeholder="Conto: yourname@mail.com">
                        </div>
                        
                        <button type="submit" class="w-full py-4 bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 text-white font-black rounded-2xl shadow-lg shadow-cyan-500/20 transition-all uppercase tracking-widest text-xs">
                            Send Reset Link
                        </button>
                    </div>
                </form>

            <?php endif; ?>

            <div class="mt-10 text-center">
                <a href="<?php echo wp_login_url(); ?>" class="text-sm text-cyan-400 font-bold hover:underline">Login</a>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>