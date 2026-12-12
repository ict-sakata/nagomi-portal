<?php
require __DIR__ . '/../inc/config.php';
$pageTitle = '会社概要';
require __DIR__ . '/../inc/head.php';
require __DIR__ . '/../inc/header.php';
$hero = ['en' => 'COMPANY', 'title' => '会社概要', 'crumbs' => ['' => '会社概要']];
require __DIR__ . '/../inc/page-hero.php';
?>
<main>
  <section class="section">
    <div class="container" style="max-width:960px">
      <p class="eyebrow"><?= h(BRAND_EN) ?></p>
      <h2 class="section-title" style="margin-bottom:40px"><?= h(COMPANY_NAME) ?></h2>
      <table class="company-table reveal">
        <?php foreach ($COMPANY as $k => $v): if ($v === '') continue; ?>
        <tr><th><?= h($k) ?></th><td><?php if ($k === 'メール'): ?><a href="mailto:<?= h($v) ?>"><?= h($v) ?></a><?php elseif ($k === '電話番号'): ?><a href="tel:<?= h(TEL_LINK) ?>"><?= h($v) ?></a><?php else: ?><?= h($v) ?><?php endif; ?></td></tr>
        <?php if ($k === '代表者'): ?>
        <tr><th>事業内容</th><td><ul><?php foreach ($BUSINESS_LIST as $b): ?><li><?= h($b) ?></li><?php endforeach; ?></ul></td></tr>
        <?php endif; ?>
        <?php endforeach; ?>
        <?php if ($LICENSES): ?>
        <tr><th>登録・許認可</th><td><ul><?php foreach ($LICENSES as $l): ?><li><?= h($l['name'] . '　' . $l['number']) ?></li><?php endforeach; ?></ul></td></tr>
        <?php endif; ?>
      </table>
      <div class="map reveal">
        <iframe src="https://maps.google.com/maps?q=%E6%9D%B1%E4%BA%AC%E9%83%BD%E6%B8%8B%E8%B0%B7%E5%8C%BA%E8%A5%BF%E5%8E%9F2-1-2&amp;z=16&amp;output=embed" loading="lazy" title="本社の地図"></iframe>
      </div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../inc/footer.php'; ?>
