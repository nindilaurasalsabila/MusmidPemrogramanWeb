import { defineConfig } from 'vite';

export default defineConfig({
    root: 'src',
    publicDir: false,
    server: {
        host: true,
        strictPort: true,
    },
});