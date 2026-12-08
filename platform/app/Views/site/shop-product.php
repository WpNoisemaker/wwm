<?php
/**
 * Single product page in the Love Shop. Two ways to buy: pay online (checkout, then a bank transfer
 * to the shop's Bachs account that the order page waits for) or order on WhatsApp, with a message
 * already written that carries the quantity, personalisation, price and this page. Below the
 * product, its reviews and, for signed-in customers, a way to write one (HQ approves it first).
 *
 * @var array $product @var array $reviews @var array{avg:float,count:int} $rated @var bool $wrote
 */
$currency = Fx::pick();
$price = Fx::show((int) $product['price'], $currency);
$here = '/shop/' . $product['slug'];
$waHead = trim((string) $product['whatsapp_text']) !== '' ? trim((string) $product['whatsapp_text']) : "Hello Top Weddings Africa, I'd like to order:";
// Only a visitor who already has a session can have a message or a half-written review waiting:
// reading the page never starts one.
$hasSession = isset($_COOKIE[session_name()]);
$writeOpen = $hasSession && Guard::old('body') !== '';
?>
<section class="hero hero--plain wrap">
	<div class="hero__head">
		<nav class="breadcrumb" aria-label="Breadcrumb">
			<a href="<?= e(App::url('/shop')) ?>">Love Shop</a>
			<?= icon('next') ?>
			<span><?= e($product['name']) ?></span>
		</nav>
	</div>
</section>

<section class="sec wrap">
	<?= $hasSession ? flashes() : '' ?>
	<div class="split split--product">
		<div class="shop-product__media reveal">
			<?php if ($product['photo']): ?>
			<?= str_starts_with((string) $product['photo'], 'img/') ? '<div class="shop-product__photo">' . photo(substr((string) $product['photo'], 4), (string) $product['name'], true, '(min-width: 960px) 50vw, 100vw') . '</div>' : '<img src="' . e(App::url('/assets/' . $product['photo'])) . '" alt="' . e($product['name']) . '" class="shop-product__photo" width="600" height="450">' ?>
			<?php else: ?>
			<div class="shop-product__placeholder"><?= icon('heart') ?></div>
			<?php endif; ?>
		</div>
		<div class="shop-product__info reveal">
			<?php if ($product['category']): ?><span class="eyebrow"><?= e($product['category']) ?></span><?php endif; ?>
			<?php if ($product['badge']): ?><span class="badge badge--gold"><?= e($product['badge']) ?></span><?php endif; ?>
			<h1><?= e($product['name']) ?></h1>
			<?php if ($rated['count'] > 0): ?>
			<a class="shop-stars-link" href="#reviews"><span class="stars" aria-hidden="true"><?= ShopReview::stars((int) round($rated['avg'])) ?></span><span><?= e(number_format($rated['avg'], 1)) ?> · <?= e(plural($rated['count'], 'review', 'reviews')) ?></span></a>
			<?php endif; ?>
			<?php if ($product['description']): ?><p class="lede"><?= e($product['description']) ?></p><?php endif; ?>
			<p class="shop-product__price"><?= $price ?></p>

			<form class="shop-buy" method="get" action="<?= e(App::url($here . '/checkout')) ?>" data-shop-buy>
				<div class="shop-buy__row">
					<label class="label" for="buy-qty">Quantity</label>
					<div class="shop-qty">
						<button class="cbtn cbtn--sm" type="button" data-step-qty="-1" aria-label="One fewer"><?= icon('minus') ?></button>
						<input class="input" id="buy-qty" name="qty" type="number" inputmode="numeric" min="1" max="<?= ShopOrder::MAX_QTY ?>" value="1">
						<button class="cbtn cbtn--sm" type="button" data-step-qty="1" aria-label="One more"><?= icon('plus') ?></button>
					</div>
				</div>
				<div>
					<label class="label" for="buy-options">Personalisation <span class="shop-opt">(optional)</span></label>
					<textarea class="input" id="buy-options" name="options" rows="2" maxlength="300" placeholder="Names, wedding date, size or colour"></textarea>
				</div>
				<div class="shop-buy__acts">
					<button class="pill" type="submit"><?= icon('wallet') ?>Pay online</button>
					<a class="pill pill--glass shop-wa" href="<?= e(ShopProduct::waUrl($product)) ?>" target="_blank" rel="noopener noreferrer" data-wa="<?= e(ShopProduct::waNumber()) ?>" data-head="<?= e($waHead) ?>" data-name="<?= e($product['name']) ?>" data-each="<?= (int) $product['price'] ?>" data-url="<?= e(App::url($here)) ?>"><?= icon('whatsapp') ?>Order on WhatsApp</a>
				</div>
			</form>
			<p class="shop-product__note">Pay online by bank transfer from any Nigerian bank and your order is confirmed the moment the money lands. Outside Nigeria, or want to ask something first? Order on WhatsApp and we will reply within a few hours.</p>
		</div>
	</div>

	<?php if ($product['detail']): ?>
	<div class="shop-product__detail glass glass--plain reveal">
		<h2>About this product</h2>
		<?= nl2br(e($product['detail'])) ?>
	</div>
	<?php endif; ?>
