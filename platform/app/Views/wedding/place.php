<?php
/**
 * A country's own wedding listing: /weddings/uk, /weddings/ghana and the rest. Its own headline,
 * its own numbers, its cities and plans, the pages, the vendors who work there, then the other
 * countries.
 *
 * @var string $place @var string $country @var string $in @var string $line @var array $rows
 * @var int $total @var int $all @var int $pages @var int $page @var array $f @var array $cities
 * @var array $plans @var int $soon @var string $cur @var array $others @var array $vendors
 */
$base = App::url('/weddings/' . $place);
$q = static function (array $over) use ($f, $base): string {
	$all = array_filter(array_merge(['q' => $f['q'], 'plan' => $f['plan'], 'city' => $f['city'], 'sort' => $f['sort'] === 'trending' ? '' : $f['sort']], $over), static fn ($v) => $v !== '' && $v !== null);
	return $base . ($all ? '?' . http_build_query($all) : '');
};
$filtered = $f['q'] !== '' || $f['plan'] !== '' || $f['city'] !== '';
?>
<div class="page wrap place">
	<header class="page-head">
		<span class="eyebrow">African weddings in <?= e($in) ?></span>
		<h1>Weddings in <?= e($in) ?></h1>
		<p class="lede"><?= e($line) ?></p>
	</header>

	<section class="stats stats--place" aria-label="<?= e('Weddings in ' . $in . ' today') ?>">
		<div class="tile"><?= dots((string) $all, 'dotnum--md') ?><span class="k">Wedding page<?= $all === 1 ? '' : 's' ?></span></div>
		<div class="tile"><?= dots((string) count($cities), 'dotnum--md') ?><span class="k">Cit<?= count($cities) === 1 ? 'y' : 'ies' ?></span></div>
		<div class="tile"><?= dots((string) $soon, 'dotnum--md') ?><span class="k">In the next 90 days</span></div>
		<div class="tile"><span class="place__cur"><?= e(trim(cur_sign($cur))) ?></span><span class="k">Gifts in <?= e(Fx::many($cur)) ?></span></div>
	</section>

	<?= View::partial('partials/filters', [
		'action' => $base, 'search' => ['q', $f['q'], 'A couple, a city or a hashtag in ' . $in], 'clear' => $base,
		'selects' => array_values(array_filter([
			['sort', 'Sort', array_map(null, Wedding::SORTS) ? array_combine(array_map(fn ($k) => $k === 'trending' ? '' : $k, array_keys(Wedding::SORTS)), array_values(Wedding::SORTS)) : [], $f['sort'] === 'trending' ? '' : $f['sort'], null],
			$all > 0 ? ['plan', 'Plan', array_combine(array_keys(array_filter($plans)), array_map(fn ($pk) => Site::tier($pk) . ' (' . (int) $plans[$pk] . ')', array_keys(array_filter($plans)))), $f['plan'], 'All plans'] : null,
			count($cities) > 1 ? ['city', 'City', array_combine(array_column($cities, 'city'), array_map(fn ($c) => $c['city'] . ' (' . (int) $c['n'] . ')', $cities)), $f['city'], 'Any city'] : null,
		]))]) ?>

	<?php if (!$rows): ?>
		<div class="glass glass--plain empty gap-t">
			<span class="cbtn"><?= icon('heart') ?></span>
			<?php if ($filtered): ?>
				<p>Nothing in <?= e($in) ?> matches that yet. Try a different spelling, or clear the filters.</p>
				<a class="pill pill--glass" href="<?= e($base) ?>">Every page in <?= e($in) ?></a>
			<?php else: ?>
				<p>There are no public wedding pages in <?= e($in) ?> yet. Getting married there? Yours can be the first, with gifts in <?= e(Fx::many($cur)) ?>.</p>
				<a class="pill" href="<?= e(App::url('/join')) ?>">Create your page</a>
			<?php endif; ?>
		</div>
	<?php else: ?>
		<p class="center sub gap-t"><?= e(number_format($total)) ?><?= $f['plan'] !== '' ? ' ' . e(Site::tier($f['plan'])) : '' ?> page<?= $total === 1 ? '' : 's' ?><?= $f['city'] !== '' ? ' in ' . e($f['city']) : '' ?></p>
		<?php $ranks = Wedding::ranks($country); ?>
		<div class="cards gap-t-sm">
			<?php foreach ($rows as $ci => $w): ?>
				<?php if ($ci === 6): ?><?= Promo::html('cards', 2) ?><?php endif; ?>
				<?= wedding_card($w, trim(Wedding::short($w) . ' · ' . implode(' & ', Wedding::cities($w)), ' ·'), Site::tier((string) $w['plan']), '', $ranks[(int) $w['id']] ?? 0) ?>
			<?php endforeach; ?>
		</div>
		<?= pager($page, $pages, ['q' => $f['q'], 'plan' => $f['plan'], 'city' => $f['city'], 'sort' => $f['sort'] === 'trending' ? '' : $f['sort']]) ?>
	<?php endif; ?>
</div>

<?php if ($vendors): ?>
<section class="sec wrap">
	<div class="split split--list">
		<div class="sec-head sec-head--side reveal">
			<span class="eyebrow">Booked by couples in <?= e($in) ?></span>
			<h2>Vendors who work here</h2>
			<p>They are reviewed by the couples who booked them.</p>
			<a class="pill pill--glass pill--sm" href="<?= e(App::url('/vendors')) ?>">Every vendor <?= icon('arrow') ?></a>
		</div>
		<div class="rows reveal">
			<?php foreach ($vendors as $v): ?>
				<a class="row-item" href="<?= e(App::url('/vendors/' . $v['slug'])) ?>">
					<?= sq((string) $v['logo'], '', 'row-item__pic') ?>
					<span><span class="row-item__t"><?= e($v['name']) ?><?php if ((int) $v['verified']): ?> <span class="badge"><?= icon('check') ?>Verified</span><?php endif; ?></span><span class="row-item__s"><?= e($v['category'] . ' · ' . $v['city']) ?></span></span>
					<span class="row-item__end"><?= (float) $v['rating'] > 0 ? e(number_format((float) $v['rating'], 1)) : '' ?><span class="sub"><?= e(plural((int) $v['reviews'], 'review', 'reviews')) ?></span></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<section class="sec wrap">
	<div class="glass place__cta reveal">
		<div>
			<span class="eyebrow">Getting married in <?= e($in) ?>?</span>
			<h2>Your page, your currency</h2>
			<p class="sub">Your page handles RSVPs, the programme, a registry and gifts in <?= e(Fx::many($cur)) ?>, and family back home can give and watch from anywhere.</p>
		</div>
		<a class="pill" href="<?= e(App::url('/join')) ?>">Create your page</a>
	</div>
</section>

<?php if ($others): ?>
<section class="sec wrap">
	<div class="sec-head reveal"><span class="eyebrow">Wherever the family is</span><h2>More countries</h2></div>
	<div class="mosaic world reveal">
		<?php foreach ($others as $slug => $o): ?>
			<a class="tile world__i" href="<?= e(App::url('/weddings/' . $slug)) ?>"><span class="k"><?= (int) $o['n'] ?> page<?= (int) $o['n'] === 1 ? '' : 's' ?></span><span class="v"><?= e(ucfirst(preg_replace('/^the /', '', $o['name']))) ?></span></a>
		<?php endforeach; ?>
		<a class="tile world__i" href="<?= e(App::url('/weddings')) ?>"><span class="k">Every page</span><span class="v">Everywhere</span></a>
	</div>
</section>
<?php endif; ?>
