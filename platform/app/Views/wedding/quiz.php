<?php
/** The quiz block on a wedding page: one quiz per partner, a cash reward, a live leaderboard. */
?>
	<?php
	// Who knows them best: one quiz per partner, written by the couple, and a leaderboard for each.
	$qz = Wedding::has($w, 'squad') ? Quiz::forWedding($w) : ['a' => [], 'b' => []];
	$qSides = array_keys(array_filter($qz));
	$played = $_SESSION['quiz'][(int) $w['id']] ?? [];
	$qOn = isset($played['b']) && !isset($played['a']) && in_array('b', $qSides, true) ? 'b' : ($qSides[0] ?? 'a');
	$qMeta = Quiz::meta($w);
	$qCur = (string) $w['currency'];
	if ($qSides): ?>
	<section class="sec wrap" id="quiz">
		<div class="w-head reveal">
			<span class="eyebrow">Who knows them best?</span>
			<h2>The quiz</h2>
			<p class="sub">Pick the person you know. Answer questions about them that their family and friends should get right, and see where you land on their leaderboard.</p>
		</div>
		<?php if (count($qSides) > 1): ?>
			<div class="quiz-pick reveal" role="tablist" aria-label="Whose quiz">
				<?php foreach ($qSides as $sd): $nm = (string) ($sd === 'a' ? $w['partner_a'] : $w['partner_b']); ?>
					<button class="quiz-pick__b<?= $sd === $qOn ? ' is-on' : '' ?>" type="button" role="tab" aria-selected="<?= $sd === $qOn ? 'true' : 'false' ?>" aria-controls="quiz-<?= $sd ?>" data-quiz-pick="<?= $sd ?>">
						<span class="quiz-pick__i" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($nm, 0, 1))) ?></span>
						<span><span class="quiz-pick__k">I know</span><span class="quiz-pick__n"><?= e($nm) ?></span></span>
					</button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<div class="quiz-sides" data-quiz-sides>
		<?php foreach ($qSides as $sd):
			$nm = (string) ($sd === 'a' ? $w['partner_a'] : $w['partner_b']);
			$board = Quiz::board((int) $w['id'], $sd, 10);
			$players = Quiz::players((int) $w['id'], $sd);
			$me = $played[$sd] ?? null;
			$m = $qMeta[$sd];
			$shut = Quiz::shut($m);
			$win = $m['winner'];
			$prize = $m['prize'] > 0 ? money(number_format($m['prize']), $qCur) : ''; ?>
			<div class="quiz-side<?= $sd === $qOn ? ' is-on' : '' ?>" id="quiz-<?= $sd ?>" data-quiz-side="<?= $sd ?>" role="tabpanel">
				<?php if ($prize !== '' || $m['closes'] !== '' || $shut): ?>
					<div class="quiz-bar reveal">
						<?php if ($prize !== ''): ?>
							<p class="quiz-prize"><span class="quiz-prize__i"><?= icon('trophy') ?></span><span class="quiz-prize__t"><strong><?= $prize ?> cash reward</strong><span>for whoever tops <?= e($nm) ?>&rsquo;s leaderboard</span></span></p>
						<?php endif; ?>
						<?php if ($win): ?>
							<span class="quiz-when is-shut"><?= icon('check') ?><span>Winner announced</span></span>
						<?php elseif ($shut): ?>
							<span class="quiz-when is-shut" data-quiz-when><?= icon('lock') ?><span>Closed</span></span>
						<?php elseif ($m['closes'] !== ''): ?>
							<span class="quiz-when" data-quiz-when data-closes="<?= (int) strtotime($m['closes']) ?>"><?= icon('clock') ?><span>Closes in <b data-quiz-left><?= e(Quiz::left($m['closes'])) ?></b><span class="quiz-when__at"> &middot; <?= e(Quiz::at($m['closes'])) ?></span></span></span>
						<?php endif; ?>
					</div>
				<?php endif; ?>
				<?php if ($win): ?>
					<div class="glass quiz quiz-win reveal">
						<span class="eyebrow">The winner of <?= e($nm) ?>&rsquo;s quiz</span>
						<span class="quiz-win__crown" aria-hidden="true"><?= icon('s-crown') ?></span>
						<p class="quiz-win__name"><?= e((string) $win['name']) ?></p>
						<p class="quiz__score"><?= (int) $win['score'] ?> of <?= (int) $win['total'] ?>, top of the leaderboard</p>
						<?php if ($prize !== ''): ?><span class="quiz-win__prize">Won <?= $prize ?></span><?php endif; ?>
						<?php if (!empty($win['proof'])): ?>
							<a class="quiz-win__proof" href="<?= e(App::url('assets/' . (string) $win['proof'])) ?>" target="_blank" rel="noopener">
								<?= photo((string) $win['proof'], 'Screenshot of the transfer to ' . (string) $win['name'], false, '320px') ?>
								<span><?= icon('image') ?>The transfer. Tap to see it in full.</span>
							</a>
						<?php endif; ?>
						<?php if (trim((string) ($win['note'] ?? '')) !== ''): ?><p class="quiz-win__note">&ldquo;<?= e((string) $win['note']) ?>&rdquo;</p><?php endif; ?>
						<?php if (!empty($win['at'])): ?><p class="quiz-win__at">Announced <?= e(date('j M Y', (int) strtotime((string) $win['at']))) ?></p><?php endif; ?>
					</div>
				<?php elseif ($me): ?>
					<div class="glass quiz quiz--done reveal">
						<span class="eyebrow"><?= e($nm) ?>&rsquo;s quiz</span>
						<p class="quiz__big"><?= dots((string) $me['score'], 'dotnum--md') ?><span>of <?= (int) $me['total'] ?></span></p>
						<p class="quiz__score">You are number <?= (int) $me['rank'] ?> of <?= $players ?> on <?= e($nm) ?>&rsquo;s leaderboard.</p>
						<?php if ($shut): ?><p class="quiz__score">The quiz is closed.<?= $prize !== '' ? ' The winner will be announced here.' : '' ?></p><?php endif; ?>
						<?php foreach ($qSides as $other): if ($other !== $sd && empty($played[$other])): ?>
							<button class="pill pill--glass pill--sm" type="button" data-quiz-pick="<?= $other ?>">Now try <?= e((string) ($other === 'a' ? $w['partner_a'] : $w['partner_b'])) ?>&rsquo;s</button>
						<?php endif; endforeach; ?>
					</div>
				<?php elseif ($shut): ?>
					<div class="glass glass--plain quiz quiz--shut reveal">
						<span class="quiz-shut__i" aria-hidden="true"><?= icon('lock') ?></span>
						<p class="quiz-shut__t">This quiz is closed</p>
						<p class="quiz__score"><?= $prize !== '' ? 'The winner will be announced here.' : 'See how everyone did on the leaderboard.' ?></p>
					</div>
				<?php else: ?>
					<form class="glass glass--plain quiz reveal" method="post" action="<?= e(App::url('/w/' . $w['slug'] . '/quiz')) ?>">
						<?= Guard::field() ?><input type="hidden" name="side" value="<?= $sd ?>">
						<p class="quiz__lead"><?= count($qz[$sd]) ?> questions about <?= e($nm) ?></p>
						<?php foreach ($qz[$sd] as $qi => [$q, $opts]): ?>
							<fieldset class="quiz__q">
								<legend><span class="quiz__n"><?= $qi + 1 ?></span><span><?= e($q) ?></span></legend>
								<div class="quiz__opts">
									<?php foreach ($opts as $oi => $o): ?>
										<label class="chip"><input type="radio" name="q[<?= $qi ?>]" value="<?= $oi ?>" required><span><?= e($o) ?></span></label>
									<?php endforeach; ?>
								</div>
							</fieldset>
						<?php endforeach; ?>
						<label class="field quiz__name"><span>Your name, for the leaderboard</span><input class="input" name="name" maxlength="60" autocomplete="name" required></label>
						<button class="pill pill--block" type="submit">See how well I know <?= e($nm) ?></button>
					</form>
				<?php endif; ?>
				<div class="glass glass--plain board reveal" data-quiz-board="<?= e(App::url('/w/' . $w['slug'] . '/quiz/board?side=' . $sd)) ?>">
					<div class="board__head">
						<p class="board__h">Who knows <?= e($nm) ?> best <span class="board__live<?= $shut ? ' is-final' : '' ?>" data-board-live><?= $shut ? 'Final' : 'Live' ?></span></p>
						<span class="board__n" data-board-n><?= $players ?> played</span>
					</div>
					<ol class="board__list" data-board-list<?= $board ? '' : ' hidden' ?>>
						<?php foreach ($board as $bi => $b): $mineRow = $me && (string) $b['name'] === (string) $me['name'] && (int) $b['score'] === (int) $me['score']; ?>
							<li class="board__row<?= $bi === 0 ? ' is-top' : '' ?><?= $mineRow ? ' is-me' : '' ?>" data-row="<?= e($b['name'] . '|' . $b['score']) ?>">
								<span class="board__rank"><?= $bi + 1 ?></span>
								<span class="board__name"><?= e((string) $b['name']) ?></span>
								<span class="board__score"><?= (int) $b['score'] ?><span>/<?= (int) $b['total'] ?></span></span>
							</li>
						<?php endforeach; ?>
					</ol>
					<p class="board__empty" data-board-empty<?= $board ? ' hidden' : '' ?>>Nobody has played yet. Be the first name on <?= e($nm) ?>&rsquo;s board.</p>
				</div>
			</div>
		<?php endforeach; ?>
		</div>
	</section>
	<?php elseif ($mine && Wedding::has($w, 'squad')): ?>
	<section class="sec wrap" id="quiz">
		<div class="glass glass--plain quiz-empty reveal">
			<span class="eyebrow">Only you can see this</span>
			<h2>Who knows you best?</h2>
			<p class="sub">Write a short quiz for each of you: the nickname at home, the food you always order, where you grew up. Guests pick the one they know and climb that person&rsquo;s leaderboard.</p>
			<a class="pill" href="<?= e(App::url('/account/quiz')) ?>">Write your quizzes</a>
		</div>
	</section>
	<?php endif; ?>
