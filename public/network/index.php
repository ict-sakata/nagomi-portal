<?php
require __DIR__ . '/../inc/config.php';
$pageTitle = '専門家ネットワーク';
require __DIR__ . '/../inc/head.php';
require __DIR__ . '/../inc/header.php';
$hero = ['en' => 'NETWORK', 'title' => '専門家ネットワーク', 'lead' => '士業や協力会社と連携し、ご相談の内容に合わせて最適な専門家とおつなぎします。', 'crumbs' => ['' => '専門家ネットワーク'], 'image' => '21/9'];
require __DIR__ . '/../inc/page-hero.php';
$pros = [
    ['doc', '弁護士', '契約書の確認や、M&Aにともなう法的な手続きをサポートします。'],
    ['doc', '税理士・公認会計士', '企業価値の算定、税務面の検討、財務の調査を担います。'],
    ['doc', '司法書士', '登記手続きや、相続・成年後見に関する手続きをサポートします。'],
    ['doc', '行政書士', '許認可の手続きや、身元引受にともなう書類作成を支援します。'],
    ['doc', '社会保険労務士', '従業員の雇用や労務面の引継ぎをサポートします。'],
    ['realestate', '提携不動産会社', '不動産の売買・賃貸の仲介を、免許を持つ提携先が担います。'],
    ['ai-web', 'Web・システム制作会社', 'ホームページ制作、AI活用、システム開発を担います。'],
    ['senior', '介護・福祉事業者', '施設のご紹介や、生活支援サービスの提供で連携します。'],
    ['agri', '農業・地域の事業者', '農産物の生産・販売や、地域ビジネスで連携します。'],
];
?>
<main>
  <section class="section bg-ivory">
    <div class="container">
      <div class="network-grid">
        <?php foreach ($pros as $p): ?>
        <div class="network-card reveal"><?= icon($p[0], 30) ?><h3><?= h($p[1]) ?></h3><p><?= h($p[2]) ?></p></div>
        <?php endforeach; ?>
      </div>
      <p class="note" style="margin-top:32px">※ 掲載している分野は連携の一例です。提携先の詳細は、ご相談の内容に応じてご紹介します。</p>
      <div class="nda-box"><?= icon('handshake', 28) ?><p><b>協力会社・専門家の皆さまへ</b>なごみの専門家ネットワークにご参加いただける士業・企業の皆さまを募集しています。<a href="/contact/?type=other" style="color:var(--gold)">お問い合わせフォーム</a>よりご連絡ください。</p></div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../inc/footer.php'; ?>
