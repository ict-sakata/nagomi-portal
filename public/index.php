<?php
require __DIR__ . '/inc/config.php';
// nagomi-b.〜 のドメインでは案B（紺×金）をトップに出す
if (TOP_VARIANT === 'b') { require __DIR__ . '/b/index.php'; return; }
$pageTitle = '';
$bodyClass = 'is-home';
$showLoader = true;
$headerOverlay = true;
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
$slides = [
    ['00', 'philosophy', '人と企業、<br>地域の未来をつなぐ。', '/about/', 'mv-01.jpg'],
    ['01', 'succession', '大切に育てた会社を、<br>次の担い手へ。', '/service/ma/', 'mv-02.jpg'],
    ['02', 'life', 'ひとりでも、<br>安心して歳を重ねられるように。', '/service/senior/', 'mv-03.jpg'],
    ['03', 'region', '土から、<br>地域の明日を育てる。', '/service/agri/', 'mv-04.jpg'],
];
$pick = array_slice(cases_of(), 0, 4);
$deals = array_slice(cases_of(), 0, 6);
?>
<main>
  <!-- main visual -->
  <section class="mv" data-mv>
    <div class="mv__slides">
      <?php foreach ($slides as $i => $s): ?>
      <div class="mv__slide<?= $i === 0 ? ' is-active' : '' ?>" data-slide>
        <div class="mv__media"><?= ph('16/9', 'メインビジュアル（写真または動画）', 'ph--dark ph--fill', $s[4]) ?></div>
        <div class="mv__copy">
          <p class="mv__num"><span><?= h($s[0]) ?></span><?= h($s[1]) ?></p>
          <h2 class="mv__title"><?= $s[2] ?></h2>
          <a class="mv__more" href="<?= h($s[3]) ?>">詳しく見る<i></i></a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <h1 class="mv__brand"><span><?= h(SITE_NAME) ?></span><b><?= h(COMPANY_NAME) ?></b></h1>
    <ol class="mv__pager" aria-label="スライド">
      <?php foreach ($slides as $i => $s): ?>
      <li><button type="button" class="<?= $i === 0 ? 'is-active' : '' ?>" data-goto="<?= $i ?>" aria-label="スライド<?= $i + 1 ?>"><span><?= h($s[0]) ?></span><i></i></button></li>
      <?php endforeach; ?>
    </ol>
    <a class="mv__scroll" href="#pickup">scroll</a>
  </section>

  <!-- pick up -->
  <section class="sec pickup" id="pickup">
    <div class="wrap">
      <header class="sec-head sec-head--inline">
        <h2 class="sec-head__en">pick up</h2>
        <p class="sec-head__ja">新着の案件情報</p>
      </header>
      <ul class="pickup__list">
        <?php foreach ($pick as $c): ?>
        <li class="fade">
          <a href="/ma/case/?id=<?= h($c['id']) ?>" class="pickup__item">
            <?= ph('4/3', '案件イメージ', 'ph--zoom', 'case-' . strtolower($c['id']) . '.jpg') ?>
            <p class="pickup__meta"><span><?= h(date('Y.m.d', strtotime($c['date']))) ?></span><span><?= h(CASE_TYPES[$c['type']]) ?></span><?php if (!empty($c['sample'])): ?><span class="pickup__sample">掲載イメージ</span><?php endif; ?></p>
            <p class="pickup__title"><?= h($c['title']) ?></p>
          </a>
        </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>

  <!-- philosophy -->
  <section class="sec philosophy">
    <div class="wrap wrap--narrow">
      <p class="philosophy__en fade">connecting people, companies<br>and the future of communities.</p>
      <h2 class="philosophy__title fade">「和（なご）み」で、<br>人と事業をつなぐ。</h2>
      <div class="philosophy__body fade">
        <p>会社を誰かに託したい。新しい事業を始めたい。親のこれからが心配だ。<br>経営と暮らしの悩みは、ひとつの分野だけでは解決できないことがほとんどです。</p>
        <p><?= h(COMPANY_SHORT) ?>は、M&amp;Aを入口に、不動産、シニアライフ、AI・WEB、農業・地域事業まで、<br class="sp-none">6つの事業と専門家のネットワークをひとつにつなぐ総合ポータルです。</p>
      </div>
      <a class="link-line fade" href="/about/">代表挨拶・企業理念<i></i></a>
    </div>
  </section>

  <!-- service -->
  <section class="sec service" id="service">
    <div class="wrap">
      <header class="sec-head">
        <h2 class="sec-head__en">service</h2>
        <p class="sec-head__ja">6つの事業</p>
      </header>
      <ol class="service__list">
        <?php foreach ($SERVICES as $slug => $s): ?>
        <li class="service__item fade">
          <a href="/service/<?= h($slug) ?>/">
            <?= ph('3/2', $s['name'] . 'の写真', 'ph--zoom', 'service-' . $slug . '.jpg') ?>
            <div class="service__text">
              <p class="service__no"><?= h($s['no']) ?><span><?= h(strtolower($s['en'])) ?></span></p>
              <h3 class="service__name"><?= h($s['name']) ?></h3>
              <p class="service__desc"><?= h($s['short']) ?></p>
            </div>
          </a>
        </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </section>

  <!-- deals -->
  <section class="sec deals" id="deals">
    <div class="wrap">
      <header class="sec-head sec-head--row">
        <div>
          <h2 class="sec-head__en">deals</h2>
          <p class="sec-head__ja">M&amp;A 売却・買収案件情報</p>
        </div>
        <div class="deals__side">
          <?php if (MA_DEALS !== '' || IS_PREVIEW): ?>
          <p class="deals__count"><span>成約実績</span><b><?= MA_DEALS !== '' ? h(MA_DEALS) : '00' ?></b><span>件</span><?php if (MA_DEALS === ''): ?><em class="todo">件数確認中</em><?php endif; ?></p>
          <?php endif; ?>
          <p class="deals__note">企業名が特定されない範囲で公開しています。<br>詳細は秘密保持契約の締結後にご案内します。</p>
        </div>
      </header>
      <ul class="deal-list">
        <?php foreach ($deals as $i => $c): ?>
        <li class="fade">
          <a class="deal-row" href="/ma/case/?id=<?= h($c['id']) ?>">
            <span class="deal-row__no"><?= sprintf('%02d', $i + 1) ?></span>
            <span class="deal-row__type deal-row__type--<?= h($c['type']) ?>"><?= h(CASE_TYPES[$c['type']]) ?></span>
            <span class="deal-row__title"><?= h($c['title']) ?><?php if (!empty($c['sample'])): ?><small>掲載イメージ</small><?php endif; ?></span>
            <span class="deal-row__meta"><?= h($c['industry']) ?><br><?= h($c['pref']) ?></span>
            <span class="deal-row__price"><?= h($c['type'] === 'sell' ? $c['sales'] : $c['price']) ?></span>
            <i class="deal-row__arrow"></i>
          </a>
        </li>
        <?php endforeach; ?>
      </ul>
      <div class="btns fade">
        <a class="btn-line" href="/ma/sell/">売却案件を見る<i></i></a>
        <a class="btn-line" href="/ma/buy/">買収希望を見る<i></i></a>
      </div>
    </div>
  </section>

  <!-- real estate / flow / network -->
  <section class="sec links3">
    <div class="wrap">
      <ul class="links3__list">
        <li class="fade"><a href="/realestate/"><?= ph('4/5', '不動産の写真', 'ph--zoom') ?><p class="links3__en">real estate</p><p class="links3__ja">不動産情報</p><p class="links3__desc">提携する不動産会社と連携し、売買・賃貸・事業用物件のご相談にお応えします。</p></a></li>
        <li class="fade"><a href="/flow/"><?= ph('4/5', '相談風景の写真', 'ph--zoom') ?><p class="links3__en">flow</p><p class="links3__ja">ご利用の流れ</p><p class="links3__desc">無料相談から秘密保持契約、マッチング、成約まで。</p></a></li>
        <li class="fade"><a href="/network/"><?= ph('4/5', '専門家の写真', 'ph--zoom') ?><p class="links3__en">network</p><p class="links3__ja">専門家ネットワーク</p><p class="links3__desc">士業・協力会社と連携し、最適な専門家とおつなぎします。</p></a></li>
      </ul>
    </div>
  </section>

  <!-- company -->
  <section class="sec company-top">
    <div class="company-top__media fade"><?= ph('16/9', '会社・代表の写真', 'ph--zoom') ?></div>
    <div class="company-top__text fade">
      <h2 class="sec-head__en">company</h2>
      <p class="sec-head__ja">会社情報</p>
      <p class="company-top__lead">2016年の設立以来、中小企業の経営をトータルにサポートしてきた経験と人のつながりを生かし、企業と地域の未来をつなぐ総合ポータルへ。</p>
      <ul class="company-top__links">
        <li><a class="link-line" href="/about/">代表挨拶・企業理念<i></i></a></li>
        <li><a class="link-line" href="/company/">会社概要<i></i></a></li>
      </ul>
    </div>
  </section>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
