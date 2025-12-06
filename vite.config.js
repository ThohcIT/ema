import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import tailwindcss from "@tailwindcss/vite";
import vue from "@vitejs/plugin-vue";
import path from "path";
export default defineConfig({
    plugins: [
        laravel({
            input: [
                "resources/css/app.css",
                "resources/js/app.js",
                "resources/css/custom.scss",
            ],
            refresh: true,
        }),
        tailwindcss(),
        vue(),
    ],
    build: {
        chunkSizeWarningLimit: 16000,
    },
    resolve: {
        alias: {
            "@": path.resolve(__dirname, "resources/js"),
            "@assets": path.resolve(__dirname, "resources/assets"),
        },
    },
});
