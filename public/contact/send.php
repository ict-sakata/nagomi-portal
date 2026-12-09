<?php
/** お問い合わせ送信処理（CSRF・ハニーポット・連投制限・通知メール・自動返信） */
require __DIR__ . '/../inc/config.php';
form_boot();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /contact/'); exit; }

$in = fn(string $k): string => trim(str_replace(["\r\n", "\r"], "\n", (string)($_POST[$k] ?? '')));
$data = [];
foreach (['type', 'case', 'industry', 'sales', 'budget', 'company', 'name', 'tel', 'email', 'contact_way', 'message', 'agree'] as $k) $data[$k] = $in($k);
if (!isset(CONTACT_TYPES[$data['type']])) $data['type'] = 'other';

if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? ''))) { http_response_code(400); exit('セッションの有効期限が切れました。お手数ですが、もう一度フォームからお送りください。'); }
if ($in('website') !== '') { header('Location: /contact/thanks.php'); exit; }
if (!empty($_SESSION['last_sent']) && time() - $_SESSION['last_sent'] < 30) { http_response_code(429); exit('短時間に連続して送信されました。しばらくしてから再度お試しください。'); }

$errors = [];
if ($data['name'] === '' || mb_strlen($data['name']) > 50) $errors['name'] = 'お名前を入力してください。';
if (!preg_match('/^[0-9\-]{10,13}$/', mb_convert_kana($data['tel'], 'n'))) $errors['tel'] = '電話番号を正しく入力してください。';
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'メールアドレスを正しく入力してください。';
if ($data['message'] === '' || mb_strlen($data['message']) > 3000) $errors['message'] = 'ご相談内容を3000文字以内で入力してください。';
if ($data['agree'] !== '1') $errors['agree'] = 'プライバシーポリシーへの同意が必要です。';
foreach (['case', 'industry', 'company', 'sales', 'budget', 'contact_way'] as $k) if (mb_strlen($data[$k]) > 100) $data[$k] = mb_substr($data[$k], 0, 100);
if ($errors) { $_SESSION['form_flash'] = ['old' => $data, 'errors' => $errors]; header('Location: /contact/'); exit; }

mb_language('Japanese');
mb_internal_encoding('UTF-8');
$label = CONTACT_TYPES[$data['type']][0];
$clean = fn(string $s) => str_replace(["\r", "\n"], '', $s);
$rows = ['ご相談の種類' => $label, '案件番号' => $data['case'], '業種' => $data['industry'], '売上規模' => $data['sales'], '予算' => $data['budget'], '会社名' => $data['company'], 'お名前' => $data['name'], '電話番号' => $data['tel'], 'メール' => $data['email'], '連絡方法' => $data['contact_way']];
$body = "ホームページからご相談がありました。\n\n";
foreach ($rows as $k => $val) if ($val !== '') $body .= "{$k}：{$val}\n";
$body .= "ご相談内容：\n{$data['message']}\n\n送信日時：" . date('Y-m-d H:i:s') . "\n";
$from = mb_encode_mimeheader($MAIL_CONFIG['from_name']) . " <{$MAIL_CONFIG['from']}>";
$ok = mb_send_mail($MAIL_CONFIG['to'], "【HP】{$label}のご相談（{$clean($data['name'])} 様）", $body . 'IP：' . ($_SERVER['REMOTE_ADDR'] ?? '') . "\n", "From: {$from}\r\nReply-To: {$clean($data['email'])}", '-f' . $MAIL_CONFIG['from']);
if ($ok && $MAIL_CONFIG['auto_reply']) {
    $reply = "{$data['name']} 様\n\nこのたびは" . COMPANY_NAME . "へご相談いただき、誠にありがとうございます。\n以下の内容で承りました。担当者より2営業日以内にご連絡いたします。\n\n----------------------------------------\n{$body}----------------------------------------\n\n※本メールは送信専用です。お急ぎの場合はお電話（" . TEL . "）でご連絡ください。\n\n" . COMPANY_NAME . "\n";
    mb_send_mail($data['email'], '【' . COMPANY_NAME . '】ご相談を受け付けました', $reply, "From: {$from}", '-f' . $MAIL_CONFIG['from']);
}
if (!$ok) { error_log('[contact] mail send failed'); http_response_code(500); exit('送信に失敗しました。お手数ですが、お電話（' . h(TEL) . '）でお問い合わせください。'); }
$_SESSION['last_sent'] = time();
$_SESSION['csrf'] = bin2hex(random_bytes(32));
header('Location: /contact/thanks.php');
exit;
