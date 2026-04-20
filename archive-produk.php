<?php
/**
 * Template Name: Archive Produk
 * Description: Halaman untuk menampilkan daftar semua produk.
 * Description: Page for displaying a list of all products.
 */

get_header(); ?>

<main class="container mx-auto px-4 py-12 max-w-7xl">
    
    <header class="text-center mb-16">
        <h1 class="text-4xl md:text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-500 mb-4">
            Katalog Produk
        </h1>
        <p class="text-slate-400 max-w-2xl mx-auto text-lg">
            Search and find various best products here.
        </p>
    </header>

    <div class="flex flex-wrap justify-center gap-3 mb-12">
        <button hx-get="<?php echo admin_url('admin-ajax.php'); ?>?action=filter_produk" hx-target="#product-grid" class="px-6 py-2 bg-slate-800 text-white rounded-full text-sm font-bold border border-slate-700 hover:border-cyan-500 transition-all focus:bg-cyan-600 focus:text-slate-950">All</button>
        <?php 
        $terms = get_terms(['taxonomy' => 'kategori_produk', 'hide_empty' => true]);
        foreach($terms as $term) : ?>
            <button hx-get="<?php echo admin_url('admin-ajax.php'); ?>?action=filter_produk&kategori=<?php echo $term->slug; ?>" 
                    hx-target="#product-grid" 
                    hx-indicator="#loading-filter"
                    class="px-6 py-2 bg-slate-800 text-white rounded-full text-sm font-bold border border-slate-700 hover:border-cyan-500 transition-all focus:bg-cyan-600 focus:text-slate-950">
                <?php echo $term->name; ?>
            </button>
        <?php endforeach; ?>
    </div>

    <div class="relative">
        <div id="loading-filter" class="opacity-0 pointer-events-none [&.htmx-request]:opacity-100 [&.htmx-request]:pointer-events-auto transition-opacity duration-300 absolute inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center rounded-2xl">
            <div class="animate-spin h-10 w-10 border-4 border-cyan-500 border-t-transparent rounded-full"></div>
        </div>
        
        <div id="product-grid">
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
                <h3 class="mt-2 text-sm font-medium text-slate-200">Sorry, products are currently empty.</h3>
                <p class="mt-1 text-sm text-slate-400">Please check back later.</p>
                </div>
            <?php endif; ?>
        </div>
    </div> 
</main>

<?php get_footer(); ?>