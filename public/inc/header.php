<?php if (IS_PREVIEW): ?>
<div class="preview-bar">確認用サイト（下書き・掲載イメージを含みます）</div>
<?php endif; ?>
<header class="site-header" id="top">
  <div class="site-header__inner">
    <a class="logo" href="/">
      <span class="logo__mark" aria-hidden="true"><svg viewBox="0 0 40 40"><circle cx="20" cy="20" r="18.5" fill="none" stroke="currentColor" stroke-width="1"/><circle cx="20" cy="20" r="4" fill="currentColor"/><g fill="currentColor"><circle cx="20" cy="6" r="1.8"/><circle cx="32.1" cy="13" r="1.8"/><circle cx="32.1" cy="27" r="1.8"/><circle cx="20" cy="34" r="1.8"/><circle cx="7.9" cy="27" r="1.8"/><circle cx="7.9" cy="13" r="1.8"/></g><g stroke="currentColor" stroke-width=".6" opacity=".6"><path d="M20 20L20 6M20 20L32.1 13M20 20L32.1 27M20 20L20 34M20 20L7.9 27M20 20L7.9 13"/></g></svg></span>
      <span class="logo__text"><span class="logo__en">NAGOMI GLOBAL PORTAL</span><span class="logo__ja"><?= h(COMPANY_NAME) ?></span></span>
    </a>
    <nav class="gnav" id="gnav" aria-label="メインメニュー">
      <ul>
        <li><a class="<?= nav_active('/about/') ?>" href="/about/">なごみについて</a></li>
        <li><a class="<?= nav_active('/service/') ?>" href="/service/">サービス</a></li>
        <li><a class="<?= nav_active('/ma/') ?>" href="/ma/">M&amp;A案件情報</a></li>
        <li><a class="<?= nav_active('/realestate/') ?>" href="/realestate/">不動産情報</a></li>
        <li><a class="<?= nav_active('/flow/') ?>" href="/flow/">ご利用の流れ</a></li>
        <li><a class="<?= nav_active('/network/') ?>" href="/network/">専門家ネットワーク</a></li>
        <li><a class="<?= nav_active('/company/') ?>" href="/company/">会社概要</a></li>
      </ul>
      <a class="btn btn--gold gnav__cta" href="/contact/"><?= icon('mail', 18) ?>ご相談・お問い合わせ</a>
    </nav>
    <button class="menu-btn" type="button" aria-controls="gnav" aria-expanded="false" aria-label="メニューを開く"><span></span><span></span></button>
  </div>
</header>
