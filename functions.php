<?php
/**
 * Setup Theme JasaNgoding
 * Loads Tailwind CSS 4 and Alpine.js
 */

// Start session for simple Cart
add_action('init', function() {
    if (!session_id()) session_start();
});

/**
 * JasaNgoding Debugger: Dump and Die (dd) jiga dina Laravel
 */
if (!function_exists('dd')) {
    function dd($data) {
        echo '<pre style="background:#0f172a; color:#22d3ee; padding:20px; margin:20px; border:2px solid #334155; border-radius:12px; font-family:monospace; font-size:14px; line-height:1.5; z-index:9999; position:relative; overflow:auto;">';
        echo '<strong style="color:#f8fafc; font-size:18px; display:block; margin-bottom:10px;">🚀 JasaNgoding Debugger (DD)</strong>';
        if (is_array($data) || is_object($data)) {
            print_r($data);
        } else {
            var_dump($data);
        }
        echo '</pre>';
        die();
    }
}

/**
 * NGROK FIX: If the URL in Settings > General cannot be changed (locked)
 * We force WordPress to use the Ngrok URL temporarily when there is a request from the Ngrok tunnel.
 * Ieu penting sangkan ruteu /wp-json/ henteu 404.
 */
if (isset($_SERVER['HTTP_X_FORWARDED_HOST']) && strpos($_SERVER['HTTP_X_FORWARDED_HOST'], 'ngrok-free.dev') !== false) {
    $dynamic_url = 'https://' . $_SERVER['HTTP_X_FORWARDED_HOST'];
    add_filter('option_home', function() use ($dynamic_url) { return $dynamic_url; });
    add_filter('option_siteurl', function() use ($dynamic_url) { return $dynamic_url; });
    if (!isset($_SERVER['HTTPS'])) $_SERVER['HTTPS'] = 'on'; // Memastikan deteksi SSL benar
}

function jasangoding_enqueue_assets() {
    // 1. Memuat Google Fonts (Space Grotesk)
    // 1. Load Google Fonts (Space Grotesk)
    wp_enqueue_style(
        'space-grotesk', 
        'https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap', 
        array(), 
        null
    );

    // 2. Load Main CSS (Vite Build Result)
    if (file_exists(get_template_directory() . '/dist/style.css')) {
        wp_enqueue_style(
            'jasangoding-style',
            get_template_directory_uri() . '/dist/style.css',
            array(),
            filemtime(get_template_directory() . '/dist/style.css') // Versioning otomatis
        );
    }
    
    // 2.1 Memuat CSS Syntax Highlighting (Prism.js styles)
    if (file_exists(get_template_directory() . '/dist/main.css')) {
        wp_enqueue_style(
            'jasangoding-code-style',
            get_template_directory_uri() . '/dist/main.css',
            array(),
            filemtime(get_template_directory() . '/dist/main.css')
        );
    }

    
    // 3. Load Main JS (Alpine.js bundled)
    if (file_exists(get_template_directory() . '/dist/main.js')) {
        wp_enqueue_script(
            'jasangoding-main',
            get_template_directory_uri() . '/dist/main.js',
            array(),
            filemtime(get_template_directory() . '/dist/main.js'),
            array('strategy' => 'defer', 'in_footer' => true)
        );
    }
}
add_action('wp_enqueue_scripts', 'jasangoding_enqueue_assets');

// Setup Fitur Tema (Menu, Title Tag, Thumbnail, dll)
// Theme Feature Setup (Menu, Title Tag, Thumbnail, etc.)
function jasangoding_setup() {
    // Allow WordPress to manage <title> automatically
    add_theme_support( 'title-tag' );

    // Enable Featured Images
    add_theme_support( 'post-thumbnails' );

    // 1. Automatic RSS Feeds (Important for SEO & RSS Readers)
    add_theme_support( 'automatic-feed-links' );

    // 2. HTML5 Support (Search, Comment, Gallery, Caption)
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );

    // 3. Custom Logo (So it can be changed from the Customizer)
    add_theme_support( 'custom-logo', array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    // Register Menu Locations
    register_nav_menus( array(
        'primary' => 'Menu Utama (Desktop)',
        'mobile'  => 'Menu Seluler (Mobile)',
        'footer'  => 'Menu Footer',
    ) );
}
add_action( 'after_setup_theme', 'jasangoding_setup' );

// Load Media Library Script in Admin for Product File Meta Box
function jasangoding_admin_assets($hook) {
    if ( 'post.php' != $hook && 'post-new.php' != $hook ) return;
    if ( get_post_type() !== 'produk' ) return;
    wp_enqueue_media();
}
add_action('admin_enqueue_scripts', 'jasangoding_admin_assets');

// Set Content Width for Embeds (YouTube, etc.) to prevent excessive width
if ( ! isset( $content_width ) ) {
    $content_width = 800; // Adjust to the max-width of the article container in single.php
}

// Menambahkan Class Tailwind ke Link Menu WordPress
function jasangoding_nav_menu_classes( $atts, $item, $args ) {
    // Class standar untuk semua link menu
    $classes = 'hover:text-cyan-400 transition-colors';

    // Specific for Mobile Menu (block display & base color)
    if ( $args->theme_location == 'mobile' ) {
        $classes .= ' block text-slate-300 font-medium';
    }
    
    // Add to existing class attributes
    $atts['class'] = isset( $atts['class'] ) ? $atts['class'] . ' ' . $classes : $classes;
    
    return $atts;
}
add_filter( 'nav_menu_link_attributes', 'jasangoding_nav_menu_classes', 10, 3 );

// (Optional) Remove default WP jQuery if truly not used
// To improve PageSpeed score!
function jasangoding_remove_jquery() {
    if (!is_admin()) {
        wp_deregister_script('jquery');
    }
}
add_action('wp_enqueue_scripts', 'jasangoding_remove_jquery');

// Markup Schema JSON-LD untuk SEO tanpa mengandalkan Yoast atau plugin SEO lain
function jasangoding_add_jsonld_schema() {
    if ( is_single() ) {
        global $post;
        $schema = array(
            "@context" => "https://schema.org",
            "@type" => "BlogPosting",
            "mainEntityOfPage" => array(
                "@type" => "WebPage",
                "@id" => get_permalink($post->ID)
            ),
            "headline" => get_the_title($post->ID),
            "description" => get_the_excerpt($post->ID),
            "image" => get_the_post_thumbnail_url($post->ID, 'full'),
            "author" => array(
                "@type" => "Person",
                "name" => get_the_author_meta('display_name', $post->post_author)
            ),
            "publisher" => array(
                "@type" => "Organization",
                "name" => get_bloginfo('name'),
                "logo" => array( // Ensure there is a logo at this path
                    "@type" => "ImageObject",
                    "url" => get_template_directory_uri() . '/assets/logo.png'
                )
            ),
            "datePublished" => get_the_date('c', $post->ID),
            "dateModified" => get_the_modified_date('c', $post->ID)
        );
        echo '<script type="application/ld+json">' . json_encode($schema) . '</script>';
    }
}
add_action('wp_head', 'jasangoding_add_jsonld_schema');

// Daftarkan Custom Post Types
// Register Custom Post Types
function register_custom_post_types() {
    
    // 1. Membuat Custom Post Type Untuk PRODUK
    register_post_type('produk', array(
        'labels'      => array(
            'name'          => 'Produk',
            'singular_name' => 'Produk',
            'add_new_item'  => 'Tambah Produk Baru',
            'edit_item'     => 'Edit Produk',
            'all_items'     => 'Semua Produk',
        ),
        'public'      => true,
        'has_archive' => true,
        'menu_icon'   => 'dashicons-cart', // Shopping cart icon
        'supports'    => array('title', 'editor', 'thumbnail', 'excerpt', 'comments'), // 'custom-fields' removed, Meta Box already exists
        'rewrite'     => array('slug' => 'produk'),
        'show_in_rest'=> true, // Important to use Block Editor (Gutenberg)
    ));

    // 1.1 Membuat Kategori Khusus Produk (Supaya tidak tercampur dengan Artikel Blog)
    register_taxonomy('kategori_produk', 'produk', array(
        'labels' => array(
            'name'          => 'Kategori Produk',
            'singular_name' => 'Kategori',
            'add_new_item'  => 'Tambah Kategori Produk',
            'new_item_name' => 'Nama Kategori Baru'
        ),
        'hierarchical' => true, // Checkbox style (like regular categories)
        'show_in_rest' => true,
    ));

    // 2. Membuat Custom Post Type Untuk DOKUMENTASI
    register_post_type('dokumentasi', array(
        'labels'      => array(
            'name'          => 'Dokumentasi',
            'singular_name' => 'Dokumentasi',
            'add_new_item'  => 'Tambah Dokumen Baru',
            'edit_item'     => 'Edit Dokumen',
            'all_items'     => 'Semua Dokumentasi',
        ),
        'public'      => true,
        'has_archive' => true,
        'menu_icon'   => 'dashicons-media-document', // Document paper icon
        'supports'    => array('title', 'editor', 'thumbnail', 'excerpt', 'page-attributes'), // Supports title, editor, thumbnail, excerpt, page attributes
        'rewrite'     => array('slug' => 'docs'), // URL will be domain.com/docs/
        'show_in_rest'=> true,
        'hierarchical'=> true, // To create Parent-Child structure (Parent & Sub-pages)
    ));

    // 2.1 Membuat Kategori Khusus Dokumentasi (Supaya bisa dipisah per Produk)
    register_taxonomy('kategori_dokumentasi', 'dokumentasi', array(
        'labels' => array(
            'name'          => 'Kategori Dokumentasi',
            'singular_name' => 'Kategori',
            'add_new_item'  => 'Tambah Kategori Dokumen',
            'new_item_name' => 'Nama Kategori Baru'
        ),
        'hierarchical' => true,
        'show_in_rest' => true,
    ));
}
add_action('init', 'register_custom_post_types');

