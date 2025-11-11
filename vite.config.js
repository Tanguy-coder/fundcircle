import tailwindcss from "@tailwindcss/vite";
import laravel from "laravel-vite-plugin";
import { defineConfig } from "vite";

export default defineConfig({
    plugins: [
        laravel({
            input: ["resources/css/app.css", "resources/js/app.js"],
            // refresh: true,
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        cors: true,
    },
});



// import tailwindcss from "@tailwindcss/vite";
// import laravel from "laravel-vite-plugin";
// import os from "os"; // ← Pour obtenir automatiquement l'adresse IP locale
// import { defineConfig } from "vite";

// // Fonction utilitaire pour récupérer l'IP locale
// function getLocalIpAddress() {
//     const interfaces = os.networkInterfaces();
//     for (const name of Object.keys(interfaces)) {
//         for (const iface of interfaces[name]) {
//             if (iface.family === "IPv4" && !iface.internal) {
//                 return iface.address;
//             }
//         }
//     }
//     return "localhost";
// }

// const localIp = getLocalIpAddress();

// export default defineConfig({
//     plugins: [
//         laravel({
//             input: ["resources/css/app.css", "resources/js/app.js"],
//             refresh: true,
//         }),
//         tailwindcss(),
//     ],
//     server: {
//         host: '0.0.0.0', // écoute sur toutes les interfaces
//         // host: "epargneplus.net", // écoute sur toutes les interfaces
//         port: 5173,
//         cors: true,

//         hmr: {
//             // host: 'epargneplus.net', // récupère automatiquement ton IP locale
//             host: localIp, // récupère automatiquement ton IP locale
//         },
//     },
//     build: {
//         manifest: true,
//         outDir: "public/build",
//     },
// });
