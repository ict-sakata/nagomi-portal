<?php
/** M&A案件カード。$c に案件配列を渡して include します。 */
?>
<a class="case-card" href="/ma/case/?id=<?= h($c['id']) ?>">
  <div class="case-card__top">
    <span class="case-tag case-tag--<?= h($c['type']) ?>"><?= h(CASE_TYPES[$c['type']]) ?></span>
    <?php if ($c['status'] !== '公開中'): ?><span class="case-status"><?= h($c['status']) ?></span><?php endif; ?>
    <?php if (!empty($c['sample'])): ?><span class="sample-badge">掲載イメージ</span><?php endif; ?>
    <span class="case-card__id"><?= h($c['id']) ?></span>
  </div>
  <p class="case-card__title"><?= h($c['title']) ?></p>
  <dl class="case-card__meta">
    <div><dt>業種</dt><dd><?= h($c['industry']) ?></dd></div>
    <div><dt>所在地</dt><dd><?= h($c['pref']) ?></dd></div>
    <div><dt><?= $c['type'] === 'sell' ? '売上規模' : '対象売上' ?></dt><dd><?= h($c['sales']) ?></dd></div>
    <div><dt><?= $c['type'] === 'sell' ? '希望価格' : '予算' ?></dt><dd><?= h($c['price']) ?></dd></div>
  </dl>
  <span class="case-card__more">詳しく見る<?= icon('arrow', 16) ?></span>
</a>