// Automatically flush Rewrite Rules when the theme is activated
// So you don't have to go back and forth to Settings > Permalinks
function jasangoding_rewrite_flush() {
    register_custom_post_types();
    flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'jasangoding_rewrite_flush' );

// Schema Markup JSON-LD untuk custom post baru
function jasangoding_custom_post_schema() {
    if ( is_singular('produk') || is_singular('dokumentasi') ) {
        global $post;
        $type = ( get_post_type() === 'produk' ) ? 'Product' : 'TechArticle';
        
        $schema = array(
            "@context" => "https://schema.org",
            "@type" => $type,
            "name" => get_the_title($post->ID),
            "description" => get_the_excerpt($post->ID),
            "image" => get_the_post_thumbnail_url($post->ID, 'full'),
            "url" => get_permalink($post->ID)
        );

        if ( $type === 'Product' ) {
            $schema['brand'] = array(
                "@type" => "Brand",
                "name" => get_bloginfo('name')
            );
        }

        echo '<script type="application/ld+json">' . json_encode($schema) . '</script>';
    }
}
add_action('wp_head', 'jasangoding_custom_post_schema');

// Convert images to Avif on upload (To improve performance & PageSpeed score)
function jasangoding_convert_to_avif( $metadata, $attachment_id ) {
    $upload_dir = wp_upload_dir();
    $file_path = get_attached_file( $attachment_id );
    $file_info = pathinfo( $file_path );
    
    // Only convert if it's an image (jpg, jpeg, png)
    if ( in_array( strtolower($file_info['extension']), array('jpg', 'jpeg', 'png') ) ) {
        $avif_path = $file_info['dirname'] . '/' . $file_info['filename'] . '.avif';
        
        // Make sure cwebp is available on the server
        if ( function_exists('shell_exec') && shell_exec('which cwebp') ) {
            // Convert image to Avif using cwebp
            shell_exec("cwebp -q 80 " . escapeshellarg($file_path) . " -o " . escapeshellarg($avif_path));
            
            // Add Avif version to image metadata
            if ( file_exists($avif_path) ) {
                $metadata['sizes']['avif'] = array(
                    'file' => basename($avif_path),
                    'width' => 0, // Can be filled if you want to store original size
                    'height' => 0,
                    'mime-type' => 'image/avif',
                );
            }
        }
    }
    
    return $metadata;
}
add_filter('wp_generate_attachment_metadata', 'jasangoding_convert_to_avif', 10, 2);

// Reduce image size as efficiently as possible
function jasangoding_custom_image_sizes( $sizes ) {
    return array_merge( $sizes, array(
        'avif' => __('Avif Image'),
    ) );
}
add_filter('post_thumbnail_sizes', 'jasangoding_custom_image_sizes', 10, 2);

// fetchpriority function for large featured images
function jasangoding_featured_image_fetchpriority( $html, $post_id, $post_thumbnail_id, $size, $attr ) {
    // Only apply if the size is 'large' or 'full' (which are typically used for featured images)
    if ( in_array( $size, array('large', 'full') ) ) {
        // Add fetchpriority="high" attribute
        $html = str_replace('<img', '<img fetchpriority="high"', $html);
    }
    return $html;
}
add_filter('post_thumbnail_html', 'jasangoding_featured_image_fetchpriority', 10, 5);
 
// Automatic pagination for category, tag, and date archives
function jasangoding_pagination() {
    global $wp_query;
    $total_pages = $wp_query->max_num_pages;
    
    if ( $total_pages > 1 ) {
        $current_page = max(1, get_query_var('paged'));
        
        echo '<div class="pagination flex justify-center mt-12 gap-4">';
        for ( $i = 1; $i <= $total_pages; $i++ ) {
            $active_class = ( $i == $current_page ) ? 'bg-cyan-500 text-slate-900' : 'bg-slate-800/80 hover:bg-cyan-500 text-cyan-400 hover:text-slate-900';
            echo '<a href="' . get_pagenum_link( $i ) . '" class="px-4 py-2 text-sm font-medium rounded-full transition-all ' . $active_class . '">' . $i . '</a>';
        }
        echo '</div>';
    }
}

/**
 * PRODUCT RATING & REVIEW FEATURE
 * Adds star rating input to the comment form
 */

// 1. Display Star Input in Comment Form
function jasangoding_add_rating_field() {
    if ( is_singular('produk') ) {
        ?>
        <div class="mb-6 bg-slate-800/50 p-4 rounded-xl border border-slate-700/50" x-data="{ rating: 5 }">
            <label class="block text-xs font-bold text-slate-400 tracking-widest uppercase mb-2">Beri Penilaian (Rating)</label>
            <div class="flex gap-1">
                <input type="hidden" name="rating" :value="rating">
                <template x-for="i in 5">
                    <button type="button" @click="rating = i" class="text-2xl focus:outline-none transition-transform hover:scale-110" :class="i <= rating ? 'text-yellow-400' : 'text-slate-600'">
                        ★
                    </button>
                </template>
                <span class="ml-3 text-sm text-slate-300 self-center" x-text="rating + ' / 5'"></span>
            </div>
        </div>
        <?php
    }
}
add_action( 'comment_form_top', 'jasangoding_add_rating_field' );

// 2. Save Rating Data to Database
function jasangoding_save_rating( $comment_id ) {
    if ( isset( $_POST['rating'] ) ) {
        add_comment_meta( $comment_id, 'rating', intval( $_POST['rating'] ) ); // Save rating as integer
    }
}
add_action( 'comment_post', 'jasangoding_save_rating' );

// 3. Display Stars in Comment List
function jasangoding_show_rating_in_comment( $comment_text, $comment ) {
    $rating = get_comment_meta( $comment->comment_ID, 'rating', true );
    if ( $rating && get_post_type( $comment->comment_post_ID ) === 'produk' ) {
        $stars = '<div class="flex text-yellow-400 text-sm mb-2" aria-label="Rating: '. esc_attr($rating) .'">' . str_repeat('★', intval($rating)) . str_repeat('<span class="text-slate-700">★</span>', 5 - intval($rating)) . '</div>';
        return $stars . $comment_text;
    }
    return $comment_text;
}
add_filter( 'comment_text', 'jasangoding_show_rating_in_comment', 10, 2 );

