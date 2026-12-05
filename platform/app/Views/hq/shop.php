<?php
/**
 * HQ: manage Love Shop products.
 *
 * @var array $rows  All shop_products rows.
 */
?>
<?= View::partial('hq/_head', ['h' => 'Love Shop', 'now' => 'shop', 'sub' => 'Products shown at /shop']) ?>

	<p class="help">Add and edit the products in the Love Shop. Each product has a WhatsApp order link that is pre-filled with the product name and price.</p>

	<?php if (!empty($rows)): ?>
	<div class="rows gap-t" id="shop-products">
		<?php foreach ($rows as $p): ?>
		<div class="glass glass--plain glass--tight hq-team-member" id="p<?= (int) $p['id'] ?>">
			<div class="hq-team-member__top">
				<div class="hq-team-member__photo">
					<?php if ($p['photo']): ?>
					<img src="<?= e(App::url('/assets/' . $p['photo'])) ?>" alt="" width="56" height="56" style="border-radius:var(--r);object-fit:cover">
					<?php else: ?>
					<div class="hq-team-member__photo-empty"><?= icon('heart') ?></div>
					<?php endif; ?>
				</div>
				<div>
					<p class="row-item__t">
						<?= e($p['name']) ?>
						<?php if ($p['badge']): ?><span class="badge"><?= e($p['badge']) ?></span><?php endif; ?>
						<?php if (!$p['active']): ?><span class="badge badge--warn">Hidden</span><?php endif; ?>
					</p>
					<p class="row-item__s"><?= e($p['category'] ?: 'Uncategorised') ?> · <?= Fx::show($p['price'], Fx::pick()) ?> · Sort: <?= (int) $p['sort_order'] ?></p>
				</div>
			</div>
			<details class="form gap-t-sm">
				<summary>Edit</summary>
				<form method="post" action="<?= e(App::url('/hq/shop/' . (int) $p['id'])) ?>" enctype="multipart/form-data" class="gap-t-sm">
					<?= Guard::field() ?>
					<div class="form-row">
						<label class="label" for="p<?= (int) $p['id'] ?>-name">Name</label>
						<input class="input" id="p<?= (int) $p['id'] ?>-name" type="text" name="name" value="<?= e($p['name']) ?>" required>
					</div>
					<div class="form-row">
						<label class="label" for="p<?= (int) $p['id'] ?>-slug">Slug</label>
						<input class="input" id="p<?= (int) $p['id'] ?>-slug" type="text" name="slug" value="<?= e($p['slug']) ?>">
					</div>
					<div class="form-row">
						<label class="label" for="p<?= (int) $p['id'] ?>-cat">Category</label>
						<input class="input" id="p<?= (int) $p['id'] ?>-cat" type="text" name="category" value="<?= e($p['category']) ?>" placeholder="e.g. Memories, Keepsakes, Art">
					</div>
					<div class="form-row">
						<label class="label" for="p<?= (int) $p['id'] ?>-price">Price (NGN)</label>
						<input class="input" id="p<?= (int) $p['id'] ?>-price" type="number" name="price" value="<?= (int) $p['price'] ?>" min="0" step="500">
					</div>
					<div class="form-row">
						<label class="label" for="p<?= (int) $p['id'] ?>-badge">Badge label</label>
						<input class="input" id="p<?= (int) $p['id'] ?>-badge" type="text" name="badge" value="<?= e($p['badge']) ?>" placeholder="e.g. Best seller, New">
					</div>
					<div class="form-row">
						<label class="label" for="p<?= (int) $p['id'] ?>-sort">Sort order</label>
						<input class="input" id="p<?= (int) $p['id'] ?>-sort" type="number" name="sort_order" value="<?= (int) $p['sort_order'] ?>" min="0">
					</div>
					<div class="form-row">
						<label class="label" for="p<?= (int) $p['id'] ?>-desc">Short description</label>
						<textarea class="input" id="p<?= (int) $p['id'] ?>-desc" name="description" rows="2"><?= e($p['description']) ?></textarea>
					</div>
					<div class="form-row">
						<label class="label" for="p<?= (int) $p['id'] ?>-detail">Full product detail</label>
						<textarea class="input" id="p<?= (int) $p['id'] ?>-detail" name="detail" rows="5"><?= e($p['detail']) ?></textarea>
					</div>
					<div class="form-row">
						<label class="label" for="p<?= (int) $p['id'] ?>-wa">WhatsApp order message</label>
						<textarea class="input" id="p<?= (int) $p['id'] ?>-wa" name="whatsapp_text" rows="3"><?= e($p['whatsapp_text']) ?></textarea>
						<p class="help">Pre-filled text that opens in WhatsApp when a customer taps Order. Leave blank to use the default.</p>
					</div>
					<div class="form-row">
						<label class="label" for="p<?= (int) $p['id'] ?>-photo">Photo</label>
						<input class="input" id="p<?= (int) $p['id'] ?>-photo" type="file" name="photo" accept="image/*">
						<?php if ($p['photo']): ?><p class="help">Current: <?= e(basename($p['photo'])) ?></p><?php endif; ?>
					</div>
					<div class="form-row form-row--check">
						<label><input type="checkbox" name="active" value="1"<?= $p['active'] ? ' checked' : '' ?>> Visible in the shop</label>
					</div>
					<div class="form-actions">
						<button class="pill" type="submit">Save changes</button>
						<button class="pill pill--danger" type="submit" name="do" value="delete" onclick="return confirm('Remove <?= e(addslashes($p['name'])) ?> from the shop?')">Delete</button>
					</div>
				</form>
			</details>
		</div>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>

	<div class="glass glass--plain gap-t">
		<h2 class="hq-section-title">Add a product</h2>
		<form method="post" action="<?= e(App::url('/hq/shop')) ?>" enctype="multipart/form-data" class="form">
			<?= Guard::field() ?>
			<div class="form-row">
				<label class="label" for="new-name">Name <span class="req">*</span></label>
				<input class="input" id="new-name" type="text" name="name" required placeholder="e.g. Personalised Vow Book">
			</div>
			<div class="form-row">
				<label class="label" for="new-cat">Category</label>
				<input class="input" id="new-cat" type="text" name="category" placeholder="e.g. Keepsakes">
			</div>
			<div class="form-row">
				<label class="label" for="new-price">Price (NGN)</label>
				<input class="input" id="new-price" type="number" name="price" value="0" min="0" step="500">
			</div>
			<div class="form-row">
				<label class="label" for="new-badge">Badge label</label>
				<input class="input" id="new-badge" type="text" name="badge" placeholder="e.g. Best seller">
			</div>
			<div class="form-row">
				<label class="label" for="new-sort">Sort order</label>
				<input class="input" id="new-sort" type="number" name="sort_order" value="0" min="0">
			</div>
			<div class="form-row">
				<label class="label" for="new-desc">Short description</label>
				<textarea class="input" id="new-desc" name="description" rows="2" placeholder="One or two sentences shown on the shop listing."></textarea>
			</div>
			<div class="form-row">
				<label class="label" for="new-detail">Full product detail</label>
				<textarea class="input" id="new-detail" name="detail" rows="5" placeholder="Shown on the product page. Materials, dimensions, delivery info, etc."></textarea>
			</div>
			<div class="form-row">
				<label class="label" for="new-wa">WhatsApp order message</label>
				<textarea class="input" id="new-wa" name="whatsapp_text" rows="3" placeholder="Hi, I would like to order…"></textarea>
			</div>
			<div class="form-row">
				<label class="label" for="new-photo">Photo</label>
				<input class="input" id="new-photo" type="file" name="photo" accept="image/*">
			</div>
			<div class="form-row form-row--check">
				<label><input type="checkbox" name="active" value="1" checked> Visible in the shop immediately</label>
			</div>
			<div class="form-actions">
				<button class="pill" type="submit">Add to Love Shop</button>
			</div>
		</form>
	</div>
</div>
