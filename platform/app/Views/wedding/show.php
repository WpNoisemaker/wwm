<?php
/**
 * The page a couple shares.
 *
 * Every design is drawn with the same design system; the design decides the light, the way the
 * top of the page is composed (wedding/hero) and one motif. The plan decides which sections exist:
 * Free is Classic in black & white, Pro is Classic in the couple's colours, Premium picks a design
 * and adds spraying, livestream and the rest.
 *
 * @var array $w @var array $design @var array $dz @var bool $mine @var array $programs @var array $squad
 * @var array $gifts @var array $notes @var array $photos @var array $tally @var ?array $next @var ?array $left
 * @var array $locked @var array $sponsors
 */
$names   = Wedding::names($w);
$slug    = (string) $w['slug'];
$key     = $design['key'];
$hero    = $design['hero'];
$isFree  = (string) $w['plan'] === 'free';
$premium = Wedding::has($w, 'spray');
// High Society pages are entirely the couple's: their crest in the header, their footer, our name only as "Powered by".
$own     = Wedding::has($w, 'monogram');
$lace    = $key === 'lace';
$photo2  = (string) ($dz['photo2'] ?? '');
if ($photo2 === '' && $photos) { $photo2 = (string) $photos[0]['image']; }
$canGive = Site::setting('pay_public', '') !== '';
$pageUrl = App::url('/w/' . $slug);
$timeline = is_array($dz['timeline'] ?? null) ? $dz['timeline'] : [];
// Guests give in the couple's own money: naira in Lagos, pounds in London, cedis in Accra.
[$curName, $curMin, $curStart] = ['NGN' => ['Naira', 500, 5000], 'GBP' => ['Pounds', 5, 20], 'USD' => ['Dollars', 5, 20], 'CAD' => ['Dollars', 5, 20],
    'AUD' => ['Dollars', 5, 20], 'NZD' => ['Dollars', 5, 20], 'EUR' => ['Euros', 5, 20], 'AED' => ['Dirhams', 10, 50], 'KES' => ['Shillings', 100, 1000],
    'GHS' => ['Cedis', 10, 50], 'RWF' => ['Francs', 1000, 5000], 'ZAR' => ['Rand', 20, 100]][(string) $w['currency']] ?? ['Naira', 500, 5000];
// A Pro page wears the couple's own two colours: in the glow, the squircles and the ticks.
if ($key === 'classic' && !$isFree && Wedding::has($w, 'colours')) {
    $pc = (string) ($dz['primary'] ?? ''); $ac = (string) ($dz['accent'] ?? '');
    if (preg_match('/^#[0-9a-f]{6}$/i', $pc) && preg_match('/^#[0-9a-f]{6}$/i', $ac)) {
        echo '<style>:root{--glow-a:color-mix(in srgb,' . $pc . ' 78%,transparent);--glow-b:color-mix(in srgb,' . $ac . ' 82%,transparent);'
           . '--sky:linear-gradient(180deg,' . $pc . ' 0%,' . $ac . ' 100%);--accent:' . $pc . ';--accent-ink:' . $ac . '}</style>';
    }
}
?>
<header class="wed-head<?= $own ? ' wed-head--own' : '' ?>" data-hero="<?= e($hero) ?>">
	<?php if ($own): ?>
	<div class="wed-head__brands">
		<a class="cbtn wed-head__twa" href="<?= e(App::url('/')) ?>" aria-label="Top Weddings Africa, home" title="Top Weddings Africa"><span class="logo">&amp;</span></a>
		<a class="wed-head__crest" href="#top" aria-label="<?= e($names) ?>, back to the top"><?= View::partial('wedding/crest', ['w' => $w, 'dz' => $dz, 'cls' => 'crest--head']) ?></a>
	</div>
	<p class="wed-head__title wed-head__title--own"><span><?= e($names) ?></span><?php if (trim((string) $w['hashtag']) !== ''): ?><small><?= e($w['hashtag']) ?></small><?php endif; ?></p>
	<?php else: ?>
	<a class="cbtn" href="<?= e(App::url('/')) ?>" aria-label="Made on Top Weddings Africa"><span class="logo">&amp;</span></a>
	<p class="wed-head__title"><?= e($names) ?></p>
	<?php endif; ?>
	<div class="wed-head__tools">
		<?php $mu = Music::forWedding($w); if ($mu): ?>
		<div class="music" data-music data-src="<?= e($mu['url']) ?>" data-volume="<?= e((string) ($mu['volume'] / 100)) ?>" data-key="wwm-music-<?= (int) $w['id'] ?>">
			<button class="music__b" type="button" data-music-toggle aria-pressed="false" aria-label="Play the music<?= $mu['title'] !== '' ? ': ' . e($mu['title']) : '' ?>">
				<span class="music__bars" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
				<span class="music__t"><?= e($mu['title'] !== '' ? $mu['title'] : 'Music') ?></span>
			</button>
		</div>
		<?php endif; ?>
		<button class="pill pill--sm wed-head__rsvp" type="button" data-open="rsvp">RSVP</button>
		<button class="cbtn" type="button" data-share="<?= e($pageUrl) ?>" data-share-ping="<?= e(App::url('/w/' . $slug . '/share')) ?>" aria-label="Share this page"><?= icon('share') ?></button>
	</div>
</header>
<?php if ($lace): ?>
<div class="env env--pearl" id="env" data-env data-key="env-<?= (int) $w['id'] ?>" role="dialog" aria-modal="true" aria-label="Your invitation from <?= e($names) ?>">
	<div class="env__box">
		<?php /* an ivory envelope: the inside, the pocket folds, and the top flap with a string of pearls and a pearl wax seal */ ?>
		<svg class="envp__pocket" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true"><defs>
			<linearGradient id="epL" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#F3ECDF"/><stop offset="1" stop-color="#FBF7EF"/></linearGradient>
			<linearGradient id="epR" x1="1" y1="0" x2="0" y2="0"><stop offset="0" stop-color="#F1E9DB"/><stop offset="1" stop-color="#FAF5EC"/></linearGradient>
			<linearGradient id="epB" x1="0" y1="1" x2="0" y2="0"><stop offset="0" stop-color="#F7F1E6"/><stop offset="1" stop-color="#FDFAF4"/></linearGradient></defs>
			<path d="M0 0 L49 58 L0 100Z" fill="url(#epL)"/><path d="M100 0 L51 58 L100 100Z" fill="url(#epR)"/>
			<path d="M0 100 L50 47 L100 100Z" fill="url(#epB)"/>
			<path d="M0 100 L50 47 L100 100" fill="none" stroke="rgba(150,128,96,.28)" stroke-width="1.2" vector-effect="non-scaling-stroke"/>
		</svg>
		<p class="env__to"><span><?= e(trim((string) ($dz['hosts'] ?? '')) ?: 'You are invited') ?></span><b><?= e($names) ?></b></p>
		<div class="envp__flap">
			<i class="envp__face"></i>
			<svg class="envp__pearls" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true"><polyline points="0,0.6 50,57 100,0.6" fill="none" stroke="rgba(120,100,70,.35)" stroke-width="12" stroke-linecap="round" stroke-dasharray="0 13.5" vector-effect="non-scaling-stroke" transform="translate(0 .35)"/><polyline points="0,0.6 50,57 100,0.6" fill="none" stroke="#FFFDF8" stroke-width="10.5" stroke-linecap="round" stroke-dasharray="0 13.5" vector-effect="non-scaling-stroke"/><polyline points="0,0.6 50,57 100,0.6" fill="none" stroke="#FFFFFF" stroke-width="4" stroke-linecap="round" stroke-dasharray="0 13.5" vector-effect="non-scaling-stroke" transform="translate(-.15 -.3)"/></svg>
			<button class="env__seal" type="button" data-env-open aria-label="Open the invitation">
				<svg class="env__wax" viewBox="0 0 100 100" aria-hidden="true"><defs><radialGradient id="wax" cx="36%" cy="30%" r="78%"><stop offset="0" stop-color="#FFFFFF"/><stop offset=".5" stop-color="#F1ECE3"/><stop offset=".85" stop-color="#D8CFBF"/><stop offset="1" stop-color="#BDB19C"/></radialGradient></defs><path fill="url(#wax)" d="M95.8 44.7Q95.1 50.0 94.1 54.9Q93.1 59.8 92.6 65.1Q92.2 70.3 88.2 73.8Q84.2 77.3 81.5 81.7Q78.8 86.1 74.2 88.5Q69.7 90.8 64.7 91.7Q59.7 92.6 54.9 94.3Q50.0 96.0 45.1 94.3Q40.3 92.5 35.2 91.8Q30.2 91.1 26.5 87.7Q22.7 84.2 19.2 80.8Q15.7 77.4 12.3 73.6Q8.9 69.8 6.2 65.2Q3.5 60.6 4.7 55.3Q6.0 50.0 6.3 45.0Q6.6 40.1 7.3 34.9Q8.0 29.8 10.1 24.8Q12.2 19.9 16.6 16.8Q21.1 13.7 25.7 11.4Q30.3 9.0 34.7 5.9Q39.2 2.7 44.6 4.5Q50.0 6.4 55.3 4.8Q60.7 3.3 65.1 6.4Q69.5 9.5 73.5 12.5Q77.5 15.5 81.0 19.0Q84.4 22.6 87.5 26.5Q90.5 30.5 93.5 34.9Q96.4 39.4 95.8 44.7Z"/><circle cx="50" cy="50" r="33" fill="none" stroke="rgba(255,255,255,.9)" stroke-width="1.4"/><circle cx="50" cy="50" r="30.5" fill="none" stroke="rgba(150,136,110,.35)" stroke-width="1"/></svg>
				<?= View::partial('wedding/crest', ['w' => $w, 'dz' => $dz, 'cls' => 'crest--seal']) ?>
			</button>
		</div>
		<p class="env__hint" aria-hidden="true">Touch the seal</p>
		<p class="twa-by twa-by--env">Powered by <a href="<?= e(App::url('/')) ?>">topweddings.africa</a></p>
	</div>
	<button class="env__skip" type="button" data-env-open>Skip</button>