// Menyimpan Data saat tombol Publish/Update diklik
function jasangoding_save_produk_meta($post_id) {
    if (!isset($_POST['jasangoding_produk_nonce']) || !wp_verify_nonce($_POST['jasangoding_produk_nonce'], 'jasangoding_save_produk_meta')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    $fields = ['harga_produk', 'nomor_wa', 'link_pembelian', 'badge_produk', 'diskon_produk', 'file_produk', 'kode_promo', 'kuota_promo', 'expired_promo'];
    foreach ($fields as $field) {
        if (isset($_POST[$field])) update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
    }
}
add_action('save_post', 'jasangoding_save_produk_meta');

function jasangoding_add_produk_meta_box() {
    add_meta_box('produk_details', 'Data Lengkap Produk', 'jasangoding_produk_meta_callback', 'produk', 'normal', 'high');
}
add_action('add_meta_boxes', 'jasangoding_add_produk_meta_box');

// Callback Meta Box diropéa kanggé nambihan fitur limit
function jasangoding_produk_meta_callback($post) {
    wp_nonce_field('jasangoding_save_produk_meta', 'jasangoding_produk_nonce');
    $harga = get_post_meta($post->ID, 'harga_produk', true);
    $wa    = get_post_meta($post->ID, 'nomor_wa', true);
    $link  = get_post_meta($post->ID, 'link_pembelian', true);
    $badge = get_post_meta($post->ID, 'badge_produk', true);
    $diskon = get_post_meta($post->ID, 'diskon_produk', true);
    $file   = get_post_meta($post->ID, 'file_produk', true);
    // New Promo Meta
    $kode_promo = get_post_meta($post->ID, 'kode_promo', true);
    $kuota      = get_post_meta($post->ID, 'kuota_promo', true);
    $terpakai   = get_post_meta($post->ID, 'terpakai_promo', true) ?: 0;
    $expired    = get_post_meta($post->ID, 'expired_promo', true);
    ?>
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        <!-- Baris 1: Harga & Badge -->
        <div><label>Harga Produk (Rp)</label><input type="number" name="harga_produk" value="<?php echo esc_attr($harga); ?>" style="width:100%;"></div>
        <div><label>Badge / Label</label><input type="text" name="badge_produk" value="<?php echo esc_attr($badge); ?>" style="width:100%;"></div>
        
        <!-- Baris 2: Fitur Diskon Berbatas (Flash Sale) -->
        <div style="background:#f0f9ff; padding:15px; border-radius:8px; border:1px solid #bae6fd; grid-column: span 2;">
            <h4 style="margin-top:0; color:#0369a1;">🚀 Fitur Promo Terbatas (Limit User/Waktu)</h4>
            <div style="display:grid; grid-template-columns: 1fr 1fr 1fr; gap:15px;">
                <div><label>Kode Promo (Opsional)</label><input type="text" name="kode_promo" value="<?php echo esc_attr($kode_promo); ?>" style="width:100%;" placeholder="Contoh: MERDEKA"></div>
                <div><label>Kuota Promo (Limit User)</label><input type="number" name="kuota_promo" value="<?php echo esc_attr($kuota); ?>" style="width:100%;"></div>
                <div><label>Tgl Kedaluwarsa</label><input type="date" name="expired_promo" value="<?php echo esc_attr($expired); ?>" style="width:100%;"></div>
            </div>
            <p style="font-size:11px; margin-top:10px;">Status: <b><?php echo $terpakai; ?></b> pengguna telah menggunakan dari total <b><?php echo $kuota ?: '∞'; ?></b> kuota.</p>
        </div>
        
        <!-- Baris 3: WA & Link -->
        <div><label>Nomor WhatsApp</label><input type="text" name="nomor_wa" value="<?php echo esc_attr($wa); ?>" style="width:100%;"></div>
        <div><label>Link Pembelian</label><input type="url" name="link_pembelian" value="<?php echo esc_attr($link); ?>" style="width:100%;"></div>
        
        <!-- Baris 4: File & Diskon Dasar -->
        <div style="grid-column: span 1;"><label>Persentase Diskon (%)</label><input type="number" name="diskon_produk" value="<?php echo esc_attr($diskon); ?>" min="0" max="100" style="width:100px;"></div>
        <div style="grid-column: span 2;"><label>URL File Produk</label><div style="display:flex; gap:10px;"><input type="text" name="file_produk" id="file_produk_url" value="<?php echo esc_attr($file); ?>" style="flex-grow:1;"><button type="button" id="upload_file_button" class="button button-secondary">Upload</button></div></div>
    </div>
    <script>
        jQuery(document).ready(function($){
            var file_frame;
            $('#upload_file_button').on('click', function(e) {
                e.preventDefault();
                if (file_frame) { file_frame.open(); return; } // If frame already exists, open it
                file_frame = wp.media.frames.file_frame = wp.media({ // Create a new media frame
                    title: 'Pilih atau Upload File Produk',
                    button: { text: 'Gunakan File Ini' },
                    multiple: false
                });
                file_frame.on('select', function() {
                    var attachment = file_frame.state().get('selection').first().toJSON();
                    $('#file_produk_url').val(attachment.url);
                });
                file_frame.open();
            });
        });
    </script>
    <?php
}

/**
 * SEEDER: Automatic Dummy Data (Products & Documentation)
 * How to use: Open http://jasangoding.test/?run_seed=true (log in as admin first)
 */
function jasangoding_run_seeder() {
    if ( isset($_GET['run_seed']) && $_GET['run_seed'] == 'true' && current_user_can('administrator') ) {
        
        // 1. Seed Produk: "Aplikasi Kasir UMKM Pro"
        $produk_title = 'Aplikasi Kasir UMKM Pro';
        $slug_produk = sanitize_title($produk_title);
        
        $check_produk = get_page_by_path($slug_produk, OBJECT, 'produk');

        if ( ! $check_produk ) {
            $produk_id = wp_insert_post(array(
                'post_title'   => $produk_title,
                'post_name'    => $slug_produk,
                'post_content' => '<!-- wp:paragraph --><p>Aplikasi Kasir terbaik untuk mengelola warung, toko kelontong, dan usaha lainnya. Dilengkapi fitur laporan keuangan otomatis, stok barang, dan scan barcode.</p><!-- /wp:paragraph --> <!-- wp:list --><ul><li>Manajemen Stok Barang Realtime</li><li>Laporan Harian/Bulanan Otomatis</li><li>Support Printer Bluetooth & Barcode Scanner</li></ul><!-- /wp:list -->',
                'post_status'  => 'publish',
                'post_type'    => 'produk',
            ));
            
            if ($produk_id) {
                update_post_meta($produk_id, 'harga_produk', '150000');
                update_post_meta($produk_id, 'nomor_wa', '081234567890');
                update_post_meta($produk_id, 'badge_produk', 'BEST SELLER');
                
                // Add Category
                $term = term_exists('Aplikasi Desktop', 'kategori_produk');
                if (!$term) $term = wp_insert_term('Aplikasi Desktop', 'kategori_produk');
                if (!is_wp_error($term)) wp_set_object_terms($produk_id, (int)$term['term_id'], 'kategori_produk');
                
                echo "✅ Produk '<strong>$produk_title</strong>' telah dibuat.<br>";
            }
        } else {
            echo "⚠️ Produk '<strong>$produk_title</strong>' sudah ada.<br>";
        }

        // 2. Seed Dokumentasi
        $docs = array(
            array( 'title' => 'Pengantar Aplikasi', 'order' => 0, 'content' => '<!-- wp:paragraph --><p>Selamat datang di dokumentasi resmi <strong>Aplikasi Kasir UMKM Pro</strong>. Dokumen ini akan membantu Anda dalam menggunakan aplikasi dari awal hingga mahir.</p><!-- /wp:paragraph -->' ),
            array( 'title' => 'Syarat Sistem (System Requirements)', 'order' => 1, 'content' => '<!-- wp:paragraph --><p>Sebelum instalasi, pastikan komputer Anda memenuhi spesifikasi berikut:</p><!-- /wp:paragraph --><!-- wp:list --><ul><li>Windows 10 atau 11 (64-bit)</li><li>RAM minimal 4GB</li><li>Ruang Hardisk kosong 500MB</li></ul><!-- /wp:list -->' ),
            array( 'title' => 'Cara Instalasi', 'order' => 2, 'content' => '<!-- wp:paragraph --><p>Ikuti langkah-langkah di bawah ini untuk menginstal aplikasi:</p><!-- /wp:paragraph --><!-- wp:list --><ol><li>Download file installer (.exe).</li><li>Klik dua kali file installer.</li><li>Pilih lokasi instalasi (biasanya di C:\Program Files).</li><li>Klik "Next" hingga selesai.</li></ol><!-- /wp:list -->' ),
            array( 'title' => 'Cara Input Barang', 'order' => 3, 'content' => '<!-- wp:paragraph --><p>Masuk ke menu <strong>Master Data > Barang</strong>. Klik tombol "Tambah", lalu isi nama barang, harga beli, dan harga jual.</p><!-- /wp:paragraph -->' ),
        );

        foreach ($docs as $doc) {
            $doc_slug = sanitize_title($doc['title']);
            $check_doc = get_page_by_path($doc_slug, OBJECT, 'dokumentasi');

            if ( ! $check_doc ) {
                $doc_id = wp_insert_post(array(
                    'post_title'   => $doc['title'],
                    'post_name'    => $doc_slug,
                    'post_content' => $doc['content'],
                    'post_status'  => 'publish',
                    'post_type'    => 'dokumentasi',
                    'menu_order'   => $doc['order'],
                ));
                
                // Add to "Cashier Application" category
                wp_set_object_terms($doc_id, 'Aplikasi Kasir', 'kategori_dokumentasi');

                echo "✅ Dokumen '<strong>{$doc['title']}</strong>' telah dibuat.<br>";
            } else {
                echo "⚠️ Dokumen '<strong>{$doc['title']}</strong>' sudah ada.<br>";
            }
        }
        
        echo "<hr><h3 style='color:green;'>Selesai! Data Seed telah dimasukkan.</h3>";
        echo "<p>Silakan hapus kembali kode seeder ini di functions.php agar tidak dijalankan oleh orang lain.</p>";
        exit;
    }
}
add_action('init', 'jasangoding_run_seeder');

// Breadcrumbs Function
// Displays page path: Home > Category > Title
function jasangoding_breadcrumb() {
    // Tidak perlu tampil di halaman depan
    if ( is_front_page() ) return;

    echo '<nav class="text-sm text-slate-500 mb-6 font-mono overflow-x-auto whitespace-nowrap" aria-label="Breadcrumb">';
    echo '<ol class="list-none p-0 inline-flex items-center gap-2">';

    // Link Home
    // Home Link
    echo '<li><a href="' . home_url() . '" class="hover:text-cyan-400 transition-colors">Home</a></li>';
    echo '<li><span class="text-slate-600">/</span></li>';

    // Logika untuk Halaman Blog (Single Post)
    if ( is_singular('post') ) {
        echo '<li><a href="' . get_permalink( get_option( 'page_for_posts' ) ) . '" class="hover:text-cyan-400 transition-colors">Blog</a></li>';
        echo '<li><span class="text-slate-600">/</span></li>';
        
        $cats = get_the_category();
        if ( $cats ) {
            echo '<li><a href="' . get_category_link( $cats[0]->term_id ) . '" class="hover:text-cyan-400 transition-colors">' . esc_html($cats[0]->name) . '</a></li>';
            echo '<li><span class="text-slate-600">/</span></li>';
        }
        echo '<li><span class="text-slate-300 truncate max-w-[200px] inline-block align-bottom">' . get_the_title() . '</span></li>';

    // Logika untuk Halaman Produk
    // Logic for Product Pages
    } elseif ( is_singular('produk') ) {
        echo '<li><a href="' . get_post_type_archive_link('produk') . '" class="hover:text-cyan-400 transition-colors">Produk</a></li>';
        echo '<li><span class="text-slate-600">/</span></li>';
        
        $terms = get_the_terms( get_the_ID(), 'kategori_produk' );
        if ( $terms && ! is_wp_error( $terms ) ) {
            echo '<li><a href="' . get_term_link( $terms[0] ) . '" class="hover:text-cyan-400 transition-colors">' . esc_html($terms[0]->name) . '</a></li>';
            echo '<li><span class="text-slate-600">/</span></li>';
        }
        echo '<li><span class="text-slate-300 truncate max-w-[200px] inline-block align-bottom">' . get_the_title() . '</span></li>';

    // Logika untuk Halaman Dokumentasi
    // Logic for Documentation Pages
    } elseif ( is_singular('dokumentasi') ) {
        // First, check the documentation category (e.g., Cashier Application)
        $terms = get_the_terms( get_the_ID(), 'kategori_dokumentasi' );
        if ( $terms && ! is_wp_error( $terms ) ) {
            echo '<li><a href="' . get_term_link( $terms[0] ) . '" class="hover:text-cyan-400 transition-colors">' . esc_html($terms[0]->name) . '</a></li>';
            echo '<li><span class="text-slate-600">/</span></li>';
        }
        echo '<li><span class="text-slate-300 truncate max-w-[200px] inline-block align-bottom">' . get_the_title() . '</span></li>';
        
    // Logika untuk Halaman Arsip Kategori Dokumentasi
    // Logic for Documentation Category Archive Pages
    } elseif ( is_tax('kategori_dokumentasi') ) {
        echo '<li><span class="text-slate-300">Dokumentasi: ' . single_term_title('', false) . '</span></li>';

    // Logika untuk Arsip Produk
    // Logic for Product Archives
    } elseif ( is_post_type_archive('produk') ) {
        echo '<li><span class="text-slate-300">Katalog Produk</span></li>';

    // Logic for Product Category Archives
    } elseif ( is_tax('kategori_produk') ) {
        echo '<li><a href="' . get_post_type_archive_link('produk') . '" class="hover:text-cyan-400 transition-colors">Produk</a></li>';
        echo '<li><span class="text-slate-600">/</span></li>';
        echo '<li><span class="text-slate-300">Kategori: ' . single_term_title('', false) . '</span></li>';

    // Fallback for Other Pages
    } elseif ( is_archive() ) {
         echo '<li><span class="text-slate-300">' . get_the_archive_title() . '</span></li>';
    }

    echo '</ol>';
    echo '</nav>';
}

/**
 * AJAX HANDLER: Cart Logic (HTMX)
 */
function jasangoding_cart_handler() {
    $action = $_POST['cart_action'] ?? 'view';
    $product_id = intval($_POST['product_id'] ?? 0);
    $qty = intval($_POST['qty'] ?? 1);
    $method = $_POST['payment_method'] ?? 'va';
    
    if (!isset($_SESSION['jn_cart'])) $_SESSION['jn_cart'] = [];

    if ($action === 'add' && $product_id) {
        $_SESSION['jn_cart'][$product_id] = ($_SESSION['jn_cart'][$product_id] ?? 0) + $qty;
    } elseif ($action === 'remove' && $product_id) {
        unset($_SESSION['jn_cart'][$product_id]);
    }
    
    // Summary Calculation
    $subtotal = 0;
    foreach ($_SESSION['jn_cart'] as $id => $q) {
        $price = (float) apply_filters('get_final_price', $id);
        $subtotal += ($price * $q);
    }

    $ppn = $subtotal * 0.11;
    
    // Midtrans Fee Logic (User pays)
    $fee = 0;
    if ($subtotal > 0) {
        if ($method === 'va') {
            $fee = 4000; // Flat fee Bank Transfer
        } elseif ($method === 'qris') {
            $fee = ($subtotal + $ppn) * 0.007; // 0.7%
        } elseif ($method === 'ewallet') {
            $fee = ($subtotal + $ppn) * 0.02; // Est. 2% kanggé e-wallet
        }
    }
    
    $total = $subtotal + $ppn + $fee;

    // Render cart content
    if (empty($_SESSION['jn_cart'])) {
        echo '<div class="text-center py-10 text-slate-500">Cart is empty.</div>';
    } else {
        echo '<ul class="space-y-3 mb-6">';
        foreach ($_SESSION['jn_cart'] as $id => $qty) {
            $p = (float) apply_filters('get_final_price', $id);
            echo '<li class="flex justify-between items-center bg-slate-800/30 p-3 rounded-xl border border-slate-700/50">';
            echo '<div><p class="text-xs font-bold text-white">'.get_the_title($id).'</p><p class="text-[10px] text-cyan-400">'.$qty.' x Rp '.number_format($p, 0, ',', '.').'</p></div>';
            echo '<button hx-post="'.admin_url('admin-ajax.php').'" hx-vals=\'{"action": "cart_manager", "cart_action": "remove", "product_id": "'.$id.'", "payment_method": "'.$method.'"}\' hx-target="#cart-content" class="text-red-500 hover:text-red-400 p-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></button>';
            echo '</li>';
        }
        echo '</ul>';

        // Payment Options
        echo '<div class="mb-6 bg-slate-950 p-4 rounded-xl border border-slate-800">';
        echo '<label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Select Payment Method:</label>';
        echo '<select name="payment_method" hx-post="'.admin_url('admin-ajax.php').'" hx-vals=\'{"action": "cart_manager", "cart_action": "view"}\' hx-target="#cart-content" class="w-full bg-slate-900 border-slate-700 text-sm text-white rounded-lg focus:ring-cyan-500">';
        echo '<option value="va" '.selected($method, 'va', false).'>Bank Transfer (VA) - Fee Rp 4.000</option>';
        echo '<option value="qris" '.selected($method, 'qris', false).'>QRIS (All Payment) - Fee 0.7%</option>';
        echo '<option value="ewallet" '.selected($method, 'ewallet', false).'>E-Wallet (OVO/Dana) - Fee 2%</option>';
        echo '</select></div>';

        // Price Summary
        echo '<div class="space-y-2 text-sm border-t border-slate-800 pt-4">';
        echo '<div class="flex justify-between text-slate-400"><span>Subtotal:</span><span>Rp '.number_format($subtotal, 0, ',', '.').'</span></div>';
        echo '<div class="flex justify-between text-slate-400"><span>PPN (11%):</span><span>Rp '.number_format($ppn, 0, ',', '.').'</span></div>';
        echo '<div class="flex justify-between text-cyan-500"><span>Biaya Admin ('.strtoupper($method).'):</span><span>Rp '.number_format($fee, 0, ',', '.').'</span></div>';
        echo '<div class="flex justify-between text-white font-black text-lg pt-2 border-t border-slate-800"><span>Total:</span><span>Rp '.number_format($total, 0, ',', '.').'</span></div>';
        echo '</div>';

        // Checkout Button
        if (is_user_logged_in()) {
            $checkout_vals = json_encode([
                'action' => 'init_payment',
                'checkout_type' => 'cart',
                'payment_method' => $method
            ]);
            echo '<button hx-post="'.admin_url('admin-ajax.php').'" hx-vals=\''.$checkout_vals.'\' hx-target="#payment-response" hx-indicator="#payment-loader" class="block w-full mt-6 py-4 bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 text-white text-center rounded-xl font-bold shadow-lg shadow-cyan-500/20">Checkout Now</button>';
        } else {
            echo '<a href="'.wp_login_url(get_permalink()).'" class="block w-full mt-6 py-4 bg-slate-700 text-center rounded-xl font-bold text-white">Login to Checkout</a>';
        }
        
        echo '<div id="payment-loader" class="htmx-indicator flex justify-center mt-4"><div class="animate-spin h-5 w-5 border-2 border-cyan-500 border-t-transparent rounded-full"></div></div>';
        echo '<div id="payment-response" class="mt-4"></div>';
    }

    wp_die();
}
add_action('wp_ajax_cart_manager', 'jasangoding_cart_handler');
add_action('wp_ajax_nopriv_cart_manager', 'jasangoding_cart_handler');

/**
 * AJAX HANDLER: Tax Calculator (HTMX)
 */
function jasangoding_tax_calc() {
    $amount = floatval($_POST['amount'] ?? 0);
    $tax_rate = 0.11; // PPN 11%
    $tax_amount = $amount * $tax_rate;
    $total = $amount + $tax_amount;

    echo '<div class="mt-4 p-4 bg-cyan-500/10 border border-cyan-500/30 rounded-xl space-y-1 animate-in fade-in slide-in-from-top-2">';
    echo '<div class="flex justify-between text-xs text-slate-400"><span>DPP:</span><span>Rp '.number_format($amount, 0, ',', '.').'</span></div>';
    echo '<div class="flex justify-between text-xs text-cyan-400 font-bold"><span>PPN (11%):</span><span>Rp '.number_format($tax_amount, 0, ',', '.').'</span></div>';
    echo '<div class="flex justify-between text-sm text-white font-extrabold border-t border-slate-700 pt-2 mt-2"><span>Total:</span><span>Rp '.number_format($total, 0, ',', '.').'</span></div>';
    echo '</div>';
    wp_die();
}
add_action('wp_ajax_tax_calc', 'jasangoding_tax_calc');
add_action('wp_ajax_nopriv_tax_calc', 'jasangoding_tax_calc');

/**
 * AJAX HANDLER: Live Product Filter
 */
function jasangoding_filter_produk() {
    $cat = $_GET['kategori'] ?? '';
    $args = ['post_type' => 'produk', 'posts_per_page' => -1];
    if ($cat) {
        $args['tax_query'] = [['taxonomy' => 'kategori_produk', 'field' => 'slug', 'terms' => $cat]];
    }
    $query = new WP_Query($args);
    if ($query->have_posts()) {
        echo '<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">';
        while ($query->have_posts()) : $query->the_post();
            // This copies from the loop content in archive-produk.php
            get_template_part('template-parts/content', 'produk-card'); 
        endwhile;
        echo '</div>';
    } else {
        echo '<p class="text-center text-slate-500 py-20">Product not found.</p>';
    }
    wp_die();
}
add_action('wp_ajax_filter_produk', 'jasangoding_filter_produk');
add_action('wp_ajax_nopriv_filter_produk', 'jasangoding_filter_produk');

/**
 * HELPER FUNCTION: Calculate Price After Discount
 */
function jasangoding_get_final_price($post_id) {
    $harga_asli = (float) get_post_meta($post_id, 'harga_produk', true);
    $diskon = (float) get_post_meta($post_id, 'diskon_produk', true);
    
    // Retrieve Promo Meta Data
    $kode_promo_required = get_post_meta($post_id, 'kode_promo', true);
    $kuota      = get_post_meta($post_id, 'kuota_promo', true);
    $terpakai   = (int) get_post_meta($post_id, 'terpakai_promo', true) ?: 0;
    $expired    = get_post_meta($post_id, 'expired_promo', true);

    $is_expired = ($expired && strtotime($expired) < time());
    $is_full    = ($kuota && $terpakai >= $kuota);

    // NEW LOGIC: If there is a Promo Code, check if the user has entered it or not
    if ( ! empty($kode_promo_required) ) {
        $applied_in_session = $_SESSION['applied_promo'][$post_id] ?? '';
        // If the code in the session does not match the product code, return the original price
        if ( strtoupper($applied_in_session) !== strtoupper($kode_promo_required) ) {
            return $harga_asli;
        }
    }

    // If the promo has expired or the quota is used up, the discount is considered 0
    if ( $is_expired || $is_full ) {
        return $harga_asli;
    }

    if ($diskon > 0 && $diskon <= 100) {
        $potongan = ($harga_asli * $diskon) / 100;
        return $harga_asli - $potongan;
    }

    return $harga_asli;
}
add_filter('get_final_price', 'jasangoding_get_final_price');

/**
 * AJAX HANDLER: Check Promo Code (HTMX)
 */
function jasangoding_apply_promo() {
    $code_input = strtoupper(sanitize_text_field($_POST['promo_code'] ?? ''));
    $product_id = intval($_POST['product_id'] ?? 0);
    
    $real_code  = strtoupper(get_post_meta($product_id, 'kode_promo', true));
    $kuota      = get_post_meta($product_id, 'kuota_promo', true);
    $terpakai   = (int) get_post_meta($product_id, 'terpakai_promo', true) ?: 0;
    $expired    = get_post_meta($product_id, 'expired_promo', true);

    if ( empty($real_code) || $code_input !== $real_code ) {
        echo '<div class="mt-3 p-3 bg-red-500/10 border border-red-500/30 rounded-xl text-red-500 text-xs font-bold">❌ Invalid promo code.</div>';
    } elseif ( $expired && strtotime($expired) < time() ) {
        echo '<div class="mt-3 p-3 bg-orange-500/10 border border-orange-500/30 rounded-xl text-orange-500 text-xs font-bold">⚠️ Sorry, this promo has expired!</div>';
    } elseif ( $kuota && $terpakai >= $kuota ) {
        echo '<div class="mt-3 p-3 bg-red-500/10 border border-red-500/30 rounded-xl text-red-500 text-xs font-bold">🚫 Promo quota has been used up!</div>';
    } else {
        // Save code in session for checkout
        if (!isset($_SESSION['applied_promo'])) $_SESSION['applied_promo'] = [];
        $_SESSION['applied_promo'][$product_id] = $code_input;
        
        // Add HX-Trigger header to automatically refresh the price (HTMX)
        header("HX-Trigger: promoApplied");
        
        echo '<div class="mt-3 p-3 bg-green-500/10 border border-green-500/30 rounded-xl text-green-400 text-xs font-bold animate-bounce">✅ Code applied successfully! Please proceed to checkout.</div>';
    }
    wp_die();
}
add_action('wp_ajax_apply_promo', 'jasangoding_apply_promo');
add_action('wp_ajax_nopriv_apply_promo', 'jasangoding_apply_promo');

/**
 * AJAX HANDLER: Midtrans Snap Initialization (HTMX Endpoint)
 */
function jasangoding_init_midtrans() {
    // 1. Cek Login
    if ( ! is_user_logged_in() ) {
        echo '<div class="text-red-500 text-sm font-medium">Please log in first to make a transaction.</div>';
        wp_die();
    }

    $checkout_type = $_POST['checkout_type'] ?? 'single';
    $item_details = [];
    $total_amount = 0;

    if ($checkout_type === 'cart') {
        // Process all items from the Cart
        if (empty($_SESSION['jn_cart'])) {
            echo '<div class="text-red-500 text-xs mt-2">Cart is empty.</div>';
            wp_die();
        }
        foreach ($_SESSION['jn_cart'] as $id => $qty) {
            $price = (int) apply_filters('get_final_price', $id);
            $item_details[] = [
                'id' => $id,
                'price' => $price,
                'quantity' => $qty,
                'name' => substr(get_the_title($id), 0, 50)
            ];
            $total_amount += ($price * $qty);
        }
    } else {
        // Process a single product (from the single page)
        $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
        if (!$product_id) wp_die();
        $price = (int) apply_filters('get_final_price', $product_id);
        $item_details[] = ['id' => $product_id, 'price' => $price, 'quantity' => 1, 'name' => substr(get_the_title($product_id), 0, 50)];
        $total_amount = $price;
    }

    // Recalculate PPN & Fee for Midtrans gross_amount
    $ppn_amount = $total_amount * 0.11;
    $method = $_POST['payment_method'] ?? 'va';
    $fee_amount = 0;
    if ($method === 'va') $fee_amount = 4000;
    elseif ($method === 'qris') $fee_amount = ($total_amount + $ppn_amount) * 0.007;
    elseif ($method === 'ewallet') $fee_amount = ($total_amount + $ppn_amount) * 0.02;

    // Add PPN & Fee to item details so they appear in Midtrans Snap
    $item_details[] = ['id' => 'TAX-PPN', 'price' => (int)$ppn_amount, 'quantity' => 1, 'name' => 'PPN 11%'];
    $item_details[] = ['id' => 'FEE-ADMIN', 'price' => (int)$fee_amount, 'quantity' => 1, 'name' => 'Biaya Admin ('.strtoupper($method).')'];
    
    $gross_total = $total_amount + $ppn_amount + $fee_amount;

    $server_key   = 'MIDTRANS_SERVER_KEY_HERE'; // Ganti dengan Server Key Midtrans Anda
    $is_sandbox   = true; 
    $api_url      = $is_sandbox ? 'https://app.sandbox.midtrans.com/snap/v1/transactions' : 'https://app.midtrans.com/snap/v1/transactions';
    $user  = wp_get_current_user();
    $order_id = 'JNG-' . time() . '-' . ($checkout_type === 'cart' ? 'CART' : $product_id);

    $params = [
        'transaction_details' => [
            'order_id'     => $order_id,
            'gross_amount' => (int)$gross_total,
        ],
        'item_details' => $item_details,
        'customer_details' => [
            'first_name' => $user->display_name,
            'email'      => $user->user_email,
            'phone'      => '08123456789', // Can be replaced with get_user_meta if available
        ]
    ];

    // 4. Send Request to Midtrans Server
    $response = wp_remote_post($api_url, [
        'headers' => [
            'Content-Type'  => 'application/json',
            'Accept'        => 'application/json',
            // Midtrans only requires Server Key to be Base64-encoded with a colon (:) appended
            'Authorization' => 'Basic ' . base64_encode($server_key . ':')
        ],
        'body' => json_encode($params)
    ]);

    if ( is_wp_error($response) ) {
        echo '<div class="text-red-500 text-sm font-medium">Server error, failed to connect to Midtrans.</div>';
    } else {
        $body = json_decode(wp_remote_retrieve_body($response));

        // 5. Execute Midtrans Snap using JS if Token is received
        if (isset($body->token)) {
            echo '<script>
                if (typeof snap !== "undefined") {
                    // Open Midtrans Snap popup directly!
                    snap.pay("'.$body->token.'", {
                        onSuccess: function(result){
                            // Redirect if successful
                            window.location.href = "'.home_url('/pembayaran-sukses').'?order_id=" + result.order_id;
                        },
                        onPending: function(result){
                            // Action if user selects bank transfer but hasn\'t paid yet
                            alert("Invoice created successfully! Please complete the payment.");
                            window.location.href = "'.home_url('/pembayaran-pending').'";
                        },
                        onError: function(result){
                            alert("An error occurred during payment.");
                        },
                        onClose: function(){
                            // Clear response below the button if popup is closed
                            document.getElementById("payment-response").innerHTML = "";
                        }
                    });
                } else {
                    alert("Midtrans Snap script not loaded!");
                }
            </script>';
            // Display temporary text because the popup is opening
            echo '<div class="text-cyan-400 text-sm font-bold animate-pulse mt-3 text-center">Opening payment module...</div>';
        } else {
            $error_msg = isset($body->error_messages) ? implode(', ', $body->error_messages) : 'Failed to create transaction.';
            echo '<div class="text-red-500 text-sm font-medium mt-3 text-center">Midtrans Error: ' . esc_html($error_msg) . '</div>'; // Display Midtrans error message
        }
    }
    wp_die();
}

// Don't forget to keep the hook active (no need to change HTMX class in HTML)
add_action('wp_ajax_init_payment', 'jasangoding_init_midtrans');
add_action('wp_ajax_nopriv_init_payment', 'jasangoding_init_midtrans');

/**
 * Register Custom REST API Endpoint kanggo Webhook Midtrans
 * Register Custom REST API Endpoint for Midtrans Webhook
 */
add_action( 'rest_api_init', 'jasangoding_register_rest_routes' );
function jasangoding_register_rest_routes() {
    register_rest_route( 'jasangoding/v1', '/midtrans-webhook', array(
        'methods'             => 'POST',
        'callback'            => 'jasangoding_midtrans_webhook_handler',
        'permission_callback' => '__return_true'
    ) );
}

/**
 * Midtrans Webhook Handler
 */
function jasangoding_midtrans_webhook_handler( WP_REST_Request $request ) {
    // Retrieve JSON data from Midtrans
    $json = $request->get_json_params();
    
    // Validate if data is empty
    if ( empty( $json ) ) {
        return new WP_REST_Response( array('message' => 'No data received'), 400 );
    }

    // Replace with your Server Key, same as in the previous init_payment function
    $server_key = 'MIDTRANS_SERVER_KEY_HERE'; // Ganti dengan Server Key Midtrans Anda
    
    // Extract data from Midtrans
    $order_id           = $json['order_id'];
    $status_code        = $json['status_code'];
    $gross_amount       = $json['gross_amount'];
    $signature_key      = $json['signature_key'];
    $transaction_status = $json['transaction_status'];

    // Log for debugging (Can be checked in Laragon's error_log)
    error_log("JASANGODING Webhook Masuk: Order ID $order_id, Status: $transaction_status");

    // 1. Security Verification (Signature Key)
    // Midtrans uses SHA512 from the combination of this data to ensure authenticity
    $my_signature = hash('sha512', $order_id . $status_code . $gross_amount . $server_key);

    if ( $my_signature !== $signature_key ) {
        error_log("JASANGODING Webhook Error: Signature Mismatch!");
        return new WP_REST_Response( array('message' => 'Invalid Signature'), 403 );
    }

    // 2. Extract Product ID from Order ID
    // Our Order ID format was: JNG-{timestamp}-{product_id}
    $order_parts = explode('-', $order_id);
    $product_id  = isset($order_parts[2]) ? intval($order_parts[2]) : 0;

    // 3. Payment Logic (Update Status & Accounting)
    $tanggal_sekarang = current_time('mysql');

    if ( $transaction_status == 'capture' || $transaction_status == 'settlement' ) {
        // SUCCESS / PAID - Create License & Download Access
        // Prioritize email from Midtrans, if empty use buyer's email
        $user_email = isset($json['customer_details']['email']) ? $json['customer_details']['email'] : '';
        $user = get_user_by('email', $user_email);

        if (!$user) {
            error_log("JASANGODING Webhook Error: User with email $user_email not found.");
        }

        if ( $user && $product_id ) {
            // Generate random license (Example: JNG-ABCD-1234)
            $license_key = 'JNG-' . strtoupper(wp_generate_password(8, false));
            
            // Save purchase data in user meta (Array of purchases)
            $user_purchases = get_user_meta($user->ID, '_jn_purchases', true) ?: [];
            $user_purchases[$order_id] = [
                'product_id' => $product_id,
                'license'    => $license_key,
                'amount'     => $gross_amount,
                'time'       => current_time('mysql')
            ];
            update_user_meta($user->ID, '_jn_purchases', $user_purchases);
            
            // Update Promo Used Counter for this product
            $current_used = (int) get_post_meta($product_id, 'terpakai_promo', true) ?: 0;
            update_post_meta($product_id, 'terpakai_promo', $current_used + 1);
            
            error_log("JASANGODING: License $license_key created for $user_email");
        }

        // --- START ACCOUNTING LOGIC (PAID) ---
        global $wpdb;
        // Check if paid journal entry has been created (prevents Midtrans webhook from sending duplicates)
        $cek_lunas = $wpdb->get_var($wpdb->prepare("SELECT id FROM {$wpdb->prefix}jn_journal_entries WHERE referensi = %s AND keterangan LIKE %s", $order_id, 'Pelunasan%'));

        if ( ! $cek_lunas ) {
            // Assuming Midtrans admin fee deduction is flat 4000 (can be adjusted if using QRIS/Ewallet percentage)
            $fee_midtrans = 4000; 
            $kas_masuk = $gross_amount - $fee_midtrans;

            // Debit 1: Cash & Bank (111) receives net amount
            jasangoding_catet_jurnal($tanggal_sekarang, '111', $kas_masuk, 0, $order_id, "Pelunasan #$order_id");
            
            // Debit 2: Admin Expense (511) for Midtrans deduction
            jasangoding_catet_jurnal($tanggal_sekarang, '511', $fee_midtrans, 0, $order_id, "Fee Midtrans #$order_id");
            
            // Credit: Accounts Receivable (112) reduces buyer's debt
            jasangoding_catet_jurnal($tanggal_sekarang, '112', 0, $gross_amount, $order_id, "Pelunasan #$order_id");
        }
        // --- END ACCOUNTING LOGIC ---

    } else if ( $transaction_status == 'pending' ) {
        // PENDING (Invoice Just Created)
        error_log("JASANGODING PENDING: Transaction $order_id awaiting payment."); // Log pending transaction
        
        // --- START ACCRUAL ACCOUNTING LOGIC (PENDING) ---
        global $wpdb;
        $cek_pending = $wpdb->get_var($wpdb->prepare("SELECT id FROM {$wpdb->prefix}jn_journal_entries WHERE referensi = %s AND keterangan LIKE %s", $order_id, 'Invoice%')); // Check if pending journal entry has been created

        if ( ! $cek_pending ) {
            // Accrual System: Recognize revenue based on invoice created even if money hasn't been received
            // Debit: Accounts Receivable (112)
            jasangoding_catet_jurnal($tanggal_sekarang, '112', $gross_amount, 0, $order_id, "Invoice #$order_id");
            
            // Credit: Sales Revenue (411)
            jasangoding_catet_jurnal($tanggal_sekarang, '411', 0, $gross_amount, $order_id, "Invoice #$order_id");
        }
        // --- END ACCOUNTING LOGIC ---
        
    } else if ( in_array( $transaction_status, array('deny', 'cancel', 'expire') ) ) {
        // FAILED / CANCELED / EXPIRED (If necessary, reversal journal entries can be made here)
        error_log("JASANGODING FAILED: Transaction $order_id failed or expired."); // Log failed transaction
    }

    // Send OK 200 response to Midtrans server so it doesn't resend notifications
    // RETURN POSITION MUST BE AT THE VERY BOTTOM!
    return new WP_REST_Response( array('message' => 'Notification successfully processed'), 200 );
}

/**
 * -------------------------------------------------------------------------------
 * CUSTOM LOGIN & SIGNUP SYSTEM
 * -------------------------------------------------------------------------------
 */

// 1. Change Default Login & Register URLs to Custom Pages
add_filter( 'login_url', function( $login_url ) {
    return str_replace( site_url('wp-login.php', 'login'), home_url( '/login/' ), $login_url );
}, 10, 1 );

add_filter( 'register_url', function( $register_url ) {
    return str_replace( site_url('wp-login.php?action=register', 'login'), home_url( '/signup/' ), $register_url );
});

add_filter( 'lostpassword_url', function( $lostpassword_url ) {
    return home_url( '/lost-password/' );
});

/**
 * 1.1 Change Reset Password email content
 */
add_filter( 'retrieve_password_message', function( $message, $key, $user_login, $user_data ) {
    // Use rawurlencode for safety
    $reset_url = home_url( '/reset-password/?key=' . $key . '&login=' . rawurlencode( $user_login ) );

    $msg  = "Seseorang meminta pengaturan ulang kata sandi untuk akun Anda:\r\n\r\n";
    $msg .= network_home_url( '/' ) . "\r\n\r\n";
    $msg .= sprintf( "Username: %s", $user_login ) . "\r\n\r\n";
    $msg .= "Jika ini adalah kesalahan, silakan abaikan saja email ini.\r\n\r\n";
    $msg .= "Untuk mengatur ulang kata sandi Anda, silakan buka tautan di bawah ini:\r\n\r\n";
    
    // Display the URL plainly, no need to wrap in < > in case it's mistaken for HTML tags
    $msg .= $reset_url . "\r\n";

    return $msg;
}, 10, 4 );

/**
 * 1.2 Safety Redirect & Error Catcher
 */
add_action('login_init', function() {
    $action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';

    // 1. Catch hardcoded 'invalidkey' error redirect from WP core
    if ( $action === 'lostpassword' && isset($_GET['error']) && $_GET['error'] === 'invalidkey' ) {
        wp_redirect( home_url('/reset-password/?error=invalidkey') );
        exit;
    }

    // 2. Handle GET request from email link
    if ( $_SERVER['REQUEST_METHOD'] === 'GET' && ($action === 'rp' || $action === 'resetpass') ) {
        $url = home_url('/reset-password/');
        
        $params = array_intersect_key($_GET, array_flip(['key', 'login', 'error']));
        if (!empty($params)) {
            $url = add_query_arg($params, $url);
        }
        wp_redirect($url);
        exit;
    }
});

/**
 * 1.3 Handle Error when form is submitted (POST)
 * If there's an error (e.g., passwords don't match), redirect back to the reset form.
 */
add_action('validate_password_reset', function($errors, $user) {
    if ( $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['rp_key']) && isset($_POST['rp_login']) ) {
        if ( $errors->has_errors() ) {
            $url = home_url('/reset-password/');
            
            $error_code = $errors->get_error_code();
            // Map WP core error 'password_reset_mismatch' to match your template
            if ( $error_code === 'password_reset_mismatch' ) {
                $error_code = 'password_mismatch';
            }
            
            $redirect_url = add_query_arg([
                'key'   => $_POST['rp_key'],
                'login' => $_POST['rp_login'],
                'error' => $error_code
            ], $url);
            
            wp_redirect($redirect_url);
            exit;
        }
    }
}, 10, 2);

