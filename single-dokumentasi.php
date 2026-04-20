<?php get_header(); ?>

<main class="container mx-auto px-4 py-12 max-w-7xl flex flex-col lg:flex-row gap-8">
    
    <aside class="w-full lg:w-1/4">
        <div class="bg-slate-900/50 p-6 rounded-2xl border border-slate-800 sticky top-24 backdrop-blur-sm">
            <?php
            // First, check which documentation category this document belongs to
            $current_term = null;
            $terms = get_the_terms( get_the_ID(), 'kategori_dokumentasi' );
            
            $args = array(
                'post_type' => 'dokumentasi', 
                'numberposts' => -1, 
                'orderby' => 'menu_order', 
                'order' => 'ASC'
            );

            // If there's a category, filter the sidebar by that category only
            if ( $terms && ! is_wp_error( $terms ) ) {
                $current_term = $terms[0];
                $args['tax_query'] = array(
                    array(
                        'taxonomy' => 'kategori_dokumentasi',
                        'field'    => 'term_id',
                        'terms'    => $current_term->term_id,
                    ),
                );
            }
            
            $docs = get_posts($args);
            ?>
            
            <h3 class="text-sm font-bold text-cyan-400 mb-4 uppercase tracking-widest">
                <?php echo $current_term ? $current_term->name : 'Daftar Isi'; ?>
            </h3>
            
            <ul class="space-y-3 text-sm text-slate-400">
                <?php
                foreach ($docs as $doc) :
                    $is_active = (get_the_ID() === $doc->ID);
                    $active_class = $is_active ? 'text-cyan-400 font-bold' : 'hover:text-cyan-300';
                    $dot_class = $is_active ? 'bg-cyan-400 shadow-[0_0_6px_rgba(34,211,255,0.8)]' : 'bg-slate-600';
                ?>
                <li><a href="<?php echo get_permalink($doc->ID); ?>" class="<?php echo $active_class; ?> transition-colors flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full <?php echo $dot_class; ?>"></span> <?php echo get_the_title($doc->ID); ?></a></li>
                <?php endforeach; wp_reset_postdata(); ?>
            </ul>
        </div>
    </aside>
    
    <div class="w-full lg:w-3/4">
        <?php while ( have_posts() ) : the_post(); ?>
            <!-- Breadcrumb -->
            <?php jasangoding_breadcrumb(); ?>

            <article id="post-<?php the_ID(); ?>" <?php post_class('bg-slate-900/40 p-8 md:p-12 rounded-3xl shadow-xl border border-slate-800'); ?>>
                
                <header class="mb-10 border-b border-slate-700/50 pb-8">
                    <h1 class="text-3xl md:text-5xl font-bold text-slate-100 mb-4 leading-tight"><?php the_title(); ?></h1>
                    <div class="text-xs font-mono text-slate-500">
                        Last updated: <?php the_modified_date('j F Y'); ?>
                    </div>
                </header>

                <div class="prose prose-invert prose-cyan md:prose-lg max-w-none text-slate-300">
                    <?php the_content(); ?>
                </div>
                
                <div class="mt-16 pt-8 border-t border-slate-700/50 flex justify-between items-center text-sm">
                    <?php $prev_post = get_previous_post(); $next_post = get_next_post(); ?>
                    
                    <?php if (!empty($prev_post)) : ?>
                    <a href="<?php echo get_permalink($prev_post); ?>" class="text-slate-400 hover:text-cyan-400 transition-colors flex items-center gap-2">
                        &larr; Previous Document
                    </a>
                    <?php else : ?> <div></div> <?php endif; ?>

                    <?php if (!empty($next_post)) : ?>
                    <a href="<?php echo get_permalink($next_post); ?>" class="text-slate-400 hover:text-cyan-400 transition-colors flex items-center gap-2">
                        Next Document &rarr;
                    </a>
                    <?php endif; ?>
                </div>

            </article>
        <?php endwhile; ?>
    </div>

</main>

<?php get_footer(); ?>