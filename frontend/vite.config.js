import { defineConfig, loadEnv } from 'vite';
import react from '@vitejs/plugin-react';
import path from 'node:path';

export default defineConfig(({ mode }) => {
  const env = loadEnv(mode, process.cwd(), '');

  return {
    plugins: [react()],

    resolve: {
      alias: { '@': path.resolve(process.cwd(), 'src') },
    },

    server: {
      port: Number(env.VITE_PORT || 5173),
      strictPort: false,
      /*
       * In development the API is proxied through the dev server, so the browser
       * makes same-origin requests and CORS never enters the picture. Production
       * builds call VITE_API_URL directly, and the backend's config/cors.php
       * allow-lists the front-end origin.
       */
      proxy: {
        '/api': {
          target: env.VITE_API_PROXY_TARGET || 'http://127.0.0.1:8000',
          changeOrigin: true,
        },
      },
    },

    build: {
      outDir: 'dist',
      sourcemap: mode !== 'production',
      chunkSizeWarningLimit: 900,
      rollupOptions: {
        output: {
          /*
           * Split the vendor bundle so a change to application code does not
           * invalidate the framework chunk in users' browsers. The ERP is used all
           * day on the shop floor, often over a slow connection.
           */
          manualChunks(id) {
            if (!id.includes('node_modules')) return undefined;
            if (id.includes('react-router')) return 'vendor-router';
            if (id.includes('@tanstack')) return 'vendor-query';
            if (id.includes('react-hook-form') || id.includes('zod') || id.includes('@hookform')) return 'vendor-forms';
            if (id.includes('/react/') || id.includes('react-dom')) return 'vendor-react';
            return 'vendor';
          },
        },
      },
    },

    test: {
      environment: 'jsdom',
      globals: true,
      setupFiles: ['./src/test/setup.js'],
      css: false,
    },
  };
});
