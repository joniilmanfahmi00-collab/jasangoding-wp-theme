<?php
/**
 * Template Name: Archive Dokumentasi
 * Description: Halaman utama dokumentasi (Landing Page /docs/) - Menampilkan daftar Kategori Dokumentasi
 */

get_header(); ?>

<main class="container mx-auto px-4 py-12 max-w-7xl">
    
    <header class="text-center mb-16">
        <h1 class="text-4xl md:text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-500 mb-4">
            Pusat Dokumentasi
        </h1>
        <p class="text-slate-400 max-w-2xl mx-auto text-lg">
            Select a product below to view its complete guide.
        </p>
    </header>

    <?php
    // Retrieve all documentation categories (e.g., Cashier Application, School Website)
    $terms = get_terms( array(
        'taxonomy'   => 'kategori_dokumentasi',
        'hide_empty' => true, // Only display categories that have content
    ) );
    ?>

    <?php if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) : ?>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ( $terms as $term ) : ?>
                
                <a href="<?php echo esc_url( get_term_link( $term ) ); ?>" class="group flex flex-col bg-slate-800/60 rounded-2xl p-8 border border-slate-700/50 hover:border-cyan-500/50 transition-all duration-300 shadow-lg hover:shadow-cyan-500/10 backdrop-blur-sm">
                    
                    <div class="w-14 h-14 bg-slate-900 rounded-xl flex items-center justify-center text-cyan-400 mb-6 group-hover:scale-110 transition-transform duration-300 border border-slate-700">
                        <!-- Ikon Folder/Book -->
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg> <!-- Folder/Book Icon -->
                    </div>

                    <h2 class="text-2xl font-bold text-slate-100 mb-3 group-hover:text-cyan-400 transition-colors">
                        <?php echo esc_html( $term->name ); ?>
                    </h2>
                    
                    <div class="text-slate-400 text-sm mb-6 line-clamp-2">
                        <?php echo $term->description ? esc_html( $term->description ) : 'Complete guide for ' . esc_html( $term->name ); ?>
                    </div>

                    <div class="mt-auto flex items-center text-sm font-medium text-cyan-500 group-hover:translate-x-2 transition-transform">
                        <span>Open Documentation</span>
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </div>
                </a>

            <?php endforeach; ?>
        </div>

    <?php else : ?>
        <div class="text-center py-20 bg-slate-800/30 rounded-3xl border border-slate-700 border-dashed">
            <h3 class="mt-2 text-sm font-medium text-slate-200">No documentation categories yet.</h3>
        </div>
    <?php endif; ?>

</main>

<?php get_footer(); ?>