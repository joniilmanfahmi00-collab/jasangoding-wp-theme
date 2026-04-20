<?php
/**
 * Template Part: Card Produk
 * Used to display product items in a grid.
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('bg-slate-800/60 rounded-2xl overflow-hidden border border-slate-700/50 hover:border-cyan-500/50 transition-all duration-300 group shadow-lg hover:shadow-cyan-500/10 flex flex-col backdrop-blur-sm'); ?>>
    
    <a href="<?php the_permalink(); ?>" class="block aspect-[4/3] bg-slate-900 overflow-hidden relative">
        <!-- Badge Produk -->
        <?php $badge = get_post_meta( get_the_ID(), 'badge_produk', true ); ?>
        <?php if ( $badge ) : ?>
            <div class="absolute top-3 left-3 z-20 px-3 py-1 bg-gradient-to-r from-red-600 to-pink-600 text-white text-xs font-bold rounded-full shadow-lg border border-red-400/30">
                <?php echo esc_html( $badge ); ?>
            </div>
        <?php endif; ?>

        <?php if ( has_post_thumbnail() ) : ?>
            <?php the_post_thumbnail('medium_large', ['class' => 'w-full h-full object-cover group-hover:scale-110 transition-transform duration-500']); ?>
        <?php else: ?>
            <div class="w-full h-full flex items-center justify-center">
                <span class="text-slate-600 text-sm">Photo not available</span>
            </div>
        <?php endif; ?>
        
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
    </a>

    <div class="p-6 flex flex-col flex-grow">
        <h2 class="text-xl font-bold text-slate-100 mb-2 line-clamp-2 hover:text-cyan-400 transition-colors">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h2>
        
        <div class="text-sm text-slate-400 mb-6 line-clamp-3 flex-grow">
            <?php echo wp_trim_words( get_the_excerpt(), 15, '...' ); ?>
        </div>

        <div class="mt-auto pt-4 border-t border-slate-700/50 flex items-center justify-between">
            <?php 
            $terms = get_the_terms( get_the_ID(), 'kategori_produk' );
            $cat_text = $terms ? $terms[0]->name : 'Produk';
            ?>
            <span class="text-xs font-mono text-slate-500 truncate max-w-[50%]">Category: <span class="text-cyan-400"><?php echo esc_html($cat_text); ?></span></span>
            <a href="<?php the_permalink(); ?>" class="inline-flex items-center justify-center px-4 py-2 bg-slate-700 hover:bg-cyan-600 text-white text-sm font-medium rounded-lg transition-colors">
                View Details <span class="ml-2">&rarr;</span>
            </a>
        </div>
    </div>
</article>