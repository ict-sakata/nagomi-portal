<?php
/** 下層ページの見出し。$hero = ['en' => , 'title' => , 'lead' => , 'crumbs' => ['/path/' => '名前', ...]] */
?>
<section class="page-hero">
  <div class="container">
    <nav class="breadcrumb" aria-label="パンくず"><a href="/">TOP</a><?php foreach ($hero['crumbs'] ?? [] as $url => $label): ?><span><?php if ($url !== ''): ?><a href="<?= h($url) ?>"><?= h($label) ?></a><?php else: ?><?= h($label) ?><?php endif; ?></span><?php endforeach; ?></nav>
    <p class="page-hero__en"><?= h($hero['en']) ?></p>
    <h1 class="page-hero__title"><?= h($hero['title']) ?></h1>
    <?php if (!empty($hero['lead'])): ?><p class="page-hero__lead"><?= h($hero['lead']) ?></p><?php endif; ?>
  </div>
</section>
