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
<?php
// A garland of gold beads in swags, with emerald drops where they meet, drawn once on the server.
$g = '';
$pts = [0, 300, 600, 900, 1200];
for ($k = 0; $k < 4; $k++) {
    [$x0, $x1] = [$pts[$k], $pts[$k + 1]];
    $sag = $k % 3 === 0 ? 70 : 92;
    $g .= '<g class="swag">';
    for ($i = 0; $i <= 26; $i++) {
        $u = $i / 26;
        $x = $x0 + ($x1 - $x0) * $u;
        $y = 6 + 4 * $sag * $u * (1 - $u);
        $r = $i % 2 ? 4.2 : 5.6;
        $g .= sprintf('<circle cx="%.1f" cy="%.1f" r="%.1f" fill="url(#lgGold)"/>', $x, $y, $r);
    }
    $g .= '</g>';
}
foreach ([300, 900] as $j => $x) {
    $len = 52;
    $g .= '<g class="drop" style="animation-delay:-' . $j . 's">';
    for ($y = 12; $y < $len; $y += 9) {
        $g .= sprintf('<circle cx="%d" cy="%d" r="3" fill="url(#lgGold)"/>', $x, $y);
    }
    $g .= sprintf('<path d="M%1$d %2$d c 9 10 13 20 13 28 a 13 13 0 0 1 -26 0 c 0 -8 4 -18 13 -28z" fill="url(#lgGem)" stroke="#E9CD84" stroke-width="1.4"/>', $x, $len);
    $g .= sprintf('<rect x="%d" y="%d" width="10" height="5" rx="2" fill="url(#lgGold)"/>', $x - 5, $len - 4);
    $g .= sprintf('<ellipse cx="%d" cy="%d" rx="3" ry="5" fill="rgba(255,255,255,.55)"/>', $x - 4, $len + 22);
    $g .= '</g>';
}
?>
<i class="lace-dust" aria-hidden="true"></i>
<?php /* an old ballroom, lightly: silk drapes tied back at each side and a crystal chandelier */ ?>
<img class="lace-drape lace-drape--l" src="<?= e(App::asset('assets/img/lace/drape-silk.svg')) ?>" alt="" aria-hidden="true" decoding="async">
<img class="lace-drape lace-drape--r" src="<?= e(App::asset('assets/img/lace/drape-silk.svg')) ?>" alt="" aria-hidden="true" decoding="async">
<img class="lace-chand" src="<?= e(App::asset('assets/img/lace/chandelier-gold.svg')) ?>" alt="" aria-hidden="true" decoding="async">
<div class="lace-garland" aria-hidden="true"><svg viewBox="0 0 1200 180" preserveAspectRatio="xMidYMin slice"><defs>
	<radialGradient id="lgGold" cx="35%" cy="30%" r="70%"><stop offset="0" stop-color="#FFF6D2"/><stop offset=".35" stop-color="#E9C46E"/><stop offset=".75" stop-color="#9C7330"/><stop offset="1" stop-color="#5E4110"/></radialGradient>
	<radialGradient id="lgGem" cx="38%" cy="55%" r="70%"><stop offset="0" stop-color="#7FE0B8"/><stop offset=".35" stop-color="#1F8A64"/><stop offset=".8" stop-color="#0A3E2E"/><stop offset="1" stop-color="#052219"/></radialGradient>
</defs><?= $g ?></svg></div>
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
