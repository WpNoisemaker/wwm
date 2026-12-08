<?php
/**
 * One filter bar for every list: an optional search box and dropdowns that apply as soon as they change.
 * $action, $search = ['name','value','placeholder'] | null, $selects = [[name, label, [value => text], current, anyText]],
 * $keep = [name => value] for query parts the bar does not edit, $clear = url that resets everything.
 */
$keep = $keep ?? []; $search = $search ?? null; $active = array_filter(array_column($selects, 3));
?>
<form class="explore-filter" method="get" action="<?= e($action) ?>" role="search" aria-label="Filters">
	<?php if ($search): ?>
	<div class="searchbox narrow"><?= icon('search') ?><input class="input" type="search" name="<?= e($search[0]) ?>" value="<?= e((string) $search[1]) ?>" placeholder="<?= e($search[2]) ?>" aria-label="<?= e($search[2]) ?>"></div>
	<?php endif; ?>
	<?php foreach ($keep as $k => $v): if ((string) $v !== ''): ?><input type="hidden" name="<?= e($k) ?>" value="<?= e((string) $v) ?>"><?php endif; endforeach; ?>
	<div class="fbar">
		<?php foreach ($selects as [$name, $label, $opts, $cur, $any]): ?>
		<label class="fsel"><span><?= e($label) ?></span>
			<select name="<?= e($name) ?>" data-autosubmit>
				<?php if ($any !== null): ?><option value=""><?= e($any) ?></option><?php endif; ?>
				<?php foreach ($opts as $v => $t): ?><option value="<?= e((string) $v) ?>"<?= (string) $cur === (string) $v ? ' selected' : '' ?>><?= e((string) $t) ?></option><?php endforeach; ?>
			</select>
		</label>
		<?php endforeach; ?>
	</div>
	<noscript><button class="pill pill--sm" type="submit">Apply</button></noscript>
	<?php if ($active && !empty($clear)): ?><p class="fchips"><a class="chip" href="<?= e($clear) ?>">Clear all</a></p><?php endif; ?>
</form>
