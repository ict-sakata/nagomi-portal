<?php
require __DIR__ . '/inc/config.php';
$pageTitle = '';
$bodyClass = 'is-home';
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
$sell = array_slice(cases_of('sell'), 0, 3);
$buy  = array_slice(cases_of('buy'), 0, 3);
?>
<main>
  <!-- メインビジュアル -->
  <section class="hero">
    <div class="hero__bg" aria-hidden="true"></div>
    <div class="container hero__inner">
      <div class="hero__text">
        <p class="hero__en">NAGOMI GLOBAL PORTAL</p>
        <h1 class="hero__title">人と企業、<br>地域の未来を<br>つなぐ。</h1>
        <p class="hero__lead">事業承継・不動産・シニアライフ・AI・地域事業。<br>なごみは、経営と暮らしの課題をひとつの窓口で受けとめ、<br class="sp-none">最適な相手と専門家へつなぐ総合ポータルです。</p>
        <div class="hero__actions">
          <a class="btn btn--gold btn--lg" href="/ma/">M&amp;A案件を見る<?= icon('arrow', 18) ?></a>
          <a class="btn btn--ghost btn--lg" href="/contact/">無料で相談する</a>
        </div>
      </div>
      <div class="hero__visual">
        <?php require __DIR__ . '/inc/hero-network.php'; ?>
      </div>
    </div>
    <a class="hero__scroll" href="#philosophy" aria-label="下へスクロール"><span>SCROLL</span></a>
  </section>

  <!-- 企業理念 -->
  <section class="section philosophy" id="philosophy">
    <div class="container philosophy__inner">
      <div class="philosophy__head reveal">
        <p class="eyebrow">PHILOSOPHY</p>
        <h2 class="section-title">「和(なご)み」で、<br>人と事業をつなぐ。</h2>
      </div>
      <div class="philosophy__body reveal">
        <p>会社を誰かに託したい。新しい事業を始めたい。親のこれからが心配だ。<br>経営と暮らしの悩みは、ひとつの分野だけでは解決できないことがほとんどです。</p>
        <p>なごみプロモーションは、M&amp;Aを入口に、不動産、シニアライフ、AI・WEB、農業・地域事業まで、6つの事業と専門家のネットワークを持つ総合ポータルです。ご相談をひとつの窓口で受けとめ、最適な相手と解決策へ、和やかにつないでいきます。</p>
        <ul class="philosophy__points">
          <li><span>01</span>ひとつの窓口で、<br>分野をまたいで相談できる</li>
          <li><span>02</span>経営者の目線で、<br>想いと条件を大切にする</li>
          <li><span>03</span>専門家ネットワークで、<br>最後まで伴走する</li>
        </ul>
      </div>
    </div>
  </section>

  <!-- サービス一覧 -->
  <section class="section services" id="services">
    <div class="container">
      <div class="section-head reveal">
        <p class="eyebrow">OUR SERVICES</p>
        <h2 class="section-title">なごみのサービス</h2>
        <p class="section-lead">6つの事業が連携し、企業と地域、そして人生のさまざまな場面を支えます。</p>
      </div>
      <div class="service-grid">
        <?php foreach ($SERVICES as $slug => $s): ?>
        <a class="service-card reveal" href="/service/<?= h($slug) ?>/" style="--accent: <?= h($s['accent']) ?>">
          <span class="service-card__no"><?= h($s['no']) ?></span>
          <span class="service-card__icon"><?= icon($slug, 34) ?></span>
          <span class="service-card__en"><?= h($s['en']) ?></span>
          <span class="service-card__name"><?= h($s['name']) ?></span>
          <span class="service-card__short"><?= h($s['short']) ?></span>
          <span class="service-card__more"><?= icon('arrow', 18) ?></span>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- M&A案件情報 -->
  <section class="section cases-top" id="cases">
    <div class="container">
      <div class="section-head section-head--row reveal">
        <div>
          <p class="eyebrow">M&amp;A DEALS</p>
          <h2 class="section-title">M&amp;A 売却・買収案件情報</h2>
          <p class="section-lead">企業名が特定されない範囲で案件を公開しています。詳しい情報は、秘密保持契約の締結後にご案内します。</p>
        </div>
        <?php if (MA_DEALS !== '' || IS_PREVIEW): ?>
        <div class="deal-count">
          <span class="deal-count__label">成約実績</span>
          <span class="deal-count__num"><?= MA_DEALS !== '' ? h(MA_DEALS) : '〇' ?><small>件</small></span>
          <?php if (MA_DEALS === ''): ?><span class="todo-badge">件数確認中</span><?php endif; ?>
        </div>
        <?php endif; ?>
      </div>
      <div class="tabs" data-tabs>
        <div class="tabs__list" role="tablist">
          <button class="tabs__btn is-active" role="tab" aria-selected="true" data-tab="sell">売却案件</button>
          <button class="tabs__btn" role="tab" aria-selected="false" data-tab="buy">買収希望</button>
        </div>
        <div class="tabs__panel is-active" data-panel="sell">
          <div class="case-grid"><?php foreach ($sell as $c) include __DIR__ . '/inc/case-card.php'; ?></div>
          <div class="center"><a class="btn btn--navy" href="/ma/sell/">売却案件をすべて見る<?= icon('arrow', 18) ?></a></div>
        </div>
        <div class="tabs__panel" data-panel="buy" hidden>
          <div class="case-grid"><?php foreach ($buy as $c) include __DIR__ . '/inc/case-card.php'; ?></div>
          <div class="center"><a class="btn btn--navy" href="/ma/buy/">買収希望をすべて見る<?= icon('arrow', 18) ?></a></div>
        </div>
      </div>
    </div>
  </section>

  <!-- 不動産情報 -->
  <section class="section feature feature--realestate" id="realestate">
    <div class="container feature__inner">
      <div class="feature__visual reveal" aria-hidden="true">
        <svg viewBox="0 0 400 300" class="feature-illust">
          <g fill="none" stroke="currentColor" stroke-width="1.2">
            <path d="M20 260h360"/><path d="M50 260V120l60-40 60 40v140"/><path d="M90 260v-50h40v50"/><path d="M80 150h20v20H80zM120 150h20v20h-20z"/>
            <path d="M200 260V60h90v200"/><path d="M215 80h20v18h-20zM255 80h20v18h-20zM215 115h20v18h-20zM255 115h20v18h-20zM215 150h20v18h-20zM255 150h20v18h-20zM230 200h30v60h-30z"/>
            <path d="M310 260V150h50v110"/><path d="M322 170h26M322 190h26M322 210h26"/>
          </g>
          <circle cx="330" cy="70" r="22" fill="currentColor" opacity=".15"/>
        </svg>
      </div>
      <div class="feature__text reveal">
        <p class="eyebrow">02 REAL ESTATE</p>
        <h2 class="section-title">不動産情報</h2>
        <p>事業承継にともなう不動産の整理、事業用物件の確保、相続した土地の活用まで。ご相談をうかがい、提携する不動産会社と連携してご紹介します。</p>
        <ul class="tag-list"><li>売買</li><li>賃貸</li><li>事業用物件</li><li>相続・活用</li></ul>
        <p class="note">物件情報の掲載は準備中です。</p>
        <a class="btn btn--navy" href="/service/realestate/">不動産のご相談について<?= icon('arrow', 18) ?></a>
      </div>
    </div>
  </section>

  <!-- 3つの事業 -->
  <section class="section pillars" id="pillars">
    <div class="container">
      <?php foreach (['senior', 'ai-web', 'agri'] as $k => $slug): $s = $SERVICES[$slug]; ?>
      <article class="pillar reveal<?= $k % 2 ? ' pillar--rev' : '' ?>" style="--accent: <?= h($s['accent']) ?>">
        <div class="pillar__visual" aria-hidden="true">
          <span class="pillar__no"><?= h($s['no']) ?></span>
          <span class="pillar__icon"><?= icon($slug, 120) ?></span>
        </div>
        <div class="pillar__text">
          <p class="eyebrow"><?= h($s['no']) ?> <?= h(strtoupper($s['en'])) ?></p>
          <h2 class="pillar__title"><?= h($s['name']) ?></h2>
          <p class="pillar__lead"><?= h($s['lead']) ?></p>
          <p><?= h($s['desc']) ?></p>
          <ul class="tag-list"><?php foreach ($s['items'] as $it): ?><li><?= h($it[0]) ?></li><?php endforeach; ?></ul>
          <a class="text-link" href="/service/<?= h($slug) ?>/">詳しく見る<?= icon('arrow', 16) ?></a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- つなぐ仕組み -->
  <section class="section system" id="system">
    <div class="container">
      <div class="section-head reveal">
        <p class="eyebrow eyebrow--light">HOW WE CONNECT</p>
        <h2 class="section-title">なごみがつなぐ仕組み</h2>
        <p class="section-lead">ご相談から案件の掲載、マッチング、成約まで。なごみが中心となって、人と企業と専門家をつなぎます。</p>
      </div>
      <ol class="system-flow reveal">
        <li><span class="system-flow__icon"><?= icon('search', 30) ?></span><b>探す・相談する</b><p>お客様がサービスや案件を探し、なごみに相談します。</p></li>
        <li><span class="system-flow__icon"><?= icon('doc', 30) ?></span><b>案件を掲載する</b><p>企業の売却・買収のご希望を、匿名の案件情報として掲載します。</p></li>
        <li><span class="system-flow__icon"><?= icon('handshake', 30) ?></span><b>つなぐ</b><p>なごみが候補先と専門家をご紹介し、交渉を支えます。</p></li>
        <li><span class="system-flow__icon"><?= icon('check', 30) ?></span><b>成約・その先へ</b><p>成約後も、不動産や経営支援など次の課題に伴走します。</p></li>
      </ol>
    </div>
  </section>

  <!-- なごみについて -->
  <section class="section about-top" id="about">
    <div class="container about-top__inner">
      <div class="about-top__text reveal">
        <p class="eyebrow">ABOUT NAGOMI</p>
        <h2 class="section-title">なごみについて</h2>
        <p>株式会社なごみプロモーションは、2016年の設立以来、経営戦略、広告・印刷、ホームページ、補助金活用、コスト削減など、中小企業の経営をトータルにサポートしてきました。</p>
        <p>これまでの経験と人のつながりを生かし、M&amp;A・事業承継を入口に、企業と地域の未来をつなぐ総合ポータルへと歩みを進めています。</p>
        <div class="about-top__links">
          <a class="btn btn--navy" href="/about/">代表挨拶・企業理念<?= icon('arrow', 18) ?></a>
          <a class="btn btn--line" href="/company/">会社概要</a>
        </div>
      </div>
      <dl class="about-top__facts reveal">
        <div><dt>会社名</dt><dd><?= h(COMPANY_NAME) ?></dd></div>
        <div><dt>代表者</dt><dd><?= h(CEO_TITLE . '　' . CEO_NAME) ?></dd></div>
        <div><dt>設立</dt><dd>2016年4月</dd></div>
        <div><dt>拠点</dt><dd>東京本社（渋谷区西原）<br>茨城支社（稲敷市）</dd></div>
      </dl>
    </div>
  </section>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
