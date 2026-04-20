import { defineConfig } from 'vite';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
  plugins: [
    tailwindcss(),
  ],
  appType: 'custom', // Sahé deui kanggo integrasi sareng backend sapertos PHP/WordPress
  build: {
    outDir: 'dist', // Hasil build bakal asup ka folder 'dist'
    emptyOutDir: true,
    rollupOptions: {
      input: {
        main: 'src/main.js',   // Javascript Utama (Alpine)
        style: 'src/input.css' // CSS Utama (Tailwind)
      },
      output: {
        entryFileNames: '[name].js',
        assetFileNames: '[name].[ext]', // Supados namina tetep style.css (henteu di-hash aneh)
      },
    },
  },
});
