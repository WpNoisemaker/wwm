<?php
/**
 * Single product page in the Love Shop.
 *
 * @var array $product
 */
$currency = Fx::pick();
$price = Fx::show($product['price'], $currency);
$waText = $product['whatsapp_text'] ?: 'Hi, I would like to order the ' . $product['name'] . ' (priced at ' . $price . '). Please let me know the next steps.';
$waUrl = 'https://wa.me/+2349078987201?text=' . rawurlencode($waText);
?>
<section class="hero hero--plain wrap">
	<div class="hero__head">
		<nav class="breadcrumb" aria-label="Breadcrumb">
			<a href="<?= e(App::url('/shop')) ?>">Love Shop</a>
			<?= icon('chevron') ?>
			<span><?= e($product['name']) ?></span>
		</nav>
	</div>
</section>

<section class="sec wrap">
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
			<?php if ($product['description']): ?><p class="lede"><?= e($product['description']) ?></p><?php endif; ?>
			<p class="shop-product__price"><?= $price ?></p>
			<a class="pill pill--wa" href="<?= e($waUrl) ?>" target="_blank" rel="noopener noreferrer">
				<?= icon('whatsapp') ?> Order on WhatsApp <?= icon('arrow') ?>
			</a>
			<p class="shop-product__note">We will respond within a few hours to confirm your order and arrange delivery.</p>
		</div>
	</div>

	<?php if ($product['detail']): ?>
	<div class="shop-product__detail glass glass--plain reveal">
		<h2>About this product</h2>
		<?= nl2br(e($product['detail'])) ?>
	</div>
	<?php endif; ?>
</section>

<section class="sec sec--alt wrap">
	<div class="sec-head">
		<a class="pill pill--outline" href="<?= e(App::url('/shop')) ?>"><?= icon('arrow-left') ?> Back to the shop</a>
	</div>
</section>
