<?php
// small svg icons, no internet needed
function icon($name){
    $icons = array(
      "eye"    => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
      "eyeoff" => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path d="M3 3l18 18"/>',
      "plus"   => '<path d="M12 5v14M5 12h14"/>',
      "edit"   => '<path d="M4 20h4L19 9l-4-4L4 16z"/>',
      "trash"  => '<path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/>',
      "logout" => '<path d="M15 4h4v16h-4M10 8l-4 4 4 4M6 12h10"/>',
      "home"   => '<path d="M3 11l9-8 9 8M5 10v10h14V10"/>',
      "pill"   => '<path d="M10.5 3.8a4.8 4.8 0 0 1 6.8 6.8l-6.7 6.7a4.8 4.8 0 0 1-6.8-6.8zM7 7.5l7 7"/>',
      "users"  => '<circle cx="9" cy="8" r="4"/><path d="M2 21c0-4 3-6 7-6s7 2 7 6M17 5a4 4 0 0 1 0 7M18 15c2.500 .5 4 2.500 4 6"/>',
      "alert"  => '<path d="M12 3L2 21h20zM12 10v5M12 18v.1"/>',
      "clock"  => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/>',
      "menu"   => '<path d="M4 7h16M4 12h16M4 17h16"/>',
      "box"    => '<path d="M3 7l9-4 9 4-9 4zM3 7v10l9 4 9-4V7M12 11v10"/>',
      "chart"  => '<path d="M4 4v16h16M8 16v-5M13 16V8M18 16v-3"/>',
      "bell"   => '<path d="M6 16v-5a6 6 0 0 1 12 0v5l2 2H4zM10 21h4"/>',
      "peso"   => '<path d="M8 20V4h5a4 4 0 0 1 0 8H8M5 9h11M5 13h11"/>'
    );

    return '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">'.$icons[$name].'</svg>';
}

// pharmacy logo
function logo(){
    return '<svg class="logo" viewBox="0 0 48 48">
      <rect width="48" height="48" rx="13" fill="#fff"/>
      <path d="M19 9h10v10h10v10H29v10H19V29H9V19h10z" fill="#0b5d57"/>
      <g transform="rotate(-45 24 24)"><rect x="14" y="20" width="20" height="8" rx="4" fill="#5eead4"/><rect x="23.500" y="20" width="1.500" height="8" fill="#0b5d57"/></g>
    </svg>';
}
?>
