<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="manifest" href="<?php echo get_template_directory_uri(); ?>/manifest.json">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="theme-color" content="#0f172a"> 
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="SB-Mid-client-KODE_AA_DI_DIEU"></script>
    <style>
        /* Apply to the body only, not to all elements */
        body {
            /* Change 48 to 24. 0 0 means the click point is at the top-left of the cursor */
            cursor: url('https://img.icons8.com/sci-fi/24/blue-pointer.png') 0 0, auto;
        }

        /* Optional: Provide a different sci-fi cursor (like a finger/target) specifically for buttons and links */
        a, button, [role="button"], .cursor-pointer {
            cursor: url('https://img.icons8.com/sci-fi/24/finger-and-thumb.png') 0 0, pointer;
        }

        /* Specific cursor type for form inputs */
        input, textarea, select {
            cursor: url('https://img.icons8.com/pulsar-gradient/24/text-cursor.png') 0 0, text;
        }

        /* Additional CSS to manage the size of the Custom Logo image from WordPress */
        .site-logo img {
            max-height: 45px;
            width: auto;
            object-fit: contain;
        }
    </style>
    <?php wp_head(); ?>
</head>

<?php
$hx_boost_attribute = '';
if (
    !is_page_template('lost-password.php') &&
    !is_page_template('reset-password.php') &&
    !is_page_template('login.php') &&
    !is_page_template('signup.php')
) {
    $hx_boost_attribute = ' hx-boost="true"';
}
?>
<body <?php body_class('font-sans bg-slate-900 text-slate-200'); ?><?php echo $hx_boost_attribute; ?>>
    <?php wp_body_open(); ?>

    <div id="app" x-data="{ open: false, searchOpen: false, cartOpen: false }" @keydown.escape="searchOpen = false; cartOpen = false" class="min-h-screen flex flex-col">
        
        <header class="bg-slate-950/80 backdrop-blur-md text-white py-4 sticky top-0 z-50 border-b border-slate-800">
            <div class="container mx-auto flex justify-between items-center px-6">
                
                <div class="site-logo shrink-0">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="text-2xl font-bold text-cyan-400 tracking-wide">JasaNgoding</a>
                </div>
                
                <div class="hidden md:flex items-center gap-8">
                    <nav>
                        <?php
                        wp_nav_menu( array(
                            'theme_location' => 'primary',
                            'container'      => false,
                            'menu_class'     => 'flex space-x-8 text-sm font-medium',
                            'fallback_cb'    => false,
                        ) );
                        ?>
                    </nav>

                    <button @click="cartOpen = true" hx-post="<?php echo admin_url('admin-ajax.php'); ?>" hx-vals='{"action": "cart_manager", "cart_action": "view"}' hx-target="#cart-content" class="relative text-slate-300 hover:text-cyan-400 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    </button>
                    <button @click="searchOpen = true" class="text-slate-300 hover:text-cyan-400 transition-colors" aria-label="Cari">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </button>
                    <div class="flex items-center gap-4 border-l border-slate-800 pl-6 ml-2" hx-boost="false">
                        <?php if ( is_user_logged_in() ) : ?>
                            <a href="<?php echo wp_logout_url( get_permalink() ); ?>" class="text-[11px] font-bold text-red-500/80 hover:text-red-400 transition-colors uppercase tracking-widest">Logout</a>
                        <?php else : ?>
                            <a href="<?php echo wp_login_url(); ?>" class="text-[11px] font-bold text-slate-400 hover:text-cyan-400 transition-colors uppercase tracking-widest">Login</a>
                            <?php if ( get_option( 'users_can_register' ) ) : ?>
                                <a href="<?php echo wp_registration_url(); ?>" class="text-[11px] font-bold text-cyan-500 hover:text-cyan-300 transition-colors uppercase tracking-widest border border-cyan-500/30 px-3 py-1 rounded-md">Daftar</a>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="md:hidden flex items-center gap-5">
                    <button @click="cartOpen = true" hx-post="<?php echo admin_url('admin-ajax.php'); ?>" hx-vals='{"action": "cart_manager", "cart_action": "view"}' hx-target="#cart-content" class="text-slate-300 hover:text-cyan-400 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    </button>
                    <button @click="open = !open" class="text-slate-300 hover:text-cyan-400 focus:outline-none transition-colors">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            <path x-show="open" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <div 
                x-show="open" 
                x-cloak
                @click.away="open = false"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 -translate-y-4"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 -translate-y-4"
                @click.capture="open = false" 
                class="md:hidden absolute top-full left-0 w-full bg-slate-900 border-b border-slate-800 shadow-2xl">
                
                <!-- Search Button inside Mobile Sidebar -->
                <div class="px-6 pt-6">
                    <button @click="searchOpen = true; open = false" class="w-full flex items-center gap-3 px-4 py-3 bg-slate-800/50 border border-slate-700 rounded-xl text-slate-400 hover:text-cyan-400 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        <span class="text-sm font-medium tracking-wide">Cari artikel atau produk...</span>
                    </button>
                </div>
                
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'mobile',
                    'container'      => false,
                    'menu_class'     => 'flex flex-col px-6 py-4 space-y-4 text-center',
                    'fallback_cb'    => false,
                ) );

                // Mobile Auth Links
                if ( is_user_logged_in() ) : ?>
                    <div class="flex flex-col gap-4 px-6 pb-6 border-t border-slate-800 pt-4 text-center" hx-boost="false">
                        <a href="<?php echo wp_logout_url( get_permalink() ); ?>" class="text-sm font-bold text-red-400">Logout</a>
                    </div>
                <?php else : ?>
                    <div class="flex flex-col gap-4 px-6 pb-6 border-t border-slate-800 pt-4 text-center" hx-boost="false">
                        <a href="<?php echo wp_login_url(); ?>" class="text-sm font-bold text-slate-300">Login</a>
                        <?php if ( get_option( 'users_can_register' ) ) : ?>
                            <a href="<?php echo wp_registration_url(); ?>" class="text-sm font-bold text-cyan-400">Daftar Akun</a>
                        <?php endif; ?>
                    </div>
                <?php endif;
                ?>
            </div>

            <div x-show="searchOpen" x-cloak class="fixed inset-0 z-[100] bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95">
                
                <button @click="searchOpen = false" class="absolute top-8 right-8 text-slate-400 hover:text-white transition-colors">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>

                <div class="w-full max-w-2xl" @click.away="searchOpen = false">
                    <?php get_search_form(); ?>
                </div>
            </div>

           <div x-show="cartOpen" x-cloak class="relative z-[100]" aria-labelledby="slide-over-title" role="dialog" aria-modal="true">
    
                <div x-show="cartOpen" 
                    x-transition:enter="ease-in-out duration-500" 
                    x-transition:enter-start="opacity-0" 
                    x-transition:enter-end="opacity-100" 
                    x-transition:leave="ease-in-out duration-500" 
                    x-transition:leave-start="opacity-100" 
                    x-transition:leave-end="opacity-0"
                    class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm transition-opacity" 
                    @click="cartOpen = false"></div>

                <div class="fixed inset-0 overflow-hidden pointer-events-none">
                    <div class="absolute inset-0 overflow-hidden">
                        <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10">
                            
                            <div x-show="cartOpen" 
                                x-transition:enter="transform transition ease-in-out duration-500" 
                                x-transition:enter-start="translate-x-full" 
                                x-transition:enter-end="translate-x-0" 
                                x-transition:leave="transform transition ease-in-out duration-500" 
                                x-transition:leave-start="translate-x-0" 
                                x-transition:leave-end="translate-x-full"
                                class="pointer-events-auto w-screen max-w-md h-screen" 
                                @click.stop>
                                
                                <div class="flex h-full flex-col bg-slate-900 shadow-2xl border-l border-slate-700">
                                    
                                    <div class="px-6 py-5 bg-slate-950 border-b border-slate-800 flex items-center justify-between">
                                        <h2 class="text-lg font-bold text-cyan-400 uppercase tracking-widest">Keranjang Anda</h2>
                                        <button @click="cartOpen = false" class="p-2 text-slate-400 hover:text-white hover:bg-slate-800 rounded-lg transition-colors">
                                            <span class="sr-only">Tutup</span>
                                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>
                                    
                                    <div id="cart-content" class="flex-1 overflow-y-auto p-6">
                                        <div class="flex justify-center py-10">
                                            <span class="animate-spin h-8 w-8 border-4 border-cyan-500 border-t-transparent rounded-full"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <script>
            if ('serviceWorker' in navigator) {
                window.addEventListener('load', () => {
                    navigator.serviceWorker.register('<?php echo get_template_directory_uri(); ?>/sw.js').catch(err => console.log('SW error:', err));
                });
            }
        </script>