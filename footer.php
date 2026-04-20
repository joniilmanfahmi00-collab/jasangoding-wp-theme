<footer class="bg-slate-950 border-t border-slate-800 py-8 mt-auto">
            <div class="container mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="text-slate-400 text-sm">
                    &copy; <span x-data x-text="new Date().getFullYear()"></span> <span class="text-cyan-400 font-bold tracking-wide"><?php bloginfo('name'); ?></span>. All rights reserved.
                </div>
                
                <div class="flex gap-6 text-sm">
                    <?php
                    if ( has_nav_menu( 'footer' ) ) {
                        wp_nav_menu( array(
                            'theme_location' => 'footer',
                            'container'      => false,
                            'menu_class'     => 'flex gap-6',
                            'item_class'     => 'text-slate-500 hover:text-cyan-400 transition-colors', // Note: This requires an additional filter if you want specific classes on <li>
                        ) );
                    } else {
                        // Fallback pami teu aya menu
                        echo '<a href="#" class="text-slate-500 hover:text-cyan-400 transition-colors">Privacy Policy</a>';
                    }
                    ?>
                </div>
            </div>
        </footer>
    
    </div> <?php wp_footer(); ?>
</body>
</html>