/**
 * 1.4 Handle Redirect after password is SUCCESSFULLY changed
 * This only works correctly after WordPress finishes updating the database.
 */
add_action('after_password_reset', function($user, $new_pass) {
    // Redirect to custom login page
    wp_redirect( home_url('/login/?password_reset=true') );
    exit;
}, 10, 2);

// 2. Logika Redirect Upami Login Gagal (Ieu tos leres, diantep waé)
// 2. Redirect Logic if Login Fails (This is already correct, leave it as is)
add_action( 'wp_login_failed', 'custom_login_fail_redirect' );
function custom_login_fail_redirect( $username ) {
    $referrer = wp_get_referer();
    if ( $referrer && ! strstr( $referrer, 'wp-login' ) && ! strstr( $referrer, 'wp-admin' ) ) {
        wp_redirect( home_url( '/login/?login_error=1' ) );
        exit;
    }
}
//

// 3. Handler for New Account Registration (admin-post.php)
add_action('admin_post_nopriv_custom_register', 'jasangoding_handle_registration');
add_action('admin_post_custom_register', 'jasangoding_handle_registration');

function jasangoding_handle_registration() {
    if (!isset($_POST['register_nonce']) || !wp_verify_nonce($_POST['register_nonce'], 'custom_register_nonce')) {
        wp_die('Verifikasi keamanan gagal, silakan coba lagi.');
    }

    $username = sanitize_user($_POST['user_login']);
    $email    = sanitize_email($_POST['user_email']);
    $password = $_POST['user_pass'];

    // Validasi sederhana
    if ( username_exists($username) || email_exists($email) ) {
        wp_redirect( home_url( '/signup/?register_error=Username atau Email sudah terdaftar!' ) );
        exit;
    }

    if ( empty($username) || empty($email) || empty($password) ) {
        wp_redirect( home_url( '/signup/?register_error=Data tidak boleh kosong!' ) );
        exit;
    }

    $user_id = wp_create_user($username, $password, $email);

    if ( is_wp_error($user_id) ) {
        wp_redirect( home_url( '/signup/?register_error=' . $user_id->get_error_message() ) );
    } else {
        // Sukses, arahkeun ka login
        wp_redirect( home_url( '/login/?registered=1' ) );
        exit;
    }
}

