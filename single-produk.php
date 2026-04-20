<?php get_header(); ?>

<main class="container mx-auto px-4 py-12 max-w-6xl">
    <?php while ( have_posts() ) : the_post(); ?>
        
        <!-- Breadcrumb -->
        <?php jasangoding_breadcrumb(); ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class('flex flex-col md:flex-row gap-10 bg-slate-900/50 p-6 md:p-8 rounded-3xl shadow-2xl border border-slate-800 backdrop-blur-sm'); ?>>
            
            <div class="w-full md:w-1/2">
                <div class="aspect-square bg-slate-800 rounded-2xl overflow-hidden border border-slate-700 flex items-center justify-center relative group">
                    <!-- Badge on Single Page -->
                    <?php $badge = get_post_meta( get_the_ID(), 'badge_produk', true ); ?>
                    <?php if ( $badge ) : ?>
                        <div class="absolute top-4 left-4 z-20 px-4 py-2 bg-gradient-to-r from-red-600 to-pink-600 text-white text-sm font-bold rounded-xl shadow-xl border border-red-400/30">
                            <?php echo esc_html( $badge ); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ( has_post_thumbnail() ) : ?>
                        <?php the_post_thumbnail('large', ['class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-500']); ?>
                    <?php else: ?>
                        <span class="text-slate-500 font-medium">No Pictures</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="w-full md:w-1/2 flex flex-col">
                <h1 class="text-3xl md:text-4xl font-bold text-slate-100 mb-4"><?php the_title(); ?></h1>
                
                <!-- Product Categories -->
                <?php 
                $cats = get_the_terms( get_the_ID(), 'kategori_produk' );
                if ( $cats && ! is_wp_error( $cats ) ) : ?>
                    <div class="flex flex-wrap gap-2 mb-4">
                        <?php foreach ( $cats as $cat ) : ?>
                            <span class="px-3 py-1 bg-slate-800 text-cyan-400 text-xs font-bold uppercase tracking-wider rounded-lg border border-slate-700"><?php echo esc_html( $cat->name ); ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php 
                // Mengambil data dari Custom Fields (tidak hardcoded)
                $harga = get_post_meta(get_the_ID(), 'harga_produk', true);
                $nomor_wa = get_post_meta(get_the_ID(), 'nomor_wa', true);
                $link_pembelian = get_post_meta(get_the_ID(), 'link_pembelian', true); // Field baru untuk link Gumroad/Mayar
                
                // Order Button Logic (Priority: Purchase Link -> WhatsApp -> Info)
                $button_url = '#';
                $button_text = 'Hubungi Admin';
                $button_target = '';
                $show_modal = false;

                if ( $link_pembelian ) {
                    // Scenario 1: Direct link (Gumroad, Mayar, Shopee, etc.)
                    $button_url = $link_pembelian;
                    $button_text = 'Buy Now';
                    $button_target = 'target="_blank"';
                } elseif ( $harga ) {
                    // New Scenario: Use HTMX for local Payment Gateway
                    $button_url = 'javascript:void(0)';
                    $button_text = 'Pay Directly (Gateway)';
                    $hx_vals = '{"action": "init_payment", "product_id": "' . get_the_ID() . '"}';

                    if ( is_user_logged_in() ) {
                        $button_target = 'hx-post="'.esc_url(admin_url('admin-ajax.php')).'" hx-vals=\''.$hx_vals.'\' hx-target="#payment-response" hx-indicator="#payment-loader"';
                    } else {
                        $button_url = wp_login_url( get_permalink() );
                        $button_text = 'Login to Purchase';
                        $button_target = '';
                    }
                } elseif ( $nomor_wa ) {
                    // Scenario 2: WhatsApp (Chat to Buy)
                    $phone_clean = preg_replace('/[^0-9]/', '', $nomor_wa);
                    if (substr($phone_clean, 0, 1) == '0') $phone_clean = '62' . substr($phone_clean, 1);
                    
                    // Clean the title from HTML entities (e.g., &amp; to &) before URL encoding
                    $text = urlencode("Halo Admin, saya tertarik dengan produk " . html_entity_decode(get_the_title(), ENT_QUOTES, 'UTF-8'));
                    
                    $button_url = "https://wa.me/{$phone_clean}?text={$text}";
                    $button_text = 'Order via WhatsApp';
                    $button_target = 'target="_blank"';
                } else {
                    // Scenario 3: Empty data
                    $show_modal = true;
                }

                // Calculate Average Rating
                $comments = get_comments( array( 'post_id' => get_the_ID(), 'status' => 'approve' ) );
                $total_rating = 0;
                $review_count = 0;
                foreach ( $comments as $comment ) {
                    $r = get_comment_meta( $comment->comment_ID, 'rating', true );
                    if ( $r ) {
                        $total_rating += intval( $r );
                        $review_count++;
                    }
                }
                $avg_rating = $review_count > 0 ? round( $total_rating / $review_count, 1 ) : 0;
                ?>
                
                <!-- Harga Produk Coret dan Diskon -->
                <div id="price-container" 
                     hx-get="<?php echo get_permalink(); ?>" 
                     hx-select="#price-container" 
                     hx-trigger="promoApplied from:body" 
                     hx-swap="outerHTML"
                     class="mb-8 flex items-baseline gap-4">
                    <?php if ( $harga ) : ?>
                        <?php 
                        $harga_asli = intval($harga);
                        $harga_final = apply_filters('get_final_price', get_the_ID());
                        $diskon = get_post_meta(get_the_ID(), 'diskon_produk', true);

                        if ( $harga_final < $harga_asli ) : 
                        ?>
                            <span class="text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-500">
                                Rp <?php echo number_format($harga_final, 0, ',', '.'); ?>
                            </span>
                            <span class="text-lg text-slate-500 line-through decoration-red-500/50">
                                Rp <?php echo number_format($harga_asli, 0, ',', '.'); ?>
                            </span>
                            <span class="px-2 py-1 bg-red-500/10 text-red-500 text-xs font-bold rounded-md border border-red-500/20">
                                -<?php echo esc_html($diskon); ?>%
                            </span>
                        <?php else : ?>
                            <span class="text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-500">
                                Rp <?php echo number_format($harga, 0, ',', '.'); ?>
                            </span>
                        <?php endif; ?>
                    <?php else : ?>
                        <span class="text-2xl font-bold text-slate-400 italic">Harga Hubungi Admin</span>
                    <?php endif; ?>
                </div>

                <!-- Revert to 'prose' class as the typography plugin is installed -->
                <div class="prose prose-invert prose-cyan max-w-none mb-8 text-slate-300 flex-grow">
                    <?php the_content(); ?>
                </div>

                <div x-data="{ showInfo: false }" class="mt-auto border-t border-slate-700 pt-6">
                    
                    <!-- Loader HTMX -->
                    <div id="payment-loader" class="htmx-indicator flex justify-center py-4">
                        <div class="animate-spin h-6 w-6 border-4 border-cyan-500 border-t-transparent rounded-full"></div>
                        <span class="ml-3 text-cyan-400 text-sm">Creating Payment Invoice...</span>
                    </div>

                    <a href="<?php echo esc_url($button_url); ?>" 
                       <?php echo $button_target; ?> 
                       <?php if($show_modal) echo '@click.prevent="showInfo = !showInfo"'; ?>
                       class="w-full sm:w-auto px-8 py-3 bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 text-white font-semibold rounded-xl transition-all shadow-lg shadow-cyan-500/25 flex items-center justify-center gap-2 text-center decoration-0 no-underline cursor-pointer">
                        <span><?php echo esc_html($button_text); ?></span>
                        <?php if ( $link_pembelian || $harga ) : ?>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <?php else : ?>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                        <?php endif; ?>
                    </a>

                    <!-- Promo Code Input Form -->
                    <?php if ( get_post_meta(get_the_ID(), 'kode_promo', true) ) : ?>
                    <div class="mt-8 bg-slate-950/50 p-5 rounded-2xl border border-dashed border-slate-700">
                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-3">Punya Kode Promo / Voucher?</label>
                        <div class="flex gap-2">
                            <input type="text" name="promo_code" id="promo_code" placeholder="Masukkan kode..." class="flex-1 bg-slate-900 border-slate-700 text-white rounded-xl text-sm px-4 focus:ring-cyan-500 outline-none">
                            <button 
                                hx-post="<?php echo admin_url('admin-ajax.php'); ?>" 
                                hx-vals='js:{"action": "apply_promo", "product_id": "<?php the_ID(); ?>", "promo_code": document.getElementById("promo_code").value}'
                                hx-target="#promo-result"
                                class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-cyan-400 text-xs font-black rounded-xl border border-slate-700 transition-all">CEK</button>
                        </div>
                        <div id="promo-result"></div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- One-Click Add to Cart (HTMX) + Quantity Adjustment -->
                    <div x-data="{ count: 1 }" class="mt-6 flex flex-wrap items-center gap-4">
                        <div class="flex items-center bg-slate-800 border border-slate-700 rounded-xl p-1">
                            <button @click="if(count > 1) count--" class="w-10 h-10 flex items-center justify-center text-slate-400 hover:text-cyan-400 transition-colors">-</button>
                            <input type="number" name="qty" x-model="count" class="w-12 bg-transparent text-center text-white font-bold focus:outline-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                            <button @click="count++" class="w-10 h-10 flex items-center justify-center text-slate-400 hover:text-cyan-400 transition-colors">+</button>
                        </div>
                        
                        <button 
                            hx-post="<?php echo admin_url('admin-ajax.php'); ?>" 
                            hx-vals='js:{"action": "cart_manager", "cart_action": "add", "product_id": "<?php the_ID(); ?>", "qty": document.querySelector("[x-model=count]").value}'
                            hx-target="#cart-content"
                            @click="cartOpen = true"
                            class="flex-1 px-6 py-3 bg-slate-800 hover:bg-slate-700 text-cyan-400 font-bold rounded-xl border border-cyan-500/30 transition-all flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                            Tambah ke Keranjang
                        </button>
                    </div>

                    <!-- Dynamic Order Bump / Upsell -->
                    <?php if (has_term('Aplikasi Desktop', 'kategori_produk')) : ?>
                        <div class="mt-6 p-4 bg-cyan-500/10 border border-cyan-500/20 rounded-2xl flex items-center gap-4">
                            <div class="flex-shrink-0 w-12 h-12 bg-cyan-500/20 rounded-full flex items-center justify-center text-cyan-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs font-bold text-cyan-400 uppercase tracking-wider">Limited Offer</p>
                                <p class="text-sm text-slate-300">Add <strong>Multi-User License</strong> for only Rp 50.000!</p>
                            </div>
                            <button class="px-4 py-2 bg-cyan-500 text-slate-950 text-xs font-bold rounded-lg hover:bg-cyan-400 transition-colors">TAMBAH</button>
                        </div>
                        
                    <?php elseif (has_term('Aplikasi Web', 'kategori_produk')) : ?>
                        <div class="mt-6 p-4 bg-blue-500/10 border border-blue-500/20 rounded-2xl flex items-center gap-4">
                            <div class="flex-shrink-0 w-12 h-12 bg-blue-500/20 rounded-full flex items-center justify-center text-blue-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12l4-4m-4 4l4 4"></path></svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs font-bold text-blue-400 uppercase tracking-wider">Bundle Savings</p>
                                <p class="text-sm text-slate-300">Add <strong>Hosting & Domain</strong> for one year for only Rp 250.000!</p>
                            </div>
                            <button class="px-4 py-2 bg-blue-500 text-slate-950 text-xs font-bold rounded-lg hover:bg-blue-400 transition-colors">KLAIM</button>
                        </div>
                    <?php endif; ?>

                    <!-- CoreTax Mini Calculator -->
                    <div class="mt-8 bg-slate-800/30 p-6 rounded-2xl border border-slate-700/50">
                        <h4 class="text-sm font-bold text-slate-200 mb-4 flex items-center gap-2">
                            <svg class="w-4 h-4 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            Simulasi PPN (CoreTax Demo)
                        </h4>
                        <input type="number" name="amount" hx-post="<?php echo admin_url('admin-ajax.php'); ?>" hx-vals='{"action": "tax_calc"}' hx-trigger="keyup changed delay:500ms" hx-target="#tax-result" class="w-full bg-slate-900 border border-slate-700 text-white px-4 py-2 rounded-lg text-sm focus:ring-1 focus:ring-cyan-500 outline-none" placeholder="Enter transaction value...">
                        <div id="tax-result"></div>
                    </div>

                    <!-- Wadah respon HTMX -->
                    <div id="payment-response"></div>
                    
                    <div x-show="showInfo" x-collapse x-cloak class="mt-4 p-4 bg-slate-800 rounded-xl border border-slate-600 text-sm text-slate-200 text-center">
                        <p>Sorry, WhatsApp number is not set for this product.</p>
                    </div>
                </div>
            </div>

        </article>

        <!-- Rating & Reviews Section (Moved below the article, above related products) -->
        <?php 
        // Calling the ulasan.php template file and passing rating data
        // To keep single-produk.php file cleaner
        get_template_part( 'ulasan', null, array( 'avg_rating' => $avg_rating, 'review_count' => $review_count ) ); 
        ?>

        <!-- Bagian Produk Terkait -->
        <?php
        // Updated to 'kategori_produk' (no longer a regular category)
        $terms = get_the_terms( get_the_ID(), 'kategori_produk' );
        $term_ids = $terms ? wp_list_pluck( $terms, 'term_id' ) : array();
        
        $related_args = array(
            'post_type' => 'produk',
            'posts_per_page' => 3,
            'post__not_in' => array( get_the_ID() ), // Jangan tampilkan produk yang sedang dibuka
            'orderby' => 'rand' // Randomize for variety
        );

        // Jika ada kategori, saring berdasarkan kategori
        if ( !empty($term_ids) ) {
            $related_args['tax_query'] = array(
                array(
                    'taxonomy' => 'kategori_produk',
                    'field'    => 'term_id',
                    'terms'    => $term_ids,
                ),
            );
        }
        
        $related_query = new WP_Query( $related_args );
        
        if ( $related_query->have_posts() ) : ?>
            <div class="mt-20 border-t border-slate-800 pt-12">
                <h3 class="text-2xl font-bold text-white mb-8">Related Products</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <?php while ( $related_query->have_posts() ) : $related_query->the_post(); ?>
                        <a href="<?php the_permalink(); ?>" class="group block bg-slate-900/40 border border-slate-800 rounded-xl overflow-hidden hover:border-cyan-500/50 transition-all">
                            <div class="aspect-video bg-slate-800 relative overflow-hidden">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <?php the_post_thumbnail('medium', ['class' => 'w-full h-full object-cover group-hover:scale-110 transition-transform duration-500']); ?>
                                <?php else: ?>
                                    <div class="flex items-center justify-center h-full text-slate-600 text-xs">No Image</div>
                                <?php endif; ?>
                            </div>
                            <div class="p-4">
                                <h4 class="text-slate-200 font-bold group-hover:text-cyan-400 transition-colors truncate"><?php the_title(); ?></h4>
                                <?php 
                                    $rel_harga = get_post_meta(get_the_ID(), 'harga_produk', true); 
                                    if($rel_harga):
                                ?>
                                    <p class="text-cyan-500 text-sm mt-1">Rp <?php echo number_format($rel_harga, 0, ',', '.'); ?></p>
                                <?php endif; ?>
                            </div>
                        </a>
                    <?php endwhile; wp_reset_postdata(); ?>
                </div>
            </div>
        <?php endif; ?>

    <?php endwhile; ?>
</main>

<?php get_footer(); ?>