<?php
/**
 * HQ: manage counsellors and therapists.
 *
 * @var array $rows
 */
?>
<?= View::partial('hq/_head', ['h' => 'Counsellors & therapists', 'now' => 'counsellors', 'sub' => 'Who shows on /counselling']) ?>

	<p class="help">These people are seeded in the database with their own login accounts. Rate is in NGN per hour. Edit their profiles here; to change their password, they should use the forgot-password flow.</p>

	<div class="rows gap-t">
		<?php foreach ($rows as $c): ?>
		<div class="glass glass--plain glass--tight hq-team-member" id="c<?= (int) $c['id'] ?>">
			<div class="hq-team-member__top">
				<div>
					<p class="row-item__t"><?= e($c['name']) ?> <span class="badge"><?= e($c['type'] === 'therapist' ? 'Therapist' : 'Counsellor') ?></span><?php if (!$c['available']): ?> <span class="badge badge--warn">Unavailable</span><?php endif; ?></p>
					<p class="row-item__s"><?= e($c['title'] ?: 'No title') ?> · <?= Counsellor::formatRate($c) ?></p>
				</div>
			</div>
			<details class="form gap-t-sm">
				<summary>Edit</summary>
				<form method="post" action="<?= e(App::url('/hq/counsellors/' . (int) $c['id'])) ?>" class="gap-t-sm">
					<?= Guard::field() ?>
					<div class="form-row">
						<label class="label" for="c<?= (int) $c['id'] ?>-name">Name</label>
						<input class="input" id="c<?= (int) $c['id'] ?>-name" type="text" name="name" value="<?= e($c['name']) ?>" required>
					</div>
					<div class="form-row">
						<label class="label" for="c<?= (int) $c['id'] ?>-title">Title / credentials</label>
						<input class="input" id="c<?= (int) $c['id'] ?>-title" type="text" name="title" value="<?= e($c['title']) ?>">
					</div>
					<div class="form-row">
						<label class="label" for="c<?= (int) $c['id'] ?>-bio">Bio</label>
						<textarea class="input" id="c<?= (int) $c['id'] ?>-bio" name="bio" rows="4"><?= e($c['bio']) ?></textarea>
					</div>
					<div class="form-row">
						<label class="label" for="c<?= (int) $c['id'] ?>-rate">Hourly rate (NGN)</label>
						<input class="input" id="c<?= (int) $c['id'] ?>-rate" type="number" name="rate" value="<?= (int) $c['rate'] ?>" min="0" step="500">
					</div>
					<div class="form-row">
						<label class="label" for="c<?= (int) $c['id'] ?>-spec">Specialisms</label>
						<input class="input" id="c<?= (int) $c['id'] ?>-spec" type="text" name="specialisms" value="<?= e($c['specialisms']) ?>" placeholder="e.g. Pre-marital, communication, grief">
					</div>
					<div class="form-row form-row--check">
						<label><input type="checkbox" name="available" value="1"<?= $c['available'] ? ' checked' : '' ?>> Accepting bookings</label>
					</div>
					<div class="form-actions">
						<button class="pill" type="submit">Save</button>
					</div>
				</form>
			</details>
		</div>
		<?php endforeach; ?>
	</div>
</div>
