<?php if (empty($hideCta)): ?>
<section class="cta-band" id="contact-band">
  <div class="container">
    <p class="eyebrow eyebrow--light">CONTACT</p>
    <h2 class="cta-band__title">まずは、お気軽にご相談ください。</h2>
    <p class="cta-band__lead">ご相談は無料です。秘密は厳守いたします。<br class="sp-none">どの事業に当てはまるか分からないご相談も、ひとつの窓口でうかがいます。</p>
    <div class="cta-band__actions">
      <a class="cta-card" href="/contact/?type=sell"><span class="cta-card__label">SELL</span><span class="cta-card__title">会社・事業の売却相談</span><?= icon('arrow', 20) ?></a>
      <a class="cta-card" href="/contact/?type=buy"><span class="cta-card__label">BUY</span><span class="cta-card__title">企業買収の相談</span><?= icon('arrow', 20) ?></a>
      <a class="cta-card" href="/contact/"><span class="cta-card__label">CONTACT</span><span class="cta-card__title">その他のご相談・お問い合わせ</span><?= icon('arrow', 20) ?></a>
    </div>
    <p class="cta-band__tel"><a href="tel:<?= h(TEL_LINK) ?>"><?= icon('phone', 22) ?><span><?= h(TEL) ?></span></a><small><?= h(TEL_HOURS) ?></small></p>
  </div>
</section>
<?php endif; ?>

<footer class="site-footer">
  <div class="container site-footer__grid">
    <div class="site-footer__brand">
      <p class="site-footer__en">NAGOMI GLOBAL PORTAL</p>
      <p class="site-footer__catch"><?= h(SITE_CATCH) ?></p>
      <p class="site-footer__company"><?= h(COMPANY_NAME) ?></p>
      <p class="site-footer__addr">〒151-0066 東京都渋谷区西原2-1-2 ガーデンハウスB1<br>支社 茨城県稲敷市須賀津993</p>
    </div>
    <div class="site-footer__nav">
      <p class="site-footer__head">SERVICE</p>
      <ul>
        <?php foreach ($SERVICES as $slug => $s): ?>
        <li><a href="/service/<?= h($slug) ?>/"><?= h($s['name']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="site-footer__nav">
      <p class="site-footer__head">INFORMATION</p>
      <ul>
        <li><a href="/about/">なごみについて</a></li>
        <li><a href="/ma/">M&amp;A案件情報</a></li>
        <li><a href="/realestate/">不動産情報</a></li>
        <li><a href="/flow/">ご利用の流れ</a></li>
        <li><a href="/network/">専門家ネットワーク</a></li>
        <li><a href="/company/">会社概要</a></li>
        <li><a href="/contact/">お問い合わせ</a></li>
        <li><a href="/privacy/">プライバシーポリシー</a></li>
      </ul>
    </div>
  </div>
  <div class="container site-footer__bottom">
    <small>&copy; <?= date('Y') ?> <?= h(COMPANY_EN) ?></small>
    <a class="to-top" href="#top" aria-label="ページの先頭へ">PAGE TOP</a>
  </div>
</footer>
</body>
</html>