// Redirect upami form kosong
add_action( 'authenticate', 'custom_login_empty_credentials', 1, 3 );
function custom_login_empty_credentials( $user, $username, $password ) {
    $referrer = wp_get_referer();
    if ( empty( $username ) || empty( $password ) ) {
        if ( $referrer && ! strstr( $referrer, 'wp-login' ) && ! strstr( $referrer, 'wp-admin' ) ) {
            wp_redirect( add_query_arg( 'login_error', 'empty', $referrer ) );
            exit;
        }
    }
    return $user;
}
/**
 * PROSES GANTOS SANDI SECARA MANDIRI (BYPASS WP-LOGIN)
 */
add_action( 'admin_post_nopriv_custom_reset_password', 'process_custom_reset_password' );
add_action( 'admin_post_custom_reset_password', 'process_custom_reset_password' );

function process_custom_reset_password() {
    $rp_key   = isset($_POST['rp_key']) ? wp_unslash($_POST['rp_key']) : '';
    $rp_login = isset($_POST['rp_login']) ? wp_unslash($_POST['rp_login']) : '';
    $pass1    = isset($_POST['pass1']) ? $_POST['pass1'] : '';
    $pass2    = isset($_POST['pass2']) ? $_POST['pass2'] : '';

    $redirect_url = home_url('/reset-password/');

    if ( empty($rp_key) || empty($rp_login) ) {
        wp_redirect( add_query_arg('error', 'invalidkey', $redirect_url) );
        exit;
    }

    // 1. Validasi Key & Login kana Database ngagunakeun core WP
    $user = check_password_reset_key( $rp_key, $rp_login );

    if ( is_wp_error( $user ) ) {
        wp_redirect( add_query_arg('error', 'invalidkey', $redirect_url) );
        exit;
    }

    // 2. Validasi Sandi
    if ( empty($pass1) || $pass1 !== $pass2 ) {
        $err_url = add_query_arg([
            'key'   => $rp_key,
            'login' => $rp_login,
            'error' => 'password_mismatch'
        ], $redirect_url);
        wp_redirect( $err_url );
        exit;
    }

    // 3. Eksekusi Gantos Sandi ka Database
    reset_password( $user, $pass1 );

    // 4. Sukses! Arahkeun ka login page
    wp_redirect( home_url('/login/?password_reset=true') );
    exit;
}

