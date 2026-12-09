<?php
require __DIR__ . '/../inc/config.php';
form_boot();
$flash = $_SESSION['form_flash'] ?? null; unset($_SESSION['form_flash']);
$old = $flash['old'] ?? [];
$err = $flash['errors'] ?? [];
$type = $old['type'] ?? (string)($_GET['type'] ?? 'sell');
if (!isset(CONTACT_TYPES[$type])) $type = 'sell';
$case = $old['case'] ?? (string)($_GET['case'] ?? '');
if ($case !== '' && !case_find($case)) $case = '';
$v = fn($k) => h($old[$k] ?? '');
$e = fn($k) => isset($err[$k]) ? '<p class="form-error">' . h($err[$k]) . '</p>' : '';
$pageTitle = 'ご相談・お問い合わせ';
require __DIR__ . '/../inc/head.php';
require __DIR__ . '/../inc/header.php';
$hero = ['en' => 'CONTACT', 'title' => 'ご相談・お問い合わせ', 'lead' => 'ご相談は無料です。秘密は厳守いたします。担当者より2営業日以内にご連絡いたします。', 'crumbs' => ['' => 'お問い合わせ']];
require __DIR__ . '/../inc/page-hero.php';
?>
<main>
  <section class="section bg-ivory">
    <div class="container form-wrap">
      <?php if ($err): ?><p class="form-alert">入力内容をご確認ください。</p><?php endif; ?>
      <form method="post" action="/contact/send.php" data-contact-form novalidate>
        <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">
        <p class="hp"><label>ウェブサイト<input type="text" name="website" tabindex="-1" autocomplete="off"></label></p>
        <p class="form-row__label" style="margin-bottom:12px">ご相談の種類<span class="req">必須</span></p>
        <div class="form-type" style="grid-template-columns:repeat(4,1fr)">
          <?php foreach (CONTACT_TYPES as $k => $t): ?>
          <label><input type="radio" name="type" value="<?= h($k) ?>"<?= $type === $k ? ' checked' : '' ?>><span><b><?= h($t[0]) ?></b><small><?= h($t[1]) ?></small></span></label>
          <?php endforeach; ?>
        </div>

        <div class="form-row" data-show-for="sell buy">
          <label class="form-row__label" for="case">案件番号<span class="opt">任意</span></label>
          <div><input type="text" id="case" name="case" value="<?= h($case) ?>" placeholder="例：MA-0001"><p class="hint">特定の案件についてのお問い合わせの場合にご記入ください。</p></div>
        </div>
        <div class="form-row" data-show-for="sell">
          <label class="form-row__label" for="industry">業種<span class="opt">任意</span></label>
          <div><input type="text" id="industry" name="industry" value="<?= $v('industry') ?>" placeholder="例：製造業（食品）"></div>
        </div>
        <div class="form-row" data-show-for="sell">
          <label class="form-row__label" for="sales">年間売上の規模<span class="opt">任意</span></label>
          <div><select id="sales" name="sales"><option value="">選択してください</option><?php foreach (['5,000万円未満', '5,000万〜1億円', '1億〜3億円', '3億〜10億円', '10億円以上', '回答しない'] as $o): ?><option<?= ($old['sales'] ?? '') === $o ? ' selected' : '' ?>><?= h($o) ?></option><?php endforeach; ?></select></div>
        </div>
        <div class="form-row" data-show-for="buy">
          <label class="form-row__label" for="budget">ご予算<span class="opt">任意</span></label>
          <div><select id="budget" name="budget"><option value="">選択してください</option><?php foreach (['5,000万円未満', '5,000万〜1億円', '1億〜5億円', '5億円以上', '未定'] as $o): ?><option<?= ($old['budget'] ?? '') === $o ? ' selected' : '' ?>><?= h($o) ?></option><?php endforeach; ?></select></div>
        </div>
        <div class="form-row">
          <label class="form-row__label" for="company">会社名<span class="opt">任意</span></label>
          <div><input type="text" id="company" name="company" value="<?= $v('company') ?>" autocomplete="organization"></div>
        </div>
        <div class="form-row">
          <label class="form-row__label" for="name">お名前<span class="req">必須</span></label>
          <div><input type="text" id="name" name="name" value="<?= $v('name') ?>" autocomplete="name" required><?= $e('name') ?></div>
        </div>
        <div class="form-row">
          <label class="form-row__label" for="tel">電話番号<span class="req">必須</span></label>
          <div><input type="tel" id="tel" name="tel" value="<?= $v('tel') ?>" autocomplete="tel" required><?= $e('tel') ?></div>
        </div>
        <div class="form-row">
          <label class="form-row__label" for="email">メールアドレス<span class="req">必須</span></label>
          <div><input type="email" id="email" name="email" value="<?= $v('email') ?>" autocomplete="email" required><?= $e('email') ?></div>
        </div>
        <div class="form-row">
          <label class="form-row__label" for="contact_way">ご希望の連絡方法<span class="opt">任意</span></label>
          <div><select id="contact_way" name="contact_way"><?php foreach (['どちらでもよい', '電話', 'メール'] as $o): ?><option<?= ($old['contact_way'] ?? '') === $o ? ' selected' : '' ?>><?= h($o) ?></option><?php endforeach; ?></select></div>
        </div>
        <div class="form-row">
          <label class="form-row__label" for="message">ご相談内容<span class="req">必須</span></label>
          <div><textarea id="message" name="message" required placeholder="差し支えのない範囲でご記入ください。"><?= $v('message') ?></textarea><?= $e('message') ?></div>
        </div>
        <p class="form-agree"><label><input type="checkbox" name="agree" value="1"<?= ($old['agree'] ?? '') === '1' ? ' checked' : '' ?>> <a href="/privacy/" target="_blank">プライバシーポリシー</a>に同意する</label><?= $e('agree') ?></p>
        <p class="form-submit"><button class="btn btn--gold" type="submit">送信する<?= icon('arrow', 18) ?></button></p>
      </form>
    </div>
  </section>
</main>
<?php $hideCta = true; require __DIR__ . '/../inc/footer.php'; ?>
