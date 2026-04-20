<?php
/**
 * File: single.php
 * Fungsinya: Menampilkan konten lengkap satu artikel blog
 * Function: Displays the full content of a single blog article
 */

get_header(); ?>

<div x-data="{ scrollProgress: 0 }" 
     @scroll.window="scrollProgress = (window.scrollY / (document.documentElement.scrollHeight - window.innerHeight)) * 100"
     class="flex-grow container mx-auto px-6 py-20 text-slate-200">
    
    <div class="fixed top-0 left-0 w-full h-1 z-50 bg-slate-800">
        <div class="h-full bg-gradient-to-r from-cyan-500 to-blue-500 transition-all duration-150 ease-out" 
             :style="`width: ${scrollProgress}%`"></div>
    </div>

    <div class="max-w-3xl mx-auto bg-slate-900/50 backdrop-blur-md border border-slate-700/50 p-8 md:p-12 rounded-2xl shadow-2xl">
        
        <?php while ( have_posts() ) : the_post(); ?>
            
            <?php jasangoding_breadcrumb(); ?>
            
            <article>
                <h1 class="text-3xl md:text-5xl font-bold text-white mb-6 leading-tight">
                    <?php the_title(); ?>
                </h1>
                
                <div class="flex flex-wrap items-center gap-4 text-slate-400 text-sm mb-10 border-b border-slate-800 pb-6">
                    <span class="flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <?php the_date(); ?>
                    </span>
                    <span class="flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                        <?php the_category(', '); ?>
                    </span>
                    <span class="flex items-center gap-1 ml-auto text-cyan-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <?php 
                            $word_count = str_word_count( strip_tags( get_the_content() ) ); // Count words in the content
                            $reading_time = ceil($word_count / 200); // Estimate 200 words per minute
                            echo $reading_time . ' min read'; 
                        ?>
                    </span>
                </div>

                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="mb-10 rounded-xl overflow-hidden border border-slate-700/50 shadow-lg">
                        <?php the_post_thumbnail('large', ['class' => 'w-full h-auto object-cover']); ?>
                    </div>
                <?php endif; ?>

                <div class="wp-content-article text-slate-300 leading-loose text-lg space-y-6">
                    <?php 
                    // 1. Retrieve article content
                    $content = apply_filters('the_content', get_the_content());
                    
                   // 2. Prepare HTML Table of Contents (Stored in PHP variable) - isOpen feature added
                    $toc_html = '
                    <div x-data="{ headings: [], isOpen: true }" x-init="
                        $nextTick(() => {
                            const article = document.querySelector(\'.wp-content-article\');
                            if (article) {
                                const els = Array.from(article.querySelectorAll(\'h2, h3\'));
                                els.forEach((el, index) => {
                                    if (el.closest(\'.toc-container\')) return;
                                    if (!el.id) el.id = \'heading-\' + index;
                                    headings.push({ id: el.id, text: el.textContent, tag: el.tagName.toLowerCase() });
                                });
                            }
                        })
                    " x-show="headings.length > 0" class="toc-container not-prose mb-10 mt-8 bg-slate-800/40 border border-slate-700/50 rounded-xl shadow-lg backdrop-blur-sm overflow-hidden" x-cloak x-transition>
                        
                        <button @click="isOpen = !isOpen" class="w-full p-6 text-sm font-bold text-cyan-400 flex items-center justify-between uppercase tracking-widest hover:bg-slate-700/30 transition-colors focus:outline-none">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                                Table of Contents
                            </div>
                            <svg class="w-5 h-5 transition-transform duration-300" :class="isOpen ? \'rotate-180\' : \'\'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        
                        <div x-show="isOpen" x-collapse>
                            <div class="px-6 pb-6 pt-2 border-t border-slate-700/50">
                                <ul class="flex flex-col gap-3 text-sm text-slate-300" style="list-style: none !important; padding: 0 !important; margin: 0 !important;">
                                    <template x-for="heading in headings" :key="heading.id">
                                        <li :class="heading.tag === \'h3\' ? \'ml-5 border-l-2 border-slate-700 pl-4\' : \'\'" style="list-style: none !important; padding-top: 0; padding-bottom: 0; margin: 0;">
                                            <a :href="\'#\' + heading.id" 
                                               class="hover:text-cyan-400 transition-colors inline-block no-underline" 
                                               x-text="heading.text"></a>
                                        </li>
                                    </template>
                                </ul>
                            </div>
                        </div>
                        
                    </div>';

                    // 3. Regex: Find the first H2 or H3
                    // This pattern looks for opening <h2...> or <h3...> tags
                    $pattern = '/(<h[23].*?>)/i';
                    
                    if ( preg_match( $pattern, $content ) ) {
                        // 4. Insert ToC before the first heading ($0 is the matched H2/H3 tag)
                        echo preg_replace( $pattern, $toc_html . '$0', $content, 1 );
                    } else {
                        // If no headings are found, display plain content (ToC won't appear due to x-show)
                        echo $content;
                    }
                    ?>
                </div>
            </article>

            <?php
                // If comments are open or there are existing comments, call comments.php
                if ( comments_open() || get_comments_number() ) :
                    comments_template();
                endif;
            ?>

            <!-- Bagian Related Article -->
            <?php
            $categories = get_the_category();
            if ( $categories ) :
                $category_ids = array();
                foreach( $categories as $individual_category ) $category_ids[] = $individual_category->term_id;

                $related_args = array(
                    'category__in'     => $category_ids,
                    'post__not_in'     => array( get_the_ID() ),
                    'posts_per_page'   => 3,
                    'orderby'          => 'rand'
                );

                $related_query = new WP_Query( $related_args );

                if ( $related_query->have_posts() ) : ?>
                    <div class="mt-16 pt-12 border-t border-slate-800">
                        <h3 class="text-2xl font-bold text-white mb-8 flex items-center gap-3">
                            <span class="w-8 h-1 bg-cyan-500 rounded-full"></span>
                            Related Articles
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <?php while ( $related_query->have_posts() ) : $related_query->the_post(); ?>
                                <a href="<?php the_permalink(); ?>" class="group block bg-slate-800/30 border border-slate-700/50 rounded-xl overflow-hidden hover:border-cyan-500/50 transition-all duration-300">
                                    <div class="aspect-video bg-slate-800 relative overflow-hidden">
                                        <?php if ( has_post_thumbnail() ) : ?>
                                            <?php the_post_thumbnail('medium', ['class' => 'w-full h-full object-cover group-hover:scale-110 transition-transform duration-500']); ?>
                                        <?php else: ?>
                                            <div class="flex items-center justify-center h-full text-slate-600 text-xs italic">No Image Available</div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="p-6 flex flex-col flex-grow">
                                        <h4 class="text-slate-200 font-bold group-hover:text-cyan-400 transition-colors line-clamp-2 leading-snug"><?php the_title(); ?></h4>
                                        <div class="mt-4 flex items-center text-xs text-slate-500 font-medium">
                                            <span>Read more</span>
                                            <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                                        </div>
                                    </div>
                                </a>
                            <?php endwhile; wp_reset_postdata(); ?>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
            
        </div>


        <?php endwhile; ?>

    </div>
</div> <?php get_footer(); ?>