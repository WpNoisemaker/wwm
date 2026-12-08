<?php
declare(strict_types=1);

/**
 * Public Love Shop pages. A product is ordered on WhatsApp (a message already written for our
 * team) or paid for online: checkout() opens an order, order() is its page, where the customer
 * transfers the exact amount to the shop's Bachs account and the page waits until it lands.
 */
final class ShopController
{
    public function index(): void
    {
        $products = ShopProduct::active();
        View::render('site/shop', [
            'title'      => 'Love Shop: gifts and keepsakes for your wedding',
            'desc'       => 'Gifts and keepsakes for couples and their guests, personalised to the wedding. Pay online or order on WhatsApp.',
            'tab'        => 'shop',
            'appTitle'   => 'Love Shop',
            'products'   => $products,
            'highlights' => ShopReview::highlights(3),
            'rated'      => ShopReview::summary(),
        ]);
    }

    public function show(string $slug): void
    {
        $product = ShopProduct::bySlug($slug);
        if (!$product) {
            $this->missing();
            return;
        }
        $me = Auth::id();
        View::render('site/shop-product', [
            'title'   => $product['name'] . ' — Love Shop',
            'desc'    => mb_strimwidth((string) $product['description'], 0, 160, '…'),
            'tab'     => 'shop',
            'back'    => App::url('/shop'),
            'product' => $product,
            'reviews' => ShopReview::forProduct((int) $product['id']),
            'rated'   => ShopReview::summary((int) $product['id']),
            'wrote'   => $me ? ShopReview::wrote((int) $product['id'], $me) : false,
        ]);
    }

    /** Pay online, step one: how many, the personalisation, and who it is for. Opens the order. */
    public function checkout(string $slug): void
    {
        $product = ShopProduct::bySlug($slug);
        if (!$product) {
            $this->missing();
            return;
        }
        $here = '/shop/' . $product['slug'];
        $qty = max(1, min(ShopOrder::MAX_QTY, (int) ($_POST['qty'] ?? $_GET['qty'] ?? 1)));
        $options = mb_substr(trim((string) ($_POST['options'] ?? $_GET['options'] ?? '')), 0, 300);

        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            Guard::must();
            $back = $here . '/checkout?' . http_build_query(['qty' => $qty, 'options' => $options]);
            if (!ShopOrder::online()) {
                Guard::flash('bad', 'Online payment is not available just yet. Please order on WhatsApp and we will send you the payment details.');
                self::go($here);
            }
            if ((int) $product['price'] < 1) {
                Guard::flash('bad', 'This product has no price yet. Please order it on WhatsApp.');
                self::go($here);
            }
            $who = [
                'name'    => mb_substr(trim((string) ($_POST['name'] ?? '')), 0, 160),
                'email'   => mb_substr(trim((string) ($_POST['email'] ?? '')), 0, 190),
                'phone'   => mb_substr(trim((string) ($_POST['phone'] ?? '')), 0, 40),
                'address' => mb_substr(trim((string) ($_POST['address'] ?? '')), 0, 500),
            ];
            $bad = [];
            if ($who['name'] === '') { $bad[] = 'your name'; }
            if (!filter_var($who['email'], FILTER_VALIDATE_EMAIL)) { $bad[] = 'an email address we can send your receipt to'; }
            if (strlen((string) preg_replace('/\D/', '', $who['phone'])) < 7) { $bad[] = 'a phone number'; }
            if ($who['address'] === '') { $bad[] = 'where to deliver it'; }
            if ($bad) {
                Guard::keep($who);
                Guard::flash('bad', 'Please add ' . implode(', ', $bad) . '.');
                self::go($back);
            }
            if (Guard::tooMany('shop-order', 10, 30)) {
                Guard::keep($who);
                Guard::flash('bad', 'That is a lot of orders from one place. Give it a few minutes, or order on WhatsApp.');
                self::go($back);
            }
            Guard::dropOld();
            $o = ShopOrder::start($product, $qty, $options, $who);
            self::go('/shop/order/' . $o['code']);
        }

