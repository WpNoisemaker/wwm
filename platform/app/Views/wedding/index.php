<?php
/** The wedding directory: search, a row of sorts and styles, the cities, then the pages. */
$q = static function (array $over) use ($f): string {
	$all = array_filter(array_merge(['q' => $f['q'], 'plan' => $f['plan'], 'country' => $f['country'], 'city' => $f['city'], 'style' => $f['style'], 'sort' => $f['sort'] === 'trending' ? null : $f['sort']], $over), static fn ($v) => $v !== '' && $v !== null);
	return App::url('/weddings') . ($all ? '?' . http_build_query($all) : '');
};
?>
<div class="page wrap">
	<header class="page-head">
		<span class="eyebrow"><?= t('weddings.eyebrow.real-pages-real-guests', 'Browse wedding pages') ?></span>
		<h1><?= $f['q'] !== '' ? 'Weddings matching “' . e($f['q']) . '”' : 'Wedding pages' ?></h1>
		<p class="lede"><?= e(number_format($total)) ?><?= $f['plan'] !== '' ? ' ' . e(Site::tier($f['plan'])) : '' ?> page<?= $total === 1 ? '' : 's' ?><?= $f['city'] !== '' ? ' in ' . e($f['city']) : ($f['country'] !== '' ? ' in ' . e($f['country']) : '') ?><?= $f['style'] !== '' ? ' · ' . e($f['style']) : '' ?></p>
	</header>

	<form class="explore-filter" method="get" action="<?= e(App::url('/weddings')) ?>" role="search" aria-label="Find wedding pages">
		<div class="searchbox narrow">
			<?= icon('search') ?>
			<input class="input" type="search" name="q" value="<?= e($f['q']) ?>" placeholder="A couple, a city or a hashtag" aria-label="Search weddings">
		</div>
		<div class="fbar">
			<label class="fsel"><span>Sort</span>
				<select name="sort" data-autosubmit>
					<?php foreach (Wedding::SORTS as $k => $label): ?><option value="<?= $k === 'trending' ? '' : e($k) ?>"<?= $f['sort'] === $k ? ' selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
				</select>
			</label>
			<label class="fsel"><span>Plan</span>
				<select name="plan" data-autosubmit>
					<option value="">All plans</option>
					<?php foreach ($plans as $pk => $pn): if (!$pn) { continue; } ?><option value="<?= e($pk) ?>"<?= $f['plan'] === $pk ? ' selected' : '' ?>><?= e(Site::tier($pk)) ?> (<?= (int) $pn ?>)</option><?php endforeach; ?>
				</select>
			</label>
			<?php if ($styles): ?>
			<label class="fsel"><span>Style</span>
				<select name="style" data-autosubmit>
					<option value="">Any style</option>
					<?php foreach ($styles as $st): ?><option value="<?= e($st) ?>"<?= $f['style'] === $st ? ' selected' : '' ?>><?= e($st) ?></option><?php endforeach; ?>
				</select>
			</label>
			<?php endif; ?>
			<?php if (count($countries) > 1 || $f['country'] !== ''): ?>
			<label class="fsel"><span>Country</span>
				<select name="country" data-autosubmit data-clears="city">
					<option value="">Everywhere</option>
					<?php foreach ($countries as $c): ?><option value="<?= e($c['country']) ?>"<?= $f['country'] === $c['country'] ? ' selected' : '' ?>><?= e($c['country']) ?><?= isset($c['n']) ? ' (' . (int) $c['n'] . ')' : '' ?></option><?php endforeach; ?>
				</select>
			</label>
			<?php endif; ?>
			<?php if ($cities || $f['city'] !== ''): ?>
			<label class="fsel"><span>City</span>
				<select name="city" data-autosubmit>
					<option value="">Any city</option>
					<?php foreach ($cities as $c): ?><option value="<?= e($c['city']) ?>"<?= $f['city'] === $c['city'] ? ' selected' : '' ?>><?= e($c['city']) ?> (<?= (int) $c['n'] ?>)</option><?php endforeach; ?>
					<?php if ($f['city'] !== '' && !in_array($f['city'], array_column($cities, 'city'), true)): ?><option value="<?= e($f['city']) ?>" selected><?= e($f['city']) ?></option><?php endif; ?>
				</select>
			</label>
			<?php endif; ?>
			<noscript><button class="pill pill--sm" type="submit">Show</button></noscript>
		</div>
		<?php
		$on = array_filter(['plan' => $f['plan'] !== '' ? Site::tier($f['plan']) : '', 'style' => $f['style'], 'country' => $f['country'], 'city' => $f['city'], 'q' => $f['q'] !== '' ? '“' . $f['q'] . '”' : '']);
		if ($on): ?>
		<p class="fchips">
			<?php foreach ($on as $k => $label): ?><a class="chip chip--x" href="<?= e($q([$k => null, 'page' => null] + ($k === 'country' ? ['city' => null] : []))) ?>" aria-label="Remove <?= e($label) ?>"><?= e($label) ?><span aria-hidden="true">&times;</span></a><?php endforeach; ?>
			<a class="fchips__clear" href="<?= e(App::url('/weddings')) ?>">Clear all</a>
		</p>
		<?php endif; ?>
	</form>

	<?php if (!$rows): ?>
		<div class="glass glass--plain empty gap-t">
			<span class="cbtn"><?= icon('search') ?></span>
			<p><?= t('weddings.text.nothing-matches-that-yet-try', 'Nothing matches that yet. Try a different spelling, or clear the filters.') ?></p>
			<a class="pill pill--glass" href="<?= e(App::url('/weddings')) ?>"><?= t('weddings.button.show-every-page', 'Show every page') ?></a>
		</div>
	<?php else: ?>
		<?php $ranks = Wedding::ranks(); ?>
		<div class="cards gap-t">
			<?php foreach ($rows as $ci => $w): ?>
				<?php if ($ci === 6): ?><?= Promo::html('cards', 2) ?><?php endif; ?>
				<?= wedding_card($w, trim(Wedding::short($w) . ' · ' . Wedding::place($w), ' ·'), Site::tier((string) $w['plan']), '', $ranks[(int) $w['id']] ?? 0) ?>
			<?php endforeach; ?>
		</div>
		<?= pager($page, $pages, ['q' => $f['q'], 'plan' => $f['plan'], 'country' => $f['country'], 'city' => $f['city'], 'style' => $f['style'], 'sort' => $f['sort'] === 'trending' ? '' : $f['sort']]) ?>
	<?php endif; ?>
</div>
<?php if ($page === 1 && $f['q'] === '' && $f['city'] === '' && $f['country'] === ''): ?>
<?= View::partial('partials/near', ['eyebrow' => 'Near you', 'heading' => 'Weddings in your city']) ?>
<?php endif; ?>
