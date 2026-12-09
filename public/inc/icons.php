<?php
/** 細線アイコン（stroke=currentColor） */
function icon(string $name, int $size = 24): string
{
    $p = [
        'ma'         => '<path d="M3 12h4l3-3 4 4 3-3h4"/><path d="M7 12l3 3a2 2 0 0 0 3 0l1-1"/><path d="M3 8v8M21 8v8"/>',
        'realestate' => '<path d="M3 21h18"/><path d="M5 21V8l7-5 7 5v13"/><path d="M9 21v-6h6v6"/><path d="M10 10h4"/>',
        'senior'     => '<circle cx="12" cy="7" r="3"/><path d="M5 21c0-4 3-7 7-7s7 3 7 7"/><path d="M12 14v3"/><path d="M9 18l3-1 3 1"/>',
        'ai-web'     => '<rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8M12 17v4"/><circle cx="9" cy="10.5" r="1.2"/><circle cx="15" cy="10.5" r="1.2"/><path d="M9 10.5h6"/>',
        'agri'       => '<path d="M12 21V9"/><path d="M12 13c-4 0-6-3-6-6 4 0 6 3 6 6z"/><path d="M12 11c0-4 2-7 6-7 0 4-2 7-6 7z"/><path d="M6 21h12"/>',
        'matching'   => '<circle cx="6" cy="6" r="2.5"/><circle cx="18" cy="6" r="2.5"/><circle cx="12" cy="18" r="2.5"/><path d="M8 7.5l2.8 8M16 7.5l-2.8 8M8.5 6h7"/>',
        'arrow'      => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'phone'      => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>',
        'mail'       => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
        'check'      => '<path d="M5 12l5 5L20 7"/>',
        'lock'       => '<rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>',
        'map'        => '<path d="M12 21s-7-6-7-11a7 7 0 0 1 14 0c0 5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
        'chat'       => '<path d="M4 5h16v11H9l-5 4z"/>',
        'doc'        => '<path d="M6 3h9l4 4v14H6z"/><path d="M14 3v5h5M9 13h7M9 17h7"/>',
        'handshake'  => '<path d="M3 12l4-4 5 3 5-3 4 4-9 7z"/>',
        'search'     => '<circle cx="11" cy="11" r="6"/><path d="M20 20l-4.5-4.5"/>',
        'menu'       => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'close'      => '<path d="M6 6l12 12M18 6L6 18"/>',
    ][$name] ?? '';
    return '<svg class="icon" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $p . '</svg>';
}