/**
 * PROSES LOST PASSWORD SECARA MANDIRI (BYPASS WP-LOGIN)
 */
add_action( 'admin_post_nopriv_custom_lost_password', 'process_custom_lost_password' );
add_action( 'admin_post_custom_lost_password', 'process_custom_lost_password' );

function process_custom_lost_password() {
    // Jalankeun fungsi bawaan WP pikeun mariksa email & ngirim link
    $errors = retrieve_password();

    // Upami aya error (misal: email/username teu kapendak)
    if ( is_wp_error( $errors ) ) {
        // Alungkeun deui ka halaman custom sareng parameter error
        wp_redirect( home_url( '/lost-password/?error=1' ) );
        exit;
    }

    // Upami sukses ngirim email, alungkeun ka halaman custom sareng parameter checkemail
    wp_redirect( home_url( '/lost-password/?checkemail=confirm' ) );
    exit;
}

/**
 * ========================================================================
 * SISTEM AKUNTANSI JASANGODING (CUSTOM DATABASE TABLES)
 * ========================================================================
 */

function jasangoding_create_accounting_tables() {
    global $wpdb;
    
    // File bawaan WP anu diwajibkeun upami badé nganggo dbDelta()
    require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
    
    $charset_collate = $wpdb->get_charset_collate();

    // 1. Tabel Bagan Akun (Chart of Accounts)
    $table_accounts = $wpdb->prefix . 'jn_accounts';
    $sql_accounts = "CREATE TABLE $table_accounts (
        id bigint(20) NOT NULL AUTO_INCREMENT,
        kode varchar(20) NOT NULL,
        nama_akun varchar(100) NOT NULL,
        tipe varchar(50) NOT NULL,
        PRIMARY KEY  (id),
        UNIQUE KEY kode (kode)
    ) $charset_collate;";
    
    dbDelta( $sql_accounts );

    // 2. Tabel Jurnal Transaksi (Double-Entry Ledger)
    $table_journal = $wpdb->prefix . 'jn_journal_entries';
    $sql_journal = "CREATE TABLE $table_journal (
        id bigint(20) NOT NULL AUTO_INCREMENT,
        tanggal datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
        account_id bigint(20) NOT NULL,
        debit decimal(15,2) DEFAULT 0.00 NOT NULL,
        kredit decimal(15,2) DEFAULT 0.00 NOT NULL,
        referensi varchar(100) NOT NULL,
        keterangan text,
        PRIMARY KEY  (id),
        KEY account_id (account_id),
        KEY referensi (referensi)
    ) $charset_collate;";
    
    dbDelta( $sql_journal );

    // 3. SEEDER: Eusian Bagan Akun Dasar upami tabelna masih kosong
    $check_accounts = $wpdb->get_var("SELECT COUNT(*) FROM $table_accounts");
    
    if ( $check_accounts == 0 ) {
        $default_accounts = array(
            array('kode' => '111', 'nama_akun' => 'Kas & Bank (Midtrans)', 'tipe' => 'Aset'),
            array('kode' => '112', 'nama_akun' => 'Piutang Usaha', 'tipe' => 'Aset'),
            array('kode' => '211', 'nama_akun' => 'Hutang PPN', 'tipe' => 'Kewajiban'),
            array('kode' => '411', 'nama_akun' => 'Pendapatan Penjualan', 'tipe' => 'Pendapatan'),
            array('kode' => '511', 'nama_akun' => 'Beban Admin Midtrans', 'tipe' => 'Beban')
        );

        foreach ( $default_accounts as $acc ) {
            $wpdb->insert( $table_accounts, $acc );
        }
    }
}