</div>
<?php $std = Wedding::saveDate($w, $programs); $stT = $std ? $std['start'] : 0;
	$legs = Wedding::legs($programs ?? []); $legLine = $legs ? Wedding::legsLine($legs) : ''; ?>
<div class="std std--ivory" id="std" data-std role="dialog" aria-modal="true" aria-label="Save the date" hidden> <?php
	$mono = preg_split('//u', strtoupper(preg_replace('/[^A-Za-z]/', '', (string) ($dz['crest'] ?? ''))), -1, PREG_SPLIT_NO_EMPTY);
	if (count($mono) < 2) { $mono = [mb_strtoupper(mb_substr(trim((string) $w['partner_a']), 0, 1)), mb_strtoupper(mb_substr(trim((string) $w['partner_b']), 0, 1))]; }
	$pair = array_values(array_filter(array_map('trim', explode('+', (string) ($dz['crest_line'] ?? '')))));
	if (count($pair) !== 2) { $pair = [trim((string) $w['partner_a']), trim((string) $w['partner_b'])]; }
	$flo = e(App::asset('assets/img/lace/flowers-corner.webp')); ?>
	<div class="std__hall" aria-hidden="true">
		<img class="std__drape std__drape--l" src="<?= e(App::asset('assets/img/lace/drape-pearl.webp')) ?>" alt="">
		<img class="std__drape std__drape--r" src="<?= e(App::asset('assets/img/lace/drape-pearl.webp')) ?>" alt="">
		<img class="std__chand" src="<?= e(App::asset('assets/img/lace/chandelier-crystal.webp')) ?>" alt="">
	</div>
	<div class="std__stage">
		<?php foreach (['tl', 'tr', 'bl', 'br'] as $c): ?><img class="std__emb std__emb--<?= $c ?>" src="<?= $flo ?>" alt="" aria-hidden="true"><?php endforeach; ?>
		<div class="std__slide" data-std-slide>
			<p class="std__mono"><span><?= e($mono[0]) ?></span><i>&amp;</i><span><?= e($mono[1]) ?></span></p>
			<?php if ($legs): ?><p class="std__dt"><?= e(implode('  ·  ', array_map(fn ($l) => $l['city'], $legs))) ?></p><p class="std__k"><?= e(date('F Y', $legs[0]['days'][0]['t'])) ?></p><?php elseif ($stT): ?><p class="std__dt"><?= e(date('d . m . y', $stT)) ?></p><?php endif; ?>
		</div>
		<div class="std__slide" data-std-slide>
			<svg class="std__rings" viewBox="0 0 120 64" aria-hidden="true"><defs><linearGradient id="rg" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#EDE3CF"/><stop offset=".45" stop-color="#A8936F"/><stop offset=".7" stop-color="#E6D9BE"/><stop offset="1" stop-color="#7E6B4C"/></linearGradient></defs><ellipse cx="46" cy="34" rx="26" ry="22" fill="none" stroke="url(#rg)" stroke-width="5.5"/><ellipse cx="74" cy="30" rx="26" ry="22" fill="none" stroke="url(#rg)" stroke-width="5.5"/><path d="M60 14 l4 -6 4 6 -4 4z" fill="#FFFFFF" stroke="#A8936F" stroke-width="1"/></svg>
			<p class="std__k">You are invited</p>
			<p class="std__caps"><span><?= e($pair[0]) ?></span><i>&amp;</i><span><?= e($pair[1]) ?></span></p>
			<p class="std__k std__k--sm">are getting married</p>
		</div>
		<?php if ($stT): ?>
		<div class="std__slide" data-std-slide>
			<?php if ($legs): $t0 = $legs[0]['days'][0]['t']; ?>
			<p class="std__k"><?= e(date('F Y', $t0)) ?></p>
			<div class="std__legs">
				<?php foreach ($legs as $l): ?>
				<div class="std__leg">
					<?php if ($l['city'] !== ''): ?><p class="std__city"><?= e($l['city']) ?></p><?php endif; ?>
					<?php foreach ($l['days'] as $d): ?>
					<p class="std__day"><b><?= e(date('j', $d['t'])) ?></b><span><?= e(date('l', $d['t'])) ?><em><?= e($d['title']) ?></em></span></p>
					<?php endforeach; ?>
				</div>
				<?php endforeach; ?>
			</div>
			<?php else: ?>
			<p class="std__k"><?= e(date('l', $stT)) ?></p>
			<p class="std__date"><b><?= e(date('j', $stT)) ?></b><span><?= e(date('F', $stT)) ?></span><span><?= e(date('Y', $stT)) ?></span></p>
			<?php endif; ?>
			<p class="std__line"><?= e(Wedding::place($w)) ?></p>
		</div>
		<?php endif; ?>
		<div class="std__slide std__slide--end" data-std-slide>
			<p class="std__k"><?= e($pair[0] . ' & ' . $pair[1]) ?></p>
			<p class="std__big">Save <i>the</i> Date</p>
			<p class="std__line"><?= $legLine !== '' ? '<span class="std__legline">' . e($legLine) . '</span>' : ($stT ? e(date('j F Y', $stT)) : '') ?></p>
			<div class="std__acts">
				<?php if ($std && (string) $w['visibility'] === 'public'): ?>
				<details class="std__cal">
					<summary class="pill lace-btn"><?= icon('calendar') ?>Save to calendar</summary>
					<div class="std__cals">
						<a href="<?= e($std['ics']) ?>" data-no-prefetch>Apple Calendar <small>iPhone, iPad, Mac</small></a>
						<a href="<?= e($std['google']) ?>" target="_blank" rel="noopener">Google Calendar <small>Android and web</small></a>
						<a href="<?= e($std['outlook']) ?>" target="_blank" rel="noopener">Outlook <small>Windows and web</small></a>
						<a href="<?= e($std['ics']) ?>" download data-no-prefetch>Any other calendar <small>Download the .ics file</small></a>
					</div>
				</details>
				<?php endif; ?>
				<button class="pill lace-btn lace-btn--line" type="button" data-std-enter>Enter the wedding page</button>
			</div>
		</div>
	</div>
	<div class="std__dots" aria-hidden="true"></div>
	<p class="twa-by twa-by--std">Powered by <a href="<?= e(App::url('/')) ?>">topweddings.africa</a></p>
	<button class="env__skip std__skip" type="button" data-std-enter>Skip</button>
</div>
<script>try{if(location.hash.length>1||matchMedia('print').matches){document.getElementById('env').remove();document.getElementById('std').remove()}else{document.documentElement.classList.add('env-on')}}catch(e){}</script>
<?php endif; ?>

