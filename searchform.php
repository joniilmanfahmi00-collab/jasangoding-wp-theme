<?php
/**
 * Custom Search Form Template - Sleek & Minimalist Version
 */
?>
<form role="search" method="get" class="relative w-full max-w-md mx-auto" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <div class="relative flex items-center">
        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
        </div>
        
        <input 
            type="search" 
            id="s" 
            name="s" 
            value="<?php echo get_search_query(); ?>"
            class="block w-full py-3 pl-12 pr-4 text-sm text-slate-100 bg-slate-800/80 border border-slate-700/50 rounded-full focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 focus:outline-none placeholder-slate-400 transition-all backdrop-blur-sm shadow-sm" 
            placeholder="Search..." 
            autocomplete="off"
            x-ref="searchInput"
            x-effect="if(searchOpen) $nextTick(() => $el.focus())"
        />

        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
            <kbd class="hidden sm:inline-block px-2 py-0.5 bg-slate-700/50 rounded border border-slate-600 text-slate-300 font-mono text-[10px]">Enter</kbd>
        </div>
    </div>
</form>