// Hook 1: Jalankeun otomatis pas téma diaktifkeun
add_action( 'after_switch_theme', 'jasangoding_create_accounting_tables' );

// Hook 2: Trigger manual nganggé URL samentawis (Bisi Aa hoream gonta-ganti téma)
// Cara panggé: Buka http://jasangoding.test/?setup_db_akuntansi=true
add_action( 'init', function() {
    if ( isset($_GET['setup_db_akuntansi']) && current_user_can('administrator') ) {
        jasangoding_create_accounting_tables();
        wp_die('✅ Sukses! Tabel Akuntansi dan Bagan Akun berhasil dibuat.');
    }
});

/**
 * FUNGSI HELPER: Kanggo ngasupkeun Jurnal Akuntansi otomatis
 */
function jasangoding_catet_jurnal($tanggal, $kode_akun, $debit, $kredit, $referensi, $keterangan) {
    global $wpdb;
    $table_journal  = $wpdb->prefix . 'jn_journal_entries';
    $table_accounts = $wpdb->prefix . 'jn_accounts';

    // Milari ID Akun dumasar kana Kode Akun (misal '111' kanggo Kas)
    $account_id = $wpdb->get_var($wpdb->prepare("SELECT id FROM $table_accounts WHERE kode = %s", $kode_akun));

    if ($account_id) {
        $wpdb->insert($table_journal, array(
            'tanggal'    => $tanggal,
            'account_id' => $account_id,
            'debit'      => $debit,
            'kredit'     => $kredit,
            'referensi'  => $referensi,
            'keterangan' => $keterangan
        ));
    }
}

/**
 * ========================================================================
 * MENU ADMIN: Akuntansi & Analitik Penjualan
 * ========================================================================
 */