<?php $sprayNotes = array_values(array_filter(array_map(static fn ($k) => Site::setting('spray_note_' . $k, ''), ['front', 'back']))); ?>
<article class="wed wed--<?= e($key) ?>" data-hero="<?= e($hero) ?>" data-notes="<?= e(json_encode(array_map('img_url', $sprayNotes), JSON_UNESCAPED_SLASHES)) ?>">
	<div class="wrap"><?= flashes() ?></div>
	<?php if (!empty($pass['waiting'])): ?>
		<section class="wrap pass-wrap">
			<div class="pass glass">
				<span class="eyebrow">Your RSVP · <?= e($names) ?></span>
				<p class="pass__name"><?= e($pass['name']) ?></p>
				<p class="pass__when"><?= icon('clock') ?> Waiting for <?= e($names) ?> to approve it</p>
				<p class="after-pill">When they do, we will email you your access code, and it will also show here.</p>
			</div>
		</section>
	<?php elseif (!empty($pass)): ?>
		<section class="wrap pass-wrap">
			<div class="pass glass">
				<span class="eyebrow">Your entry pass · <?= e($names) ?></span>
				<p class="pass__name"><?= e($pass['name']) ?><?= (int) $pass['party'] > 1 ? ' + ' . ((int) $pass['party'] - 1) : '' ?></p>
				<p class="pass__code" aria-label="Pass code <?= e(implode(' ', str_split($pass['code']))) ?>"><?php foreach (str_split(Rsvp::pretty((string) $pass['code'])) as $ch): ?><span<?= $ch === '-' ? ' class="pass__dash"' : '' ?>><?= e($ch) ?></span><?php endforeach; ?></p>
				<p class="pass__when"><?= e(Wedding::when($w)) ?><?= ($where = Wedding::where($w)) !== '' ? ' · ' . e($where) : '' ?></p>
				<p class="after-pill">Show this at the gate. Take a screenshot so you have it even without a signal.</p>
			</div>
		</section>
	<?php endif; ?>

	<?php /* Every page says which plan it is on, right at the top. */
	$bought  = Addon::owned($w);
	$planName = $isFree && $bought ? 'Basic' : Site::tier((string) $w['plan']);
	$planLine = $isFree ? 'black &amp; white' : ($key === 'classic' ? 'their own colours' : e($design['name']) . ' design');
	$addonNames = array_map(static fn (string $f): string => Addon::FEATURES[$f][0], $bought); ?>
	<?php if ($own): ?>
	<p class="plan-flag--own"><span>High Society Wedding Plan</span></p>
	<?php else: ?>
	<div class="plan-flag plan-flag--<?= e((string) $w['plan']) ?>">
		<span><?php if (Wedding::has($w, 'badge')): ?><?= icon('s-shield') ?><?php endif; ?><b><?= e($planName) ?> page</b> · <?= $planLine ?><?php if ($addonNames): ?> · Add-ons: <?= e(implode(', ', $addonNames)) ?><?php endif; ?><?php if ($isFree && $mine): ?> <a href="<?= e(App::url('/account/addons')) ?>">Add features</a> · <a href="<?= e(App::url('/pricing#premium')) ?>" data-upgrade="pro" data-feature="Your colours">Add colour</a><?php endif; ?></span>
	</div>
	<?php endif; ?>
	<?php
	$buzzPlan    = (string) $w['plan'];
	$live        = Wedding::stats($w);
	$buzzCoins   = $live['buzz'];
	$wviews      = $live['views'];
	$notesCount  = $live['wishes'];
	$giftsCount  = $live['gifts'];
	$photosCount = $live['photos'];
	$planBonus   = ['free' => '', 'pro' => '2× on visits', 'premium' => '3× on visits', 'society' => '5× on visits'];
	$planBonusLine = $planBonus[$buzzPlan] ?? '';
	?>
	<?php ob_start(); ?>
	<div data-live-stats="<?= e(App::url('/w/' . $w['slug'] . '/stats')) ?>" class="buzz-panel glass<?= (string) $w['visibility'] !== 'public' ? ' buzz-panel--private' : '' ?><?= $own ? ' buzz-panel--foot' : '' ?>">
		<div class="buzz-panel__head">
			<span class="buzz-panel__title"><?= icon('s-crown') ?> Buzz Chart<?php if ($rank !== null): ?> <span class="buzz-panel__pos">#<b data-stat="rank"><?= (int) $rank ?></b></span><?php endif; ?></span>
			<span class="buzz-panel__total"><strong data-stat="buzz"><?= number_format($buzzCoins) ?></strong> buzz coins</span>
		</div>
		<ul class="buzz-panel__factors">
			<li>
				<span class="buzz-panel__icon"><?= icon('s-eye') ?></span>
				<span class="buzz-panel__label">Page visits</span>
				<span class="buzz-panel__val"><b data-stat="views"><?= number_format($wviews) ?></b><?= $planBonusLine !== '' ? ' <span class="buzz-panel__bonus">(' . e($planBonusLine) . ')</span>' : '' ?></span>
			</li>
			<li>
				<span class="buzz-panel__icon"><?= icon('heart') ?></span>
				<span class="buzz-panel__label">Wall of love</span>
				<span class="buzz-panel__val"><b data-stat="wishes"><?= number_format($notesCount) ?></b> <?= $notesCount === 1 ? 'wish' : 'wishes' ?></span>
			</li>
			<?php if ($giftsCount > 0): ?>
			<li>
				<span class="buzz-panel__icon"><?= icon('s-gift') ?></span>
				<span class="buzz-panel__label">Gifts &amp; spraying</span>
				<span class="buzz-panel__val"><b data-stat="gifts"><?= number_format($giftsCount) ?></b> <?= $giftsCount === 1 ? 'gift' : 'gifts' ?></span>
			</li>
			<?php endif; ?>
			<?php if ($photosCount > 0): ?>
			<li>
				<span class="buzz-panel__icon"><?= icon('s-camera') ?></span>
				<span class="buzz-panel__label">Guest photos</span>
				<span class="buzz-panel__val"><b data-stat="photos"><?= number_format($photosCount) ?></b> <?= $photosCount === 1 ? 'photo' : 'photos' ?></span>
			</li>
			<?php endif; ?>
			<li>
				<span class="buzz-panel__icon"><?= icon('s-crown') ?></span>
				<span class="buzz-panel__label">Page tier</span>
				<span class="buzz-panel__val"><?= e($planName) ?></span>
			</li>
		</ul>
		<?php if ((string) $w['visibility'] !== 'public'): ?>
		<p class="buzz-panel__note">This page is private — it does not appear on the chart. Make it public to start earning.</p>
		<?php endif; ?>
	</div>
	<?php $buzzHtml = ob_get_clean(); if (!$own) { echo $buzzHtml; } ?>
	<?php if (Wedding::has($w, 'monogram') && !$lace): ?>
		<div class="monogram" aria-hidden="true"><svg viewBox="0 0 100 100"><circle cx="50" cy="50" r="46" pathLength="360" stroke-dasharray="0 9"/><circle cx="50" cy="50" r="40" pathLength="360" stroke-dasharray="0 4.5" class="monogram__in"/></svg><b><?= e(mb_strtoupper(mb_substr((string) $w['partner_a'], 0, 1))) ?><span>&amp;</span><?= e(mb_strtoupper(mb_substr((string) $w['partner_b'], 0, 1))) ?></b></div>
	<?php endif; ?>
	<?php if ($mine): ?>
		<p class="wed-owner wrap"><?= icon('lock') ?><span>This is your page<?= (string) $w['visibility'] !== 'public' ? ', and it is private' : '' ?>. <a href="<?= e(App::url('/account/page')) ?>">Edit it</a></span></p>
	<?php endif; ?>

	<?= $lace ? View::partial('wedding/lace-hero', compact('w', 'dz', 'names', 'photo2', 'next', 'programs')) : View::partial('wedding/hero', compact('w', 'design', 'dz', 'names', 'photo2', 'next', 'premium')) ?>

	<?php /* Each part below the invite is drawn into its own block, then shown in the order the couple chose. */
	$blocks = []; $layout = Wedding::sections($w); $shows = static fn (string $k): bool => !in_array($k, $layout['hidden'], true); ?>
	<?php ob_start(); ?>
	<?php if ($next && $left && $lace): ?>
		<section class="lace-band lace-cd" aria-label="Countdown to <?= e($next['label']) ?>">
			<div class="lace-band__in wrap">
				<i class="lace-art lace-art--ribbons lace-draw" aria-hidden="true"></i>
				<p class="lace-k">Counting down to</p>
				<h2 class="lace-script"><?= e($next['label']) ?></h2>
				<div class="lace-cd__row" data-lace-cd="<?= e(date('c', (int) strtotime((string) $next['when']))) ?>">
					<?php foreach (['d' => 'Days', 'h' => 'Hours', 'm' => 'Minutes', 's' => 'Seconds'] as $ck => $cl): ?>
						<div class="lace-cd__i"><b data-u="<?= $ck ?>"><?= e($ck === 'd' ? (string) $left['d'] : str_pad((string) $left[$ck], 2, '0', STR_PAD_LEFT)) ?></b><span><?= $cl ?></span></div>
					<?php endforeach; ?>
				</div>
				<p class="lace-band__sub"><?= e(date('l j F Y', (int) strtotime((string) $next['when']))) ?><?= trim((string) ($next['venue'] ?? '')) !== '' ? ' · ' . e($next['venue']) : '' ?></p>
			</div>
		</section>
	<?php elseif ($next && $left): ?>
		<section class="wrap w-cd-wrap">
			<p class="w-cd-k">Counting down to <?= e($next['label']) ?></p>
			<div class="cd" data-countdown="<?= e(date('c', (int) strtotime((string) $next['when']))) ?>" aria-label="Countdown to <?= e($next['label']) ?>">
				<?php $cdn = static fn (string $k, string $v): string => (string) preg_replace('/^<span /', '<span data-cd="' . $k . '" ', dots($v), 1); ?>
				<div class="tile"><?= $cdn('d', (string) $left['d']) ?><span class="k">Days</span></div>
				<div class="tile"><?= $cdn('h', str_pad((string) $left['h'], 2, '0', STR_PAD_LEFT)) ?><span class="k">Hours</span></div>
				<div class="tile"><?= $cdn('m', str_pad((string) $left['m'], 2, '0', STR_PAD_LEFT)) ?><span class="k">Minutes</span></div>
				<div class="tile is-on"><?= $cdn('s', str_pad((string) $left['s'], 2, '0', STR_PAD_LEFT)) ?><span class="k">Seconds</span></div>
			</div>
		</section>
	<?php elseif (!empty($w['wed_date']) && strtotime((string) $w['wed_date']) < time()): ?>
		<section class="wrap w-cd-wrap"><p class="w-married"><?= icon('s-heart') ?> Married on <?= e(Wedding::short($w)) ?>. Thank you for celebrating with them.</p></section>
	<?php endif; ?>
	<?php $blocks['countdown'] = ob_get_clean(); ?>

	<?php ob_start(); ?>
	<?php $chapters = is_array($dz['chapters'] ?? null) ? $dz['chapters'] : []; ?>
	<section class="sec wrap w-story" id="story">
		<?php if (!$lace): ?><div class="w-head reveal"><span class="eyebrow"><?= $chapters ? 'Our diary' : 'How it started' ?></span><h2>Our story</h2></div><?php else: ?><h2 class="sr">Our story</h2><?php endif; ?>
		<?php if ($lace): ?>
			<?= View::partial('wedding/scroll', compact('w', 'chapters')) ?>
		<?php elseif ($chapters): ?>
			<ol class="diary">
				<?php foreach ($chapters as $i => [$when, $title, $text, $sign, $img]): ?>
					<li class="diary__item reveal">
						<span class="diary__dot" aria-hidden="true"></span>
						<div class="diary__card">
							<?php if ($img): ?><?= sq($img, $title, 'sq--wide diary__pic') ?><?php endif; ?>
							<span class="eyebrow"><?= e($when) ?></span>
							<h3><?= e($title) ?></h3>
							<p><?= nl2br(e($text)) ?></p>
							<?php if ($sign): ?><span class="diary__sign">&mdash; <?= e($sign) ?></span><?php endif; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
		<?php else: ?>
			<div class="story reveal">
				<?php $sp = $photo2 !== '' ? $photo2 : (string) $w['cover']; if ($sp !== ''): ?><?= sq($sp, $names, 'sq--wide') ?><?php endif; ?>
				<div class="story__text"><?php foreach (preg_split('/\n\s*\n/', trim((string) $w['story'])) as $para): if (trim($para) === '') { continue; } ?><p><?= nl2br(e(trim($para))) ?></p><?php endforeach; ?>
					<?php if (trim((string) $w['story']) === ''): ?><p><?= e($w['tagline'] ?: 'Their story is coming soon.') ?></p><?php endif; ?>
				</div>
			</div>
		<?php endif; ?>
	</section>
	<?php $blocks['story'] = ob_get_clean(); ?>

	<?php ob_start(); ?>
	<?php if ($programs): ?>
	<section class="sec wrap" id="when">
		<div class="w-head reveal"><span class="eyebrow"><?= count($programs) > 1 ? count($programs) . ' celebrations' : 'The day' ?></span><h2>When &amp; where</h2></div>
		<div class="mosaic sched reveal">
			<?php foreach ($programs as $p):
				$t = !empty($p['starts_at']) ? (int) strtotime((string) $p['starts_at']) : 0;
				$place = trim(implode(', ', array_filter([(string) $p['venue'], (string) $p['address']])));
				$map = (string) $p['map_url'] !== '' ? (string) $p['map_url'] : ($place !== '' ? 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($place) : ''); ?>
				<div class="tile tile--w2 sched__item">
					<span class="k"><?= e(trim((string) $p['kind'] !== '' && (string) $p['kind'] !== 'other' ? ucfirst((string) $p['kind']) : 'Celebration')) ?><?= $t ? ' · ' . e(date('D j M, g:ia', $t)) : '' ?></span>
					<span class="v"><?= e($p['title']) ?></span>
					<?php if ($place !== ''): ?><span class="sched__where"><?= icon('pin') ?><?= e($place) ?></span><?php endif; ?>
					<?php if ((string) $p['dress'] !== ''): ?><span class="sched__where"><?= icon('spark') ?><?= e($p['dress']) ?></span><?php endif; ?>
					<?php if (trim((string) $p['note']) !== ''): ?><p class="sched__note"><?= e($p['note']) ?></p><?php endif; ?>
					<?php if ($map !== ''): ?><a class="sched__go" href="<?= e($map) ?>" target="_blank" rel="noopener"><?= icon('map') ?>Directions</a><?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
		<?php foreach ($timeline as $for => $steps): if (!is_array($steps) || !$steps) { continue; } ?>
			<div class="w-timeline reveal">
				<p class="cap">On the day · <?= e($for) ?></p>
				<ol class="steps">
					<?php foreach ($steps as [$at, $what, $desc]): ?>
						<li><span class="steps__at"><?= e($at) ?></span><span class="steps__body"><b><?= e($what) ?></b><span><?= e($desc) ?></span></span></li>
					<?php endforeach; ?>
				</ol>
			</div>
		<?php endforeach; ?>
	</section>
	<?php endif; ?>
	<?php if ($lace): ?>
	<section class="lace-band lace-reply" id="reply">
		<div class="lace-band__in wrap">
			<i class="lace-art lace-art--heartlock lace-draw" aria-hidden="true"></i>
			<p class="lace-k">Kindly reply</p>
			<h2 class="lace-script">Will you be there?</h2>
			<p class="lace-band__sub">Tell <?= e($names) ?> you are coming, and how many of you. Your pass comes by email once they approve it.</p>
			<button class="pill lace-btn lace-btn--light" type="button" data-open="rsvp">RSVP now</button>
		</div>
	</section>
	<?php endif; ?>
	<?php $blocks['when'] = ob_get_clean(); ?>

	<?php ob_start(); ?>
	<?php if ($squad): ?>
	<section class="sec wrap" id="squad">
		<div class="w-head reveal"><span class="eyebrow"><?= $lace ? 'Standing with them' : count($squad) . ' people holding it together' ?></span><h2>The squad</h2></div>
		<?php
		$tagsOf = static fn (array $s): string => (string) $s['side'] === 'both' ? 'bride groom' : (string) $s['side'];
		$hasB = (bool) array_filter($squad, static fn ($s) => (string) $s['side'] !== 'groom');
		$hasG = (bool) array_filter($squad, static fn ($s) => (string) $s['side'] !== 'bride');
		$tabs = $hasB && $hasG;
		$rel = AccountController::RELATIONSHIP;
		?>
		<?php if ($tabs): ?>
			<div class="chips chips--center reveal" data-choose="#squad-list" role="tablist" aria-label="The squad">
				<button class="chip is-on" type="button" data-f="bride" role="tab" aria-pressed="true">Bridesmaids</button>
				<button class="chip" type="button" data-f="groom" role="tab" aria-pressed="false">Groomsmen</button>
			</div>
		<?php endif; ?>
		<div class="squad reveal" id="squad-list">
			<?php $per = []; foreach ($squad as $s): if ($lace) { $sd = (string) $s['side'] === 'groom' ? 'g' : 'b'; $per[$sd] = ($per[$sd] ?? 0) + 1; if ($per[$sd] > 4) { continue; } } $tags = $tagsOf($s); [$net, $handle] = social_label((string) ($s['social'] ?? '')); ?>
				<div class="squad__item" data-tags="<?= e($tags) ?>"<?= $tabs && !str_contains($tags, 'bride') ? ' hidden' : '' ?>>
					<?php if ((string) $s['photo'] !== ''): ?><?= sq((string) $s['photo'], (string) $s['name'], 'squad__pic') ?><?php else: ?><span class="squad__av" aria-hidden="true"><?= e(mb_strtoupper(mb_substr(trim((string) $s['name']), 0, 1))) ?></span><?php endif; ?>
					<span class="squad__name"><?= e($s['name']) ?></span>
					<?php if (trim((string) $s['role']) !== ''): ?><span class="squad__role"><?= e($s['role']) ?></span><?php endif; ?>
					<?php $facts = array_filter([['work', (string) ($s['work'] ?? '')], ['star', (string) ($s['hobby'] ?? '')], ['heart', $rel[(string) ($s['relationship'] ?? '')] ?? '']], static fn ($f) => trim($f[1]) !== '' && $f[1] !== $rel['']); ?>
					<?php if ($facts): ?>
						<ul class="squad__facts">
							<?php foreach ($facts as [$ic, $txt]): ?><li><?= icon($ic) ?><span><?= e($txt) ?></span></li><?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<?php if (trim((string) $s['words']) !== ''): ?><span class="squad__words"><?= e($s['words']) ?></span><?php endif; ?>
					<?php if ($net !== ''): ?><a class="squad__social" href="<?= e((string) $s['social']) ?>" target="_blank" rel="noopener nofollow ugc" aria-label="<?= e($s['name']) ?> on <?= e($net) ?>"><?= icon('link') ?><span><?= e($handle !== '' ? $handle : $net) ?></span></a><?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</section>
	<?php endif; ?>
	<?php $blocks['squad'] = ob_get_clean(); ?>

	<?php ob_start(); ?>
	<?php if ($gifts): ?>
	<section class="sec wrap" id="gifts">
		<div class="two">
			<?php if ($gifts): ?>
			<div class="reveal">
				<div class="w-head"><span class="eyebrow">Paid to the couple, with your note</span><h2>Gifts</h2><?php if ($lace): ?><p class="w-sub">Your presence is our greatest gift. If you would like to bless us further, you can do it here.</p><?php endif; ?></div>
				<div class="gifts">
					<?php foreach ($gifts as $g):
						$target = (int) $g['target']; $raised = (int) $g['raised'];
						$pct = $target > 0 ? min(100, (int) round($raised / $target * 100)) : 0; ?>
						<button class="gift" type="button" data-open="give" data-give="<?= e($g['title']) ?>" data-gift-id="<?= (int) $g['id'] ?>">
							<?= (string) $g['image'] !== '' ? sq((string) $g['image'], '') : '<span class="sq gift__ico">' . icon((string) $g['kind'] === 'item' ? 'gift' : ((string) $g['kind'] === 'fund' ? 'spark' : 'wallet')) . '</span>' ?>
							<span class="gift__body">
								<span class="gift__t"><?= e($g['title']) ?></span>
								<span class="gift__s"><?= $target > 0 ? money(short_money($raised), (string) $w['currency']) . ' of ' . money(short_money($target), (string) $w['currency']) : e($g['note'] ?: 'Any amount, with a note') ?></span>
								<?php if ($target > 0): ?><?= meter($pct) ?><?php endif; ?>
							</span>
						</button>
					<?php endforeach; ?>
				</div>
			</div>
			<?php endif; ?>
		</div>
	</section>
	<?php endif; ?>
	<?php $blocks['gifts'] = ob_get_clean(); ?>

	<?php ob_start(); ?>
	<?php if (Wedding::has($w, 'live')):
		$yt = '';
		if (preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?v=|live/|embed/))([A-Za-z0-9_-]{11})~', (string) ($dz['live_url'] ?? ''), $m)) { $yt = $m[1]; } ?>
	<section class="sec wrap w-live-sec" id="live">
		<?php if ($yt !== ''): ?>
			<div class="w-head reveal"><span class="eyebrow">Wherever you are</span><h2>Watch live</h2></div>
			<div class="live-player reveal"><iframe src="https://www.youtube-nocookie.com/embed/<?= e($yt) ?>" title="<?= e($names) ?> livestream" loading="lazy" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe></div>
		<?php endif; ?>
		<?php $lv = trim((string) ($dz['live_video'] ?? '')); if ($yt === '' && $lv !== '' && is_file(App::root() . '/public/assets/' . $lv)): ?>
			<div class="w-head reveal"><span class="eyebrow">Wherever you are</span><h2>Watch live</h2></div>
			<div class="live-player live-player--video reveal">
				<video controls playsinline preload="none" poster="<?= e(App::asset('assets/' . (string) ($dz['live_poster'] ?? ''))) ?>" src="<?= e(App::asset('assets/' . $lv)) ?>"></video>
				<?php if (str_contains($lv, 'sample')): ?><span class="live-player__live"><i aria-hidden="true"></i>Live · Sample</span><span class="live-player__tag">Sample video · the real stream plays here on the day</span><?php endif; ?>
			</div>
			<?php $yt = 'video'; ?>
		<?php endif; ?>
		<?php $liveAt = Reminder::startsAt($w); ?>
		<div class="tile w-live reveal<?= $yt !== '' ? ' gap-t-sm' : '' ?>">
			<span class="live__dot" aria-hidden="true"></span>
			<div><span class="v"><?= $yt !== '' ? 'Watch live' : 'Livestream' ?></span><span class="k"><?= e($dz['live'] ?? ($yt !== '' ? ($liveAt && $liveAt > time() ? 'Starts ' . date('D j M, g:ia', $liveAt) . '. It plays right here.' : 'It plays right here.') : 'The link goes up here before the day. Tap Remind me and we will email you when it does.')) ?></span></div>
			<?php if (!$liveAt || $liveAt > time() - 3600): ?><button class="pill pill--sm pill--glass" type="button" data-open="remind"><?= icon('bell') ?>Remind me</button><?php endif; ?>
		</div>
	</section>
	<?php endif; ?>
	<?php $blocks['live'] = ob_get_clean(); ?>

	<?php ob_start(); ?>
	<?php if ($premium): ?>
	<?php $sp = Wedding::sprayers($w); ?>
	<section class="sec wrap" id="spray">
		<div class="w-head reveal"><span class="eyebrow">From your seat, or from anywhere</span><h2>Spray the couple</h2></div>
		<div class="two">
			<div class="reveal">
				<div class="glass">
					<p class="glass__q">How much are you spraying?</p>
					<div class="counter" data-counter data-min="<?= $curMin ?>" data-max="<?= $curMin * 2000 ?>" data-step="<?= $curMin ?>" data-value="<?= $curStart ?>" data-comma data-input="#g-amount" id="spray-counter">
						<button class="cbtn cbtn--lg" type="button" data-dec aria-label="Less"><?= icon('minus') ?></button>
						<div class="counter__mid" aria-live="polite"><?= dots(number_format($curStart), 'dotnum--md', true) ?><span class="counter__unit"><?= e($curName) ?></span></div>
						<button class="cbtn cbtn--lg" type="button" data-inc aria-label="More"><?= icon('plus') ?></button>
					</div>
					<div class="total"><p class="total__k">Sprayed so far</p><p class="total__v" data-spray-total><?= money(number_format($sp['total']), (string) $w['currency']) ?></p></div>
				</div>
				<button class="pill pill--block gap-t-sm" type="button" data-open="give" data-give="Spray">Spray them</button>
			</div>
			<div class="reveal">
				<div class="glass glass--plain sprayers" data-sprayers="<?= e(App::url('/w/' . $slug . '/sprays')) ?>" data-sig="<?= e($sp['sig']) ?>">
					<p class="glass__q">Top sprayers <span class="sprayers__live" aria-hidden="true">Live</span></p>
					<div data-spray-list aria-live="polite"><?= View::partial('wedding/sprayers', ['rows' => $sp['rows'], 'cur' => (string) $w['currency']]) ?></div>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>
	<?php $blocks['spray'] = ob_get_clean(); ?>

	<?php ob_start(); ?>
	<?php if (Wedding::has($w, 'gallery')): ?>
	<section class="sec wrap" id="photos">
		<div class="w-head reveal"><span class="eyebrow"><?= (int) $tally['photos'] ? (int) $tally['photos'] . ' from guests' : 'From guests' ?></span><h2>Photos</h2></div>
		<?php if ($photos): ?>
			<div class="gallery gallery--guests reveal">
				<?php foreach (array_slice($photos, 0, 12) as $ph): ?><?= sq((string) $ph['image'], (string) $ph['body']) ?><?php endforeach; ?>
			</div>
		<?php else: ?>
			<p class="w-sub center reveal">No photos yet. Be the first to add one.</p>
		<?php endif; ?>
		<div class="photo-card glass glass--plain reveal">
			<p class="photo-card__t">Add your photo from the day</p>
			<p class="help">It appears in the gallery<?= $photos ? ' above' : '' ?> for everyone who opens this page.</p>
		<form class="photo-add" method="post" action="<?= e(App::url('/w/' . $slug . '/photo')) ?>" enctype="multipart/form-data">
			<?= Guard::field() ?>
			<label class="photo-pick"><input type="file" name="photo" accept="image/jpeg,image/png,image/webp" required data-photo-input><?= icon('camera') ?><span data-photo-name>Choose a photo</span></label>
			<div class="photo-add__row">
				<label class="sr" for="p-name">Your name</label>
				<input class="input" id="p-name" name="name" required placeholder="Your name" autocomplete="name">
				<label class="sr" for="p-body">Caption</label>
				<input class="input" id="p-body" name="body" maxlength="300" placeholder="A caption, if you like">
				<button class="cbtn wish-compose__go" type="submit" aria-label="Add your photo"><?= icon('arrow') ?></button>
			</div>
		</form>
		</div>
	</section>
	<?php endif; ?>
	<?php $blocks['photos'] = ob_get_clean(); ?>

	<?php ob_start(); ?>
	<?= View::partial('wedding/quiz', compact('w', 'mine')) ?>
	<?php $blocks['quiz'] = ob_get_clean(); ?>

	<?php ob_start(); ?>
	<?php $palette = Wedding::has($w, 'colours') && is_array($dz['palette'] ?? null) ? $dz['palette'] : []; if ($palette): ?>
	<section class="sec wrap w-palette-sec" id="colours">
		<div class="w-head reveal"><span class="eyebrow">Dress in these, if you can</span><h2>Colours of the day</h2></div>
		<div class="palette reveal"><?php foreach ($palette as [$pn, $pc]): ?><span class="palette__i"><i style="background:<?= e($pc) ?>"></i><b><?= e($pn) ?></b><small><?= e($pc) ?></small></span><?php endforeach; ?></div>
	</section>
	<?php endif; ?>
	<?php $blocks['palette'] = ob_get_clean(); ?>

	<?php ob_start(); ?>
	<?php if ($vendors): ?>
	<section class="sec wrap" id="vendors">
		<div class="w-head reveal"><span class="eyebrow">Booked by <?= e($names) ?></span><h2>The people behind our day</h2><p class="w-sub">Were you at the wedding? Rate a vendor and say how they did. You do not need an account.</p></div>
		<div class="rows narrow reveal" style="width:min(100%,720px)">
			<?php foreach ($vendors as $v): ?>
				<div class="row-item wv">
					<a class="wv__link" href="<?= e(App::url('/vendors/' . $v['slug'])) ?>">
						<?= sq((string) $v['logo'], '', 'row-item__pic') ?>
						<span><span class="row-item__t"><?= e($v['name']) ?><?php if ((int) $v['verified']): ?> <span class="badge"><?= icon('check') ?>Verified</span><?php endif; ?></span><span class="row-item__s"><?= e(trim(($v['role'] ?: $v['category']) . ' · ' . $v['city'], ' ·')) ?><?php if ((int) $v['reviews']): ?> · <span class="wv__rate"><?= icon('star') ?><?= e(number_format((float) $v['rating'], 1)) ?> (<?= (int) $v['reviews'] ?>)</span><?php endif; ?></span><?php if (!empty($v['said'])): ?><span class="row-item__s">“<?= e(mb_strimwidth((string) $v['said'], 0, 90, '…')) ?>”</span><?php endif; ?></span>
					</a>
					<button class="pill pill--sm pill--glass" type="button" data-open="vreview" data-vreview="<?= (int) $v['id'] ?>" data-vname="<?= e($v['name']) ?>" aria-label="Rate <?= e($v['name']) ?>"><?= icon('star') ?>Rate</button>
				</div>
			<?php endforeach; ?>
		</div>
	</section>
	<?php endif; ?>
	<?php $blocks['vendors'] = ob_get_clean(); ?>

	<?php ob_start(); ?>
	<section class="sec wrap w-wall" id="wall">
		<div class="w-head reveal"><span class="eyebrow"><?= (int) $tally['notes'] ? (int) $tally['notes'] . ' wishes so far' : 'Be the first' ?></span><h2>Wall of love</h2></div>
		<?php $canVoice = Wedding::has($w, 'voice'); ?>
		<form class="wish-compose reveal" method="post" action="<?= e(App::url('/w/' . $slug . '/note')) ?>"<?= $canVoice ? ' enctype="multipart/form-data" data-voice-form' : '' ?>>
			<?= Guard::field() ?>
			<label class="sr" for="n-body">Your wish</label>
			<textarea class="input" id="n-body" name="body" rows="3" maxlength="1000"<?= $canVoice ? '' : ' required' ?> placeholder="<?= $canVoice ? 'Write something they will keep, or leave a voice note…' : 'Write something they will keep…' ?>"></textarea>
			<?php if ($canVoice): ?>
				<div class="voice-rec" data-voice-rec>
					<button class="voice-rec__go" type="button" data-voice-start><?= icon('mic') ?><span data-voice-label>Record a voice note</span><span class="voice-rec__t" data-voice-time hidden>0:00</span></button>
					<div class="voice voice--draft" data-voice-draft hidden>
						<button class="cbtn voice__play" type="button" data-vplay aria-label="Play your voice note"><?= icon('play') ?></button>
						<span class="voice__bar"><i data-vbar></i></span><span class="voice__t" data-vt>0:00</span>
						<audio preload="metadata" data-vaudio></audio>
						<button class="cbtn voice__x" type="button" data-voice-clear aria-label="Remove the voice note"><?= icon('close') ?></button>
					</div>
					<label class="voice-rec__file" data-voice-pick><input type="file" name="voice" accept="audio/*" data-voice-file><span>or upload a recording</span></label>
				</div>
			<?php elseif ($mine): ?>
				<p class="voice-up"><?= icon('mic') ?><span>Guests can leave voice notes on Premium and High Society pages.</span><?= up_tag('premium', 'Voice notes on your wall') ?></p>
			<?php endif; ?>
			<div class="wish-compose__row">
				<label class="sr" for="n-name">Your name</label>
				<input class="input" id="n-name" name="name" required placeholder="Your name" autocomplete="name">
				<button class="cbtn wish-compose__go" type="submit" aria-label="Post your wish"><?= icon('arrow') ?></button>
			</div>
		</form>
		<?php if ($notes): ?>
			<div class="wishes reveal">
				<?php foreach ($notes as $n): ?>
					<div class="wish<?= (string) $n['kind'] === 'voice' ? ' wish--voice' : '' ?>">
						<?php if ((string) $n['kind'] === 'voice' && (string) ($n['audio'] ?? '') !== ''): ?>
							<div class="voice" data-voice-note>
								<button class="cbtn voice__play" type="button" data-vplay aria-label="Play the voice note from <?= e((string) $n['name']) ?>"><?= icon('play') ?></button>
								<span class="voice__bar"><i data-vbar></i></span><span class="voice__t" data-vt><?= icon('mic') ?></span>
								<audio preload="none" data-vaudio src="<?= e(App::url('assets/' . (string) $n['audio'])) ?>"></audio>
							</div>
						<?php endif; ?>
						<?php if (trim((string) $n['body']) !== ''): ?><p><?= e((string) $n['body']) ?></p><?php endif; ?>
						<span><?= e((string) $n['name']) ?> · <?= e(ago((string) $n['created_at'])) ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</section>
	<?php $blocks['wall'] = ob_get_clean(); ?>

	<?php
	// A free page carries the site's ads: one Premium band after its third section, sponsors at the foot.
	$adAt = Wedding::has($w, 'quiet') ? 0 : 3; $shownN = 0;
	foreach ($layout['order'] as $bk) {
		if (in_array($bk, $layout['hidden'], true) || trim($blocks[$bk] ?? '') === '') { continue; }
		echo $blocks[$bk];
		if (++$shownN === $adAt) { echo Promo::html('wedding', (int) $w['id']); }
	}
	?>

	<?php if ($sponsors): ?>
	<section class="sec wrap w-ads">
		<p class="cap">Sponsored</p>
		<div class="rows">
			<?php foreach ($sponsors as $s): ?>
				<a class="row-item" href="<?= e(App::url('/vendors/' . $s['slug'])) ?>">
					<?= sq((string) $s['logo'], '', 'row-item__pic') ?>
					<span><span class="row-item__t"><?= e($s['name']) ?></span><span class="row-item__s"><?= e($s['category'] . ' · ' . $s['city']) ?></span></span>
					<?= icon('next') ?>
				</a>
			<?php endforeach; ?>
		</div>
	</section>
	<?php endif; ?>

	<?php if ($locked): ?>
	<section class="sec wrap">
		<div class="glass uplift">
			<span class="eyebrow">Only you can see this</span>
			<h2>There is more your page could do</h2>
			<div class="uplift__grid">
				<?php foreach ($locked as $plan => $items): ?>
					<div class="tile"><span class="k"><?= e(Site::tier((string) $plan)) ?></span><ul><?php foreach ($items as $i): ?><li><?= icon('check') ?><?= e($i) ?></li><?php endforeach; ?></ul></div>
				<?php endforeach; ?>
			</div>
			<a class="pill" href="<?= e(App::url('/pricing')) ?>">See what each plan adds</a>
		</div>
	</section>
	<?php endif; ?>

	<?php if ($own): ?>
	<footer class="wed-foot wed-foot--own">
		<div class="wrap">
			<?= View::partial('wedding/crest', ['w' => $w, 'dz' => $dz, 'cls' => 'crest--foot']) ?>
			<p class="wed-foot__script"><?= e($names) ?></p>
			<?php if (trim((string) $w['hashtag']) !== ''): ?><p class="wed-foot__tag"><?= e($w['hashtag']) ?></p><?php endif; ?>
			<p class="wed-foot__when"><?= e(Wedding::when($w)) ?><?= Wedding::place($w) !== '' ? ' · ' . e(Wedding::place($w)) : '' ?></p>
			<?php if (!empty($dz['sign'])): ?><p class="wed-foot__sign"><?= e($dz['sign']) ?></p><?php endif; ?>
			<div class="wed-stats">
				<p class="wed-stats__k">Page stats</p>
				<?= $buzzHtml ?>
			</div>
			<?php if (!$mine): ?>
			<div class="wed-cta">
				<p class="wed-cta__k">For your own wedding</p>
				<p class="wed-cta__t">Would you like a page like this?</p>
				<p class="wed-cta__s">Premium lets you choose a design and set your own colours, with video, guest photo uploads, spraying and private access codes. On High Society, our team builds and runs the whole page for you.</p>
				<div class="wed-cta__acts">
					<a class="pill lace-btn" href="<?= e(App::url('/pricing#premium')) ?>">Get a Premium page</a>
					<a class="pill lace-btn lace-btn--line" href="<?= e(App::url('/pricing#society')) ?>">See High Society</a>
				</div>
			</div>
			<?php endif; ?>
			<p class="wed-powered">Powered by <a href="<?= e(App::url('/')) ?>">topweddings.africa</a></p>
		</div>
	</footer>
	<?php else: ?>
	<footer class="wed-foot wrap">
		<p class="wed-foot__names"><?= e($names) ?></p>
		<p><?= e(Wedding::when($w)) ?></p>
		<?php if (!empty($dz['sign'])): ?><p class="wed-foot__sign"><?= e($dz['sign']) ?></p><?php endif; ?>
		<?php if ($isFree): ?>
			<p class="sub"><?= e($design['name']) ?> design · Made on <a href="<?= e(App::url('/')) ?>">Top Weddings Africa</a> · <a href="<?= e(App::url('/join')) ?>">Make your own page</a></p>
		<?php else: ?>
			<p class="sub"><?= e($design['name']) ?> design · Made on <a href="<?= e(App::url('/')) ?>">Top Weddings Africa</a></p>
			<a class="pill pill--glass wed-foot__cta" href="<?= e(App::url('/pricing#premium')) ?>">Make your own Premium page: choose a design and set your own colours</a>
		<?php endif; ?>
	</footer>
	<?php endif; ?>
