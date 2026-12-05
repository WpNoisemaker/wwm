<?php /** The owner edits one person's sign-in. @var array $u @var array $weds */ ?>
<?= View::partial('hq/_head', ['h' => 'Edit sign-in', 'sub' => (string) ($u['name'] ?: $u['email']), 'now' => 'people']) ?>
	<div class="narrow gap-t-sm">
		<form method="post" class="form glass glass--tight" autocomplete="off">
			<?= Guard::field() ?>
			<label class="field"><span>Name</span><input class="input" name="name" value="<?= e((string) $u['name']) ?>" maxlength="120"></label>
			<label class="field"><span>Sign-in email</span><input class="input" name="email" type="email" required value="<?= e((string) $u['email']) ?>" maxlength="190"></label>
			<label class="field"><span>New password</span><input class="input" name="pw" type="password" minlength="10" autocomplete="new-password" placeholder="Leave blank to keep the current one"></label>
			<p class="help">At least 10 characters. They are signed out on their other devices when you change it. Tell them the new password yourself; we do not email it.</p>
			<button class="pill pill--block" type="submit">Save</button>
			<p class="help">Role: <?= e((string) $u['role']) ?><?php foreach ($weds as $w): ?> &middot; <a class="linkish" href="<?= e(App::url('/hq/manage/' . (int) $w['id'])) ?>">Manage their page</a><?php endforeach; ?></p>
		</form>
		<p class="center gap-t-sm"><a class="linkish" href="<?= e(App::url('/hq/people')) ?>">Back to People</a></p>
	</div>
</div>
