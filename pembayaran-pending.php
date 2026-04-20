<?php
/**
 * Template Name: Pembayaran Pending
 * Description: Displays pending payments (due to the user not completing the payment) based on what the user purchased. This template instructs the user to complete their payment.
 */

get_header(); ?>

<main class="container mx-auto px-4 py-20 max-w-3xl text-center">
    <div class="bg-slate-800/40 p-10 md:p-16 rounded-3xl border border-slate-700/50 shadow-2xl backdrop-blur-sm">
        
        <!-- Icon Pending -->
        <div class="w-20 h-20 bg-yellow-500/10 text-yellow-500 rounded-full flex items-center justify-center mx-auto mb-8 border border-yellow-500/20">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>

        <h1 class="text-3xl md:text-4xl font-extrabold text-white mb-4">Pembayaran Pending</h1>
        <p class="text-slate-400 text-lg mb-8">
            <!-- Mention the order using order_id -->
            <?php 
            $order_id = isset($_GET['order_id']) ? sanitize_text_field($_GET['order_id']) : '';
            if ($order_id) : ?>
                Your order with Order ID <span class="text-cyan-400 font-mono font-bold"><?php echo esc_html($order_id); ?></span> is awaiting payment.
            <?php else : ?>
                Your order is awaiting payment. Please complete it so you can download the product immediately.
            <?php endif; ?>
        </p>

        <div class="bg-slate-900/60 rounded-2xl p-6 mb-10 border border-slate-700 text-left">
            <h3 class="text-sm font-bold text-cyan-400 uppercase tracking-widest mb-4">What to do:</h3>
            <ul class="space-y-3 text-slate-300 text-sm">
                <li class="flex gap-3">
                    <span class="text-cyan-500 font-bold">1.</span>
                    <span>Check your email or the payment instructions from Midtrans that you selected earlier.</span>
                </li>
                <li class="flex gap-3">
                    <span class="text-cyan-500 font-bold">2.</span>
                    <span>Proceed with the payment before the deadline (usually 24 hours).</span>
                </li>
                <li class="flex gap-3">
                    <span class="text-cyan-500 font-bold">3.</span>
                    <span>Once paid, the system will automatically send the download link to your email.</span>
                </li>
            </ul>
        </div>

        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="<?php echo home_url('/produk'); ?>" class="px-8 py-4 bg-slate-700 hover:bg-slate-600 text-white font-bold rounded-2xl transition-all shadow-lg shadow-slate-900/50">
                Back to Catalog
            </a>
            <a href="https://wa.me/628123456789?text=Halo%20Admin,%20abdi%20bade%20konfirmasi%20pambayaran%20pending" target="_blank" class="px-8 py-4 bg-cyan-600 hover:bg-cyan-500 text-white font-bold rounded-2xl transition-all shadow-lg shadow-cyan-500/25">
                Contact Admin (WA)
            </a>
        </div>

        <p class="mt-10 text-xs text-slate-500 italic">
            *If you believe you have paid but the status is still pending for more than 15 minutes, please contact the admin directly.
        </p>
    </div>
</main>

<?php get_footer(); ?>
