<?php
require __DIR__ . '/../inc/config.php';
$pageTitle = 'サービス';
require __DIR__ . '/../inc/head.php';
require __DIR__ . '/../inc/header.php';
$hero = ['en' => 'OUR SERVICES', 'title' => 'なごみのサービス', 'lead' => '6つの事業が連携し、企業と地域、そして人生のさまざまな場面を支えます。', 'crumbs' => ['' => 'サービス']];
require __DIR__ . '/../inc/page-hero.php';
?>
<main>
  <section class="section">
    <div class="container">
      <div class="service-grid">
        <?php foreach ($SERVICES as $slug => $s): ?>
        <a class="service-card reveal" href="/service/<?= h($slug) ?>/" style="--accent: <?= h($s['accent']) ?>">
          <span class="service-card__no"><?= h($s['no']) ?></span>
          <span class="service-card__icon"><?= icon($slug, 34) ?></span>
          <span class="service-card__en"><?= h($s['en']) ?></span>
          <span class="service-card__name"><?= h($s['name']) ?></span>
          <span class="service-card__short"><?= h($s['desc']) ?></span>
          <span class="service-card__more"><?= icon('arrow', 18) ?></span>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../inc/footer.php'; ?>
