<?php
/**
 * Template Part: Ulasan Produk
 * Description: Template part for displaying ratings & reviews on product pages.
 */

// Mengambil variabel yang dikirim dari get_template_part (Fitur WP 5.5+)
$avg_rating   = isset($args['avg_rating']) ? $args['avg_rating'] : 0;
$review_count = isset($args['review_count']) ? $args['review_count'] : 0;
?>

<div class="mt-12 bg-slate-900/50 p-6 md:p-8 rounded-3xl border border-slate-800 backdrop-blur-sm shadow-xl">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-8 border-b border-slate-700/50 pb-6">
        <h3 class="text-2xl font-bold text-white">Buyer Ratings & Reviews</h3>
        <div class="flex items-center gap-3 bg-slate-800 px-5 py-2 rounded-xl border border-slate-700">
            <div class="text-yellow-400 text-xl">★</div>
            <div class="font-bold text-white text-2xl"><?php echo $avg_rating > 0 ? $avg_rating : '0.0'; ?></div>
            <div class="h-8 w-px bg-slate-600 mx-2"></div>
            <div class="text-slate-400 text-sm font-medium"><?php echo $review_count; ?>Reviews</div>
        </div>
    </div>
    
    <?php
    if ( comments_open() || get_comments_number() ) :
        comments_template();
    endif;
    ?>
</div>

                