        $u = Auth::user() ?? [];
        View::render('site/shop-checkout', [
            'title'   => 'Pay for ' . $product['name'],
            'tab'     => 'shop',
            'back'    => App::url($here),
            'appTitle' => 'Checkout',
            'product' => $product,
            'qty'     => $qty,
            'options' => $options,
            'online'  => ShopOrder::online(),
            'who'     => [
                'name'    => Guard::old('name', (string) ($u['name'] ?? '')),
                'email'   => Guard::old('email', (string) ($u['email'] ?? '')),
                'phone'   => Guard::old('phone', (string) ($u['phone'] ?? '')),
                'address' => Guard::old('address'),
            ],
        ]);
    }

    /** An order's own page: the transfer details while it waits, then the thank-you. */
    public function order(string $code): void
    {
        $o = ShopOrder::get($code);
        if (!$o || $o['product_id'] === null) {
            $this->missing();
            return;
        }
        header('Cache-Control: no-store');
        View::render('site/shop-order', [
            'title'    => (string) $o['status'] === 'paid' ? 'Thank you for your order' : 'Pay for your order',
            'tab'      => 'shop',
            'back'     => App::url('/shop'),
            'appTitle' => 'Your order',
            'o'        => $o,
            'product'  => ShopProduct::one((int) $o['product_id']),
            'acct'     => ShopOrder::account(),
            'stale'    => ShopOrder::stale($o),
        ]);
    }

    /** Has the order been paid? The order page asks every few seconds. */
    public function orderStatus(string $code): void
    {
        $o = ShopOrder::get($code);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        if (!$o) {
            http_response_code(404);
            echo '{"status":"unknown"}';
            return;
        }
        echo json_encode(['status' => ShopOrder::stale($o) ? 'expired' : (string) $o['status']]);
    }

    /** A signed-in customer reviews a product. It shows once HQ has approved it. */
    public function review(string $slug): void
    {
        Guard::must();
        $product = ShopProduct::bySlug($slug);
        if (!$product) {
            $this->missing();
            return;
        }
        $here = '/shop/' . $product['slug'];
        if (!Auth::check()) {
            self::go('/sign-in?to=' . urlencode($here));
        }
        $me = (int) Auth::id();
        $rating = (int) ($_POST['rating'] ?? 0);
        $body = trim((string) ($_POST['body'] ?? ''));
        $city = mb_substr(trim((string) ($_POST['city'] ?? '')), 0, 80);
        if (ShopReview::wrote((int) $product['id'], $me)) {
            Guard::flash('bad', 'You have already reviewed this product. Thank you.');
            self::go($here . '#reviews');
        }
        if ($rating < 1 || $rating > 5 || mb_strlen($body) < 10) {
            Guard::keep(['body' => $body, 'city' => $city]);
            Guard::flash('bad', 'Choose a star rating and write a sentence or two about the product.');
            self::go($here . '#write-review');
        }
        if (Guard::tooMany('shop-review', 5, 60)) {
            Guard::flash('bad', 'That is a lot of reviews in a short time. Try again in an hour.');
            self::go($here . '#reviews');
        }
        Guard::dropOld();
        $first = trim((string) strtok(trim((string) (Auth::user()['name'] ?? '')), ' '));
        ShopReview::add((int) $product['id'], $me, $first !== '' ? $first : 'A customer', $city, $rating, $body);
        Guard::flash('ok', 'Thank you for your review. It will appear here once our team has read it.');
        self::go($here . '#reviews');
    }

    private function missing(): void
    {
        http_response_code(404);
        View::render('errors/404', ['title' => 'Product not found']);
    }

    private static function go(string $path): never
    {
        header('Location: ' . App::url($path));
        exit;
    }
}
