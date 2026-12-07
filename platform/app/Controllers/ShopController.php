<?php
declare(strict_types=1);

/** Public Love Shop pages. */
final class ShopController
{
    public function index(): void
    {
        $products = ShopProduct::active();
        View::render('site/shop', [
            'title'    => 'Love Shop: gifts and keepsakes for your wedding',
            'desc'     => 'Gifts and keepsakes for couples and their guests, personalised to the wedding and ordered on WhatsApp.',
            'tab'      => 'shop',
            'appTitle' => 'Love Shop',
            'products' => $products,
        ]);
    }

    public function show(string $slug): void
    {
        $product = ShopProduct::bySlug($slug);
        if (!$product) {
            http_response_code(404);
            View::render('errors/404', ['title' => 'Product not found']);
            return;
        }
        View::render('site/shop-product', [
            'title'   => $product['name'] . ' — Love Shop',
            'tab'     => 'shop',
            'back'    => App::url('/shop'),
            'product' => $product,
        ]);
    }
}
