<?php
/**
 * Template Name: SignUp
 * Description: Template for the Registration page using Tailwind CSS and allowing Google login via Site Kit's "Sign in with Google" feature.
 * */
if (is_user_logged_in()) {
    wp_redirect(home_url());
    exit;
}

get_header(); ?>

<main class="flex-grow flex items-center justify-center py-20 px-6 relative overflow-hidden">
    <!-- Background Decoration -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full -z-10 opacity-20 pointer-events-none">
        <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-cyan-500/20 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-blue-600/20 rounded-full blur-[120px]"></div>
    </div>

    <div class="w-full max-w-md">
        <div class="bg-slate-800/40 backdrop-blur-xl border border-slate-700/50 p-8 rounded-3xl shadow-2xl">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-black text-white tracking-tight mb-2">Register <span class="text-cyan-400">New</span> Account</h1>
                <p class="text-slate-400 text-sm">Join the JasaNgoding community now.</p>
            </div>

            <?php
            $error = isset($_GET['register_error']) ? $_GET['register_error'] : '';
            if ($error) : ?>
                <div class="mb-6 p-4 bg-red-500/10 border border-red-500/30 rounded-xl text-red-500 text-xs font-bold flex items-center gap-3">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span><?php echo esc_html($error); ?></span>
                </div>
            <?php endif; ?>

            <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" class="space-y-6" hx-boost="false">
                <input type="hidden" name="action" value="custom_register">
                <?php wp_nonce_field('custom_register_nonce', 'register_nonce'); ?>

                <div class="space-y-4">
                    <div>
                        <label for="user_login" class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2 ml-1">Username</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-500 group-focus-within:text-cyan-400 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>
                            <input type="text" name="user_login" id="user_login" required class="w-full bg-slate-900/50 border border-slate-700 text-white text-sm rounded-2xl focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 block pl-12 p-4 transition-all placeholder-slate-600" placeholder="jasangoding_aa">
                        </div>
                    </div>
                </div>

                <div>
                    <label for="user_email" class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2 ml-1">Email</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-500 group-focus-within:text-cyan-400 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <input type="email" name="user_email" id="user_email" required class="w-full bg-slate-900/50 border border-slate-700 text-white text-sm rounded-2xl focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 block pl-12 p-4 transition-all placeholder-slate-600" placeholder="aa@jasangoding.com">
                    </div>
                </div>

                <div>
                    <label for="user_pass" class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2 ml-1">Password</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-500 group-focus-within:text-cyan-400 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <input type="password" name="user_pass" id="user_pass" required class="w-full bg-slate-900/50 border border-slate-700 text-white text-sm rounded-2xl focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 block pl-12 p-4 transition-all placeholder-slate-600" placeholder="••••••••">
                    </div>
                </div>

                <button type="submit" class="w-full py-4 bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 text-white font-black rounded-2xl shadow-lg shadow-cyan-500/20 transition-all transform hover:-translate-y-1 active:scale-95 uppercase tracking-widest text-xs">
                    Register Now
                </button>
            </form>

            <div class="mt-8 text-center">
                <p class="text-sm text-slate-400">Already have an account? <a href="<?php echo esc_url(home_url('/login/')); ?>" class="text-cyan-400 font-bold hover:text-cyan-300 transition-colors">Login here</a></p>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>
