<?php
require __DIR__ . '/../inc/config.php';
$pageTitle = 'ご利用の流れ';
require __DIR__ . '/../inc/head.php';
require __DIR__ . '/../inc/header.php';
$hero = ['en' => 'FLOW', 'title' => 'ご利用の流れ', 'lead' => 'M&Aのご相談から成約までの一般的な流れです。ほかの事業のご相談も、まずは無料相談からお気軽にどうぞ。', 'crumbs' => ['' => 'ご利用の流れ']];
require __DIR__ . '/../inc/page-hero.php';
$steps = [
    ['無料相談', 'お電話またはフォームからご連絡ください。ご状況やお考えを丁寧にうかがいます。どの事業に当てはまるか分からないご相談も歓迎です。', '相談無料・秘密厳守'],
    ['秘密保持契約の締結', '具体的なお話に入る前に、秘密保持契約を締結します。会社名や決算内容などの情報は厳重に管理します。', ''],
    ['案件の整理・掲載', '売却をご希望の場合は、企業が特定されない形の案件情報（ノンネーム情報）を作成し、ご了承のうえで掲載します。買収をご希望の場合は、条件に合う案件をご紹介します。', ''],
    ['お相手のご紹介・面談', '候補先をご紹介し、トップ面談の場を設けます。お互いの想いや条件を確かめ合います。', ''],
    ['条件交渉・基本合意', '譲渡価格やスキーム、従業員の処遇などの条件を調整し、基本合意を結びます。必要に応じて専門家が調査を行います。', '士業・専門家と連携'],
    ['最終契約・成約', '最終契約を締結し、成約となります。成約後の引継ぎや、不動産・経営面のご相談にも引き続き対応します。', ''],
];
?>
<main>
  <section class="section bg-ivory">
    <div class="container">
      <ol class="flow-list">
        <?php foreach ($steps as $st): ?>
        <li class="flow-item reveal">
          <div class="flow-item__num" aria-hidden="true"></div>
          <div class="flow-item__body"><h3><?= h($st[0]) ?></h3><p><?= h($st[1]) ?></p><?php if ($st[2]): ?><span class="flow-item__tag"><?= h($st[2]) ?></span><?php endif; ?></div>
        </li>
        <?php endforeach; ?>
      </ol>
      <p class="note center">※ 手数料・報酬体系は、ご相談時にご説明いたします。</p>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../inc/footer.php'; ?>
