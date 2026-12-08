<?php
/**
 * The Love Shop: curated wedding gifts and keepsakes.
 *
 * @var array $products @var array $highlights @var array{avg:float,count:int} $rated
 */
$currency = Fx::pick();
?>
<section class="hero hero--plain wrap">
	<div class="hero__head">
		<h1>Love Shop</h1>
		<p class="lede">Carefully chosen gifts and keepsakes for couples and their guests. Each piece can be personalised to the wedding. Pay online or order on WhatsApp, and we will take care of the rest.</p>
	</div>
</section>

<?php if (empty($products)): ?>
<section class="sec wrap">
	<p class="help">The shop is being stocked — come back soon.</p>
</section>
<?php else: ?>
<section class="sec wrap">
	<div class="shop-grid">
		<?php foreach ($products as $p): ?>
		<a class="shop-card" href="<?= e(App::url('/shop/' . $p['slug'])) ?>">
			<div class="shop-card__img">
				<?php if ($p['photo']): ?>
				<?= str_starts_with((string) $p['photo'], 'img/') ? photo(substr((string) $p['photo'], 4), (string) $p['name'], false, '(min-width: 960px) 25vw, 50vw') : '<img src="' . e(App::url('/assets/' . $p['photo'])) . '" alt="' . e($p['name']) . '" loading="lazy" width="400" height="300">' ?>
				<?php else: ?>
				<div class="shop-card__placeholder"><?= icon('heart') ?></div>
				<?php endif; ?>
				<?php if ($p['badge']): ?>
				<span class="shop-badge"><?= e($p['badge']) ?></span>
				<?php endif; ?>
			</div>
			<div class="shop-card__body">
				<?php if ($p['category']): ?><span class="eyebrow"><?= e($p['category']) ?></span><?php endif; ?>
				<h3><?= e($p['name']) ?></h3>
				<?php if ($p['description']): ?><p><?= e($p['description']) ?></p><?php endif; ?>
				<p class="shop-price"><?= Fx::show($p['price'], $currency) ?></p>
			</div>
		</a>
		<?php endforeach; ?>
	</div>
</section>

<?php if ($highlights): ?>
<section class="sec wrap" id="reviews">
	<div class="sec-head reveal">
		<span class="eyebrow">Reviews</span>
		<h2>What customers say</h2>
		<p class="shop-score"><span class="shop-score__n"><?= e(number_format($rated['avg'], 1)) ?></span><span class="stars" aria-label="<?= e(number_format($rated['avg'], 1)) ?> out of 5"><?= ShopReview::stars((int) round($rated['avg'])) ?></span><span>from <?= e(plural($rated['count'], 'review', 'reviews')) ?></span></p>
	</div>
	<div class="shop-quotes reveal">
		<?php foreach ($highlights as $r): ?>
		<figure class="review">
			<p class="stars" aria-label="<?= (int) $r['rating'] ?> out of 5"><?= ShopReview::stars((int) $r['rating']) ?></p>
			<blockquote><?= e((string) $r['body']) ?></blockquote>
			<figcaption><?= e(ShopReview::who($r)) ?><?php if (!empty($r['slug'])): ?> · on <a class="linkish" href="<?= e(App::url('/shop/' . $r['slug'] . '#reviews')) ?>"><?= e((string) $r['product']) ?></a><?php endif; ?></figcaption>
		</figure>
		<?php endforeach; ?>
	</div>
</section>
<?php endif; ?>

<section class="sec sec--alt wrap">
	<div class="sec-head reveal">
		<span class="eyebrow">How it works</span>
		<h2>Ordering is simple</h2>
	</div>
	<ol class="how-steps how-steps--3 reveal">
		<li><span class="step-num">1</span><strong>Choose a product</strong><span>Browse the shop and pick what you would like.</span></li>
		<li><span class="step-num">2</span><strong>Pay online or on WhatsApp</strong><span>Pay by bank transfer on the product page, or send us a WhatsApp message that is already written for you.</span></li>
		<li><span class="step-num">3</span><strong>We personalise and deliver</strong><span>We handle production, personalisation and delivery directly to you.</span></li>
	</ol>
</section>
<?php endif; ?>
