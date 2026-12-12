<?php if (empty($hideCta)): ?>
<section class="contact-band">
  <a class="contact-band__link" href="/contact/">
    <span class="contact-band__en">contact</span>
    <span class="contact-band__ja">ご相談・お問い合わせ</span>
    <span class="contact-band__text">ご相談は無料です。秘密は厳守いたします。<br class="sp-none">どの事業に当てはまるか分からないご相談も、ひとつの窓口でうかがいます。</span>
    <i class="contact-band__arrow"></i>
  </a>
  <div class="contact-band__sub">
    <a href="/contact/?type=sell">会社・事業の売却相談<i></i></a>
    <a href="/contact/?type=buy">企業買収の相談<i></i></a>
    <p class="contact-band__tel"><span>tel.</span><a href="tel:<?= h(TEL_LINK) ?>"><?= h(TEL) ?></a><small><?= h(TEL_HOURS) ?></small></p>
  </div>
</section>
<?php endif; ?>

<footer class="site-footer">
  <div class="site-footer__top">
    <div class="site-footer__brand">
      <p class="site-footer__logo"><?= h(BRAND_LOGO) ?></p>
      <p class="site-footer__company"><?= h(COMPANY_NAME) ?></p>
      <p class="site-footer__addr">〒151-0066 東京都渋谷区西原2-1-2 ガーデンハウスB1<br>支社　茨城県稲敷市須賀津993</p>
    </div>
    <nav class="site-footer__nav" aria-label="フッターメニュー">
      <ul>
        <li><a href="/about/">about</a></li>
        <li><a href="/service/">service</a>
          <ul><?php foreach ($SERVICES as $slug => $s): ?><li><a href="/service/<?= h($slug) ?>/"><?= h($s['name']) ?></a></li><?php endforeach; ?></ul>
        </li>
      </ul>
      <ul>
        <li><a href="/ma/">deals</a></li>
        <li><a href="/realestate/">real estate</a></li>
        <li><a href="/flow/">flow</a></li>
        <li><a href="/network/">network</a></li>
        <li><a href="/company/">company</a></li>
        <li><a href="/contact/">contact</a></li>
      </ul>
    </nav>
  </div>
  <div class="site-footer__bottom">
    <a href="/privacy/">プライバシーポリシー</a>
    <small>&copy; <?= date('Y') ?> <?= h(COMPANY_EN) ?></small>
    <a class="to-top" href="#top">page top<i></i></a>
  </div>
</footer>
</body>
</html>
