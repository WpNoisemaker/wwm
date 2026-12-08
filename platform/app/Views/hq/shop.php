<?php
/**
 * HQ: manage Love Shop products.
 *
 * @var array $rows  All shop_products rows.
 * @var array $orders  The newest shop_orders rows. @var array $reviews  Every shop review, waiting ones first.
 * @var array $acct  The shop's Bachs account number. @var string $missing  What online payment still needs, or ''.
 */
$waiting = count(array_filter($reviews, static fn ($r) => !(int) $r['approved']));
$state = ['pending' => ['Waiting for transfer', ' badge--warn'], 'paid' => ['Paid', ' badge--solid'], 'expired' => ['Expired', ''], 'cancelled' => ['Cancelled', '']];
?>
<?= View::partial('hq/_head', ['h' => 'Love Shop', 'now' => 'shop', 'sub' => 'Products shown at /shop']) ?>

	<p class="help">Add and edit the products in the Love Shop. Customers can pay online (a bank transfer to the shop's Bachs account, confirmed automatically) or order on WhatsApp with a message pre-filled with the product, quantity, personalisation and price. Jump to <a class="linkish" href="#reviews">reviews<?= $waiting ? ' (' . $waiting . ' waiting)' : '' ?></a>, <a class="linkish" href="#orders">orders</a> or <a class="linkish" href="#payments">online payments</a>.</p>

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

	<section class="gap-t" id="reviews">
		<h2 class="h2">Reviews<?php if ($waiting): ?> <span class="badge badge--warn"><?= $waiting ?> waiting</span><?php endif; ?></h2>
		<p class="help">Reviews from signed-in customers wait here until you approve them. Those marked <b>Sample</b> came with the demo content: we wrote them to show the layout, they are not from customers, and they are deleted when the demo content is removed.</p>
		<?php if (!$reviews): ?>
			<p class="help gap-t-sm">No reviews yet.</p>
		<?php else: ?>
		<div class="acct-list gap-t-sm">
			<?php foreach ($reviews as $r): ?>
			<div class="glass glass--plain glass--tight acct-card">
				<div class="lock-row">
					<h3 class="h3"><?= e(ShopReview::who($r)) ?> <span class="stars" aria-label="<?= (int) $r['rating'] ?> out of 5"><?= ShopReview::stars((int) $r['rating']) ?></span></h3>
					<span>
						<?php if ((int) $r['sample']): ?><span class="badge">Sample</span><?php endif; ?>
						<span class="badge<?= (int) $r['approved'] ? '' : ' badge--warn' ?>"><?= (int) $r['approved'] ? 'Showing' : 'Waiting' ?></span>
					</span>
				</div>
				<p><?= nl2br(e((string) $r['body'])) ?></p>
				<p class="help">On <?= $r['product'] ? e((string) $r['product']) : 'the whole shop' ?> · <?= e(ago((string) $r['created_at'])) ?></p>
				<form method="post" action="<?= e(App::url('/hq/shop/reviews/' . (int) $r['id'])) ?>" class="form-actions">
					<?= Guard::field() ?>
					<?php if (!(int) $r['approved']): ?><button class="pill pill--sm" type="submit" name="do" value="approve"><?= icon('check') ?>Approve</button><?php endif; ?>
					<button class="pill pill--sm pill--glass" type="submit" name="do" value="delete" onclick="return confirm('Delete this review?')"><?= icon('trash') ?>Delete</button>
				</form>
			</div>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>
	</section>

	<section class="gap-t" id="orders">
		<h2 class="h2">Orders paid online</h2>
		<p class="help">Paid orders are confirmed by Bachs the moment the transfer lands, and the customer gets a thank-you email. If a transfer arrived but the order still says it is waiting (the customer left off the kobo, say), check the Bachs dashboard and mark it paid here.</p>
		<?php if (!$orders): ?>
			<p class="help gap-t-sm">No online orders yet.</p>
		<?php else: ?>
		<div class="acct-list gap-t-sm">
			<?php foreach ($orders as $o): [$label, $cls] = $state[$o['status']] ?? [ucfirst((string) $o['status']), '']; ?>
			<div class="glass glass--plain glass--tight acct-card">
				<div class="lock-row">
					<h3 class="h3"><?= e((string) $o['product']) ?><?= $o['product_id'] !== null ? ' × ' . (int) $o['qty'] : '' ?></h3>
					<span class="badge<?= $o['product_id'] === null ? ' badge--warn' : $cls ?>"><?= $o['product_id'] === null ? 'Check in Bachs' : e($label) ?></span>
				</div>
				<p><b><?= e(ShopOrder::amount((int) $o['amount_kobo'])) ?></b> · order <?= e((string) $o['code']) ?> · <?= e(ago((string) $o['created_at'])) ?><?= $o['paid_at'] ? ' · paid ' . e(date('j M, H:i', (int) strtotime((string) $o['paid_at']))) : '' ?></p>
				<?php if (trim((string) $o['options']) !== ''): ?><p class="help">Personalisation: <?= e((string) $o['options']) ?></p><?php endif; ?>
				<p class="help"><?= e((string) $o['name']) ?><?= $o['phone'] !== '' ? ' · ' . e((string) $o['phone']) : '' ?><?= $o['email'] !== '' ? ' · ' . e((string) $o['email']) : '' ?><?= $o['sender'] !== '' && strcasecmp((string) $o['sender'], (string) $o['name']) !== 0 ? ' · paid by ' . e((string) $o['sender']) : '' ?></p>
				<?php if ($o['address'] !== ''): ?><p class="help">Deliver to: <?= e((string) $o['address']) ?></p><?php endif; ?>
				<?php if ($o['product_id'] !== null && $o['status'] !== 'paid' && $o['status'] !== 'cancelled'): ?>
				<form method="post" action="<?= e(App::url('/hq/shop/orders/' . (int) $o['id'])) ?>" class="form-actions">
					<?= Guard::field() ?>
					<button class="pill pill--sm" type="submit" name="do" value="paid" onclick="return confirm('Mark order <?= e((string) $o['code']) ?> paid? Only do this when the money is in the bank.')">Mark paid</button>
					<button class="pill pill--sm pill--glass" type="submit" name="do" value="cancel">Cancel</button>
				</form>
				<?php endif; ?>
			</div>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>
	</section>

	<section class="glass glass--plain gap-t" id="payments">
		<h2 class="hq-section-title">Online payments</h2>
		<?php if ($missing !== ''): ?>
			<p class="note"><?= icon('info') ?><span><b>Online payment is off.</b> <?= e($missing) ?> Until then, customers who tap Pay online are told to order on WhatsApp instead.</span></p>
		<?php else: ?>
			<p class="note"><?= icon('check') ?><span>Customers can pay online. Money goes to <b><?= e($acct['number']) ?></b><?= $acct['bank'] !== '' ? ' at ' . e($acct['bank']) : '' ?> (<?= e($acct['name']) ?>).</span></p>
		<?php endif; ?>
		<p class="help">The shop uses the same Bachs connection as wedding gifts, with an account number of its own on the platform's Bachs account. Payments are confirmed by the Bachs webhook at <b><?= e(App::url('/webhooks/bachs')) ?></b>.</p>
		<?php if (Bachs::on()): ?>
		<form method="post" action="<?= e(App::url('/hq/shop/payments')) ?>" class="form-actions gap-t-sm">
			<?= Guard::field() ?>
			<button class="pill pill--sm" type="submit" name="do" value="bachs"<?= $acct['number'] !== '' ? ' onclick="return confirm(\'Replace the shop’s account number with a new one from Bachs?\')"' : '' ?>><?= icon('wallet') ?><?= $acct['number'] !== '' ? 'Get a new account number from Bachs' : 'Get the shop an account number from Bachs' ?></button>
		</form>
		<?php endif; ?>
		<details class="form gap-t-sm">
			<summary>Enter the account number yourself</summary>
			<form method="post" action="<?= e(App::url('/hq/shop/payments')) ?>" class="form gap-t-sm">
				<?= Guard::field() ?>
				<label class="field"><span>Account number (a Bachs virtual account; leave empty to switch online payment off)</span><input class="input" name="number" inputmode="numeric" maxlength="10" value="<?= e($acct['number']) ?>"></label>
				<label class="field"><span>Bank</span><input class="input" name="bank" maxlength="120" value="<?= e($acct['bank']) ?>"></label>
				<label class="field"><span>Account name</span><input class="input" name="name" maxlength="160" value="<?= e($acct['name']) ?>"></label>
				<div class="form-actions"><button class="pill pill--sm" type="submit">Save</button></div>
			</form>
		</details>
	</section>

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