</article>

<nav class="wed-bar" aria-label="On this page">
	<button type="button" data-open="rsvp"><?= icon('check') ?>RSVP</button>
	<?php if ($gifts && $shows('gifts')): ?><a href="#gifts"><?= icon('gift') ?>Gifts</a><?php endif; ?>
	<?php if ($premium && $shows('gifts')): ?><button type="button" data-open="give" data-give="Spray"><?= icon('wallet') ?>Spray</button><?php endif; ?>
	<?php if ($shows('wall')): ?><a href="#wall"><?= icon('heart') ?>Wishes</a><?php endif; ?>
	<button type="button" data-share="<?= e($pageUrl) ?>" data-share-ping="<?= e(App::url('/w/' . $slug . '/share')) ?>"><?= icon('share') ?>Share</button>
</nav>

<?php if ($mine): ?><?= View::partial('partials/upgrade') ?><?php endif; ?>
<?php if (Wedding::has($w, 'live')): ?>
<div class="sheet" id="remind" role="dialog" aria-modal="true" aria-labelledby="remind-t">
	<div class="sheet__grab" aria-hidden="true"></div>
	<div class="sheet__head">
		<a class="cbtn cbtn--sm" href="#" data-close aria-label="Close"><?= icon('close') ?></a>
		<h2 id="remind-t">Remind me</h2>
		<span></span>
	</div>
	<form method="post" action="<?= e(App::url('/w/' . $slug . '/remind')) ?>" class="form">
		<?= Guard::field() ?>
		<p class="glass__q"><?= Reminder::link($w) !== '' ? 'We will email you fifteen minutes before ' . e($names) . ' go live.' : 'We will email you the moment ' . e($names) . ' add the livestream link, and again fifteen minutes before it starts.' ?></p>
		<label class="field"><span>Your email</span><input class="input" type="email" name="email" required autocomplete="email" inputmode="email" placeholder="you@example.com"></label>
		<button class="pill pill--block" type="submit"><?= icon('bell') ?>Remind me</button>
		<p class="after-pill">We send two emails at most, each with a link to stop them, and we never use your email for anything else.</p>
		<?php if ((string) $w['visibility'] === 'public'): ?><a class="pill pill--glass pill--block" href="<?= e(App::url('/w/' . $slug . '/live.ics')) ?>" data-no-prefetch><?= icon('calendar') ?>Or add it to your calendar</a><?php endif; ?>
	</form>
