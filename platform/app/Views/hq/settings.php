<?= View::partial('hq/_head', ['h' => 'Settings', 'sub' => 'These control the pricing page and the fee on every gift', 'now' => 'settings']) ?>
	<div class="split-2">
		<form method="post" class="form glass glass--plain glass--tight acct-card" enctype="multipart/form-data">
			<?= Guard::field() ?>
			<h2 class="h3">Plans</h2>
			<div class="form-grid form-grid--2">
				<label class="field"><span>Pro price</span><input class="input" name="pro_price" type="number" min="0" inputmode="numeric" value="<?= e($v['pro_price']) ?>"></label>
				<label class="field"><span>Premium price</span><input class="input" name="premium_price" type="number" min="0" inputmode="numeric" value="<?= e($v['premium_price']) ?>"></label>
				<label class="field"><span>Premium seller, per month (own colours, font and logo on invoices). 0 = ask us on WhatsApp</span><input class="input" name="seller_premium_price" type="number" min="0" inputmode="numeric" value="<?= e(Site::setting('seller_premium_price', '0')) ?>"></label>
			</div>
			<label class="field"><span>Service fee on cash gifts (%)</span><input class="input" name="fee_gift" type="number" min="0" max="20" step="0.1" value="<?= e($v['fee_gift']) ?>"></label>
			<p class="help">This applies to Free and Pro pages. Premium pages and above pay none.</p>
			<h2 class="h3 gap-t-sm">Add-on prices</h2>
			<p class="help">Free pages can buy these one at a time. Guest uploads must cost more than Pro. Music, livestream and voice notes together must cost more than Premium. If a price breaks that rule, nothing is saved.</p>
			<div class="form-grid form-grid--2">
				<?php foreach (Addon::FEATURES as $k => $f): ?>
					<label class="field"><span><?= e($f[0]) ?> (NGN)</span><input class="input" name="addon_<?= e($k) ?>" type="number" min="0" inputmode="numeric" value="<?= e((string) Addon::price($k)) ?>"></label>
				<?php endforeach; ?>
			</div>
			<h2 class="h3 gap-t-sm">Exchange rates</h2>
			<p class="help">Enter the naira value of one unit of each currency. Visitors abroad see plan prices converted at these rates on the pricing page.</p>
			<div class="form-grid form-grid--2">
				<?php foreach ($fx as $k => $rate): if ($k === 'NGN') { continue; } ?>
					<label class="field"><span><?= e(trim(cur_sign($k))) ?> <?= e(Fx::NAMES[$k]) ?></span><input class="input" name="fx[<?= e($k) ?>]" inputmode="decimal" value="<?= e(rtrim(rtrim(number_format((float) $rate, 2, '.', ''), '0'), '.')) ?>"></label>
				<?php endforeach; ?>
			</div>
			<h2 class="h3 gap-t-sm">Contact</h2>
			<label class="field"><span>Contact email</span><input class="input" name="email" type="email" value="<?= e($v['email']) ?>"></label>
			<label class="field"><span>WhatsApp number</span><input class="input" name="whatsapp" value="<?= e($v['whatsapp']) ?>" placeholder="2348000000000"></label>
			<p class="help">This is used only for the High Society quote link. It does not switch on WhatsApp notifications; those stay off until a provider is configured.</p>
			<h2 class="h3 gap-t-sm">Email confirmation</h2>
			<label class="check"><span>Ask new sign-ups to confirm their email</span><input type="checkbox" name="email_verify" value="1" <?= $verify['on'] ? 'checked' : '' ?>></label>
			<p class="help">This stays off until you turn it on. When it is on, anyone who signs up from then on must follow a link before making their page public or asking for a payout. Existing accounts are never asked.<?php if ($verify['on'] && $verify['since'] !== ''): ?> It has been on since <?= e(date('j M Y, g:ia', (int) strtotime($verify['since']))) ?>.<?php endif; ?></p>
			<h2 class="h3 gap-t-sm">Designs page: private link</h2>
			<p class="help">The page with every design is hidden. Nothing on the site links to it and search engines skip it. Share this link with a client when you want them to see it.</p>
			<?php $dl = App::url('/templates?k=' . Site::designsKey()); ?>
			<div class="door__row"><input class="input" value="<?= e($dl) ?>" readonly aria-label="Private link to the designs page"><button class="pill pill--sm pill--glass" type="button" data-copy="<?= e($dl) ?>" data-copied="Link copied"><?= icon('copy') ?>Copy</button></div>
			<label class="check"><span>Make a new link (the old one stops working)</span><input type="checkbox" name="designs_new" value="1"></label>
			<h2 class="h3 gap-t-sm">Spraying: the ₦1,000 notes</h2>
			<p class="help">When a guest's spray lands, notes fly across their screen. Upload clear photos of a real ₦1,000 note, front and back, cropped to the edges of the note. Until you do, a plain drawn note is used.</p>
			<?php foreach (['front' => 'Front of the note', 'back' => 'Back of the note'] as $side => $label): $cur = Site::setting('spray_note_' . $side, ''); ?>
				<div class="spray-set">
					<?php if ($cur !== ''): ?><img src="<?= e(img_url($cur)) ?>" alt="<?= e($label) ?>" width="120" height="62"><?php endif; ?>
					<label class="field"><span><?= e($label) ?><?= $cur !== '' ? ' · saved; choose a file to replace it' : '' ?></span><input class="input" type="file" name="spray_<?= $side ?>" accept="image/jpeg,image/png,image/webp"></label>
					<?php if ($cur !== ''): ?><label class="check"><span>Remove this photo</span><input type="checkbox" name="spray_<?= $side ?>_off" value="1"></label><?php endif; ?>
				</div>
			<?php endforeach; ?>
			<h2 class="h3 gap-t-sm">Bachs: bank transfers</h2>
			<p class="help">Each couple gets their own account number for gifts and spraying. Guests transfer money to it, and the page shows each payment the moment it lands. <?= Bachs::on() ? '<b>Connected' . (str_starts_with(Bachs::key(), 'sk_live_') ? ' (live)' : ' (sandbox)') . '.</b>' : '<b>Not connected.</b>' ?></p>
			<label class="field"><span>Secret key (sk_sandbox_… or sk_live_…)<?= Bachs::on() ? ' · saved; type to replace' : '' ?></span><input class="input" name="bachs_key" type="password" autocomplete="new-password"></label>
			<label class="field"><span>Webhook signing secret (whsec_…)<?= Site::setting('bachs_whsec') !== '' ? ' · saved; type to replace' : '' ?></span><input class="input" name="bachs_whsec" type="password" autocomplete="new-password"></label>
			<label class="field"><span>Connected-account header</span><select class="input" name="bachs_acct_header"><?php foreach (['X-Connected-Account-ID', 'X-Account-Id'] as $hh): ?><option<?= Site::setting('bachs_acct_header', 'X-Connected-Account-ID') === $hh ? ' selected' : '' ?>><?= $hh ?></option><?php endforeach; ?></select></label>
			<p class="help">In Bachs, add a webhook for <b>collection.succeeded</b> that points to <code><?= e(App::url('/webhooks/bachs')) ?></code>. Card payments stay off for now.</p>
			<h2 class="h3 gap-t-sm">Ads</h2>
			<p class="help">Turn ads on or off, choose where they show and change every ad in <a class="linkish" href="<?= e(App::url('/hq/ads')) ?>">Ads</a>.</p>
			<button class="pill pill--block" type="submit">Save</button>
		</form>
		<aside class="acct-list">
			<form method="post" action="<?= e(App::url('/hq/test-mail')) ?>" class="form glass glass--plain glass--tight">
				<?= Guard::field() ?>
				<h2 class="h3">Check that email works</h2>
				<p class="help">This sends a test email to <?= e((string) Auth::user()['email']) ?>. If it does not arrive, leave email confirmation off.</p>
				<button class="pill pill--glass pill--block" type="submit">Send me a test email</button>
				<a class="pill pill--glass pill--block" href="<?= e(App::url('/hq/emails')) ?>"><?= icon('mail') ?>See what our emails look like</a>
			</form>
			<div class="form glass glass--plain glass--tight" id="drive">
				<div class="row row--between"><h2 class="h3">Google Drive for guest photos</h2><?php if (Drive::connected()): ?><span class="badge badge--solid"><?= icon('check') ?>Connected</span><?php endif; ?></div>
				<?php $dc = Drive::counts(); ?>
				<?php if (Drive::connected()): ?>
					<p class="help">Connected as <b><?= e(Site::setting('drive_email', 'your Google account')) ?></b>. Each wedding's guest photos are saved, full size, to that wedding's own folder; assign the folders in <a class="linkish" href="<?= e(App::url('/hq/weddings')) ?>">Weddings</a>.</p>
					<p class="help"><?= (int) $dc['sent'] ?> sent · <?= (int) $dc['waiting'] ?> waiting<?= $dc['failed'] ? ' · ' . (int) $dc['failed'] . ' could not be sent' : '' ?></p>
					<form method="post" action="<?= e(App::url('/hq/drive')) ?>" class="form-actions"><?= Guard::field() ?><button class="pill pill--sm" type="submit" name="do" value="sync">Send waiting photos now</button><button class="pill pill--sm pill--glass" type="submit" name="do" value="disconnect" data-confirm="Disconnect Google Drive? New photos will wait on the server until you connect it again.">Disconnect</button></form>
				<?php else: ?>
					<p class="help">Guests' photos are kept on the server until Google Drive is connected<?= $dc['waiting'] ? ' (' . (int) $dc['waiting'] . ' waiting now)' : '' ?>.</p>
				<?php endif; ?>
				<details class="faq__q"<?= Drive::configured() ? '' : ' open' ?>>
					<summary><span><?= Drive::configured() ? 'Google keys and options' : 'Set it up' ?></span><i class="faq__i" aria-hidden="true"></i></summary>
					<form method="post" action="<?= e(App::url('/hq/drive')) ?>" class="form">
						<?= Guard::field() ?><input type="hidden" name="do" value="keys">
						<p class="help">In Google Cloud Console, create a project, turn on the Google Drive API, and create an OAuth client of type <b>Web application</b> with this redirect address:</p>
						<p><code class="code-line"><?= e(Drive::redirect()) ?></code> <button class="pill pill--sm pill--glass" type="button" data-copy="<?= e(Drive::redirect()) ?>">Copy</button></p>
						<label class="field"><span>Client ID</span><input class="input" name="client_id" value="<?= e(Site::setting('drive_client_id')) ?>" autocomplete="off"></label>
						<label class="field"><span>Client secret<?= Site::setting('drive_client_secret') !== '' ? ' (saved; type to replace)' : '' ?></span><input class="input" name="client_secret" type="password" autocomplete="new-password"></label>
						<label class="field"><span>Parent folder for new wedding folders (optional)</span><input class="input" name="parent" value="<?= e(Site::setting('drive_parent')) ?>" placeholder="Paste a Drive folder link"></label>
						<label class="check"><span>Let the platform use folders I make myself in Drive (asks Google for full Drive access)</span><input type="checkbox" name="full" value="1"<?= Drive::full() ? ' checked' : '' ?>></label>
						<p class="help">If this is left off, the platform only touches the folders it creates for each wedding, and Google does not need to review the app.</p>
						<button class="pill pill--block" type="submit">Save</button>
					</form>
				</details>
				<?php if (Drive::configured()): ?><a class="pill pill--block<?= Drive::connected() ? ' pill--glass' : '' ?>" href="<?= e(App::url('/hq/drive/connect')) ?>" data-no-prefetch><?= Drive::connected() ? 'Reconnect Google Drive' : 'Connect Google Drive' ?></a><?php endif; ?>
			</div>
			<div class="form glass glass--plain glass--tight" id="packs">
				<h2 class="h3">From the old site</h2>
				<?php foreach (Pack::ALL as $pk => $pn): $here = Pack::present($pk); ?>
					<div class="row-item row-item--plain">
						<span><span class="row-item__t"><?= e($pn) ?></span><span class="row-item__s"><?= $here ? e(Pack::ABOUT[$pk][1] ?? 'On this site') : 'Not added yet' ?></span></span>
						<?php if ($here): ?><a class="pill pill--sm pill--glass" href="<?= e(App::url($pk === 'market' ? '/market' : '/w/' . $pk)) ?>">Open</a>
						<?php elseif (Auth::is('owner')): ?><form method="post" action="<?= e(App::url('/hq/packs/' . $pk)) ?>"><?= Guard::field() ?><button class="pill pill--sm" type="submit">Restore</button></form><?php endif; ?>
					</div>
				<?php endforeach; ?>
				<p class="help">Restoring adds each page, seller and account exactly as the old site had them. It never overwrites anything that is already here.</p>
			</div>
			<div class="form glass glass--plain glass--tight">
				<h2 class="h3">Demo content</h2>
				<?php if ($demo['present']): ?>
					<p class="help">Installed: <?= (int) ($demo['counts']['weddings'] ?? 0) ?> wedding pages, <?= (int) ($demo['counts']['guests'] ?? 0) ?> guests, <?= (int) ($demo['counts']['vendors'] ?? 0) ?> vendors, <?= (int) ($demo['counts']['listings'] ?? 0) ?> listings, <?= (int) ($demo['counts']['talks'] ?? 0) ?> community posts and <?= (int) ($demo['counts']['users'] ?? 0) ?> accounts.</p>
					<p class="note note--bad"><?= icon('lock') ?><span>The demo accounts share the published password <b><?= e($demo['password']) ?></b>. Remove the demo before you launch.</span></p>
					<div class="rows">
						<?php foreach ($demo['logins'] as $l): ?><div class="row-item row-item--plain"><span><span class="row-item__t"><?= e($l['email']) ?></span><span class="row-item__s"><?= e($l['who']) ?></span></span></div><?php endforeach; ?>
					</div>
					<?php if (Auth::is('owner')): ?>
						<form method="post" action="<?= e(App::url('/hq/demo/remove')) ?>" data-confirm="Delete all the demo content? This removes the demo pages, vendors, listings, community posts and every demo account. Nothing real is touched."><?= Guard::field() ?><button class="pill pill--danger pill--block" type="submit">Remove all demo content</button></form>
					<?php endif; ?>
				<?php else: ?>
					<p class="help">There is no demo content on this site. Adding it gives you a wedding page for every design and plan, vendors, listings, the community and accounts to sign in with.</p>
					<?php if (Auth::is('owner')): ?><form method="post" action="<?= e(App::url('/hq/demo/add')) ?>"><?= Guard::field() ?><button class="pill pill--glass pill--block" type="submit">Add demo content</button></form><?php endif; ?>
				<?php endif; ?>
			</div>
			<?php $cfOn = Cloudflare::configured(); $cfChk = Cloudflare::last('check'); $cfPurge = Cloudflare::last('purge'); $cfTok = Cloudflare::hint('cf_token'); $cfSec = Cloudflare::hint('cf_turnstile_secret'); ?>
			<div class="form glass glass--plain glass--tight" id="cloudflare">
				<div class="row row--between"><h2 class="h3">Cloudflare</h2><?php if ($cfOn && !empty($cfChk['ok'])): ?><span class="badge badge--solid"><?= icon('check') ?>Connected</span><?php endif; ?></div>
				<p class="help">If the site runs through Cloudflare, connect it here. You can then empty Cloudflare's cache from HQ, and the site can see each visitor's real address.</p>
				<?php if ($cfOn): ?>
					<p class="help"><?php if ($cfChk): ?>Last checked <?= e(date('j M Y, g:ia', (int) strtotime((string) ($cfChk['at'] ?? '')))) ?>: <?= e((string) ($cfChk['msg'] ?? '')) ?><?php else: ?>Not checked yet. Test the connection to make sure Cloudflare accepts the token.<?php endif; ?></p>
					<?php if ($cfPurge): ?><p class="help">Last purge <?= e(date('j M Y, g:ia', (int) strtotime((string) ($cfPurge['at'] ?? '')))) ?>, <?= ($cfPurge['how'] ?? '') === 'upload' ? 'automatic after a new upload' : 'from HQ' ?>: <?= !empty($cfPurge['ok']) ? 'done.' : e((string) ($cfPurge['msg'] ?? '')) ?></p><?php endif; ?>
					<div class="form-actions">
						<form method="post" action="<?= e(App::url('/hq/cloudflare')) ?>"><?= Guard::field() ?><input type="hidden" name="do" value="test"><button class="pill pill--sm pill--glass" type="submit">Test connection</button></form>
						<form method="post" action="<?= e(App::url('/hq/cloudflare')) ?>" data-confirm="Empty Cloudflare's whole cache? Pages and photos may load a little slower for a few minutes while it fills again."><?= Guard::field() ?><input type="hidden" name="do" value="purge"><button class="pill pill--sm" type="submit">Purge everything</button></form>
					</div>
					<p class="help">Both also clear the page cache here.</p>
				<?php endif; ?>
				<details class="faq__q"<?= $cfOn ? '' : ' open' ?>>
					<summary><span><?= $cfOn ? 'Cloudflare keys and options' : 'Set it up' ?></span><i class="faq__i" aria-hidden="true"></i></summary>
					<form method="post" action="<?= e(App::url('/hq/cloudflare')) ?>" class="form">
						<?= Guard::field() ?><input type="hidden" name="do" value="keys">
						<label class="field"><span>Zone ID</span><input class="input" name="zone" value="<?= e(Cloudflare::zone()) ?>" maxlength="32" autocomplete="off" spellcheck="false"></label>
						<div class="help">In Cloudflare, open your site. The Zone ID is on the right of its Overview page, under API.</div>
						<label class="field"><span>API token<?= $cfTok !== '' ? ' · saved ' . e($cfTok) . '; type to replace' : '' ?></span><input class="input" name="token" type="password" autocomplete="new-password" spellcheck="false"></label>
						<div class="help">In Cloudflare, go to My Profile, API Tokens, Create Token, then Create Custom Token. Give it two permissions, Zone · Zone · Read and Zone · Cache Purge · Purge, and choose this site under Zone Resources. Cloudflare shows the token only once, so paste it here straight away.</div>
						<?php if ($cfTok !== ''): ?><label class="check"><span>Remove the saved token</span><input type="checkbox" name="token_off" value="1"></label><?php endif; ?>
						<label class="field"><span>Account email (optional)</span><input class="input" name="email" type="email" value="<?= e(Site::setting('cf_email')) ?>" autocomplete="off"></label>
						<div class="help">Leave this empty when you use an API token. It is only needed if you paste your Global API Key instead, which is not advised: that key can change everything in your Cloudflare account.</div>
						<label class="check"><span>Trust CF-Connecting-IP for visitor IPs</span><input type="checkbox" name="trust_ip" value="1"<?= Cloudflare::trustIp() ? ' checked' : '' ?>></label>
						<div class="help">Turn this on only when every visitor reaches the site through Cloudflare (the orange cloud is on for this domain in Cloudflare's DNS). Sign-in limits then count each visitor's own address, not Cloudflare's. The header is only believed on requests that really come from Cloudflare.</div>
						<label class="check"><span>Auto-purge Cloudflare cache when a new version is deployed</span><input type="checkbox" name="auto_purge" value="1"<?= Cloudflare::autoPurge() ? ' checked' : '' ?>></label>
						<div class="help">From the next upload of the site, Cloudflare's cache is emptied once, the first time any page loads. This upload is version <?= e(App::version()) ?>.</div>
						<h3 class="h3 gap-t-sm">Turnstile (optional)</h3>
						<div class="help">Turnstile is Cloudflare's free check that a visitor is a person, used instead of a puzzle. The keys are only kept for now: no form uses Turnstile yet.</div>
						<label class="field"><span>Turnstile site key</span><input class="input" name="ts_site" value="<?= e(Cloudflare::turnstileSiteKey()) ?>" autocomplete="off" spellcheck="false"></label>
						<div class="help">In Cloudflare, open Turnstile, add a widget for this domain and copy its site key here. The site key is public.</div>
						<label class="field"><span>Turnstile secret key<?= $cfSec !== '' ? ' · saved ' . e($cfSec) . '; type to replace' : '' ?></span><input class="input" name="ts_secret" type="password" autocomplete="new-password" spellcheck="false"></label>
						<div class="help">Shown next to the site key in Cloudflare. Keep it private: it is never shown here again.</div>
						<?php if ($cfSec !== ''): ?><label class="check"><span>Remove the saved secret key</span><input type="checkbox" name="ts_secret_off" value="1"></label><?php endif; ?>
						<button class="pill pill--block" type="submit">Save</button>
					</form>
				</details>
			</div>
			<div class="glass glass--plain glass--tight acct-card">
				<h2 class="h3">Speed</h2>
				<p class="help">Visitors who are not signed in see saved copies of the public pages for five minutes. Changes made in HQ and new community posts clear them at once. Clear them by hand after anything else you want to show straight away.</p>
				<form method="post" action="<?= e(App::url('/hq/cache/clear')) ?>"><?= Guard::field() ?><button class="pill pill--block" type="submit">Clear the page cache</button></form>
				<p class="help gap-t-sm">Photos are resized and saved as WebP when they are uploaded. Run this once to make the smaller copies for photos uploaded before that.</p>
				<form method="post" action="<?= e(App::url('/hq/photos/optimise')) ?>"><?= Guard::field() ?><button class="pill pill--glass pill--block" type="submit">Optimise existing photos</button></form>
			</div>
		</aside>
	</div>
</div>
