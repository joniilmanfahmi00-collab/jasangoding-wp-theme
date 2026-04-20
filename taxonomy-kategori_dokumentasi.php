<?php
/**
 * Template Name: Kategori Dokumentasi Archive
 * Description: Halaman untuk menampilkan daftar dokumentasi pada kategori yang dipilih.
 * Description: Page for displaying a list of documentation in the selected category.
 */

get_header(); ?>

<main class="flex-grow container mx-auto px-6 py-20 text-slate-200">
    <div class="max-w-4xl mx-auto">
        
        <!-- Header Kategori -->
        <header class="mb-12 text-center">
            <?php jasangoding_breadcrumb(); ?>
            <h1 class="text-3xl md:text-5xl font-bold text-white mb-4 mt-8">
                <span class="text-cyan-400">Dokumentasi:</span> <?php single_term_title(); ?>
            </h1>
            <div class="text-slate-400 max-w-2xl mx-auto text-lg">
                <?php echo category_description(); ?>
            </div>
        </header>

        <!-- Daftar Dokumen (Grid/List) -->
        <?php if ( have_posts() ) : ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <?php 
                // Loop documentation, order by Menu Order for neatness (Chapter 1, Chapter 2, etc.)
                // Default WordPress archive order is by date, but for docs, logical order is usually preferred.
                // We slightly modify the loop to follow the query order.
                while ( have_posts() ) : the_post(); 
                ?>
                    <a href="<?php the_permalink(); ?>" class="group block p-6 bg-slate-900/50 border border-slate-800 rounded-2xl hover:border-cyan-500/50 hover:shadow-[0_0_20px_rgba(34,211,255,0.1)] transition-all">
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0 w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center text-cyan-400 group-hover:bg-cyan-500 group-hover:text-slate-900 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                            <div>
                                <h2 class="text-lg font-bold text-slate-200 group-hover:text-cyan-400 transition-colors mb-2">
                                    <?php the_title(); ?>
                                </h2>
                                <p class="text-sm text-slate-500 line-clamp-2">
                                    <?php echo wp_trim_words( get_the_excerpt(), 12, '...' ); ?>
                                </p>
                            </div>
                        </div>
                    </a>
                <?php endwhile; ?>
            </div>

            <div class="mt-12">
                <?php jasangoding_pagination(); ?>
            </div>

        <?php else : ?>
            <div class="text-center py-16 bg-slate-800/30 rounded-2xl border border-slate-800 border-dashed">
                <p class="text-slate-400">No documents yet in this category.</p>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>
