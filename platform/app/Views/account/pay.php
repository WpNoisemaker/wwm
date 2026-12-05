<?php
/**
 * Payment instructions after creating an account with a paid plan.
 *
 * @var string $plan  'pro' | 'premium' | 'society'
 */
$labels = ['pro' => 'Pro', 'premium' => 'Premium', 'society' => 'High Society'];
$prices = ['pro' => (int) Site::setting('pro_price', '198000'), 'premium' => (int) Site::setting('premium_price', '448000')];
$label = $labels[$plan] ?? ucfirst($plan);
$price = $prices[$plan] ?? 0;
$currency = Fx::pick();
$displayPrice = $plan === 'society' ? 'Custom quote' : Fx::show($price, $currency);
$bank    = Site::setting('payment_bank',    'First Bank of Nigeria');
$acctNum = Site::setting('payment_account', '3012345678');
$acctName = Site::setting('payment_name',  'Top Weddings Africa and More Ltd');
$ref = 'WWM-' . strtoupper($plan) . '-' . str_pad((string) Auth::id(), 6, '0', STR_PAD_LEFT);
?>
<section class="hero hero--plain wrap">
	<div class="hero__head">
		<h1>Complete your payment</h1>
		<p class="lede">You are one bank transfer away from activating the <?= e($label) ?> plan on your wedding page.</p>
	</div>
</section>

<section class="sec wrap">
	<div class="pay-layout">
		<div class="pay-instructions glass glass--plain reveal">
			<h2>Bank transfer details</h2>
			<dl class="pay-dl">
				<dt>Amount</dt>
				<dd class="pay-amount"><?= $displayPrice ?></dd>
				<dt>Bank</dt>
				<dd><?= e($bank) ?></dd>
				<dt>Account number</dt>
				<dd class="pay-acct"><strong><?= e($acctNum) ?></strong></dd>
				<dt>Account name</dt>
				<dd><?= e($acctName) ?></dd>
				<dt>Reference / narration</dt>
				<dd><strong><?= e($ref) ?></strong></dd>
			</dl>
			<p class="pay-note">Use the reference exactly as shown above. Once your transfer lands, your <?= e($label) ?> features will be activated and you will get a confirmation email.</p>
			<a class="pill" href="<?= e(App::url('/account/page')) ?>">Go to your page <?= icon('arrow') ?></a>
		</div>
		<div class="pay-side reveal">
			<div class="glass glass--plain">
				<h3>What you get</h3>
				<ul class="feature-list feature-list--sm">
					<?php if ($plan === 'pro'): ?>
					<li><?= icon('check') ?> Custom colours and fonts</li>
					<li><?= icon('check') ?> Background music</li>
					<li><?= icon('check') ?> Guest voice notes</li>
					<li><?= icon('check') ?> Livestream reminders</li>
					<li><?= icon('check') ?> Basic photo gallery</li>
					<?php elseif ($plan === 'premium'): ?>
					<li><?= icon('check') ?> Fully customisable design</li>
					<li><?= icon('check') ?> Unlimited gallery and video</li>
					<li><?= icon('check') ?> Guest photo uploads</li>
					<li><?= icon('check') ?> Spray and gifting via bank transfer</li>
					<li><?= icon('check') ?> Private page with access codes</li>
					<li><?= icon('check') ?> Quiz with leaderboard</li>
					<?php else: /* society */ ?>
					<li><?= icon('check') ?> Fully managed service</li>
					<li><?= icon('check') ?> Dedicated account manager</li>
					<li><?= icon('check') ?> Priority 2-hour response</li>
					<li><?= icon('check') ?> Custom domain option</li>
					<li><?= icon('check') ?> VIP guest experience</li>
					<li><?= icon('check') ?> Post-wedding memory archive</li>
					<?php endif; ?>
				</ul>
			</div>
			<div class="glass glass--plain gap-t-sm">
				<h3>Need help?</h3>
				<p>Send us a message on WhatsApp and we will confirm your payment and get your page sorted.</p>
				<a class="pill pill--wa pill--sm" href="https://wa.me/+2349078987201?text=<?= rawurlencode('Hi, I just made a payment for the ' . $label . ' plan. My reference is ' . $ref . '.') ?>" target="_blank" rel="noopener noreferrer">
					<?= icon('whatsapp') ?> WhatsApp us
				</a>
			</div>
		</div>
	</div>
</section>
