<?php
/** 事業ページの共通テンプレート。呼び出し側で $slug を定義します。 */
require __DIR__ . '/config.php';
$s = $SERVICES[$slug];
$pageTitle = $s['name'];
$pageDesc = $s['desc'];
require __DIR__ . '/head.php';
require __DIR__ . '/header.php';
$hero = ['en' => $s['en'], 'title' => $s['name'], 'lead' => $s['short'], 'crumbs' => ['/service/' => 'サービス', '' => $s['name']], 'image' => '21/9'];
require __DIR__ . '/page-hero.php';
$lic = licenses_for($slug);
?>
<main style="--accent: <?= h($s['accent']) ?>">
  <section class="section">
    <div class="container svc-intro">
      <div class="reveal">
        <p class="eyebrow">CONCEPT</p>
        <h2 class="svc-intro__lead"><?= h($s['lead']) ?></h2>
        <p><?= h($s['desc']) ?></p>
        <?php if ($lic): ?><p class="note"><?php foreach ($lic as $l): ?><?= h($l['name'] . '　' . $l['number']) ?><br><?php endforeach; ?></p><?php endif; ?>
      </div>
      <div class="svc-intro__visual reveal"><?= ph('4/5', $s['name'] . 'の写真', '', 'service-' . $slug . '.jpg') ?></div>
    </div>
  </section>

  <section class="section bg-ivory">
    <div class="container">
      <div class="section-head reveal">
        <p class="eyebrow">SERVICE</p>
        <h2 class="section-title">サービス内容</h2>
      </div>
      <div class="svc-items">
        <?php foreach ($s['items'] as $i => $it): ?>
        <div class="svc-item reveal">
          <p class="svc-item__no"><?= sprintf('%02d', $i + 1) ?></p>
          <h3><?= h($it[0]) ?></h3>
          <p><?= h($it[1]) ?></p>
        </div>
        <?php endforeach; ?>
      </div>
      <?php if (!empty($s['note'])): ?><p class="svc-note"><?= h($s['note']) ?></p><?php endif; ?>
      <div class="svc-cta">
        <?php foreach ($s['cta'] as $url => $label): ?><a class="btn btn--gold btn--lg" href="<?= h($url) ?>"><?= h($label) ?><?= icon('arrow', 18) ?></a><?php endforeach; ?>
        <?php if ($slug === 'ma'): ?><a class="btn btn--navy btn--lg" href="/ma/">案件情報を見る<?= icon('arrow', 18) ?></a><?php endif; ?>
      </div>
    </div>
  </section>

  <?php if ($slug === 'ma'): ?>
  <section class="section">
    <div class="container">
      <div class="section-head section-head--row reveal">
        <div><p class="eyebrow">LATEST DEALS</p><h2 class="section-title">新着の案件情報</h2></div>
        <a class="text-link" href="/ma/">案件一覧へ<?= icon('arrow', 16) ?></a>
      </div>
      <div class="case-grid"><?php foreach (array_slice(cases_of(), 0, 3) as $c) include __DIR__ . '/case-card.php'; ?></div>
    </div>
  </section>
  <?php endif; ?>

  <section class="section<?= $slug === 'ma' ? ' bg-ivory' : '' ?>">
    <div class="container">
      <div class="section-head reveal"><p class="eyebrow">OTHER SERVICES</p><h2 class="section-title">その他のサービス</h2></div>
      <div class="svc-others">
        <?php foreach ($SERVICES as $k => $o): if ($k === $slug) continue; ?>
        <a class="svc-other reveal" href="/service/<?= h($k) ?>/"><?= ph('4/3', '', 'ph--zoom', 'service-' . $k . '.jpg') ?><span><?= h(strtolower($o['en'])) ?></span><?= h($o['name']) ?></a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/footer.php'; ?>
