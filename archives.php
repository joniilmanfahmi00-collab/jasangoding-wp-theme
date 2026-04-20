<?php
/**
 * File: archives.php
 * Function: Displays a list of blog article archives
 */

// Panggil header.php
get_header(); ?>

<main class="flex-grow container mx-auto px-6 py-20 text-slate-200">
    <div class="max-w-7xl mx-auto">
        
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-12 text-center">Article Archives</h1>
        
        <?php if ( have_posts() ) : ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php while ( have_posts() ) : the_post(); ?>
                    <article class="flex flex-col bg-slate-900/50 backdrop-blur-md border border-slate-700/50 rounded-2xl overflow-hidden hover:shadow-[0_0_30px_rgba(34,211,255,0.1)] hover:border-cyan-500/40 transition-all duration-300 group h-full">
                        
                        <?php if ( has_post_thumbnail() ) : ?>
                            <a href="<?php the_permalink(); ?>" class="block overflow-hidden h-56 relative">
                                <?php the_post_thumbnail('large', ['class' => 'w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500']); ?>
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent opacity-60"></div>
                            </a>
                        <?php endif; ?>

                        <div class="p-6 flex flex-col flex-grow">
                            <div class="flex items-center gap-2 text-xs text-cyan-400 font-bold mb-3 uppercase tracking-wider">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                <?php echo get_the_date(); ?>
                            </div>

                            <h2 class="text-xl font-bold text-white mb-3 leading-tight group-hover:text-cyan-300 transition-colors">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h2>
                            
                            <div class="text-slate-400 text-sm leading-relaxed mb-6 line-clamp-3 flex-grow">
                                <?php the_excerpt(); ?>
                            </div>
                            
                            <div class="pt-4 border-t border-slate-800/50 mt-auto">
                                <a href="<?php the_permalink(); ?>" class="inline-flex items-center text-sm font-medium text-white hover:text-cyan-400 transition-colors gap-2">
                                    Read More
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php else : ?>
            <div class="max-w-3xl mx-auto text-center py-20 bg-slate-900/50 rounded-2xl border border-slate-700/50">
                <h2 class="text-3xl font-bold text-white mb-4">Page Not Found</h2>
                <p class="text-slate-400">Sorry, the article you are looking for was not found.</p>
            </div>
        <?php endif; ?>

        <div class="mt-12">
            <?php jasangoding_pagination(); ?>
        </div>
    </div>
</main>

<?php get_footer(); ?>