<?php
/**
 * Template Name: 404 Page
 * Description: Template untuk halaman kosong 404.
 * Description: Template for the 404 empty page.
 */

get_header(); ?>

<main class="flex-grow flex items-center justify-center container mx-auto px-6 py-20 text-slate-200">
    <div class="max-w-2xl w-full text-center">
        
        <!-- Ilustrasi 404 -->
        <div class="relative mb-8">
            <div class="absolute inset-0 flex items-center justify-center">
                <span class="text-2xl md:text-4xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-500 uppercase tracking-widest">
                    Page Not Found 404
                </span>
            </div>
        </div>

        <div class="bg-slate-900/50 backdrop-blur-xl border border-slate-800 p-8 md:p-12 rounded-3xl shadow-2xl">
            <h2 class="text-2xl md:text-3xl font-bold text-white mb-4">Oops, You're Lost</h2>
            <p class="text-slate-400 text-lg mb-10 leading-relaxed">
                The page you are looking for was not found or may have been moved to another address.
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="<?php echo home_url(); ?>" class="px-8 py-3 bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 text-white font-bold rounded-xl transition-all shadow-lg shadow-cyan-500/20 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    Back to Homepage
                </a>
                <button @click="searchOpen = true" class="px-8 py-3 bg-slate-800 hover:bg-slate-700 text-white font-bold rounded-xl border border-slate-700 transition-all flex items-center justify-center gap-2">
                    <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    Search Articles
                </button>
            </div>
        </div>

        <div class="mt-12 text-slate-600 text-sm font-mono">
            Error Code: <span class="text-cyan-900">PAGE_NOT_FOUND_404</span>
        </div>
    </div>
</main>

<?php get_footer(); ?>
