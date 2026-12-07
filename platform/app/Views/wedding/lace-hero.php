<?php
/**
 * The top of the Just U and I design: a lace field with the invitation inside a lace oval, as a
 * printed card would have it, and the couple's two photos in arches either side.
 *
 * @var array $w @var array $dz @var string $names @var string $photo2 @var ?array $next
 */
$a     = trim((string) $w['partner_a']);
$b     = trim((string) $w['partner_b']);
$t     = !empty($w['wed_date']) ? (int) strtotime((string) $w['wed_date']) : 0;
$hosts = trim((string) ($dz['hosts'] ?? '')) ?: 'Together with their families';
$inv   = trim((string) ($dz['invite'] ?? '')) ?: 'invite you to celebrate the wedding of';
$place = Wedding::place($w);
$tag   = trim((string) $w['hashtag']);
$cover = (string) $w['cover'];
$two   = $photo2 !== '' && $photo2 !== $cover ? $photo2 : '';
?>
<section class="lace-hero" id="top">
	<div class="lace-hero__grid">
		<?php if ($cover !== ''): ?>
		<figure class="lace-arch lace-arch--l lace-up" style="--d:.15s"><?= photo($cover, $names, true, '(min-width: 960px) 26vw, 46vw') ?></figure>
		<?php endif; ?>
		<div class="lace-cameo lace-up">
			<div class="lace-cameo__in">
				<p class="lace-k lace-up" style="--d:.35s"><?= e($hosts) ?></p>
				<p class="lace-inv lace-up" style="--d:.5s"><?= e($inv) ?></p>
				<h1 class="lace-names lace-up" style="--d:.65s"><span><?= e($a) ?></span><span class="lace-names__amp">&amp;</span><span><?= e($b) ?></span></h1>
				<?php if ($t): ?>
				<p class="lace-date lace-up" style="--d:.85s"><span><?= e(date('l', $t)) ?></span><b><?= e(date('j', $t)) ?></b><span><?= e(date('F Y', $t)) ?></span></p>
				<?php endif; ?>
				<div class="lace-win lace-up" style="--d:.95s" aria-hidden="true"><i class="lace-art lace-art--couple"></i><span class="lace-win__s lace-win__s--l"></span><span class="lace-win__s lace-win__s--r"></span></div>
				<?php if ($place !== ''): ?><p class="lace-k lace-up" style="--d:1.15s"><?= e($place) ?></p><?php endif; ?>
				<?php if ($tag !== ''): ?><p class="lace-tag lace-up" style="--d:1.25s"><?= e($tag) ?></p><?php endif; ?>
			</div>
		</div>
		<?php if ($two !== ''): ?>
		<figure class="lace-arch lace-arch--r lace-up" style="--d:.3s"><?= photo($two, $names, true, '(min-width: 960px) 26vw, 46vw') ?></figure>
		<?php endif; ?>
	</div>
	<div class="lace-hero__acts lace-up" style="--d:1.35s">
		<button class="pill lace-btn" type="button" data-open="rsvp">Kindly reply</button>
		<a class="pill lace-btn lace-btn--line" href="#when">The celebrations</a>
	</div>
	<a class="lace-scroll" href="#story" aria-label="Scroll to their story"><span></span></a>
</section>
