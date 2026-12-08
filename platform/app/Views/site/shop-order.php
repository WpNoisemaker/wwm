<?php
/**
 * A Love Shop order's own page. While it waits: the exact amount (with its kobo) and the shop's
 * Bachs account number, laid out like the gift transfer on a wedding page, and the page checks
 * every few seconds until the money lands. Then: the thank-you. Shows the customer's first name
 * only: the address and phone number stay with HQ.
 *
 * @var array $o @var ?array $product @var array $acct @var bool $stale
 */
$kobo = (int) $o['amount_kobo'];
$whole = '₦' . number_format(intdiv($kobo, 100));
$cents = str_pad((string) ($kobo % 100), 2, '0', STR_PAD_LEFT);
$first = trim((string) strtok((string) $o['name'], ' '));
$what = $o['product'] . ' × ' . (int) $o['qty'];
$status = (string) $o['status'];
$paid = $status === 'paid';
$wa = 'https://wa.me/' . ShopProduct::waNumber() . '?text=' . rawurlencode('Hello Top Weddings Africa, I am writing about my Love Shop order ' . $o['code'] . ' (' . $what . ').');
$back = $product ? '/shop/' . $product['slug'] : '/shop';
?>
<div class="page wrap narrow">
	<?= flashes() ?>
	<article class="invoice glass shop-order">
		<header class="invoice__head">
			<div>
				<span class="eyebrow">Love Shop · Order <?= e((string) $o['code']) ?></span>
				<h1 class="h2"><?= $paid ? 'Thank you' . ($first !== '' ? ', ' . e($first) : '') : ($status === 'cancelled' ? 'Order cancelled' : ($stale ? 'This order has expired' : 'Pay for your order')) ?></h1>
			</div>
			<span class="invoice__state<?= $paid ? ' is-paid' : ($status === 'cancelled' || $stale ? ' is-off' : '') ?>"><?= $paid ? 'Paid' : ($status === 'cancelled' ? 'Cancelled' : ($stale ? 'Expired' : 'Waiting')) ?></span>
		</header>

		<table class="invoice__lines">
			<tr><td><?= e($what) ?><?php if (trim((string) $o['options']) !== ''): ?><span class="shop-order__opt"><?= e((string) $o['options']) ?></span><?php endif; ?></td><td><?= e(ShopOrder::amount($kobo)) ?></td></tr>
			<tr class="invoice__total"><td>Total</td><td><?= e(ShopOrder::amount($kobo)) ?></td></tr>
		</table>

		<?php if ($paid): ?>
			<div class="shop-order__done">
				<span class="cbtn cbtn--lg shop-order__tick"><?= icon('check') ?></span>
				<p>Your payment has arrived. We will be in touch within one working day to confirm the details and arrange delivery. A receipt is on its way to your email.</p>
				<p class="help center">Your order number is <b><?= e((string) $o['code']) ?></b>. Mention it if you message us.</p>
			</div>
			<div class="form-actions shop-order__acts">
				<a class="pill pill--sm" href="<?= e(App::url('/shop')) ?>"><?= icon('gift') ?>Back to the Love Shop</a>
				<a class="pill pill--sm pill--glass shop-wa" href="<?= e($wa) ?>" target="_blank" rel="noopener noreferrer"><?= icon('whatsapp') ?>Message us</a>
			</div>
		<?php elseif ($status === 'cancelled' || $stale): ?>
			<p><?= $status === 'cancelled' ? 'This order was cancelled.' : 'We waited three hours for this transfer and closed the order.' ?> If you have already sent the money, message us on WhatsApp with your order number and we will sort it out straight away.</p>
			<div class="form-actions shop-order__acts">
				<a class="pill pill--sm" href="<?= e(App::url($back)) ?>">Start a new order</a>
				<a class="pill pill--sm pill--glass shop-wa" href="<?= e($wa) ?>" target="_blank" rel="noopener noreferrer"><?= icon('whatsapp') ?>Message us</a>
			</div>
		<?php else: ?>
			<div class="give shop-order__pay" data-order-poll="<?= e(App::url('/shop/order/' . $o['code'] . '/status')) ?>">
				<h2 class="give__k">Transfer exactly</h2>
				<div class="give__row"><p class="give__amt"><?= e($whole) ?><span class="give__kobo">.<?= e($cents) ?></span></p><button class="pill pill--sm pill--glass give__copy" type="button" data-copy="<?= e(number_format($kobo / 100, 2, '.', '')) ?>" data-copied="Amount copied" aria-label="Copy the amount"><?= icon('copy') ?>Copy</button></div>
				<p class="give__hint"><?= icon('info') ?><span>Include the <b><?= e($cents) ?></b> kobo. That is how we know this transfer is yours.</span></p>
				<dl class="give__acct">
					<div class="give__row"><div><dt class="give__k">Account number</dt><dd class="give__num"><?= e($acct['number']) ?></dd></div><button class="pill pill--sm pill--glass give__copy" type="button" data-copy="<?= e($acct['number']) ?>" data-copied="Account number copied" aria-label="Copy the account number"><?= icon('copy') ?>Copy</button></div>
					<?php if ($acct['bank'] !== ''): ?><div><dt class="give__k">Bank</dt><dd><?= e($acct['bank']) ?></dd></div><?php endif; ?>
					<div><dt class="give__k">Account name</dt><dd><?= e($acct['name']) ?></dd></div>
				</dl>
				<p class="give__hint give__hint--soft">If your bank asks for a description, write <b><?= e((string) $o['code']) ?></b>.</p>
				<p class="give__wait" role="status" aria-live="polite"><span class="give__dot" aria-hidden="true"></span><span>Waiting for your transfer. Keep this page open; it updates by itself.</span></p>
			</div>
			<p class="help">Transfers are in naira, from any Nigerian bank app. Paying from outside Nigeria? <a class="linkish" href="<?= e($wa) ?>" target="_blank" rel="noopener noreferrer">Message us on WhatsApp</a> and we will arrange it.</p>
			<script>
			(function () {
				var box = document.querySelector('[data-order-poll]'), tries = 0;
				if (!box || !window.fetch) { return; }
				var check = function () {
					tries++;
					fetch(box.getAttribute('data-order-poll'), { credentials: 'same-origin', cache: 'no-store', headers: { Accept: 'application/json' } })
						.then(function (r) { return r.json(); })
						.then(function (s) { if (s.status && s.status !== 'pending') { location.reload(); } else if (tries < 720) { setTimeout(check, 5000); } })
						.catch(function () { if (tries < 720) { setTimeout(check, 10000); } });
				};
				setTimeout(check, 5000);
			})();
			</script>
		<?php endif; ?>
	</article>
</div>
