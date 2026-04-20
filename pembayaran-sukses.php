<?php
/**
 * Template Name: Pembayaran Sukses
 */
// Template Name: Payment Success
if ( ! is_user_logged_in() ) {
    wp_redirect( wp_login_url() );
    exit;
}

get_header(); 

$order_id = isset($_GET['order_id']) ? sanitize_text_field($_GET['order_id']) : '';
$user_id  = get_current_user_id();
$purchases = get_user_meta($user_id, '_jn_purchases', true) ?: [];

// Cek naha order_id ieu leres gaduh user nu nuju login
$order_data = isset($purchases[$order_id]) ? $purchases[$order_id] : null;

// Fitur Auto-Refresh upami data teu acan aya (kanggo ngantosan webhook) - ayeuna nganggo counter
$is_verifying = !$order_data && $order_id;

// Tambahkan logika refresh counter
$refresh_count = isset($_GET['refresh_count']) ? intval($_GET['refresh_count']) : 0;
$max_refreshes = 3; // Maksimal 3 kali refresh otomatis (total 15 detik)

if ( $is_verifying && $refresh_count < $max_refreshes ) {
    $next_refresh_count = $refresh_count + 1;
    $redirect_url = add_query_arg( ['order_id' => $order_id, 'refresh_count' => $next_refresh_count], home_url('/pembayaran-sukses') );
    header("Refresh: 5; url=" . esc_url($redirect_url)); 
}
?>

<main class="min-h-screen flex items-center justify-center px-4 py-20 bg-slate-900">
    <div class="w-full max-w-2xl">
        
        <?php if ( $order_data ) : 
            $product_id = $order_data['product_id'];
            $download_url = get_post_meta($product_id, 'file_produk', true);
        ?>
            <div class="bg-slate-800/50 backdrop-blur-xl p-8 md:p-12 rounded-3xl border border-cyan-500/30 shadow-2xl text-center">
                
                <div class="w-20 h-20 bg-cyan-500/20 text-cyan-400 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                </div>

                <h1 class="text-3xl font-extrabold text-white mb-2">Pambayaran Sukses!</h1>
                <p class="text-slate-400 mb-10">Thank you, your order has been received and is ready for download.</p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-left mb-10">
                    <div class="bg-slate-900/50 p-6 rounded-2xl border border-slate-700/50">
                        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Product</p>
                        <p class="text-white font-bold truncate"><?php echo get_the_title($product_id); ?></p>
                    </div>
                    <div class="bg-slate-900/50 p-6 rounded-2xl border border-slate-700/50">
                        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Order ID</p>
                        <p class="text-cyan-400 font-mono text-sm"><?php echo esc_html($order_id); ?></p>
                    </div>
                </div>

                <!-- Lisensi Box -->
                <div class="bg-gradient-to-br from-cyan-600/20 to-blue-600/20 p-8 rounded-3xl border border-cyan-500/40 mb-10 relative overflow-hidden group">
                    <div class="absolute -top-4 -right-4 w-24 h-24 bg-cyan-500/10 rounded-full blur-2xl group-hover:bg-cyan-500/20 transition-all"></div> <!-- Decorative element -->
                    <p class="text-xs font-bold text-cyan-400 uppercase tracking-[0.2em] mb-4">Your License Code</p>
                    <code class="text-2xl md:text-3xl font-mono font-black text-white tracking-widest select-all">
                        <?php echo esc_html($order_data['license']); ?>
                    </code>
                </div>

                <div class="flex flex-col sm:flex-row gap-4">
                    <?php if ( $download_url ) : ?>
                        <a href="<?php echo esc_url($download_url); ?>" class="flex-1 py-4 bg-cyan-600 hover:bg-cyan-500 text-white font-bold rounded-2xl transition-all shadow-lg shadow-cyan-500/25 flex items-center justify-center gap-2" hx-boost="false">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                            Download Product
                        </a>
                    <?php else : ?>
                        <div class="flex-1 py-4 bg-slate-700 text-slate-400 font-bold rounded-2xl cursor-not-allowed">
                            File Not Yet Available
                        </div>
                    <?php endif; ?>
                    
                    <a href="<?php echo home_url(); ?>" class="px-8 py-4 bg-slate-800 hover:bg-slate-700 text-white font-bold rounded-2xl border border-slate-700 transition-all">
                        Back to Home
                    </a>
                </div>

            </div>
        <?php elseif ( $is_verifying ) : ?>
            <div class="bg-slate-800/50 p-12 rounded-3xl border border-cyan-500/30 text-center backdrop-blur-xl">
                <div class="animate-spin h-12 w-12 border-4 border-cyan-500 border-t-transparent rounded-full mx-auto mb-6"></div>
                <h2 class="text-2xl font-bold text-white mb-2">Verifying Payment...</h2>
                <?php if ($refresh_count < $max_refreshes) : ?>
                    <p class="text-slate-400 mb-8">Please wait, the system is confirming payment from Midtrans. This page will automatically refresh in 5 seconds.</p>
                <?php else : ?>
                    <p class="text-red-400 mb-8">Sorry, order data was not found after several refreshes. Please ensure your <strong class="text-white">Midtrans Webhook URL</strong> is correct and accessible (especially if using Laragon/localhost, make sure Ngrok or Cloudflare Tunnel is running).</p>
                <?php endif; ?>
                <button onclick="window.location.reload()" class="px-6 py-2 bg-slate-700 text-white rounded-xl text-sm font-bold hover:bg-slate-600 transition-all">
                    Check Manually
                </button>
            </div>
        <?php else : ?>
            <div class="bg-slate-800/50 p-12 rounded-3xl border border-slate-700 text-center">
                <svg class="w-16 h-16 text-red-500 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                <h2 class="text-2xl font-bold text-white mb-2">Data Not Found</h2>
                <p class="text-slate-400 mb-8">Sorry, transaction details for <code><?php echo esc_html($order_id); ?></code> were not found. If you have already paid but this message appears, the server may be experiencing issues or the order ID is invalid.</p>
                <a href="<?php echo home_url(); ?>" class="text-cyan-400 font-bold hover:underline">Return to Homepage</a>
            </div>
        <?php endif; ?>

    </div>
</main>

<?php get_footer(); ?>