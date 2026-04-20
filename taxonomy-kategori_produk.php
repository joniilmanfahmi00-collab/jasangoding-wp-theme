<?php
/**
 * Template Name: Kategori Produk Archive
 * Description: Halaman khusus kanggo nampilkeun produk dumasar kategori (Taxonomy).
 * Description: Special page for displaying products by category (Taxonomy).
 */

get_header(); ?>

<main class="container mx-auto px-4 py-12 max-w-7xl">
    
    <header class="text-center mb-16">
        <?php jasangoding_breadcrumb(); ?>
        <h1 class="text-4xl md:text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-500 mb-4 mt-8">
            Produk: <?php single_term_title(); ?>
        </h1>
        <div class="text-slate-400 max-w-2xl mx-auto text-lg">
            <?php echo term_description(); ?>
        </div>
    </header>

    <div id="product-grid" class="relative">
        <?php if ( have_posts() ) : ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php while ( have_posts() ) : the_post(); ?>
                <?php get_template_part('template-parts/content', 'produk-card'); ?>
                <?php endwhile; ?>
            </div>

            <div class="mt-16">
                <?php jasangoding_pagination(); ?>
            </div>

        <?php else : ?>
            <div class="text-center py-20 bg-slate-800/30 rounded-3xl border border-slate-700 border-dashed">
                <svg class="mx-auto h-12 w-12 text-slate-500 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-slate-200">Sorry, there are no products in this category yet.</h3>
            </div>
        <?php endif; ?>
    </div>

</main>

<?php get_footer(); ?>
