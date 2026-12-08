<?php
/**
 * Counselling listing: counsellors and therapists grouped and shown as cards.
 *
 * @var array $counsellors @var array $therapists
 */
?>
<section class="hero hero--plain wrap">
	<div class="hero__head">
		<h1>Marriage Counselling &amp; Therapy</h1>
		<p class="lede">Talk to a certified marriage counsellor or therapist, privately and by the hour. You can keep your name to yourself if you prefer.</p>
	</div>
</section>

<?php if ($counsellors): ?>
<section class="sec wrap">
	<div class="sec-head reveal">
		<span class="eyebrow">Counsellors</span>
		<h2>Marriage counsellors</h2>
		<p>Our counsellors work with couples and individuals on communication, trust, planning and the pressures that come with getting married.</p>
	</div>
	<div class="counsel-grid reveal">
		<?php foreach ($counsellors as $c): ?>
		<a class="counsel-card glass glass--plain" href="<?= e(App::url('/counselling/' . $c['slug'])) ?>">
			<?php if ($c['photo']): ?>
				<div class="counsel-card__photo"><?= photo('team/' . basename((string) $c['photo']), e($c['name'])) ?></div>
			<?php else: ?>
				<div class="counsel-card__photo counsel-card__photo--init" aria-hidden="true"><?= e(implode('', array_map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)), array_slice(preg_split('/\s+/', trim(preg_replace('/^(dr|pastor|mr|mrs|ms|prof)\.?\s+/i', '', (string) $c['name']))), 0, 1)))) ?></div>
			<?php endif; ?>
			<div class="counsel-card__body">
				<p class="counsel-card__name"><?= e($c['name']) ?></p>
				<p class="counsel-card__title"><?= e($c['title']) ?></p>
				<?php if (trim((string) $c['specialisms']) !== ''): ?>
					<p class="counsel-specialisms"><?= e($c['specialisms']) ?></p>
				<?php endif; ?>
				<p class="counsel-card__rate"><?= Counsellor::formatRate($c) ?></p>
			</div>
		</a>
		<?php endforeach; ?>
	</div>
</section>
<?php endif; ?>

<?php if ($therapists): ?>
<section class="sec wrap">
	<div class="sec-head reveal">
		<span class="eyebrow">Therapists</span>
		<h2>Therapists</h2>
		<p>Our therapists offer structured, evidence-based sessions for deeper work: anxiety, grief, intimacy and mental-health support around your relationship and your life together.</p>
	</div>
	<div class="counsel-grid reveal">
		<?php foreach ($therapists as $c): ?>
		<a class="counsel-card glass glass--plain" href="<?= e(App::url('/counselling/' . $c['slug'])) ?>">
			<?php if ($c['photo']): ?>
				<div class="counsel-card__photo"><?= photo('team/' . basename((string) $c['photo']), e($c['name'])) ?></div>
			<?php else: ?>
				<div class="counsel-card__photo counsel-card__photo--init" aria-hidden="true"><?= e(implode('', array_map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)), array_slice(preg_split('/\s+/', trim(preg_replace('/^(dr|pastor|mr|mrs|ms|prof)\.?\s+/i', '', (string) $c['name']))), 0, 1)))) ?></div>
			<?php endif; ?>
			<div class="counsel-card__body">
				<p class="counsel-card__name"><?= e($c['name']) ?></p>
				<p class="counsel-card__title"><?= e($c['title']) ?></p>
				<?php if (trim((string) $c['specialisms']) !== ''): ?>
					<p class="counsel-specialisms"><?= e($c['specialisms']) ?></p>
				<?php endif; ?>
				<p class="counsel-card__rate"><?= Counsellor::formatRate($c) ?></p>
			</div>
		</a>
		<?php endforeach; ?>
	</div>
</section>
<?php endif; ?>

<section class="sec sec--alt wrap">
	<div class="sec-head reveal">
		<span class="eyebrow">How it works</span>
		<h2>Booking a session</h2>
	</div>
	<div class="mosaic feat reveal">
		<div class="tile tile--w2"><?= icon('people') ?><span class="v">Choose your person</span><span class="k">Browse the profiles, see what each person charges and read about their approach. Pick the one that feels right for you.</span></div>
		<div class="tile tile--w2"><?= icon('calendar') ?><span class="v">Request a time</span><span class="k">Tell them when works for you and leave a brief note if it helps. You can keep your name to yourself if you prefer.</span></div>
		<div class="tile tile--w2"><?= icon('chat') ?><span class="v">Get a confirmation</span><span class="k">They will confirm the session and reach out with the next steps before you meet.</span></div>
		<div class="tile tile--w2"><?= icon('wallet') ?><span class="v">Pay by the hour</span><span class="k">Sessions are charged by the hour at the rate shown on the profile. No subscription, no commitment.</span></div>
	</div>
</section>
