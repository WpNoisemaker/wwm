<?php
/**
 * The couple's own crest: their initials in a fine serif with a swash through them, inside a ring
 * that opens at the foot for their names. Ibrahim & Ummi's reads "UI" and "Ummi + Ibrahim", as on
 * their own logo. Drawn in currentColor, so it takes whatever colour it sits in.
 *
 * @var array $w @var array $dz @var string $cls
 */
$ini  = trim((string) ($dz['crest'] ?? ''));
if ($ini === '') {
    $ini = mb_strtoupper(mb_substr(trim((string) $w['partner_a']), 0, 1) . mb_substr(trim((string) $w['partner_b']), 0, 1));
}
$line = trim((string) ($dz['crest_line'] ?? ''));
if ($line === '') {
    $line = trim((string) $w['partner_a']) . ' + ' . trim((string) $w['partner_b']);
}
$id = 'cr' . substr(md5($line . ($cls ?? '')), 0, 6);
?>
<svg class="crest<?= !empty($cls) ? ' ' . e($cls) : '' ?>" viewBox="0 0 200 200" role="img" aria-label="<?= e($line) ?>">
	<defs><path id="<?= $id ?>" d="M 30.7 136 A 80 80 0 0 0 169.3 136"/></defs>
	<path class="crest__ring" d="M 29.3 129 A 78 78 0 1 1 170.7 129" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" pathLength="1"/>
	<text class="crest__ini" x="101" y="133" text-anchor="middle" fill="currentColor" font-size="104" letter-spacing="-5"><?= e(mb_substr($ini, 0, 3)) ?></text>
	<path class="crest__swash" d="M 64 113 C 88 116 100 101 122 98 C 140 95 154 99 170 94" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" pathLength="1"/>
	<text class="crest__line" fill="currentColor" font-size="11.5" letter-spacing="3.4"><textPath href="#<?= $id ?>" startOffset="50%" text-anchor="middle"><?= e(mb_strtoupper($line)) ?></textPath></text>
</svg>