</div>
<?php endif; ?>

<div class="sheet" id="rsvp" role="dialog" aria-modal="true" aria-labelledby="rsvp-t">
	<div class="sheet__grab" aria-hidden="true"></div>
	<div class="sheet__head">
		<a class="cbtn cbtn--sm" href="#" data-close aria-label="Close"><?= icon('close') ?></a>
		<h2 id="rsvp-t">Your RSVP</h2><span></span>
	</div>
	<form class="form" method="post" action="<?= e(App::url('/w/' . $slug . '/rsvp')) ?>" enctype="multipart/form-data" data-rsvp-form>
		<?= Guard::field() ?>
		<input type="hidden" name="party" id="r-party" value="<?= $key === 'classic' && $isFree ? 1 : 2 ?>">
		<div class="radios" role="radiogroup" aria-label="Are you coming?">
			<label><input type="radio" name="coming" value="yes" checked>Coming</label>
			<label><input type="radio" name="coming" value="maybe">Not sure</label>
			<label><input type="radio" name="coming" value="no">Can&rsquo;t make it</label>
		</div>
		<div class="counter counter--sheet" data-counter data-min="1" data-max="<?= (int) ($dz['rsvp_max'] ?? 10) ?>" data-value="<?= $key === 'classic' && $isFree ? 1 : 2 ?>" data-input="#r-party">
			<button class="cbtn" type="button" data-dec aria-label="One fewer"><?= icon('minus') ?></button>
			<div class="counter__mid"><?= dots($key === 'classic' && $isFree ? '1' : '2', 'dotnum--md', true) ?><span class="counter__unit" data-unit="Guest|Guests"><?= $key === 'classic' && $isFree ? 'Guest' : 'Guests' ?></span></div>
			<button class="cbtn" type="button" data-inc aria-label="One more"><?= icon('plus') ?></button>
		</div>
		<label class="field"><span>Your name</span><input class="input" name="name" required autocomplete="name" maxlength="160"></label>
		<label class="field" data-rsvp-going><span>Your email, where we will send your access code</span><input class="input" name="email" type="email" required autocomplete="email" inputmode="email" maxlength="190"></label>
		<div class="face" data-face data-rsvp-going>
			<p class="face__k" id="face-k">A photo of your face</p>
			<div class="face__view" aria-hidden="true">
				<video class="face__cam" playsinline muted hidden></video>
				<img class="face__img" alt="" hidden>
				<span class="face__ph"><?= icon('user') ?></span>
			</div>
			<div class="face__acts" role="group" aria-labelledby="face-k">
				<button class="pill pill--sm pill--glass" type="button" data-face-cam><?= icon('camera') ?>Take a selfie</button>
				<label class="pill pill--sm pill--glass face__up"><?= icon('image') ?>Upload a photo<input class="sr" type="file" name="face" accept="image/jpeg,image/png,image/webp" data-face-file></label>
			</div>
			<button class="pill pill--sm" type="button" data-face-snap hidden>Take the photo</button>
			<p class="help center" data-face-say>It is checked against your code at the entrance.</p>
		</div>
		<label class="field"><span>Phone, so they can reach you (optional)</span><input class="input" name="phone" inputmode="tel" autocomplete="tel" maxlength="40"></label>
		<label class="field"><span>A word for them (optional)</span><input class="input" name="note" placeholder="Congratulations!" maxlength="1000"></label>
		<button class="pill pill--block" type="submit">Send RSVP</button>
		<p class="after-pill">You do not need an account. <?= e($names) ?> approve every RSVP, and then we email you your access code.</p>
	</form>
