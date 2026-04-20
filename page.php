<?php
/**
 * Template Name: Halaman Page Statis (About, Privacy, ToS)
 * Description: Template untuk halaman statis.
 * Description: Template for static pages (About, Privacy, ToS).
 */

get_header(); ?>
<main class="flex-grow container mx-auto px-6 py-20 text-slate-200">
    <div class="max-w-4xl mx-auto">
        
        <!-- Breadcrumb -->
        <?php jasangoding_breadcrumb(); ?>

        <?php while ( have_posts() ) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                
                <header class="mb-12">
                    <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-6 leading-tight">
                        <?php the_title(); ?>
                    </h1>
                    <div class="h-1.5 w-24 bg-gradient-to-r from-cyan-500 to-blue-600 rounded-full"></div>
                </header>

                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="mb-12 rounded-3xl overflow-hidden border border-slate-800 shadow-2xl">
                        <?php the_post_thumbnail('full', ['class' => 'w-full h-auto object-cover']); ?>
                    </div>
                <?php endif; ?>

                <div class="prose prose-invert prose-cyan max-w-none prose-lg prose-headings:text-white prose-p:text-slate-300 prose-strong:text-cyan-400 prose-a:no-underline hover:prose-a:text-white transition-colors">
                    <?php the_content(); ?>
                </div>

                <?php 
                // Menampilkan link edit jika user adalah admin
                // Display edit link if the user is an admin
                edit_post_link(
                    sprintf(
                        esc_html__( 'Edit %s', 'jasangoding' ), // Text for the edit link
                        the_title( '<span class="screen-reader-text">"', '"</span>', false )
                    ),
                    '<div class="mt-12 pt-6 border-t border-slate-800 text-sm font-mono text-cyan-700">',
                    '</div>'
                ); 
                ?>

            </article>
        <?php endwhile; ?>

    </div>
</main>

<?php get_footer(); ?>
