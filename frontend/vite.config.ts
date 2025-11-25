import { defineConfig } from 'vite'
import preact from '@preact/preset-vite'

// https://vite.dev/config/
export default defineConfig({
  plugins: [preact()],
  build: {
    cssCodeSplit: false,
    rollupOptions: {
      output: {
        format: 'iife',
        name: 'WPPreactPlugin',
        entryFileNames: 'js/wp-preact-plugin.js',
        chunkFileNames: 'js/wp-preact-plugin.js',
        assetFileNames: 'css/wp-preact-plugin.css',
        inlineDynamicImports: true,
      }
    },
    outDir: '../assets',
  }
})
