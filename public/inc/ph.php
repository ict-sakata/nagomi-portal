<?php
/** 写真・動画の差し替え枠（グレー）。ph('16/9', '外観写真') */
function ph(string $ratio, string $label = '', string $class = '', string $file = ''): string
{
    $img = $file !== '' && is_file(__DIR__ . '/../assets/img/' . $file) ? '<img src="/assets/img/' . h($file) . '" alt="" loading="lazy">' : '';
    return '<div class="ph ' . h($class) . '" style="--ratio:' . h($ratio) . '">' . ($img ?: '<span class="ph__label">' . h($label) . '<em>' . h(str_replace('/', ':', $ratio)) . '</em></span>') . '</div>';
}
