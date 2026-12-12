<?php if (!empty($showLoader)): ?>
<div class="loader" aria-hidden="true"><span class="loader__num" data-loader-num>000</span><span class="loader__pct">%</span></div>
<?php endif; ?>
<header class="site-header<?= !empty($headerOverlay) ? ' site-header--overlay' : '' ?>" id="top">
  <a class="logo" href="/" aria-label="<?= h(COMPANY_NAME) ?> トップへ">
    <span class="logo__en"><?= h(BRAND_LOGO) ?></span>
    <span class="logo__ja"><?= h(COMPANY_NAME) ?></span>
  </a>
  <nav class="gnav" id="gnav" aria-label="メインメニュー">
    <ul class="gnav__list">
      <?php foreach ([
        '/' => ['home', 'ホーム'], '/about/' => ['about', 'なごみについて'], '/service/' => ['service', 'サービス'],
        '/ma/' => ['deals', 'M&A案件情報'], '/realestate/' => ['real estate', '不動産情報'], '/flow/' => ['flow', 'ご利用の流れ'],
        '/network/' => ['network', '専門家ネットワーク'], '/company/' => ['company', '会社概要'],
      ] as $url => [$en, $ja]): ?>
      <li><a class="<?= nav_active($url) ?>" href="<?= h($url) ?>"><span class="gnav__en"><?= h($en) ?></span><span class="gnav__ja"><?= h($ja) ?></span></a></li>
      <?php endforeach; ?>
    </ul>
    <a class="gnav__contact" href="/contact/"><span class="gnav__en">contact</span><span class="gnav__ja">ご相談・お問い合わせ</span></a>
  </nav>
  <button class="menu-btn" type="button" aria-controls="gnav" aria-expanded="false" aria-label="メニューを開く"><span class="menu-btn__line"></span><span class="menu-btn__line"></span><span class="menu-btn__label">menu</span></button>
</header>
<?php if (IS_PREVIEW): ?><p class="preview-tag">preview</p><?php endif; ?>
