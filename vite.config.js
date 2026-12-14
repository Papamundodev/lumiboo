import fs from 'fs';
import path from 'path';
import { defineConfig } from 'vite';

const ROOT = path.resolve(__dirname, '../../..');
const BASE = __dirname.replace(ROOT, '').replace(/\\/g, '/');
const HOT_FILE = path.resolve(__dirname, 'dist/hot');

export default defineConfig(({ command }) => ({
  base: command === 'build' ? `${BASE}/dist/` : '/',
  server: {
    cors: true,
    port: 5173,
    strictPort: true,
    origin: 'http://localhost:5173',
  },
  build: {
    manifest: true,
    assetsDir: '.',
    outDir: 'dist',
    emptyOutDir: true,
    sourcemap: true,
    rollupOptions: {
      input: [
        'resources/scripts/main.js',
        'resources/scripts/popover.js',
        'resources/scripts/slider.js',
        'resources/scripts/banner.js',
        'resources/scripts/account.js',
        'resources/scripts/contact-form.js',
        'resources/styles/main.scss',
        'resources/styles/account.scss',
      ],
      output: {
        entryFileNames: '[hash].js',
        assetFileNames: '[hash].[ext]',
      },
    },
  },
  plugins: [
    {
      name: 'hot-file',
      apply: 'serve',
      configureServer(server) {
        const clean = () => fs.rmSync(HOT_FILE, { force: true });
        server.httpServer?.once('listening', () => {
          fs.mkdirSync(path.dirname(HOT_FILE), { recursive: true });
          fs.writeFileSync(HOT_FILE, 'dev');
        });
        server.httpServer?.once('close', clean);
        process.once('exit', clean);
        ['SIGINT', 'SIGTERM', 'SIGHUP'].forEach((signal) => {
          process.once(signal, () => {
            clean();
            process.exit();
          });
        });
      },
    },
    {
      name: 'php-reload',
      configureServer(server) {
        // Explicitly watch PHP files (they're not in the JS/CSS dependency graph)
        server.watcher.add('**/*.php');
      },
      handleHotUpdate({ file, server }) {
        if (file.endsWith('.php')) {
          server.ws.send({ type: 'full-reload' });
        }
      },
    },
  ],
}));