</div>

<?php if ($vendors): ?>
<div class="sheet" id="vreview" role="dialog" aria-modal="true" aria-labelledby="vreview-t">
	<div class="sheet__grab" aria-hidden="true"></div>
	<div class="sheet__head">
		<a class="cbtn cbtn--sm" href="#" data-close aria-label="Close"><?= icon('close') ?></a>
		<h2 id="vreview-t" data-vreview-title>Rate a vendor</h2><span></span>
	</div>
	<form class="form" method="post" action="<?= e(App::url('/w/' . $slug . '/review')) ?>">
		<?= Guard::field() ?>
		<input type="hidden" name="vendor_id" value="<?= (int) $vendors[0]['id'] ?>" data-vreview-id>
		<fieldset class="star-pick center-pick" aria-label="Your rating">
			<?php for ($i = 5; $i >= 1; $i--): ?><input type="radio" id="vs<?= $i ?>" name="stars" value="<?= $i ?>"<?= $i === 5 ? ' checked' : '' ?>><label for="vs<?= $i ?>" title="<?= $i ?> star<?= $i > 1 ? 's' : '' ?>">★</label><?php endfor; ?>
		</fieldset>
		<label class="field"><span>Your name</span><input class="input" name="name" required maxlength="160" autocomplete="name"></label>
		<label class="field"><span>How did they do?</span><textarea class="input" name="body" rows="3" required minlength="10" maxlength="2000" placeholder="The jollof was the talk of the night, and everyone was served on time."></textarea></label>
		<button class="pill pill--block" type="submit">Post my review</button>
		<p class="after-pill">It appears on their profile as a review from a guest at <?= e($names) ?>&rsquo;s wedding.</p>
	</form>
