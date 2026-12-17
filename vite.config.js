import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
		'resources/css/wishlist.css',
                'resources/css/app.css',
                'resources/css/admin.css',
                'resources/css/admin/categories.css',
                'resources/css/admin-product-form.css',
                'resources/css/register.css',
                'resources/css/product-detail.css',
                'resources/css/cart.css',
                'resources/js/app.js',
                'resources/js/admin.js',
                'resources/js/admin-product-form.js',
                'resources/css/new-collection.css',
                'resources/css/app.css',
                'resources/css/category.css',
                'resources/js/app.js',
                'resources/css/category-page.css',
                'resources/css/flash-sale.css',
            ],
            refresh: true,
        }),
    ],
});