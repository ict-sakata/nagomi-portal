<?php
/**
 * トップページ案B（高須さんのイメージ画像をもとにした紺×金のデザイン）
 * 現在のトップ（/）は残したまま、比較用に /b/ で表示します。
 */
require_once __DIR__ . '/../inc/config.php';
$css = '/assets/css/b.css?v=' . filemtime(__DIR__ . '/../assets/css/b.css');
$img = fn(string $f) => img_if($f);
$home = TOP_VARIANT === 'b' ? '/' : '/b/';   // 案Bがトップのドメインでは / がホーム
$nav = [
    [$home, 'ホーム', 'Home'],
    ['/service/', '事業案内', 'Our Business'],
    ['/ma/', 'M&A案件', 'M&A'],
    ['/realestate/', '不動産案件', 'Real Estate'],
    ['/service/ai-web/', 'アフィリエイト広告', 'Affiliate'],
    ['/company/', '会社概要', 'Company'],
    ['/contact/', 'お問い合わせ', 'Contact'],
];
$cards = [
    ['ma', 'M&A', '企業の未来をつなぐ', '事業の譲渡・買収を通じて、<br>新たな成長と価値を創造します。', '/ma/', 'M&A案件を見る', 'mv-02.jpg', 'handshake'],
    ['re', '不動産', '価値ある資産を次の世代へ', '提携する不動産会社と連携し、<br>事業用・投資用不動産のご相談にお応えします。', '/realestate/', '詳しく見る', 'service-realestate.jpg', 'building'],
    ['ad', 'アフィリエイト広告', '広がる広告の可能性', '広告主とパートナーをつなぎ、<br>成果を生み出す仕組みを提供します。', '/service/ai-web/', '詳しく見る', 'mv-01.jpg', 'globe'],
];
$icons = [
    'handshake' => '<path d="M2 14l5-5 4 2 3-3 4 1 4 4"/><path d="M7 9l6 6a1.5 1.5 0 0 0 2-2l-3-3"/><path d="M10 17l1 1a1.5 1.5 0 0 0 2-2"/><path d="M18 9l4 4-4 4"/>',
    'building'  => '<path d="M4 21V7l8-4 8 4v14"/><path d="M9 21v-5h6v5"/><path d="M8 10h2M14 10h2M8 13h2M14 13h2"/>',
    'globe'     => '<rect x="3" y="4" width="18" height="12" rx="1"/><path d="M2 20h20"/><circle cx="12" cy="10" r="3.5"/><path d="M8.5 10h7M12 6.5c1.2 1 1.2 6 0 7M12 6.5c-1.2 1-1.2 6 0 7"/>',
];
?><!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h(BRAND_EN) ?>｜<?= h(COMPANY_NAME) ?></title>
<meta name="robots" content="noindex, nofollow">
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Noto+Sans+JP:wght@400;500;700&family=Shippori+Mincho+B1:wght@500;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= h($css) ?>">
</head>
<body>
<header class="b-header">
  <div class="b-header__inner">
    <a class="b-logo" href="<?= h($home) ?>" aria-label="<?= h(BRAND_EN) ?> ホーム">
      <svg class="b-logo__mark" viewBox="0 0 48 48" aria-hidden="true"><defs><linearGradient id="lg1" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#2f6fd6"/><stop offset="1" stop-color="#0b2a5e"/></linearGradient><linearGradient id="lg2" x1="0" y1="1" x2="1" y2="0"><stop offset="0" stop-color="#1f8a5b"/><stop offset="1" stop-color="#7fc8a9"/></linearGradient></defs><circle cx="24" cy="24" r="21" fill="url(#lg1)"/><path d="M8 30c8-2 18-10 30-22-4 14-14 26-30 22z" fill="url(#lg2)" opacity=".95"/><path d="M12 34c10-1 20-8 28-18" stroke="#fff" stroke-width="2.2" fill="none" stroke-linecap="round"/></svg>
      <span class="b-logo__text"><?= str_replace(' ', '<br>', h(BRAND_EN)) ?></span>
    </a>
    <nav class="b-nav" id="b-nav" aria-label="メインメニュー">
      <ul>
        <?php foreach ($nav as $i => [$url, $ja, $en]): ?>
        <li><a href="<?= h($url) ?>"<?= $i === 0 ? ' class="is-current"' : '' ?>><span><?= h($ja) ?></span><small><?= h($en) ?></small></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>
    <a class="b-header__cta" href="/contact/"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="1.5"/><path d="M3 7l9 6 9-6"/></svg>お問い合わせ</a>
    <button class="b-menu" type="button" aria-controls="b-nav" aria-expanded="false" aria-label="メニューを開く"><i></i><i></i><i></i></button>
  </div>
</header>

