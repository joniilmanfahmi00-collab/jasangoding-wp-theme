<?php
/**
 * Template Name: Login
 * Description: Template untuk halaman Login User sesuai standar worpress sareung tiasa integrasi kana fitur Google Site Kit fitur Sign in with Google
 * Description: Template for the User Login page according to WordPress standards and can integrate with Google Site Kit's "Sign in with Google" feature.
 */

get_header(); ?>

<main class="min-h-[80vh] flex items-center justify-center px-4 py-20 bg-slate-900 relative overflow-hidden">
    <!-- Background Decoration -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-cyan-500/10 via-transparent to-transparent pointer-events-none"></div>

    <div class="w-full max-w-md z-10">
        <div class="bg-slate-800/50 backdrop-blur-xl p-8 rounded-3xl border border-slate-700/50 shadow-2xl">
            
            <div class="text-center mb-10">
                <h1 class="text-3xl font-extrabold text-white mb-2">Welcome</h1>
                <p class="text-slate-400 text-sm">To JasaNgoding Blog</p>
            </div>

            <?php if ( isset($_GET['registered']) && $_GET['registered'] == '1' ) : ?>
                <div class="mb-6 p-4 bg-green-500/10 border border-green-500/30 rounded-xl text-green-400 text-xs font-bold text-center">
                    ✅ Account created successfully! Please log in with your credentials.
                </div>
            <?php endif; ?>

            <?php if ( isset($_GET['password_reset']) ) : ?>
                <div class="mb-6 p-4 bg-green-500/10 border border-green-500/30 rounded-xl text-green-400 text-xs font-bold text-center">
                    ✅ Password has been changed! Please log in with your new password.
                </div>
            <?php endif; ?>

            <?php if ( isset($_GET['login_error']) ) : ?>
                <div class="mb-6 p-4 bg-red-500/10 border border-red-500/30 rounded-xl text-red-500 text-xs font-bold text-center">
                    ❌ Login failed. Please check your username/password again.
                </div>
            <?php endif; ?>

            <?php 
            if ( is_user_logged_in() ) : 
                $current_user = wp_get_current_user();
            ?>
                <div class="text-center py-6">
                    <div class="mb-4 flex justify-center">
                        <?php echo get_avatar( $current_user->ID, 80, '', '', array('class' => 'rounded-full border-2 border-cyan-500 p-1') ); ?>
                    </div>
                    <p class="text-slate-200 mb-6">You are already logged in as <strong><?php echo esc_html($current_user->display_name); ?></strong></p>
                    <div class="flex flex-col gap-3">
                        <a href="<?php echo wp_logout_url( home_url() ); ?>" class="w-full py-3 bg-slate-700 hover:bg-red-600 text-white font-bold rounded-xl transition-all">Logout</a>
                    </div>
                </div>
            <?php else : ?>
                
                <!-- Form Login WordPress Standar -->
                <div class="space-y-6" hx-boost="false">
                    <?php 
                    $args = array(
                        'echo'           => true,
                        'redirect'       => home_url(), 
                        'form_id'        => 'loginform-custom',
                        'label_username' => __( 'Username or Email' ),
                        'label_password' => __( 'Password' ),
                        'label_remember' => __( 'Remember Me' ),
                        'label_log_in'   => __( 'Log In Now' ),
                        'id_username'    => 'user_login',
                        'id_password'    => 'user_pass',
                        'id_remember'    => 'rememberme',
                        'id_submit'      => 'wp-submit',
                        'remember'       => true,
                        'value_username' => NULL,
                        'value_remember' => false,
                    );
                    wp_login_form( $args ); 
                    ?>
                </div>

                <div class="mt-10 text-center">
                    <p class="text-sm text-slate-400">Don't have an account yet? 
                        <a href="<?php echo wp_registration_url(); ?>" class="text-cyan-400 font-bold hover:underline">Register here</a>
                    </p>
                    <p class="mt-4">
                        <a href="<?php echo wp_lostpassword_url(); ?>" class="text-xs text-slate-500 hover:text-cyan-400 transition-colors">Forgot password?</a>
                    </p>
                </div>

            <?php endif; ?>

        </div>
    </div>
</main>

<style>
    /* Custom styling to modify the appearance of the standard wp_login_form */
    #loginform-custom label {
        display: block;
        font-size: 0.875rem;
        font-weight: 600;
        color: #94a3b8;
        margin-bottom: 0.5rem;
    }
    #loginform-custom input[type="text"],
    #loginform-custom input[type="password"] {
        width: 100%;
        padding: 0.75rem 1rem;
        background-color: #1e293b;
        border: 1px solid #334155;
        border-radius: 0.75rem;
        color: #f8fafc;
        margin-bottom: 1.25rem;
        transition: all 0.2s;
    }
    #loginform-custom input:focus {
        outline: none;
        border-color: #22d3ee;
        box-shadow: 0 0 0 2px rgba(34, 211, 238, 0.2);
    }
    #loginform-custom .login-remember {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 1.5rem;
    }
    #loginform-custom input[type="checkbox"] {
        width: 1rem;
        height: 1rem;
        accent-color: #06b6d4;
        background-color: #1e293b;
        border: 1px solid #334155;
        border-radius: 0.25rem;
    }
    #loginform-custom .login-submit {
        margin-top: 1rem;
    }
    #loginform-custom input[type="submit"] {
        width: 100%;
        padding: 0.875rem;
        background: linear-gradient(to right, #0891b2, #2563eb);
        color: white;
        font-weight: 700;
        border-radius: 0.75rem;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    #loginform-custom input[type="submit"]:hover {
        opacity: 0.9;
        transform: translateY(-1px);
        box-shadow: 0 10px 15px -3px rgba(6, 182, 212, 0.3);
    }
</style>

<?php get_footer(); ?>
