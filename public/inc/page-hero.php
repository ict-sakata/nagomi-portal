<?php
/** 下層ページの見出し。$hero = ['en' =>, 'title' =>, 'lead' =>, 'crumbs' =>, 'image' => '21/9'] */
?>
<section class="page-hero">
  <div class="page-hero__inner">
    <p class="page-hero__en"><?= h(strtolower($hero['en'])) ?></p>
    <h1 class="page-hero__title"><?= h($hero['title']) ?></h1>
    <?php if (!empty($hero['lead'])): ?><p class="page-hero__lead"><?= h($hero['lead']) ?></p><?php endif; ?>
    <nav class="breadcrumb" aria-label="パンくず"><a href="/">home</a><?php foreach ($hero['crumbs'] ?? [] as $url => $label): ?><span><?php if ($url !== ''): ?><a href="<?= h($url) ?>"><?= h($label) ?></a><?php else: ?><?= h($label) ?><?php endif; ?></span><?php endforeach; ?></nav>
  </div>
  <?php if (!empty($hero['image'])): ?><div class="page-hero__media"><?= ph($hero['image'], 'ページの写真', 'ph--reveal') ?></div><?php endif; ?>
</section>