// 1. Tambahkeun Sub-menu di handapeun CPT 'Produk'
function jasangoding_register_admin_dashboard() {
    add_submenu_page(
        'edit.php?post_type=produk',     // Induk Menu (CPT Produk)
        'Akuntansi & Analitik',          // Judul Halaman
        'Akuntansi & Analitik',          // Ngaran Menu
        'manage_options',                // Kapabilitas (Hanya Admin)
        'jasangoding_akuntansi',         // Slug URL
        'jasangoding_render_admin_dashboard' // Fungsi Render HTML
    );
}
add_action('admin_menu', 'jasangoding_register_admin_dashboard');

// 2. Fungsi Render Halaman Admin & Grafik
function jasangoding_render_admin_dashboard() {
    // Kemananan
    if (!current_user_can('manage_options')) {
        wp_die(__('Akses ditolak.'));
    }

    global $wpdb;
    $table_journal  = $wpdb->prefix . 'jn_journal_entries';
    $table_accounts = $wpdb->prefix . 'jn_accounts';

    // --- A. PANGOLAHAN DATA KEUANGAN (LABA RUGI & NERACA MINI) ---
    $query = "SELECT a.kode, a.nama_akun, a.tipe, 
                     IFNULL(SUM(j.debit), 0) as total_debit, 
                     IFNULL(SUM(j.kredit), 0) as total_kredit 
              FROM $table_accounts a 
              LEFT JOIN $table_journal j ON a.id = j.account_id 
              GROUP BY a.id ORDER BY a.kode ASC";
    $results = $wpdb->get_results($query);

    $total_pendapatan = $total_beban = $total_kas = $total_piutang = 0;
    $html_pendapatan = $html_beban = '';

    if ($results) {
        foreach ($results as $row) {
            if ($row->tipe == 'Pendapatan') {
                $saldo = $row->total_kredit - $row->total_debit;
                $total_pendapatan += $saldo;
                $html_pendapatan .= '<div style="display:flex; justify-content:space-between; padding:5px 0; border-bottom:1px solid #e2e8f0;"><span>('.$row->kode.') '.$row->nama_akun.'</span><strong>Rp '.number_format($saldo, 0, ',', '.').'</strong></div>';
            } elseif ($row->tipe == 'Beban') {
                $saldo = $row->total_debit - $row->total_kredit;
                $total_beban += $saldo;
                $html_beban .= '<div style="display:flex; justify-content:space-between; padding:5px 0; border-bottom:1px solid #e2e8f0;"><span>('.$row->kode.') '.$row->nama_akun.'</span><strong>Rp '.number_format($saldo, 0, ',', '.').'</strong></div>';
            } elseif ($row->tipe == 'Aset') {
                $saldo = $row->total_debit - $row->total_kredit;
                if ($row->kode == '111') $total_kas += $saldo;
                if ($row->kode == '112') $total_piutang += $saldo;
            }
        }
    }
    $laba_bersih = $total_pendapatan - $total_beban;

    // --- B. PANGOLAHAN DATA GRAFIK 7 DINTEN TERAKHIR ---
    // Urang narik data tina jurnal akun 'Pendapatan Penjualan' (kode 411)
    $query_chart = $wpdb->prepare("
        SELECT DATE(j.tanggal) as tgl, COUNT(DISTINCT j.referensi) as jml_transaksi, SUM(j.kredit) as total_harian
        FROM $table_journal j
        JOIN $table_accounts a ON j.account_id = a.id
        WHERE a.kode = %s AND j.tanggal >= DATE(NOW()) - INTERVAL 6 DAY
        GROUP BY DATE(j.tanggal)
        ORDER BY DATE(j.tanggal) ASC
    ", '411');
    $chart_data_raw = $wpdb->get_results($query_chart);

    // Nyiapkeun array kangge Chart.js (Mastikeun 7 dinten kabeh kadata sanaos kosong)
    $labels = []; $data_pendapatan = []; $data_transaksi = [];
    for ($i = 6; $i >= 0; $i--) {
        $date_string = date('Y-m-d', strtotime("-$i days"));
        $labels[] = date('d M', strtotime("-$i days"));
        
        $found = false;
        if($chart_data_raw){
             foreach($chart_data_raw as $row){
                if($row->tgl == $date_string){
                    $data_pendapatan[] = (float) $row->total_harian;
                    $data_transaksi[]  = (int) $row->jml_transaksi;
                    $found = true; break;
                }
            }
        }
        if(!$found){ $data_pendapatan[] = 0; $data_transaksi[] = 0; }
    }

    // --- RENDER HTML DASBOR ---
    ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="wrap" style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen-Sans, Ubuntu, Cantarell, 'Helvetica Neue', sans-serif;">
        <h1 style="margin-bottom: 20px;">Dashboard Akuntansi & Analitik Penjualan</h1>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 30px;">
            <div style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-left: 4px solid #22c55e;">
                <h3 style="margin-top:0; color: #64748b; font-size:12px; text-transform:uppercase;">Kas & Bank Tersedia</h3>
                <p style="font-size: 28px; font-weight: bold; margin:0; color: #0f172a;">Rp <?php echo number_format($total_kas, 0, ',', '.'); ?></p>
            </div>
            <div style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-left: 4px solid #f59e0b;">
                <h3 style="margin-top:0; color: #64748b; font-size:12px; text-transform:uppercase;">Piutang (Invoice Belum Lunas)</h3>
                <p style="font-size: 28px; font-weight: bold; margin:0; color: #0f172a;">Rp <?php echo number_format($total_piutang, 0, ',', '.'); ?></p>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px;">
            
            <div style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <h2 style="margin-top:0; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px;">Grafik Penjualan (7 Hari Terakhir)</h2>
                
                <div style="margin-bottom: 15px;">
                    <label style="margin-right: 15px;"><input type="radio" name="chartToggle" value="pendapatan" checked onchange="updateChart(this.value)"> Pendapatan (Rp)</label>
                    <label><input type="radio" name="chartToggle" value="transaksi" onchange="updateChart(this.value)"> Jumlah Transaksi</label>
                </div>

                <div style="position: relative; height:300px; width:100%">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>

            <div style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <h2 style="margin-top:0; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px;">Laporan Laba Rugi</h2>
                
                <h4 style="color: #0ea5e9; margin-bottom: 5px;">PENDAPATAN</h4>
                <div style="font-size: 13px; margin-bottom: 20px;">
                    <?php echo !empty($html_pendapatan) ? $html_pendapatan : '<p style="color:#94a3b8; font-style:italic;">Teu acan aya transaksi.</p>'; ?>
                    <div style="display:flex; justify-content:space-between; margin-top:10px; font-weight:bold;">
                        <span>Total Pendapatan:</span><span>Rp <?php echo number_format($total_pendapatan, 0, ',', '.'); ?></span>
                    </div>
                </div>

                <h4 style="color: #f97316; margin-bottom: 5px;">BEBAN & BIAYA</h4>
                <div style="font-size: 13px; margin-bottom: 20px;">
                    <?php echo !empty($html_beban) ? $html_beban : '<p style="color:#94a3b8; font-style:italic;">Teu acan aya pengeluaran.</p>'; ?>
                    <div style="display:flex; justify-content:space-between; margin-top:10px; font-weight:bold;">
                        <span>Total Beban:</span><span>Rp <?php echo number_format($total_beban, 0, ',', '.'); ?></span>
                    </div>
                </div>

                <div style="background: <?php echo ($laba_bersih >= 0) ? '#f0fdf4' : '#fef2f2'; ?>; padding: 15px; border-radius: 6px; text-align: center; border: 1px solid <?php echo ($laba_bersih >= 0) ? '#bbf7d0' : '#fecaca'; ?>;">
                    <span style="display:block; font-size:12px; font-weight:bold; color:#64748b;"><?php echo ($laba_bersih >= 0) ? 'LABA BERSIH' : 'RUGI BERSIH'; ?></span>
                    <span style="font-size: 22px; font-weight: 900; color: <?php echo ($laba_bersih >= 0) ? '#16a34a' : '#dc2626'; ?>;">
                        Rp <?php echo number_format(abs($laba_bersih), 0, ',', '.'); ?>
                    </span>
                </div>
            </div>
            
        </div>
    </div>

    <script>
        const ctx = document.getElementById('salesChart').getContext('2d');
        
        // Data ti PHP kana JS
        const chartLabels = <?php echo json_encode($labels); ?>;
        const dataPendapatan = <?php echo json_encode($data_pendapatan); ?>;
        const dataTransaksi = <?php echo json_encode($data_transaksi); ?>;

        let myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: chartLabels,
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: dataPendapatan,
                    backgroundColor: 'rgba(14, 165, 233, 0.2)',
                    borderColor: 'rgba(14, 165, 233, 1)',
                    borderWidth: 2,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });

        // Fungsi pami radio button digentos
        function updateChart(viewType) {
            if (viewType === 'pendapatan') {
                myChart.data.datasets[0].label = 'Pendapatan (Rp)';
                myChart.data.datasets[0].data = dataPendapatan;
                myChart.data.datasets[0].backgroundColor = 'rgba(14, 165, 233, 0.2)';
                myChart.data.datasets[0].borderColor = 'rgba(14, 165, 233, 1)';
            } else {
                myChart.data.datasets[0].label = 'Jumlah Transaksi';
                myChart.data.datasets[0].data = dataTransaksi;
                myChart.data.datasets[0].backgroundColor = 'rgba(16, 185, 129, 0.2)';
                myChart.data.datasets[0].borderColor = 'rgba(16, 185, 129, 1)';
            }
            myChart.update();
        }
    </script>
    <?php
}