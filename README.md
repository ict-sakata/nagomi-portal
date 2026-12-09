# NAGOMI GLOBAL PORTAL（確認用）

株式会社なごみプロモーションの総合ポータルサイトの確認用版です。PHPのインクルードで作っており、第1期でWordPressテーマへ移植する前提です。

## 差し替えるところ
- 会社情報・電話・メール・成約件数・登録許認可: `public/inc/config.php`
  - `MA_DEALS` に件数を入れると表示（空の間は確認用表示で「〇件 件数確認中」、本番では非表示）
  - `$LICENSES` は実際に取得しているものだけ記入（空なら表示しない）
  - `IS_PREVIEW` を false にすると確認用バーと noindex が消える（.htaccess と robots.txt も本番用に直す）
- 6事業の文言: `public/inc/data/services.php`
- M&A案件: `public/inc/data/cases.php`（`sample => true` は架空の掲載イメージ）
- 代表写真: `public/assets/img/ceo.jpg` を置くと「なごみについて」に表示

## デプロイ
carehome-sample と同じ GitHub Actions（main に push で rsync）。Secrets: XSERVER_HOST / XSERVER_USER / XSERVER_SSH_KEY / XSERVER_PATH（任意 XSERVER_PORT, MAIL_TO, MAIL_FROM）。
funs.jp のサブドメインに置く間は、.htaccess の FCGIWrapper で PHP 8.3 を使う（__DOCROOT__ はデプロイ時に置換）。

## ローカル確認
`php -S 127.0.0.1:8080 -t public`
