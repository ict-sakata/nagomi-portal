<?php
/** メインビジュアルの「6事業をつなぐ」ネットワーク図（SVG） */
$cx = 300; $cy = 300; $r = 205;
$nodes = [];
$i = 0;
foreach ($SERVICES as $slug => $s) {
    $a = deg2rad(-90 + $i * 60);
    $nodes[] = ['slug' => $slug, 's' => $s, 'x' => $cx + $r * cos($a), 'y' => $cy + $r * sin($a), 'i' => $i];
    $i++;
}
?>
<svg class="hero-net" viewBox="0 0 600 600" role="img" aria-label="6つの事業をなごみがつなぐ図">
  <defs>
    <radialGradient id="glow" cx="50%" cy="50%" r="50%">
      <stop offset="0" stop-color="#c9a96e" stop-opacity=".55"/>
      <stop offset="1" stop-color="#c9a96e" stop-opacity="0"/>
    </radialGradient>
    <linearGradient id="line" x1="0" x2="1">
      <stop offset="0" stop-color="#c9a96e" stop-opacity=".1"/>
      <stop offset=".5" stop-color="#e6d3a8" stop-opacity=".9"/>
      <stop offset="1" stop-color="#c9a96e" stop-opacity=".1"/>
    </linearGradient>
  </defs>
  <circle cx="300" cy="300" r="280" class="hero-net__ring hero-net__ring--a"/>
  <circle cx="300" cy="300" r="245" class="hero-net__ring hero-net__ring--b"/>
  <circle cx="300" cy="300" r="140" class="hero-net__ring hero-net__ring--c"/>
  <?php // 隣り合う事業どうしの線
  foreach ($nodes as $k => $n): $m = $nodes[($k + 1) % 6]; ?>
  <line x1="<?= round($n['x'], 1) ?>" y1="<?= round($n['y'], 1) ?>" x2="<?= round($m['x'], 1) ?>" y2="<?= round($m['y'], 1) ?>" class="hero-net__edge"/>
  <?php endforeach; ?>
  <?php // 中心から各事業への線（光が流れる）
  foreach ($nodes as $n): ?>
  <line x1="300" y1="300" x2="<?= round($n['x'], 1) ?>" y2="<?= round($n['y'], 1) ?>" class="hero-net__spoke"/>
  <circle r="3" class="hero-net__pulse">
    <animateMotion dur="<?= 3 + $n['i'] * 0.35 ?>s" repeatCount="indefinite" begin="<?= $n['i'] * 0.5 ?>s" path="M300,300 L<?= round($n['x'], 1) ?>,<?= round($n['y'], 1) ?>"/>
    <animate attributeName="opacity" values="0;1;1;0" dur="<?= 3 + $n['i'] * 0.35 ?>s" repeatCount="indefinite" begin="<?= $n['i'] * 0.5 ?>s"/>
  </circle>
  <?php endforeach; ?>
  <circle cx="300" cy="300" r="120" fill="url(#glow)"/>
  <circle cx="300" cy="300" r="62" class="hero-net__core"/>
  <text x="300" y="294" class="hero-net__core-en">NAGOMI</text>
  <text x="300" y="318" class="hero-net__core-ja">なごみ</text>
  <?php foreach ($nodes as $n): ?>
  <a href="/service/<?= h($n['slug']) ?>/" class="hero-net__node" style="--d: <?= $n['i'] * 0.12 ?>s">
    <circle cx="<?= round($n['x'], 1) ?>" cy="<?= round($n['y'], 1) ?>" r="38" class="hero-net__node-bg"/>
    <g transform="translate(<?= round($n['x'] - 14, 1) ?> <?= round($n['y'] - 22, 1) ?>) scale(1.17)" class="hero-net__icon" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><?= preg_replace('/^<svg[^>]*>|<\/svg>$/', '', icon($n['slug'])) ?></g>
    <text x="<?= round($n['x'], 1) ?>" y="<?= round($n['y'] + 20, 1) ?>" class="hero-net__no"><?= h($n['s']['no']) ?></text>
    <?php
      $a = deg2rad(-90 + $n['i'] * 60);
      $lx = 300 + 262 * cos($a); $ly = 300 + 262 * sin($a);
      $anchor = abs(cos($a)) < 0.1 ? 'middle' : (cos($a) > 0 ? 'start' : 'end');
      if (abs(cos($a)) < 0.1) $ly += sin($a) > 0 ? 14 : -4;
      $label = ['ma'=>'M&A・事業承継','realestate'=>'不動産','senior'=>'シニアライフ','ai-web'=>'AI・WEB','agri'=>'農業・地域創生','matching'=>'経営支援'][$n['slug']];
    ?>
    <text x="<?= round($lx, 1) ?>" y="<?= round($ly, 1) ?>" text-anchor="<?= $anchor ?>" class="hero-net__label"><?= h($label) ?></text>
  </a>
  <?php endforeach; ?>
</svg>
