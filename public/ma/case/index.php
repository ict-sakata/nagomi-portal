<?php
require __DIR__ . '/../../inc/config.php';
$c = case_find((string)($_GET['id'] ?? ''));
if (!$c) { http_response_code(404); $c = null; }
$pageTitle = $c ? $c['id'] . ' ' . $c['title'] : '案件が見つかりません';
require __DIR__ . '/../../inc/head.php';
require __DIR__ . '/../../inc/header.php';
$hero = ['en' => 'M&A DEAL', 'title' => $c ? CASE_TYPES[$c['type']] . '　' . $c['id'] : '案件が見つかりません', 'crumbs' => ['/ma/' => 'M&A案件情報', '' => $c['id'] ?? '']];
require __DIR__ . '/../../inc/page-hero.php';
$isSell = $c && $c['type'] === 'sell';
?>
<main>
  <section class="section bg-ivory">
    <div class="container">
    <?php if (!$c): ?>
      <p>お探しの案件は掲載を終了したか、存在しません。</p>
      <a class="btn btn--navy" href="/ma/">案件一覧へ戻る</a>
    <?php else: ?>
      <div class="case-detail">
        <div>
          <div class="case-detail__head">
            <span class="case-tag case-tag--<?= h($c['type']) ?>"><?= h(CASE_TYPES[$c['type']]) ?></span>
            <?php if ($c['status'] !== '公開中'): ?><span class="case-status"><?= h($c['status']) ?></span><?php endif; ?>
            <?php if (!empty($c['sample'])): ?><span class="sample-badge">掲載イメージ（架空の案件です）</span><?php endif; ?>
          </div>
          <p class="case-detail__title"><?= h($c['title']) ?></p>
          <table class="spec">
            <tr><th>案件番号</th><td><?= h($c['id']) ?></td></tr>
            <tr><th>業種</th><td><?= h($c['industry']) ?></td></tr>
            <tr><th><?= $isSell ? '所在地' : '希望エリア' ?></th><td><?= h($c['pref']) ?></td></tr>
            <tr><th><?= $isSell ? '売上規模' : '対象企業の売上規模' ?></th><td><?= h($c['sales']) ?></td></tr>
            <tr><th><?= $isSell ? '営業利益' : '対象企業の利益' ?></th><td><?= h($c['profit']) ?></td></tr>
            <tr><th><?= $isSell ? '希望譲渡価格' : '買収予算' ?></th><td><?= h($c['price']) ?></td></tr>
            <tr><th><?= $isSell ? '譲渡理由' : '買収の目的' ?></th><td><?= h($c['reason']) ?></td></tr>
            <tr><th>スキーム</th><td><?= h($c['scheme']) ?></td></tr>
            <tr><th>掲載日</th><td><?= h(date('Y年n月j日', strtotime($c['date']))) ?></td></tr>
          </table>
          <h2>事業概要</h2>
          <p><?= h($c['summary']) ?></p>
          <h2><?= $isSell ? '特徴・強み' : 'お相手へのお約束' ?></h2>
          <ul class="check-list"><?php foreach ($c['strengths'] as $st): ?><li><?= icon('check', 18) ?><?= h($st) ?></li><?php endforeach; ?></ul>
          <h2><?= $isSell ? '譲渡条件' : '希望条件' ?></h2>
          <p><?= h($c['conditions']) ?></p>
          <div class="nda-box"><?= icon('lock', 28) ?><p><b>詳しい情報について</b>企業名や決算書などの詳細は、お問い合わせのあと秘密保持契約を締結してからご案内します。</p></div>
        </div>
        <aside class="case-side">
          <p class="case-side__label">CASE NO.</p>
          <p class="case-side__id"><?= h($c['id']) ?></p>
          <p>この案件について、詳しい情報をご希望の方はお問い合わせください。担当者よりご連絡いたします。</p>
          <a class="btn btn--gold" href="/contact/?type=<?= $isSell ? 'buy' : 'sell' ?>&amp;case=<?= h($c['id']) ?>">この案件に問い合わせる<?= icon('arrow', 18) ?></a>
          <a class="btn btn--ghost" href="/ma/">案件一覧へ戻る</a>
          <div class="case-side__tel"><a href="tel:<?= h(TEL_LINK) ?>"><?= h(TEL) ?></a><small><?= h(TEL_HOURS) ?></small></div>
        </aside>
      </div>
    <?php endif; ?>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../../inc/footer.php'; ?>
