<?php
/**
 * NAGOMI GLOBAL PORTAL 共通設定
 * 会社情報・連絡先・登録情報はこのファイルだけで管理します。
 */
declare(strict_types=1);

/*
 * 社名・ロゴ・画像フォルダなど「差し替える可能性があるもの」はここに集めています。
 * 作品集用のコピーでは、同じフォルダに inc/config.site.php を置き、
 * 同名の define() を先に書けば、このファイルを編集せずに架空の社名へ差し替えられます。
 * 例: <?php define('COMPANY_NAME', '株式会社サンプル'); define('BRAND_EN', 'SAMPLE'); define('IMG_DIR', 'assets/img-works');
 */
if (is_file(__DIR__ . '/config.site.php')) {
    require __DIR__ . '/config.site.php';
}
foreach ([
    'SITE_NAME'    => 'NAGOMI GLOBAL PORTAL',
    'SITE_CATCH'   => '人と企業、地域の未来をつなぐ。',
    'COMPANY_NAME' => '株式会社なごみプロモーション',
    'COMPANY_SHORT'=> 'なごみプロモーション',
    'COMPANY_EN'   => 'NAGOMI PROMOTION Co., Ltd.',
    'BRAND_EN'     => 'NAGOMI PROMOTION',   // 案Bのロゴ・コピーライト
    'BRAND_LOGO'   => 'nagomi',             // 案Aのロゴ
    'CEO_TITLE'    => '代表取締役',
    'CEO_NAME'     => '高須 和彦',
    'TEL'          => '090-8680-9338',
    'TEL_LINK'     => '09086809338',
    'TEL_HOURS'    => '受付 平日 9:00〜18:00',
    'EMAIL'        => 'k.takasu420@gmail.com',
    'IMG_DIR'      => 'assets/img',         // 写真・動画のフォルダ（public からの相対パス）
    'TOP_VARIANT'  => str_starts_with($_SERVER['HTTP_HOST'] ?? '', 'nagomi-b.') ? 'b' : 'a', // トップのデザイン a=白基調 / b=紺×金
] as $k => $v) {
    defined($k) || define($k, $v);
}

/** 画像・動画のURLとファイルパス（IMG_DIR を切り替えると全ページの写真が入れ替わります） */
function img_url(string $file): string { return '/' . trim(IMG_DIR, '/') . '/' . $file; }
function img_file(string $file): string { return dirname(__DIR__) . '/' . trim(IMG_DIR, '/') . '/' . $file; }
function img_if(string $file): string { return is_file(img_file($file)) ? img_url($file) : ''; }

const IS_PREVIEW    = true;
/** M&A成約実績の件数（高須さんに確認後に数字を入れる。空の間は確認用表示では「〇件」、本番では非表示） */
const MA_DEALS      = '';   // true の間は noindex と「確認用」表示を出す

/** 会社概要（値が空の行は表示しません） */
$COMPANY = [
    '会社名'         => COMPANY_NAME . '（' . COMPANY_EN . '）',
    '代表者'         => CEO_TITLE . '　' . CEO_NAME,
    '設立'           => '2016年4月20日',
    '本社'           => '〒151-0066 東京都渋谷区西原2-1-2 ガーデンハウスB1',
    '支社'           => '茨城県稲敷市須賀津993',
    '電話番号'       => TEL,
    'メール'         => EMAIL,
    '法人番号'       => '7010401124514',
    '適格請求書発行事業者登録番号' => '',   // 例: T7010401124514（登録済みの場合のみ記入）
];

/**
 * 登録・許認可（実際に取得しているものだけ記入。空なら会社概要・各事業ページに表示しません）
 * 例: ['name' => 'M&A支援機関登録', 'number' => '登録番号 ○○○○', 'service' => 'ma'],
 *     ['name' => '宅地建物取引業免許', 'number' => '東京都知事（1）第000000号', 'service' => 'realestate'],
 *     ['name' => '有料職業紹介事業許可', 'number' => '13-ユ-000000', 'service' => 'ai-web'],
 */
$LICENSES = [];

/** 事業内容（会社概要用） */
$BUSINESS_LIST = [
    'M&A仲介・事業承継支援',
    '不動産事業',
    '高齢者身元引受・生活支援事業',
    'AI・WEBマーケティング事業',
    '広告・人材紹介事業',
    '農業・地域活性化事業',
];

// メール送信設定は config.local.php（Git管理外）で上書きします。
$MAIL_CONFIG = [
    'to'         => EMAIL,
    'from'       => 'no-reply@nagomi-pro.com',
    'from_name'  => COMPANY_NAME,
    'auto_reply' => true,
];
if (is_file(__DIR__ . '/config.local.php')) {
    require __DIR__ . '/config.local.php';
}

require_once __DIR__ . '/data/services.php';
require_once __DIR__ . '/data/cases.php';
require_once __DIR__ . '/icons.php';
require_once __DIR__ . '/ph.php';

function h(?string $s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function licenses_for(?string $service = null): array
{
    global $LICENSES;
    return array_values(array_filter($LICENSES, fn($l) => $service === null || ($l['service'] ?? '') === $service));
}

function form_boot(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
        session_start();
    }
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
}

/** 現在のパスがナビ項目に該当するか */
function nav_active(string $prefix): string
{
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    if ($prefix === '/') return $path === '/' ? ' is-active' : '';
    return str_starts_with($path, $prefix) ? ' is-active' : '';
}

/** お問い合わせの種類 */
const CONTACT_TYPES = [
    'sell'       => ['会社・事業の売却', '後継者・事業整理のご相談'],
    'buy'        => ['企業買収', '譲受け・事業拡大のご相談'],
    'realestate' => ['不動産', '売買・賃貸・事業用物件'],
    'senior'     => ['身元引受・生活支援', '身元保証・相続・終活'],
    'ai-web'     => ['AI・WEB・広告', 'ホームページ・集客・AI活用'],
    'agri'       => ['農業・地域創生', '米・農産物・地域事業'],
    'matching'   => ['経営支援・マッチング', '経営相談・専門家紹介'],
    'other'      => ['その他', '取材・提携・その他'],
];
