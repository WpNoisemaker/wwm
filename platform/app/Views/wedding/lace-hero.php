<?php
/**
 * The top of the Just U and I design: an old ballroom (pearl drapes and a crystal chandelier) over
 * the invitation in a flowered oval, as a printed card would have it, and the couple's two photos either side.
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
// The formal names as the printed invitation has them: first name large, family name beneath.
$full  = array_values((array) ($dz['names'] ?? []));
$split = static function (string $n, string $short): array {
    $p = preg_split('/\s+/', trim($n), 2);
    return $p && $p[0] !== '' ? [$p[0], $p[1] ?? ''] : [$short, ''];
};
[$fa, $sa] = $split((string) ($full[0] ?? ''), $a);
[$fb, $sb] = $split((string) ($full[1] ?? ''), $b);
// When the celebrations run over several days, each city with its own days and events.
$legs  = Wedding::legs($programs ?? []);
?>
<section class="lace-hero" id="top">
<i class="lace-dust" aria-hidden="true"></i>
<?php /* an old ballroom: pearl-strand drapes swept to each side and a crystal chandelier, swinging a little */ ?>
<div class="lace-hall" aria-hidden="true">
	<img class="lace-drape lace-drape--l" src="<?= e(App::asset('assets/img/lace/drape-pearl.webp')) ?>" alt="" decoding="async" fetchpriority="high">
	<img class="lace-drape lace-drape--r" src="<?= e(App::asset('assets/img/lace/drape-pearl.webp')) ?>" alt="" decoding="async">
	<img class="lace-chand" src="<?= e(App::asset('assets/img/lace/chandelier-crystal.webp')) ?>" alt="" decoding="async" fetchpriority="high">
</div>
	<div class="lace-hero__grid">
		<?php if ($cover !== ''): ?>
		<figure class="lace-arch lace-arch--l lace-up" style="--d:.15s"><?= photo($cover, $names, true, '(min-width: 960px) 26vw, 46vw') ?></figure>
		<?php endif; ?>
		<div class="lace-cameo lace-up">
			<div class="lace-cameo__in">
				<p class="lace-k lace-up" style="--d:.35s"><?= e($hosts) ?></p>
				<p class="lace-inv lace-up" style="--d:.5s"><?= e($inv) ?></p>
				<h1 class="lace-names lace-up" style="--d:.65s"><span><?= e($fa) ?><?php if ($sa !== ''): ?><small><?= e($sa) ?></small><?php endif; ?></span><span class="lace-names__amp">&amp;</span><span><?= e($fb) ?><?php if ($sb !== ''): ?><small><?= e($sb) ?></small><?php endif; ?></span></h1>
				<?php if ($legs): ?>
				<div class="lace-legs lace-up" style="--d:.85s">
					<?php foreach ($legs as $i => $l): ?>
					<?php if ($i): ?><i class="lace-legs__sep" aria-hidden="true"></i><?php endif; ?>
					<div class="lace-leg">
						<?php if ($l['city'] !== ''): ?><span class="lace-leg__city"><?= e($l['city']) ?></span><?php endif; ?>
						<b class="lace-leg__days"><?= e(Wedding::dayList($l['days'])) ?></b>
						<span class="lace-leg__what"><?php foreach ($l['days'] as $d): ?><span><?= e(date('D j', $d['t'])) ?> · <i><?= e($d['title']) ?></i></span><?php endforeach; ?></span>
					</div>
					<?php endforeach; ?>
					<p class="lace-legs__my"><?= e(date('F Y', $legs[0]['days'][0]['t'])) ?></p>
				</div>
				<?php elseif ($t): ?>
				<p class="lace-date lace-up" style="--d:.85s"><span><?= e(date('l', $t)) ?></span><b><?= e(date('j', $t)) ?></b><span><?= e(date('F Y', $t)) ?></span></p>
				<?php endif; ?>
				<div class="lace-win lace-up" style="--d:.95s" aria-hidden="true"><i class="lace-art lace-art--couple"></i><span class="lace-win__s lace-win__s--l"></span><span class="lace-win__s lace-win__s--r"></span></div>
				<?php if ($place !== ''): ?><p class="lace-k lace-up" style="--d:1.15s"><?= e($place) ?></p><?php endif; ?>
				<?php if ($tag !== ''): ?><p class="lace-tag lace-up" style="--d:1.25s"><?= e($tag) ?></p><?php endif; ?>
			</div>
			<img class="lace-flora lace-flora--l" src="<?= e(App::asset('assets/img/lace/flowers-corner.webp')) ?>" alt="" aria-hidden="true" decoding="async">
			<img class="lace-flora lace-flora--r" src="<?= e(App::asset('assets/img/lace/flowers-corner.webp')) ?>" alt="" aria-hidden="true" decoding="async">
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
