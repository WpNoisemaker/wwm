<?php
/**
 * HQ: manage the public team page.
 *
 * @var array $rows
 */
?>
<?= View::partial('hq/_head', ['h' => 'Team page', 'now' => 'team', 'sub' => 'Who shows on /about/team']) ?>

	<details class="glass glass--plain glass--tight gap-b" id="add-member">
		<summary><strong>Add a team member</strong></summary>
		<form method="post" action="<?= e(App::url('/hq/team/new')) ?>" class="form gap-t-sm">
			<?= Guard::field() ?>
			<div class="form-row">
				<label class="label" for="nm-name">Name <span class="req">required</span></label>
				<input class="input" id="nm-name" type="text" name="name" required>
			</div>
			<div class="form-row">
				<label class="label" for="nm-title">Job title</label>
				<input class="input" id="nm-title" type="text" name="title">
			</div>
			<div class="form-row">
				<label class="label" for="nm-bio">Bio</label>
				<textarea class="input" id="nm-bio" name="bio" rows="3"></textarea>
			</div>
			<div class="form-row">
				<label class="label" for="nm-order">Sort order <span class="label__opt">(lower = earlier)</span></label>
				<input class="input" id="nm-order" type="number" name="sort_order" value="0" min="0">
			</div>
			<div class="form-row form-row--check">
				<label><input type="checkbox" name="active" value="1" checked> Show on the team page</label>
			</div>
			<div class="form-actions">
				<button class="pill" type="submit">Add member</button>
			</div>
		</form>
	</details>

	<?php if (!$rows): ?>
		<p class="help">No team members yet. Add one above.</p>
	<?php else: ?>
	<div class="rows">
		<?php foreach ($rows as $m): ?>
		<div class="glass glass--plain glass--tight hq-team-member" id="m<?= (int) $m['id'] ?>">
			<div class="hq-team-member__top">
				<?php if ($m['photo']): ?>
					<div class="row-item__pic"><?= photo('team/' . basename((string) $m['photo']), e($m['name'])) ?></div>
				<?php else: ?>
					<div class="row-item__pic fill-art" aria-hidden="true"><?= e(SiteTeam::initials((string) $m['name'])) ?></div>
				<?php endif; ?>
				<div>
					<p class="row-item__t"><?= e($m['name']) ?><?php if (!$m['active']): ?> <span class="badge badge--warn">Hidden</span><?php endif; ?></p>
					<p class="row-item__s"><?= e($m['title'] ?: 'No title set') ?></p>
				</div>
			</div>

			<details class="form gap-t-sm">
				<summary>Edit</summary>
				<form method="post" action="<?= e(App::url('/hq/team/' . (int) $m['id'])) ?>" class="gap-t-sm">
					<?= Guard::field() ?>
					<div class="form-row">
						<label class="label" for="m<?= (int) $m['id'] ?>-name">Name</label>
						<input class="input" id="m<?= (int) $m['id'] ?>-name" type="text" name="name" value="<?= e($m['name']) ?>" required>
					</div>
					<div class="form-row">
						<label class="label" for="m<?= (int) $m['id'] ?>-title">Job title</label>
						<input class="input" id="m<?= (int) $m['id'] ?>-title" type="text" name="title" value="<?= e($m['title']) ?>">
					</div>
					<div class="form-row">
						<label class="label" for="m<?= (int) $m['id'] ?>-bio">Bio</label>
						<textarea class="input" id="m<?= (int) $m['id'] ?>-bio" name="bio" rows="3"><?= e($m['bio']) ?></textarea>
					</div>
					<div class="form-row">
						<label class="label" for="m<?= (int) $m['id'] ?>-order">Sort order</label>
						<input class="input" id="m<?= (int) $m['id'] ?>-order" type="number" name="sort_order" value="<?= (int) $m['sort_order'] ?>" min="0">
					</div>
					<div class="form-row form-row--check">
						<label><input type="checkbox" name="active" value="1"<?= $m['active'] ? ' checked' : '' ?>> Show on the team page</label>
					</div>
					<div class="form-actions">
						<button class="pill" type="submit">Save</button>
						<button class="pill pill--danger" type="submit" name="do" value="delete" data-confirm="Remove <?= e($m['name']) ?> from the team page?">Remove</button>
					</div>
				</form>
				<form method="post" action="<?= e(App::url('/hq/team/' . (int) $m['id'] . '/photo')) ?>" enctype="multipart/form-data" class="gap-t-sm">
					<?= Guard::field() ?>
					<div class="form-row">
						<label class="label" for="m<?= (int) $m['id'] ?>-photo">Replace photo</label>
						<input class="input" id="m<?= (int) $m['id'] ?>-photo" type="file" name="photo" accept="image/*">
					</div>
					<div class="form-actions">
						<button class="pill pill--glass" type="submit">Upload photo</button>
					</div>
				</form>
			</details>
		</div>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>
</div>
