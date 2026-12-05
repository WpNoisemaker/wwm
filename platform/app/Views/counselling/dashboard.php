<?php
/**
 * A counsellor or therapist's private booking dashboard.
 *
 * @var array $c @var array $rows
 */
$status = ['pending' => 'Pending', 'confirmed' => 'Confirmed', 'cancelled' => 'Cancelled', 'done' => 'Done'];
?>
<div class="page wrap">
	<header class="page-head"><span class="eyebrow">My bookings</span><h1><?= e($c['name']) ?></h1></header>

	<?= flashes() ?>

	<?php if (!$rows): ?>
		<div class="glass glass--plain glass--tight gap-t">
			<p class="help">No booking requests yet. When a client submits a request, it will appear here.</p>
		</div>
	<?php else: ?>
	<div class="rows gap-t">
		<?php foreach ($rows as $bk): ?>
		<div class="glass glass--plain glass--tight row-item row-item--block">
			<div>
				<p class="row-item__t"><?= e($bk['client_name'] ?: 'Anonymous') ?></p>
				<p class="row-item__s"><?= e($bk['client_email']) ?><?= $bk['client_phone'] ? ' · ' . e($bk['client_phone']) : '' ?></p>
				<?php if ($bk['preferred_time']): ?><p class="row-item__s">Preferred time: <?= e($bk['preferred_time']) ?></p><?php endif; ?>
				<?php if ($bk['notes']): ?><p class="help"><?= nl2br(e($bk['notes'])) ?></p><?php endif; ?>
			</div>
			<div class="row-item__end">
				<span class="badge<?= $bk['status'] === 'confirmed' ? ' badge--ok' : ($bk['status'] === 'cancelled' ? ' badge--warn' : '') ?>"><?= e($status[$bk['status']] ?? $bk['status']) ?></span>
				<span class="sub"><?= e(ago((string) $bk['created_at'])) ?></span>
			</div>
		</div>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>
</div>
