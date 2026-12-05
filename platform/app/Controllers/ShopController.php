<?php
declare(strict_types=1);

/** Public Love Shop pages. */
final class ShopController
{
    public function index(): void
    {
        $products = ShopProduct::active();
        View::render('site/shop', [
            'title'    => 'Love Shop — gifts and keepsakes for your wedding',
            'products' => $products,
        ]);
    }

    public function show(string $slug): void
    {
        $product = ShopProduct::bySlug($slug);
        if (!$product) {
            http_response_code(404);
            View::render('site/404', ['title' => 'Product not found']);
            return;
        }
        View::render('site/shop-product', [
            'title'   => $product['name'] . ' — Love Shop',
            'product' => $product,
        ]);
    }
}