</section>

<section class="sec wrap" id="reviews">
	<div class="sec-head">
		<span class="eyebrow">Reviews</span>
		<h2>What customers say</h2>
		<?php if ($rated['count'] > 0): ?>
		<p class="shop-score"><span class="shop-score__n"><?= e(number_format($rated['avg'], 1)) ?></span><span class="stars" aria-label="<?= e(number_format($rated['avg'], 1)) ?> out of 5"><?= ShopReview::stars((int) round($rated['avg'])) ?></span><span>from <?= e(plural($rated['count'], 'review', 'reviews')) ?></span></p>
		<?php endif; ?>
	</div>
	<?php if (!$reviews): ?>
		<div class="glass glass--plain empty narrow"><span class="cbtn"><?= icon('star') ?></span><p>No reviews of this product yet.</p></div>
	<?php else: ?>
		<div class="reviews shop-reviews">
			<?php foreach ($reviews as $r): ?>
			<figure class="review">
				<p class="stars" aria-label="<?= (int) $r['rating'] ?> out of 5"><?= ShopReview::stars((int) $r['rating']) ?></p>
				<blockquote><?= e((string) $r['body']) ?></blockquote>
				<figcaption><?= e(ShopReview::who($r)) ?> · <?= e(ago((string) $r['created_at'])) ?></figcaption>
			</figure>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<div class="shop-write">
		<?php if (!Auth::check()): ?>
			<p class="help center">Bought something from the Love Shop? Sign in to tell other couples about it.</p>
			<a class="pill pill--sm pill--glass" href="<?= e(App::url('/sign-in?to=' . rawurlencode($here))) ?>"><?= icon('pen') ?>Sign in to write a review</a>
		<?php elseif ($wrote): ?>
			<p class="help center">Thank you for reviewing this product. Reviews show once our team has read them.</p>
		<?php else: ?>
			<details class="glass glass--plain glass--tight shop-write__box" id="write-review"<?= $writeOpen ? ' open' : '' ?>>
				<summary class="pill pill--sm pill--glass"><?= icon('pen') ?>Write a review</summary>
				<form method="post" action="<?= e(App::url($here . '/review')) ?>" class="form review-form">
					<?= Guard::field() ?>
					<fieldset class="star-pick" aria-label="Your rating">
						<?php for ($i = 5; $i >= 1; $i--): ?><input type="radio" id="sr<?= $i ?>" name="rating" value="<?= $i ?>"<?= $i === 5 ? ' checked' : '' ?>><label for="sr<?= $i ?>" title="<?= $i ?> star<?= $i > 1 ? 's' : '' ?>">★</label><?php endfor; ?>
					</fieldset>
					<label class="field"><span>Your review</span><textarea class="input" name="body" rows="4" minlength="10" maxlength="1500" required placeholder="What did you order, and how did it turn out?"><?= e(Guard::old('body')) ?></textarea></label>
					<label class="field"><span>Your city (optional)</span><input class="input" name="city" maxlength="80" value="<?= e(Guard::old('city')) ?>" placeholder="e.g. Lagos, Accra, Nairobi" autocomplete="address-level2"></label>
					<p class="help">We show your first name and city. Our team reads every review before it appears.</p>
					<button class="pill" type="submit">Send my review</button>
				</form>
			</details>
		<?php endif; ?>
	</div>
</section>

<section class="sec sec--alt wrap">
	<div class="sec-head">
		<a class="pill pill--outline" href="<?= e(App::url('/shop')) ?>"><?= icon('back') ?> Back to the shop</a>
	</div>
</section>
<?php if ($hasSession) { Guard::dropOld(); } ?>
<script>
(function () {
	var f = document.querySelector('[data-shop-buy]');
	if (!f) { return; }
	var wa = f.querySelector('[data-wa]'), q = f.querySelector('[name=qty]'), o = f.querySelector('[name=options]');
	var naira = function (n) { return '₦' + String(n).replace(/\B(?=(\d{3})+(?!\d))/g, ','); };
	var count = function () { return Math.max(1, Math.min(<?= ShopOrder::MAX_QTY ?>, parseInt(q.value, 10) || 1)); };
	// The same message ShopProduct::waText() writes, kept up to date as the order changes.
	var link = function () {
		var n = count(), each = +wa.dataset.each, t = o.value.trim();
		var lines = [wa.dataset.head, '', wa.dataset.name + ' × ' + n, 'Price: ' + naira(each * n) + (n > 1 ? ' (' + naira(each) + ' each)' : '')];
		if (t) { lines.push('Personalisation: ' + t); }
		lines.push(wa.dataset.url);
		wa.href = 'https://wa.me/' + wa.dataset.wa + '?text=' + encodeURIComponent(lines.join('\n'));
	};
	f.addEventListener('input', link);
	q.addEventListener('change', function () { q.value = count(); link(); });
	f.addEventListener('click', function (e) {
		var b = e.target.closest('[data-step-qty]');
		if (!b) { return; }
		q.value = Math.max(1, Math.min(<?= ShopOrder::MAX_QTY ?>, count() + parseInt(b.getAttribute('data-step-qty'), 10)));
		link();
	});
	link();
})();
</script>
