import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/cart.css',
                'resources/css/product-detail.css',
                'resources/css/wishlist.css',
                'resources/css/new-collection.css',
                'resources/css/checkout-cart.css',
                'resources/css/flash-sale.css',
                'resources/js/app.js',
            ],

            refresh: true,
        }),
    ],

    server: {
        host: '0.0.0.0',
        port: 5173,
        strictPort: true,
    },
});
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});
