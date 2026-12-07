<?php
/**
 * The quiz editor: a column for each partner. Each question has up to four answers and a tick on
 * the right one. Empty rows are ignored, so the couple can fill in as many as they like. Each quiz
 * can carry a cash reward for the top scorer and a closing time; once closed, the couple announce
 * the winner with a screenshot of the transfer.
 *
 * @var array $w @var array $quizzes @var array $players @var array $meta @var array $tops
 */
$names = ['a' => (string) $w['partner_a'], 'b' => (string) $w['partner_b']];
$sign  = trim(cur_sign((string) $w['currency']));
?>
<?= View::partial('account/_head', ['h' => 'Who knows you best?', 'w' => $w, 'sub' => 'A quiz about each of you', 'now' => 'quiz']) ?>
	<?php if (!Wedding::has($w, 'squad')): ?>
		<p class="note"><?= icon('lock') ?><span>The quiz shows on your page from the Pro plan upwards. Write it now and it will appear when you upgrade. </span><?= up_tag('pro', 'The quiz') ?></p>
	<?php endif; ?>
	<p class="help qe-intro">Ask what family and friends should know about each of you: a nickname, a favourite food, a hometown, a fear, a football club. Leave how you met out of it; this is about who knows each of you best. Guests pick the person they know, answer the questions and land on that person&rsquo;s leaderboard.</p>
	<form method="post" class="qe-form">
		<?= Guard::field() ?>
		<div class="qe-cols">
			<?php foreach ($names as $side => $nm): $rows = $quizzes[$side]; $show = max(5, count($rows) + 1); $m = $meta[$side]; ?>
				<div class="form glass glass--plain glass--tight acct-card">
					<div class="row row--between"><h2 class="h3">About <?= e($nm) ?></h2><span class="sub"><?= (int) $players[$side] ?> played</span></div>
					<div class="qe-reward">
						<label class="field"><span>Cash reward for the top scorer</span>
							<span class="qe-cur"><span class="qe-cur__s" aria-hidden="true"><?= e($sign) ?></span><input class="input" name="meta[<?= $side ?>][prize]" inputmode="numeric" pattern="[0-9][0-9, ]*" maxlength="15" value="<?= $m['prize'] > 0 ? e(number_format($m['prize'])) : '' ?>" placeholder="100,000" aria-label="<?= e('Cash reward for the top scorer of ' . $nm . '’s quiz, in ' . $w['currency']) ?>"></span>
						</label>
						<label class="field"><span>Closes on</span><input class="input" type="datetime-local" name="meta[<?= $side ?>][closes]" value="<?= e($m['closes'] !== '' ? str_replace(' ', 'T', $m['closes']) : '') ?>"></label>
					</div>
					<p class="help">Both are optional. Guests see the reward and the closing time above the quiz. Once it closes, nobody can play and you can announce the winner.</p>
					<?php for ($i = 0; $i < min(Quiz::MAX_QUESTIONS, $show); $i++):
						$r = $rows[$i] ?? null;
						$hint = str_replace('{name}', $nm, Quiz::PROMPTS[$i % count(Quiz::PROMPTS)]); ?>
						<fieldset class="qe">
							<legend class="sub">Question <?= $i + 1 ?></legend>
							<input class="input" name="<?= $side ?>[<?= $i ?>][q]" value="<?= e($r[0] ?? '') ?>" placeholder="<?= e($hint) ?>" aria-label="<?= e('Question ' . ($i + 1) . ' about ' . $nm) ?>" maxlength="160">
							<div class="qe__opts">
								<?php for ($o = 0; $o < 4; $o++): $right = $r ? (int) $r[2] === $o : $o === 0; ?>
									<label class="qe__o">
										<input type="radio" name="<?= $side ?>[<?= $i ?>][r]" value="<?= $o ?>"<?= $right ? ' checked' : '' ?> aria-label="<?= e('Answer ' . ($o + 1) . ' is right') ?>">
										<input class="input" name="<?= $side ?>[<?= $i ?>][o][<?= $o ?>]" value="<?= e($r[1][$o] ?? '') ?>" placeholder="<?= $o === 0 ? 'The right answer' : 'Another answer' ?>" aria-label="<?= e('Answer ' . ($o + 1)) ?>" maxlength="80">
									</label>
								<?php endfor; ?>
							</div>
						</fieldset>
					<?php endfor; ?>
					<p class="help">Tick the right answer. Two answers are enough, but four are more fun. You can add up to <?= Quiz::MAX_QUESTIONS ?> questions. Guests see the answers in the order you write them, so vary where the right one goes.</p>
					<?php if ((int) $players[$side] > 0): ?>
						<label class="check"><span>Start <?= e($nm) ?>&rsquo;s leaderboard again</span><input type="checkbox" name="restart[<?= $side ?>]" value="1"></label>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
		<div class="form-actions gap-t-sm"><button class="pill" type="submit">Save both quizzes</button><a class="pill pill--glass" href="<?= e(App::url('/w/' . $w['slug'] . '#quiz')) ?>">See it on your page</a></div>
	</form>

	<?php $live = array_filter($names, static fn ($s) => !empty($quizzes[$s]), ARRAY_FILTER_USE_KEY); if ($live): ?>
	<section class="qe-end">
		<h2 class="h3">Close and announce</h2>
		<p class="help qe-intro">The winner is whoever is top of the leaderboard when the quiz closes. On a tie, the one who played first wins. Close the quiz, send the reward, then announce the winner with a screenshot of the transfer.</p>
		<div class="qe-cols">
			<?php foreach ($live as $side => $nm): $m = $meta[$side]; $shut = Quiz::shut($m); $top = $tops[$side]; $win = $m['winner']; ?>
				<div class="glass glass--plain glass--tight acct-card">
					<div class="row row--between">
						<h3 class="h3"><?= e($nm) ?>&rsquo;s quiz</h3>
						<span class="badge<?= $shut ? '' : ' badge--solid' ?>"><?= $win ? 'Winner announced' : ($shut ? 'Closed' : 'Open') ?></span>
					</div>
					<?php if ($win): ?>
						<div class="qe-win">
							<?php if (!empty($win['proof'])): ?><a class="qe-win__proof" href="<?= e(App::url('assets/' . (string) $win['proof'])) ?>" target="_blank" rel="noopener"><?= photo((string) $win['proof'], 'Screenshot of the transfer', false, '120px') ?></a><?php endif; ?>
							<div>
								<p class="qe-win__name"><?= icon('s-crown') ?><?= e((string) $win['name']) ?></p>
								<p class="sub"><?= (int) $win['score'] ?> of <?= (int) $win['total'] ?><?= $m['prize'] > 0 ? ' · won ' . money(number_format($m['prize']), (string) $w['currency']) : '' ?></p>
								<?php if (trim((string) ($win['note'] ?? '')) !== ''): ?><p class="sub">&ldquo;<?= e((string) $win['note']) ?>&rdquo;</p><?php endif; ?>
							</div>
						</div>
						<div class="form-actions">
							<a class="pill pill--glass pill--sm" href="<?= e(App::url('/w/' . $w['slug'] . '#quiz')) ?>">See it on your page</a>
							<form method="post"><?= Guard::field() ?><input type="hidden" name="do" value="unannounce"><input type="hidden" name="side" value="<?= $side ?>"><button class="pill pill--glass pill--sm" type="submit">Take the announcement down</button></form>
						</div>
					<?php else: ?>
						<p class="qe-top"><?php if ($top): ?><span class="qe-top__k"><?= $shut ? 'The winner' : 'Top right now' ?></span><span class="qe-top__v"><?= e((string) $top['name']) ?>, <?= (int) $top['score'] ?> of <?= (int) $top['total'] ?></span><?php else: ?><span class="qe-top__k">Nobody has played yet</span><?php endif; ?></p>
						<?php if (!$shut): ?>
							<p class="help"><?= $m['closes'] !== '' ? 'Closes by itself on ' . e(Quiz::at($m['closes'])) . '. You can close it sooner.' : 'Open, with no closing time. Close it when you are ready to pick the winner.' ?></p>
							<form method="post"><?= Guard::field() ?><input type="hidden" name="do" value="close"><input type="hidden" name="side" value="<?= $side ?>"><button class="pill pill--glass pill--sm" type="submit">Close this quiz now</button></form>
						<?php else: ?>
							<?php if ($top): ?>
								<form method="post" class="qe-announce" enctype="multipart/form-data">
									<?= Guard::field() ?><input type="hidden" name="do" value="announce"><input type="hidden" name="side" value="<?= $side ?>">
									<label class="photo-pick"><input type="file" name="proof" accept="image/jpeg,image/png,image/webp" required data-photo-input><?= icon('camera') ?><span data-photo-name>Add a screenshot of the transfer</span></label>
									<label class="field"><span>A short note (optional)</span><input class="input" name="note" maxlength="200" placeholder="Congratulations, and thank you for playing."></label>
									<button class="pill" type="submit">Announce <?= e((string) $top['name']) ?> as the winner</button>
								</form>
							<?php endif; ?>
							<form method="post"><?= Guard::field() ?><input type="hidden" name="do" value="open"><input type="hidden" name="side" value="<?= $side ?>"><button class="pill pill--glass pill--sm" type="submit">Reopen the quiz</button></form>
						<?php endif; ?>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</section>
	<?php endif; ?>
</div>
