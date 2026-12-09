<?php
require __DIR__ . '/../inc/config.php';
$pageTitle = '不動産情報';
require __DIR__ . '/../inc/head.php';
require __DIR__ . '/../inc/header.php';
$hero = ['en' => 'REAL ESTATE', 'title' => '不動産情報', 'lead' => '売買・賃貸・事業用物件のご相談を、提携する不動産会社と連携してお手伝いします。', 'crumbs' => ['' => '不動産情報']];
require __DIR__ . '/../inc/page-hero.php';
$s = $SERVICES['realestate'];
?>
<main style="--accent: <?= h($s['accent']) ?>">
  <section class="section">
    <div class="container feature__inner">
      <div class="feature__visual reveal" aria-hidden="true"><?= icon('realestate', 160) ?></div>
      <div class="reveal">
        <p class="eyebrow">COMING SOON</p>
        <h2 class="section-title">物件情報の掲載は準備中です</h2>
        <p style="margin-top:20px">事業用物件や、事業承継にともなう不動産の情報を、今後こちらでご紹介していく予定です。現在は、ご希望の条件をうかがったうえで、提携する不動産会社と連携してご案内しています。</p>
        <ul class="tag-list"><?php foreach ($s['items'] as $it): ?><li><?= h($it[0]) ?></li><?php endforeach; ?></ul>
        <p class="svc-note"><?= h($s['note']) ?></p>
        <div class="svc-cta"><a class="btn btn--gold btn--lg" href="/contact/?type=realestate">不動産の相談をする<?= icon('arrow', 18) ?></a><a class="btn btn--line btn--lg" href="/service/realestate/">サービス内容</a></div>
      </div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../inc/footer.php'; ?>
