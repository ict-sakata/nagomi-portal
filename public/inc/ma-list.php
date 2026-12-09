<?php
/** M&A案件一覧。呼び出し側で $type（null|'sell'|'buy'）を定義します。 */
require __DIR__ . '/config.php';
$list = cases_of($type);
$label = $type ? CASE_TYPES[$type] : 'すべての案件';
$pageTitle = 'M&A案件情報' . ($type ? '（' . $label . '）' : '');
require __DIR__ . '/head.php';
require __DIR__ . '/header.php';
$hero = ['en' => 'M&A DEALS', 'title' => 'M&A案件情報', 'lead' => '企業名が特定されない範囲で案件を公開しています。詳しい情報は、秘密保持契約の締結後にご案内します。', 'crumbs' => $type ? ['/ma/' => 'M&A案件情報', '' => $label] : ['' => 'M&A案件情報']];
require __DIR__ . '/page-hero.php';
$industries = array_values(array_unique(array_column($list, 'industry')));
$areas = array_values(array_unique(array_column($list, 'area')));
?>
<main>
  <section class="section bg-ivory">
    <div class="container">
      <div class="case-switch">
        <a href="/ma/" class="<?= $type === null ? 'is-active' : '' ?>">すべて</a>
        <a href="/ma/sell/" class="<?= $type === 'sell' ? 'is-active' : '' ?>">売却案件</a>
        <a href="/ma/buy/" class="<?= $type === 'buy' ? 'is-active' : '' ?>">買収希望</a>
      </div>
      <form class="case-filter" data-case-filter onsubmit="return false">
        <label>業種
          <select name="industry"><option value="">すべて</option><?php foreach ($industries as $v): ?><option><?= h($v) ?></option><?php endforeach; ?></select>
        </label>
        <label>地域
          <select name="area"><option value="">すべて</option><?php foreach ($areas as $v): ?><option><?= h($v) ?></option><?php endforeach; ?></select>
        </label>
        <p class="case-filter__count mt-0" style="margin:0 0 0 auto"><b data-count><?= count($list) ?></b>件</p>
      </form>
      <div class="case-grid">
        <?php foreach ($list as $c): ?>
        <div data-case data-industry="<?= h($c['industry']) ?>" data-area="<?= h($c['area']) ?>" style="display:contents"><?php include __DIR__ . '/case-card.php'; ?></div>
        <?php endforeach; ?>
      </div>
      <p class="case-empty">条件に合う案件はありません。条件を変えるか、お気軽にご相談ください。</p>
      <div class="nda-box">
        <?= icon('lock', 28) ?>
        <p><b>秘密厳守で進めます</b>掲載している情報は、企業が特定されないよう所在地は地域まで、金額は幅で表示しています。決算書などの詳しい資料は、お問い合わせのあと秘密保持契約を締結してからご案内します。ご希望の条件に合うお相手探しのご相談も承ります。</p>
      </div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/footer.php'; ?>
