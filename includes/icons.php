<?php
/** Consistent local SVG icon set. Names and paths are application-owned, never supplied as SVG by users. */
function sdoIcon(string $name, string $class = ''): string {
    $paths = [
        'home'=>'<path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1Z"/>',
        'appeals'=>'<path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9H13a8.5 8.5 0 0 1 8 8v.5Z"/><path d="M8 10h8M8 14h5"/>',
        'incoming'=>'<path d="M4 4h16v16H4zM4 14h5l2 3h2l2-3h5M12 4v7m-3-3 3 3 3-3"/>',
        'incoming_dtszn'=>'<path d="M5 3h10l4 4v14H5zM15 3v5h4M12 10v7m-3-3 3 3 3-3"/>',
        'outgoing'=>'<path d="m22 2-7 20-4-9-9-4 20-7ZM22 2 11 13"/>',
        'internal'=>'<rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 8h8M8 12h8M8 16h5"/>',
        'correspondence'=>'<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 6 9 7 9-7"/>',
        'orders'=>'<path d="M5 3h10l4 4v14H5zM15 3v5h4M8 12h8M8 16h5"/><path d="m8 8 1 1 2-2"/>',
        'archive'=>'<rect x="3" y="3" width="18" height="5" rx="1"/><path d="M5 8v13h14V8M10 12h4"/>',
        'admin'=>'<path d="M12 3 3 7v6c0 5 9 9 9 9s9-4 9-9V7l-9-4Z"/><path d="m8 12 3 3 5-6"/>',
        'settings'=>'<path d="M4 7h16M4 17h16"/><circle cx="9" cy="7" r="3" fill="currentColor" fill-opacity=".06"/><circle cx="15" cy="17" r="3" fill="currentColor" fill-opacity=".06"/>',
        'plus'=>'<path d="M12 5v14M5 12h14"/>',
        'calendar'=>'<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18M8 15h2M14 15h2"/>',
        'activity'=>'<path d="M3 3v18h18M7 14l4-5 4 3 6-8"/>',
        'recent'=>'<path d="M8 3h8l4 4v14H4V3h4ZM15 3v5h5M8 12h8M8 16h5"/>',
        'logout'=>'<path d="M9 5H4v14h5M13 8l4 4-4 4M8 12h13"/>',
        'chevron'=>'<path d="m9 5 7 7-7 7"/>',
        'menu'=>'<path d="M4 6h16M4 12h16M4 18h16"/>',
        'company'=>'<path d="M4 21V5l8-3v19M12 8h8v13M2 21h20M7 7v1M7 11v1M7 15v1M16 11v1M16 15v1"/>',
        'attention'=>'<circle cx="12" cy="12" r="9"/><path d="M12 7v6M12 17h.01"/>',
        'share'=>'<path d="M21 12a9 9 0 1 1-9-9v9Z"/><path d="M15 3.5A9 9 0 0 1 20.5 9H15Z"/>',
        'check'=>'<path d="m5 12 4 4L19 6"/>',
    ];
    $body=$paths[$name]??$paths['internal'];
    return '<svg class="ui-icon '.htmlspecialchars($class,ENT_QUOTES,'UTF-8').'" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'.$body.'</svg>';
}

