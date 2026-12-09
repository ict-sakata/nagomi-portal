<?php
require __DIR__ . '/../inc/config.php';
$pageTitle = '送信完了';
require __DIR__ . '/../inc/head.php';
require __DIR__ . '/../inc/header.php';
$hero = ['en' => 'THANK YOU', 'title' => 'ご相談を受け付けました', 'crumbs' => ['/contact/' => 'お問い合わせ', '' => '送信完了']];
require __DIR__ . '/../inc/page-hero.php';
?>
<main><section class="section"><div class="container prose">
  <p>お問い合わせいただき、誠にありがとうございます。ご入力のメールアドレスに確認メールをお送りしました。</p>
  <p>担当者より2営業日以内にご連絡いたします。お急ぎの場合はお電話（<a href="tel:<?= h(TEL_LINK) ?>"><?= h(TEL) ?></a>）でご連絡ください。</p>
  <p><a class="btn btn--navy" href="/">トップページへ</a></p>
</div></section></main>
<?php $hideCta = true; require __DIR__ . '/../inc/footer.php'; ?>
