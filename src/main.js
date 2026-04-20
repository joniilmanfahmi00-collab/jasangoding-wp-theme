import Alpine from 'alpinejs';
import Collapse from '@alpinejs/collapse';
import htmx from 'htmx.org';

window.htmx = htmx; // Supados htmx tiasa diaksés sacara global
window.Alpine = Alpine;
Alpine.plugin(Collapse);
Alpine.start();
// Prism plugin for code highlighting
import Prism from 'prismjs';
import 'prismjs/themes/prism-tomorrow.css'; // Or choose another theme
import 'prismjs/components/prism-php';
import 'prismjs/components/prism-javascript';
import 'prismjs/components/prism-css';
import 'prismjs/components/prism-markup'; // Kanggo HTML

// Function to automatically add a Copy button
function initCopyButtons() {
    document.querySelectorAll('.wp-content-article pre').forEach((pre) => {
        // Do not add again if the button already exists
        if (pre.querySelector('.copy-button')) return;

        const button = document.createElement('button');
        button.innerText = 'Copy';
        button.className = 'copy-button';

        button.addEventListener('click', () => {
            const code = pre.querySelector('code').innerText; // Get the code text
            navigator.clipboard.writeText(code).then(() => {
                button.innerText = 'Copied!';
                setTimeout(() => { button.innerText = 'Copy'; }, 2000);
            });
        });

        pre.appendChild(button);
    });
}

// Run Prism after the DOM is fully loaded
document.addEventListener('DOMContentLoaded', () => {
    Prism.highlightAll();
    initCopyButtons();
});

// Integrate with HTMX so new code remains highlighted after a swap
document.body.addEventListener('htmx:afterSwap', function(event) {
    Prism.highlightAll();
    initCopyButtons();
});