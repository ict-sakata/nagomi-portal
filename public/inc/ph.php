<?php
/** 写真・動画の差し替え枠（グレー）。ph('16/9', '外観写真') */
function ph(string $ratio, string $label = '', string $class = '', string $file = ''): string
{
    $dir = __DIR__ . '/../assets/img/';
    $img = '';
    if ($file !== '') {
        $base = preg_replace('/\.[a-z0-9]+$/i', '', $file);
        if (is_file($dir . $base . '.mp4')) {
            // 動画（音声なし・自動再生・ループ）。同名jpgがあればポスター画像に使う
            $poster = is_file($dir . $base . '.jpg') ? ' poster="/assets/img/' . h($base) . '.jpg"' : '';
            $img = '<video src="/assets/img/' . h($base) . '.mp4"' . $poster . ' autoplay muted loop playsinline preload="metadata" aria-hidden="true"></video>';
        } elseif (is_file($dir . $file)) {
            $img = '<img src="/assets/img/' . h($file) . '" alt="" loading="lazy">';
        }
    }
    return '<div class="ph ' . h($class) . '" style="--ratio:' . h($ratio) . '">' . ($img ?: '<span class="ph__label">' . h($label) . '<em>' . h(str_replace('/', ':', $ratio)) . '</em></span>') . '</div>';
}