</div>
<?php endif; ?>

<div class="sheet" id="give" role="dialog" aria-modal="true" aria-labelledby="give-t">
	<div class="sheet__grab" aria-hidden="true"></div>
	<div class="sheet__head">
		<a class="cbtn cbtn--sm" href="#" data-close aria-label="Close"><?= icon('close') ?></a>
		<h2 id="give-t" data-give-title>A gift</h2><span></span>
	</div>
	<div class="counter counter--sheet" data-counter data-min="<?= $curMin ?>" data-max="<?= $curMin * 2000 ?>" data-step="<?= $curMin ?>" data-value="<?= $curStart ?>" data-comma data-input="#g-amount">
		<button class="cbtn" type="button" data-dec aria-label="Less"><?= icon('minus') ?></button>
		<div class="counter__mid"><?= dots(number_format($curStart), 'dotnum--md', true) ?><span class="counter__unit"><?= e($curName) ?></span></div>
		<button class="cbtn" type="button" data-inc aria-label="More"><?= icon('plus') ?></button>
	</div>
	<input type="hidden" id="g-amount" value="<?= $curStart ?>">
	<?php if ((string) $w['va_number'] !== '' && Bachs::on()): ?>
		<form class="form give" data-give-form action="<?= e(App::url('/w/' . $slug . '/give')) ?>">
			<?= Guard::field() ?><input type="hidden" name="kind" value="gift"><input type="hidden" name="gift_id" value="">
			<div data-step="1">
				<label class="field"><span>Your name (it shows on the page)</span><input class="input" name="name" required maxlength="160" autocomplete="name"></label>
				<label class="field"><span>A note (optional)</span><input class="input" name="message" maxlength="500"></label>
				<button class="pill pill--block" type="submit">Get the account details</button>
				<p class="after-pill">You pay by bank transfer, from any Nigerian bank app.</p>
			</div>
			<div data-step="2" hidden>
				<h3 class="give__k give__h" tabindex="-1" data-focus-step="2">Transfer exactly</h3>
				<div class="give__row"><p class="give__amt" data-g="amount-html"></p><button class="pill pill--sm pill--glass give__copy" type="button" data-g-copy="amount" aria-label="Copy the amount" data-copied="Amount copied"><?= icon('copy') ?>Copy</button></div>
				<p class="give__hint"><?= icon('info') ?><span>Include the <b data-g="kobo"></b> kobo. That is how we know this transfer is yours.</span></p>
				<dl class="give__acct">
					<div class="give__row"><div><dt class="give__k">Account number</dt><dd class="give__num" data-g="number"></dd></div><button class="pill pill--sm pill--glass give__copy" type="button" data-g-copy="number" aria-label="Copy the account number" data-copied="Account number copied"><?= icon('copy') ?>Copy</button></div>
					<div><dt class="give__k">Bank</dt><dd data-g="bank"></dd></div>
					<div><dt class="give__k">Account name</dt><dd data-g="name"></dd></div>
				</dl>
				<p class="give__hint give__hint--soft">If your bank asks for a description, write <b data-g="code"></b>.</p>
				<p class="give__wait" role="status" aria-live="polite"><span class="give__dot" aria-hidden="true"></span><span data-g="wait">Waiting for your transfer. Keep this page open.</span></p>
				<button class="linkish give__again" type="button" data-give-again hidden>Start again</button>
			</div>
			<div data-step="3" hidden class="give__done">
				<p class="give__big" tabindex="-1" data-focus-step="3">Received!</p>
				<p data-g="done"></p>
				<button class="pill pill--block" type="button" data-close>Done</button>
			</div>
		</form>
	<?php elseif ($mine): ?>
		<p class="note"><?= icon('info') ?><span>Get your account number in <a class="linkish" href="<?= e(App::url('/account/money#bank')) ?>">Money</a> so that guests can send gifts and spray you by bank transfer.</span></p>
	<?php else: ?>
		<p class="note"><?= icon('info') ?><span>Bank transfers for <?= e($names) ?> will be switched on soon.</span></p>
	<?php endif; ?>
</div>

<script>
	document.addEventListener('click', function (e) {
		var b = e.target.closest('[data-give]'); if (!b) { return; }
		var t = document.querySelector('[data-give-title]'); if (t) { t.textContent = b.getAttribute('data-give') === 'Spray' ? 'Spray the couple' : b.getAttribute('data-give'); }
		var f = document.querySelector('[data-give-form]'); if (f) { f.kind.value = b.getAttribute('data-give') === 'Spray' ? 'spray' : 'gift'; f.gift_id.value = b.getAttribute('data-gift-id') || ''; }
	});
</script>
