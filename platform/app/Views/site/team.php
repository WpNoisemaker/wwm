<?php
/**
 * Public team page.
 *
 * @var array $rows
 */
?>
<section class="hero hero--plain wrap">
	<div class="hero__head">
		<h1>Our team</h1>
		<p class="lede">We are based in Abuja and work with couples across Nigeria and around the world. Here is the team behind the platform.</p>
	</div>
</section>

<?php if ($rows): ?>
<section class="sec wrap">
	<div class="team-grid reveal">
		<?php foreach ($rows as $m): ?>
		<div class="team-card glass glass--plain">
			<?php if ($m['photo']): ?>
				<div class="team-card__photo"><?= photo('team/' . basename((string) $m['photo']), e($m['name'])) ?></div>
			<?php else: ?>
				<div class="team-card__photo team-card__photo--init" aria-hidden="true"><?= e(SiteTeam::initials((string) $m['name'])) ?></div>
			<?php endif; ?>
			<p class="team-card__name"><?= e($m['name']) ?></p>
			<p class="team-card__title"><?= e($m['title']) ?></p>
			<?php if (trim((string) $m['bio']) !== ''): ?>
				<p class="team-card__bio"><?= e($m['bio']) ?></p>
			<?php endif; ?>
		</div>
		<?php endforeach; ?>
	</div>
</section>
<?php else: ?>
<section class="sec wrap"><p class="help">Team information coming soon.</p></section>
<?php endif; ?>
