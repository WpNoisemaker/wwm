<?php
/**
 * A single counsellor or therapist profile with the booking form.
 *
 * @var array $c
 */
$flash = Guard::getFlash();
$typeLabel = $c['type'] === 'therapist' ? 'Therapist' : 'Marriage counsellor';
?>
<div class="page wrap">
	<a class="back-link" href="<?= e($back) ?>"><?= icon('arrow') ?> Counselling &amp; therapy</a>

	<div class="counsel-profile glass glass--plain gap-t">
		<div class="counsel-profile__photo">
			<?php if ($c['photo']): ?>
				<?= photo('team/' . basename((string) $c['photo']), e($c['name']), true) ?>
			<?php else: ?>
				<div class="counsel-card__photo--init counsel-card__photo--lg" aria-hidden="true"><?= e(mb_strtoupper(mb_substr((string) $c['name'], 0, 1))) ?></div>
			<?php endif; ?>
		</div>
		<div class="counsel-profile__body">
			<span class="counsel-card__type badge"><?= e($typeLabel) ?></span>
			<h1><?= e($c['name']) ?></h1>
			<p class="counsel-card__title"><?= e($c['title']) ?></p>
			<p class="counsel-card__rate"><?= Counsellor::formatRate($c) ?></p>
			<?php if (trim((string) $c['specialisms']) !== ''): ?>
				<p class="counsel-specialisms"><?= e($c['specialisms']) ?></p>
			<?php endif; ?>
			<?php if (trim((string) $c['bio']) !== ''): ?>
				<div class="prose"><?= nl2br(e((string) $c['bio'])) ?></div>
			<?php endif; ?>
		</div>
	</div>

	<?php if (!$c['available']): ?>
	<div class="glass glass--plain glass--tight gap-t">
		<p><?= e($c['name']) ?> is not taking new bookings at the moment. <a class="linkish" href="<?= e(App::url('/counselling')) ?>">See other counsellors</a>.</p>
	</div>
	<?php else: ?>

	<?php if ($flash): ?>
		<div class="flash flash--<?= $flash[0] === 'ok' ? 'ok' : 'bad' ?> gap-t"><?= e($flash[1]) ?></div>
	<?php endif; ?>

	<section class="glass glass--plain gap-t" id="book">
		<h2 class="h3">Book a session with <?= e($c['name']) ?></h2>
		<form method="post" action="<?= e(App::url('/counselling/' . $c['slug'] . '/book')) ?>" class="form gap-t-sm">
			<?= Guard::field() ?>
			<div class="form-row">
				<label class="label" for="bk-name">Your name</label>
				<input class="input" id="bk-name" type="text" name="name" placeholder="Leave blank to stay anonymous" autocomplete="name">
			</div>
			<div class="form-row">
				<label class="label" for="bk-email">Email address <span class="req">required</span></label>
				<input class="input" id="bk-email" type="email" name="email" required placeholder="To confirm the booking with you" autocomplete="email">
			</div>
			<div class="form-row">
				<label class="label" for="bk-phone">Phone number <span class="label__opt">(optional)</span></label>
				<input class="input" id="bk-phone" type="tel" name="phone" autocomplete="tel">
			</div>
			<div class="form-row">
				<label class="label" for="bk-time">When works best for you? <span class="label__opt">(optional)</span></label>
				<input class="input" id="bk-time" type="text" name="preferred_time" placeholder="e.g. Weekday evenings, Saturday mornings">
			</div>
			<div class="form-row">
				<label class="label" for="bk-notes">Brief note <span class="label__opt">(optional)</span></label>
				<textarea class="input" id="bk-notes" name="notes" rows="3" placeholder="A few words about what you would like to discuss, if you are comfortable sharing"></textarea>
			</div>
			<div class="form-row form-row--check">
				<label><input type="checkbox" name="anonymous" value="1"> Keep my name anonymous — the counsellor will not see it</label>
			</div>
			<div class="form-actions">
				<button class="pill" type="submit">Send booking request</button>
			</div>
		</form>
	</section>
	<?php endif; ?>
</div>
