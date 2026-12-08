<?php
/**
 * Our story as a royal scroll: crimson silk rolled on gold-capped rods, with a parchment panel and
 * the story written out in a scribe's hand. No pictures. It opens a little when it comes into view,
 * rolls back, and the guest slides the bottom rod down (or taps it) to read the rest.
 *
 * @var array $w @var array $chapters
 */
$chapters = array_slice(array_values($chapters ?? []), 0, AccountController::SCROLL_MAX);   // two or three paragraphs, no more
$paras = $chapters ? [] : array_values(array_filter(array_map('trim', preg_split('/\n\s*\n/', trim((string) $w['story'])))));
$paras = array_slice($paras, 0, AccountController::SCROLL_MAX);
if (!$chapters && !$paras) {
    $paras = [trim((string) $w['tagline']) ?: 'Their story is coming soon.'];
}
$corner = '<svg class="scroll__corner" viewBox="0 0 80 80" aria-hidden="true"><path d="M4 76V30C4 14 14 4 30 4h46" fill="none" stroke="currentColor" stroke-width="1.4"/><path d="M10 76V34c0-14 10-24 24-24h42" fill="none" stroke="currentColor" stroke-width=".7"/><path d="M18 40c0-12 10-22 22-22m-8 0c6 2 9 7 8 13-1 5-6 7-10 5s-4-8 0-9m-12 25c2-6 7-9 13-8 5 1 7 6 5 10s-8 4-9 0" fill="none" stroke="currentColor" stroke-width="1.1" stroke-linecap="round"/><circle cx="30" cy="30" r="2.2" fill="currentColor"/></svg>';
?>
<div class="scroll" data-scroll>
	<div class="scroll__rod scroll__rod--top" aria-hidden="true"><i class="scroll__end scroll__end--l"></i><i class="scroll__end scroll__end--r"></i></div>
	<div class="scroll__sheet" id="story-scroll">
		<div class="scroll__silk">
			<div class="scroll__paper">
				<?= $corner ?><?= $corner ?><?= $corner ?><?= $corner ?>
				<p class="scroll__title">Our Story</p>
				<p class="scroll__rule" aria-hidden="true"><span>&#10086;</span></p>
				<?php if ($chapters): ?>
					<?php foreach ($chapters as [$when, $title, $text, $sign]): ?>
						<div class="scroll__part">
							<p class="scroll__when"><?= e($when) ?></p>
							<h3 class="scroll__head"><?= e($title) ?></h3>
							<p class="scroll__text"><?= nl2br(e($text)) ?></p>
							<?php if ($sign): ?><p class="scroll__sign">&mdash; <?= e($sign) ?></p><?php endif; ?>
						</div>
					<?php endforeach; ?>
				<?php else: ?>
					<div class="scroll__part"><?php foreach ($paras as $p): ?><p class="scroll__text"><?= nl2br(e($p)) ?></p><?php endforeach; ?></div>
				<?php endif; ?>
				<p class="scroll__rule" aria-hidden="true"><span>&#10086;</span></p>
			</div>
		</div>
	</div>
	<button class="scroll__rod scroll__rod--bottom" type="button" data-scroll-pull aria-controls="story-scroll" aria-expanded="false" aria-label="Open the scroll to read their story"><i class="scroll__end scroll__end--l"></i><i class="scroll__end scroll__end--r"></i></button>
	<p class="scroll__cue" aria-hidden="true"><span class="scroll__cue-line"></span>Slide the scroll down to read<span class="scroll__cue-line"></span></p>
</div>
