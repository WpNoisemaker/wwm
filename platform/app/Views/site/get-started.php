<?php
/**
 * Per-plan get-started landing page. /get-started/{plan}
 *
 * @var string   $plan
 * @var string   $label
 * @var int      $price
 * @var string[] $features
 * @var array[]  $steps  [{label, detail}]
 */
$currency = Fx::pick();
$isFree = $plan === 'free';
$cta = $isFree ? App::url('/join') : App::url('/join');
if (Auth::check()) {
    $w = Db::one('SELECT id FROM weddings WHERE owner_id = ? LIMIT 1', [Auth::id()]);
    $cta = $w ? App::url('/account/pay/' . $plan) : App::url('/account/new');
}
?>
<section class="hero hero--plain hero--plan wrap">
	<div class="hero__head">
		<span class="plan-label plan-label--<?= e($plan) ?>"><?= e($label) ?></span>
		<h1>Get started<?php if (!$isFree): ?> — <?= e($label) ?> plan<?php endif; ?></h1>
		<?php if ($isFree): ?>
		<p class="lede">Your wedding page is free, forever. No card, no catch.</p>
		<?php else: ?>
		<p class="lede">Create your page today, complete the payment and your <?= e($label) ?> features activate within minutes.</p>
		<?php endif; ?>
	</div>
</section>

<?php if ($isFree): ?>
<section class="sec wrap">
	<div class="sec-head reveal">
		<span class="eyebrow">Recommended</span>
		<h2>Add what your guests will use most</h2>
		<p>Your page stays black and white. Each feature below is a one-time purchase for this page only. Most couples start with guest uploads and music.</p>
	</div>
	<div class="acct-list">
		<?php foreach (Addon::FEATURES as $key => [$name, $what]): ?>
			<div class="glass glass--plain glass--tight acct-card">
				<div class="lock-row">
					<h3 class="h3"><?= e($name) ?></h3>
					<span class="badge"><?= e(Fx::show(Addon::price($key), $currency)) ?></span>
				</div>
				<p class="help"><?= e($what) ?></p>
			</div>
		<?php endforeach; ?>
	</div>
</section>
<?php endif; ?>

<section class="sec wrap">
	<div class="split split--gs">
		<div class="gs-features reveal">
			<h2>What is included</h2>
			<ul class="feature-list">
				<?php foreach ($features as $f): ?>
				<li><?= icon('check') ?> <?= e($f) ?></li>
				<?php endforeach; ?>
			</ul>
			<?php if (!$isFree): ?>
			<div class="gs-price-box glass glass--plain">
				<p class="gs-price"><?= $price === null ? 'Custom quote' : Fx::show($price, $currency) ?> <span><?= $price === null ? 'priced for your wedding' : 'one-time, per wedding' ?></span></p>
				<p class="gs-price-note">Pay by bank transfer after creating your page. No recurring charges.</p>
			</div>
			<?php endif; ?>
		</div>
		<div class="gs-steps reveal">
			<h2>How it works</h2>
			<ol class="how-steps">
				<?php foreach ($steps as $i => $step): ?>
				<li>
					<span class="step-num"><?= $i + 1 ?></span>
					<div>
						<strong><?= e($step[0]) ?></strong>
						<span><?= e($step[1]) ?></span>
					</div>
				</li>
				<?php endforeach; ?>
			</ol>
			<div class="gs-cta">
				<?php if (!Auth::check() && $plan === 'society'): ?>
				<a class="pill pill--lg pill--wa" href="<?= e('https://wa.me/+2349078987201?text=' . rawurlencode('Hi, I would like a custom quote for a High Society wedding page.')) ?>" target="_blank" rel="noopener">Request a quote <?= icon('arrow') ?></a>
				<?php elseif (!Auth::check()): ?>
				<a class="pill pill--lg" href="<?= e(App::url('/join')) ?>"><?= $isFree ? 'Create your page' : 'Create an account and get started' ?> <?= icon('arrow') ?></a>
				<p class="gs-cta-note">Already have an account? <a href="<?= e(App::url('/sign-in')) ?>">Sign in</a>.</p>
				<?php elseif (!$isFree && isset($w) && $w): ?>
				<?php if ($plan === 'society'): ?>
				<a class="pill pill--lg pill--wa" href="<?= e('https://wa.me/+2349078987201?text=' . rawurlencode('Hi, I would like a custom quote for a High Society wedding page.')) ?>" target="_blank" rel="noopener">Request a quote <?= icon('arrow') ?></a>
				<?php else: ?>
				<a class="pill pill--lg" href="<?= e(App::url('/account/pay/' . $plan)) ?>">Go to payment <?= icon('arrow') ?></a>
				<?php endif; ?>
				<?php else: ?>
				<a class="pill pill--lg" href="<?= e(App::url('/account/new')) ?>">Create your page <?= icon('arrow') ?></a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<section class="sec sec--alt wrap">
	<div class="sec-head">
		<span class="eyebrow">Compare all plans</span>
		<a class="pill pill--outline" href="<?= e(App::url('/pricing')) ?>">View full pricing <?= icon('arrow') ?></a>
	</div>
</section>
