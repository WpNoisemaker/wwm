<?php
/**
 * Buying single features for a free page. Each one is paid by bank transfer with its own reference.
 *
 * @var array $w       the couple's wedding
 * @var array $orders  their recent orders
 */
$owned = Addon::owned($w);
$bank     = Site::setting('payment_bank', 'First Bank of Nigeria');
$acctNum  = Site::setting('payment_account', '3012345678');
$acctName = Site::setting('payment_name', 'Top Weddings Africa and More Ltd');
$cur = Fx::pick();
?>
<section class="hero hero--plain wrap">
	<div class="hero__head">
		<h1>Add features to your page</h1>
		<p class="lede">Your page stays black and white. Buy only what you need. For colours, or for more of the features, <a href="<?= e(App::url('/pricing')) ?>">see the plans</a>, which cost less than buying every feature one at a time.</p>
	</div>
</section>

<section class="sec wrap">
	<div class="acct-list">
		<?php foreach (Addon::FEATURES as $key => [$name, $what]): $has = in_array($key, $owned, true); ?>
			<div class="glass glass--plain glass--tight acct-card">
				<div class="lock-row">
					<h2 class="h3"><?= e($name) ?></h2>
					<span class="badge"><?= e(Fx::show(Addon::price($key), $cur)) ?></span>
				</div>
				<p class="help"><?= e($what) ?></p>
				<?php if ($has): ?>
					<p><span class="badge"><?= icon('check') ?>On your page</span></p>
				<?php else: ?>
					<form method="post" action="<?= e(App::url('/account/addons')) ?>">
						<?= Guard::field() ?><input type="hidden" name="feature" value="<?= e($key) ?>">
						<button class="pill pill--block" type="submit">Buy this feature</button>
					</form>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>

	<?php $open = array_filter($orders, static fn (array $o): bool => $o['status'] === 'requested'); ?>
	<?php if ($open): ?>
		<h2 class="h3 gap-t">Send the transfer</h2>
		<?php foreach ($open as $o): ?>
			<div class="glass glass--plain glass--tight acct-card pay-instructions">
				<dl class="pay-dl">
					<dt>Amount</dt><dd class="pay-amount"><?= e(Fx::show((int) $o['amount'], $cur)) ?></dd>
					<dt>Bank</dt><dd><?= e($bank) ?></dd>
					<dt>Account number</dt><dd class="pay-acct"><strong><?= e($acctNum) ?></strong></dd>
					<dt>Account name</dt><dd><?= e($acctName) ?></dd>
					<dt>Reference / narration</dt><dd><strong><?= e($o['ref']) ?></strong></dd>
				</dl>
				<p class="help"><?= e(Addon::FEATURES[$o['feature']][0] ?? $o['feature']) ?>. Use the reference exactly as shown so we can match your transfer.</p>
			</div>
		<?php endforeach; ?>
	<?php endif; ?>
</section>
