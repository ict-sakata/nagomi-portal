<?php
require __DIR__ . '/../inc/config.php';
$pageTitle = 'なごみについて（代表挨拶・企業理念）';
require __DIR__ . '/../inc/head.php';
require __DIR__ . '/../inc/header.php';
$hero = ['en' => 'ABOUT NAGOMI', 'title' => 'なごみについて', 'lead' => '代表挨拶と企業理念', 'crumbs' => ['' => 'なごみについて']];
require __DIR__ . '/../inc/page-hero.php';
$photo = is_file(__DIR__ . '/../assets/img/ceo.jpg') ? '/assets/img/ceo.jpg' : '';
?>
<main>
  <section class="section">
    <div class="container message">
      <div class="message__photo reveal">
        <?php if ($photo): ?><img src="<?= h($photo) ?>" alt="<?= h(CEO_TITLE . ' ' . CEO_NAME) ?>"><?php else: ?><span>代表写真<br>（撮影後に差し替え）</span><?php endif; ?>
      </div>
      <div class="message__body reveal">
        <p class="eyebrow">MESSAGE</p>
        <h2 class="message__catch">人と人、企業と企業、<br>そして地域を、<br>和やかにつなぐ存在でありたい。</h2>
        <p>株式会社なごみプロモーションのホームページをご覧いただき、ありがとうございます。</p>
        <p>私たちは2016年の創業以来、中小企業の経営戦略、広告・印刷、ホームページ、補助金の活用、コスト削減など、経営者の皆さまの身近な相談相手として歩んでまいりました。多くの経営者とお話しするなかで痛感してきたのは、「会社を誰に託すか」「親のこれからをどうするか」「地域をどう元気にするか」といった悩みが、ひとつの分野だけでは解決できないということです。</p>
        <p>そこで私たちは、M&amp;A・事業承継を入口に、不動産、高齢者の身元引受・生活支援、AI・WEB、農業・地域創生、経営支援の6つの事業と、士業・専門家のネットワークをひとつにつなぐ「NAGOMI GLOBAL PORTAL」を立ち上げました。</p>
        <p>社名の「なごみ」には、関わるすべての方が和やかな気持ちで次の一歩を踏み出せるように、という願いを込めています。どんな小さなご相談でも、まずはお気軽にお声がけください。</p>
        <p class="message__sign"><?= h(COMPANY_NAME) ?>　<?= h(CEO_TITLE) ?><b><?= h(CEO_NAME) ?></b></p>
      </div>
    </div>
  </section>

  <section class="section bg-ivory">
    <div class="container">
      <div class="section-head reveal">
        <p class="eyebrow">PHILOSOPHY</p>
        <h2 class="section-title">企業理念</h2>
        <p class="section-lead">人と企業、地域の未来をつなぐ。</p>
      </div>
      <div class="values">
        <div class="value reveal"><p class="value__en">Connect</p><p class="value__ja">つなぐ</p><p>人と企業、企業と地域、そして専門家。分野の垣根を越えて、最適な相手と解決策をつなぎます。</p></div>
        <div class="value reveal"><p class="value__en">Sincerity</p><p class="value__ja">寄り添う</p><p>経営者やご家族の想いを第一に。秘密を守り、誠実に、最後まで伴走します。</p></div>
        <div class="value reveal"><p class="value__en">Future</p><p class="value__ja">未来を育てる</p><p>事業の承継、地域の活性化、AIの活用。次の世代へ価値をつなぐ取り組みを続けます。</p></div>
      </div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../inc/footer.php'; ?>
