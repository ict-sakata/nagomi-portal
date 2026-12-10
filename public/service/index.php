<?php
require __DIR__ . '/../inc/config.php';
$pageTitle = 'サービス';
require __DIR__ . '/../inc/head.php';
require __DIR__ . '/../inc/header.php';
$hero = ['en' => 'OUR SERVICES', 'title' => 'なごみのサービス', 'lead' => '6つの事業が連携し、企業と地域、そして人生のさまざまな場面を支えます。', 'crumbs' => ['' => 'サービス'], 'image' => '21/9'];
require __DIR__ . '/../inc/page-hero.php';
?>
<main>
  <section class="section">
    <div class="container">
      <ol class="service-index">
        <?php foreach ($SERVICES as $slug => $sv): ?>
        <li class="fade">
          <a href="/service/<?= h($slug) ?>/">
            <?= ph('3/2', $sv['name'] . 'の写真', 'ph--zoom', 'service-' . $slug . '.jpg') ?>
            <div class="service__text">
              <p class="service__no"><?= h($sv['no']) ?><span><?= h(strtolower($sv['en'])) ?></span></p>
              <h2 class="service__name"><?= h($sv['name']) ?></h2>
              <p class="service__desc"><?= h($sv['desc']) ?></p>
              <span class="link-line">詳しく見る<i></i></span>
            </div>
          </a>
        </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../inc/footer.php'; ?>
