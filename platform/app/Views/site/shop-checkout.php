<?php
/**
 * Pay online, step one: the order and who it is for. Sending it opens the order and goes to its
 * page, where the customer transfers the exact amount to the shop's Bachs account. When online
 * payment is not set up in HQ, this says so plainly and offers WhatsApp instead.
 *
 * @var array $product @var int $qty @var string $options @var bool $online @var array $who
 */
$each = (int) $product['price'];
$here = '/shop/' . $product['slug'];
?>
<div class="page wrap narrow">
	<header class="page-head page-head--show">
		<span class="eyebrow">Love Shop · Pay online</span>
		<h1>Your order</h1>
	</header>
	<?= flashes() ?>

	<div class="glass glass--plain glass--tight shop-line">
		<?php if ($product['photo']): ?>
			<?= sq(str_starts_with((string) $product['photo'], 'img/') ? substr((string) $product['photo'], 4) : (string) $product['photo'], (string) $product['name'], 'shop-line__pic') ?>
		<?php endif; ?>
		<div class="shop-line__body">
			<a class="shop-line__t" href="<?= e(App::url($here)) ?>"><?= e($product['name']) ?></a>
			<span class="shop-line__s"><?= e(ShopProduct::naira($each)) ?> each</span>
		</div>
		<span class="shop-line__total" data-total><?= e(ShopProduct::naira($each * $qty)) ?></span>
	</div>

	<?php if (!$online): ?>
		<p class="note gap-t-sm"><?= icon('info') ?><span><b>Online payment is not available just yet.</b> Please order on WhatsApp: your message is already written, and we will send you the payment details and confirm delivery.</span></p>
		<a class="pill pill--block pill--wa" href="<?= e(ShopProduct::waUrl($product, $qty, $options)) ?>" target="_blank" rel="noopener noreferrer"><?= icon('whatsapp') ?>Order on WhatsApp</a>
		<p class="center gap-t-sm"><a class="linkish" href="<?= e(App::url($here)) ?>">Back to <?= e($product['name']) ?></a></p>
	<?php else: ?>
		<form method="post" action="<?= e(App::url($here . '/checkout')) ?>" class="form glass glass--plain gap-t-sm" data-checkout data-each="<?= $each ?>">
			<?= Guard::field() ?>
			<div class="shop-buy__row">
				<label class="label" for="co-qty">Quantity</label>
				<div class="shop-qty">
					<button class="cbtn cbtn--sm" type="button" data-step-qty="-1" aria-label="One fewer"><?= icon('minus') ?></button>
					<input class="input" id="co-qty" name="qty" type="number" inputmode="numeric" min="1" max="<?= ShopOrder::MAX_QTY ?>" value="<?= $qty ?>">
					<button class="cbtn cbtn--sm" type="button" data-step-qty="1" aria-label="One more"><?= icon('plus') ?></button>
				</div>
			</div>
			<label class="field"><span>Personalisation (optional)</span><textarea class="input" name="options" rows="2" maxlength="300" placeholder="Names, wedding date, size or colour"><?= e($options) ?></textarea></label>
			<label class="field"><span>Your name</span><input class="input" name="name" required maxlength="160" autocomplete="name" value="<?= e($who['name']) ?>"></label>
			<label class="field"><span>Phone number</span><input class="input" name="phone" type="tel" required maxlength="40" autocomplete="tel" inputmode="tel" value="<?= e($who['phone']) ?>" placeholder="We call or WhatsApp you about delivery"></label>
			<label class="field"><span>Email address</span><input class="input" name="email" type="email" required maxlength="190" autocomplete="email" value="<?= e($who['email']) ?>" placeholder="For your receipt"></label>
			<label class="field"><span>Deliver to</span><textarea class="input" name="address" rows="2" required maxlength="500" autocomplete="street-address" placeholder="Street address and city. For a digital product, just your city."><?= e($who['address']) ?></textarea></label>
			<button class="pill pill--block" type="submit">Continue to payment<?= icon('arrow') ?></button>
			<p class="help">Next you will see the shop's account number and the exact amount to transfer from your bank app. Your order is confirmed the moment the money lands.</p>
		</form>
		<p class="center gap-t-sm"><a class="linkish" href="<?= e(ShopProduct::waUrl($product, $qty, $options)) ?>" target="_blank" rel="noopener noreferrer">Prefer to talk first? Order on WhatsApp</a></p>
		<script>
		(function () {
			var f = document.querySelector('[data-checkout]'), q = f.querySelector('[name=qty]'), t = document.querySelector('[data-total]');
			var naira = function (n) { return '₦' + String(n).replace(/\B(?=(\d{3})+(?!\d))/g, ','); };
			var count = function () { return Math.max(1, Math.min(<?= ShopOrder::MAX_QTY ?>, parseInt(q.value, 10) || 1)); };
			var total = function () { t.textContent = naira(count() * +f.dataset.each); };
			f.addEventListener('input', total);
			q.addEventListener('change', function () { q.value = count(); total(); });
			f.addEventListener('click', function (e) {
				var b = e.target.closest('[data-step-qty]');
				if (b) { q.value = Math.max(1, Math.min(<?= ShopOrder::MAX_QTY ?>, count() + parseInt(b.getAttribute('data-step-qty'), 10))); total(); }
			});
		})();
		</script>
	<?php endif; ?>
</div>
<?php Guard::dropOld(); ?>
