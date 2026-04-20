<?php
/**
 * Template Name: Reset Password
 * Description: Halaman kanggo ngalebetkeun password enggal
 * Description: Page for entering a new password
 */

if ( is_user_logged_in() ) {
    wp_redirect( home_url() );
    exit;
}

get_header(); ?>

<main x-data="{ 
    pass1: '', 
    pass2: '', 
    get isMismatch() { return this.pass1 !== '' && this.pass2 !== '' && this.pass1 !== this.pass2 } 
}" class="min-h-[80vh] flex items-center justify-center px-4 py-20 bg-slate-900 relative">

    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-cyan-500/10 via-transparent to-transparent pointer-events-none"></div>

    <div class="w-full max-w-md z-10">
        <div class="bg-slate-800/50 backdrop-blur-xl p-8 rounded-3xl border border-slate-700/50 shadow-2xl">
            
            <div class="text-center mb-10">
                <h1 class="text-3xl font-extrabold text-white mb-2">New Password</h1>
                <p class="text-slate-400 text-sm">Please create a strong password to keep your account secure.</p>
            </div>

            <?php if ( isset( $_GET['error'] ) ) : ?>
                <!-- Enhanced error handler for clarity -->
                <div class="mb-6 p-4 bg-red-500/10 border border-red-500/30 rounded-xl text-red-500 text-xs font-bold text-center">
                    <?php 
                    if ( $_GET['error'] == 'expiredkey' ) {
                        echo '❌ Reset key has expired. Please request a new link.';
                    } elseif ( $_GET['error'] == 'invalidkey' ) {
                        echo '❌ Invalid reset key. Please check your email again.';
                    } elseif ( $_GET['error'] == 'password_mismatch' ) {
                        echo '❌ Password confirmation does not match. Please correct it.';
                    } else {
                        echo '❌ An error occurred while changing the password. Please try again.';
                    }
                    ?>
                </div>
            <?php endif; ?>

            <?php if ( isset( $_GET['checkpass'] ) ) : ?>
                <div class="mb-6 p-4 bg-green-500/10 border border-green-500/30 rounded-xl text-green-400 text-xs font-bold text-center">
                    ✅ Password has been changed! Please log in with your new password.
                </div>
            <?php endif; ?>
            
            <form name="resetpassform" id="resetpassform" action="<?php echo esc_url( admin_url('admin-post.php') ); ?>" method="post" autocomplete="off" hx-boost="false">
                <input type="hidden" name="action" value="custom_reset_password">
                <input type="hidden" id="user_login" name="rp_login" value="<?php echo esc_attr( $_GET['login'] ?? '' ); ?>" autocomplete="off" />
                <input type="hidden" name="rp_key" value="<?php echo esc_attr( $_GET['key'] ?? '' ); ?>" />

                <div class="space-y-6">
                    <div>
                        <label for="pass1" class="block text-xs font-bold text-slate-400 tracking-widest uppercase mb-2 ml-1">New Password</label>
                        <input type="password" name="pass1" id="pass1" x-model="pass1" required class="w-full bg-slate-900/50 border border-slate-700 text-white text-sm rounded-2xl focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 block p-4 transition-all placeholder-slate-600">
                    </div>

                    <div>
                        <label for="pass2" class="block text-xs font-bold text-slate-400 tracking-widest uppercase mb-2 ml-1">Confirm Password</label>
                        <input type="password" name="pass2" id="pass2" x-model="pass2" required class="w-full bg-slate-900/50 border border-slate-700 text-white text-sm rounded-2xl focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 block p-4 transition-all placeholder-slate-600" :class="isMismatch ? 'border-red-500 focus:ring-red-500/50' : ''">
                        
                        <p x-show="isMismatch" x-cloak class="text-[10px] text-red-500 mt-2 ml-1 font-bold animate-pulse">
                            ⚠️ Password confirmation does not match!
                        </p>
                    </div>

                    <div class="p-4 bg-slate-950/50 rounded-xl border border-slate-700">
                        <p class="text-[10px] text-slate-500 italic">Tip: Use a mix of uppercase letters, lowercase letters, numbers, and symbols.</p>
                    </div>

                    <button type="submit" name="wp-submit" id="wp-submit" 
                        :disabled="isMismatch"
                        :class="isMismatch ? 'opacity-50 cursor-not-allowed grayscale' : ''"
                        class="w-full py-4 bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 text-white font-black rounded-2xl shadow-lg shadow-cyan-500/20 transition-all uppercase tracking-widest text-xs">
                        Change Password
                    </button>
                </div>
            </form>

            <div class="mt-10 text-center">
                <a href="<?php echo wp_login_url(); ?>" class="text-sm text-slate-400 hover:text-cyan-400 transition-colors">Cancel and return to Login</a>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>