<main>
  <section class="b-hero">
    <div class="b-hero__bg" style="<?= $img('service-ma.jpg') ? 'background-image:url(' . h($img('service-ma.jpg')) . ')' : '' ?>"></div>
    <svg class="b-hero__globe" viewBox="0 0 800 400" aria-hidden="true">
      <defs><radialGradient id="glow" cx="50%" cy="100%" r="70%"><stop offset="0" stop-color="#7fb4ff" stop-opacity=".55"/><stop offset="1" stop-color="#7fb4ff" stop-opacity="0"/></radialGradient></defs>
      <ellipse cx="400" cy="520" rx="560" ry="330" fill="url(#glow)"/>
      <ellipse cx="400" cy="520" rx="520" ry="300" fill="none" stroke="#cfe2ff" stroke-opacity=".55" stroke-width="1.2"/>
      <g fill="#fff" class="b-hero__lights"><?php for ($i = 0; $i < 46; $i++): $x = 80 + ($i * 137) % 640; $y = 260 + ($i * 53) % 120; ?><circle cx="<?= $x ?>" cy="<?= $y ?>" r="<?= 1 + $i % 3 * .6 ?>" style="animation-delay:<?= ($i % 9) * .35 ?>s"/><?php endfor; ?></g>
    </svg>
    <div class="b-hero__copy">
      <h1 class="b-hero__title">集中、繋ぐ、残す</h1>
      <p class="b-hero__sub">人・企業・地域・そして未来をつなぐ</p>
      <p class="b-hero__en">Connecting People, Business and Tomorrow</p>
    </div>
  </section>

  <section class="b-cards" aria-label="主な事業">
    <?php foreach ($cards as [$key, $name, $catch, $text, $url, $btn, $photo, $icon]): ?>
    <a class="b-card b-card--<?= h($key) ?>" href="<?= h($url) ?>">
      <span class="b-card__photo" style="<?= $img($photo) ? 'background-image:url(' . h($img($photo)) . ')' : '' ?>"></span>
      <span class="b-card__head"><svg viewBox="0 0 24 24" aria-hidden="true"><?= $icons[$icon] ?></svg><b><?= h($name) ?></b></span>
      <span class="b-card__catch"><?= h($catch) ?></span>
      <span class="b-card__text"><?= $text ?></span>
      <span class="b-card__btn"><?= h($btn) ?><i>›</i></span>
    </a>
    <?php endforeach; ?>
  </section>

  <section class="b-partners">
    <h2 class="b-partners__title">信頼のパートナーシップで、ビジネスの可能性を広げます</h2>
    <div class="b-partners__row">
      <div class="b-partner">
        <span class="b-partner__logo b-partner__logo--1" aria-hidden="true"></span>
        <p><small>株式会社</small><b>わんわんわん</b><span>業務提携・バックシステム</span></p>
      </div>
      <div class="b-partner">
        <span class="b-partner__logo b-partner__logo--2" aria-hidden="true"></span>
        <p><b>株式会社キャンバス</b><span>業務提携・バックシステム</span></p>
      </div>
      <p class="b-partners__more">その他、優れたパートナー企業と連携し<br>多彩なサービスを展開しています。</p>
    </div>
    <p class="b-partners__note">※パートナー企業名・ロゴは仮表示です（掲載のご了承とロゴデータをいただいてから差し替えます）</p>
  </section>

  <section class="b-vision" style="<?= $img('mv-04.jpg') ? 'background-image:url(' . h($img('mv-04.jpg')) . ')' : '' ?>">
    <div class="b-vision__inner">
      <div class="b-vision__left">
        <h2>人と社会のつながりを、未来へ</h2>
        <p><?= h(BRAND_EN) ?>は、<br>人・企業・地域の架け橋として、<br>より良い社会の実現を目指します。</p>
      </div>
      <div class="b-vision__right">
        <h3>私たちの想い</h3>
        <p>ビジネスの力で人と人をつなぎ、<br>地域と世界に新しい価値を創造します。</p>
        <a class="b-pill b-pill--gold" href="/company/">会社概要を見る<i>›</i></a>
      </div>
    </div>
  </section>

  <section class="b-cta">
    <div class="b-cta__inner">
      <div>
        <h2>まずは、お気軽にご相談ください</h2>
        <p>ビジネスの可能性を一緒に広げていきましょう</p>
      </div>
      <a class="b-cta__btn" href="/contact/"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="1.5"/><path d="M3 7l9 6 9-6"/></svg>お問い合わせはこちら<i>›</i></a>
    </div>
  </section>
</main>

<footer class="b-footer">
  <div class="b-footer__inner">
    <a class="b-logo b-logo--light" href="<?= h($home) ?>"><svg class="b-logo__mark" viewBox="0 0 48 48" aria-hidden="true"><circle cx="24" cy="24" r="21" fill="#2f6fd6"/><path d="M8 30c8-2 18-10 30-22-4 14-14 26-30 22z" fill="#4fb38a"/><path d="M12 34c10-1 20-8 28-18" stroke="#fff" stroke-width="2.2" fill="none" stroke-linecap="round"/></svg><span class="b-logo__text"><?= str_replace(' ', '<br>', h(BRAND_EN)) ?></span></a>
    <ul class="b-footer__nav"><?php foreach ($nav as [$url, $ja]): ?><li><a href="<?= h($url) ?>"><?= h($ja) ?></a></li><?php endforeach; ?></ul>
  </div>
  <div class="b-footer__bottom">
    <p>人と社会のつながりを、未来へ</p>
    <p><?= h(COMPANY_NAME) ?>　<?= h($COMPANY['本社'] ?? '') ?></p>
    <small>© <?= date('Y') ?> <?= h(BRAND_EN) ?>. All Rights Reserved.</small>
  </div>
</footer>
<?php if (IS_PREVIEW && TOP_VARIANT !== 'b'): ?><div class="b-preview">トップ案B（確認用）　<a href="/">現在のトップを見る</a></div><?php endif; ?>
<script>
document.querySelector('.b-menu').addEventListener('click', e => {
  const b = e.currentTarget, open = b.getAttribute('aria-expanded') !== 'true';
  b.setAttribute('aria-expanded', open); document.getElementById('b-nav').classList.toggle('is-open', open);
});
</script>
</body>
</html>
