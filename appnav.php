<?php
// Gedeelde bovenbalk + onderbalk (telefoon) voor de pagina's achter de inlog.
function app_nav(string $huidig): void {
  $items = [
    ['films',     'films.php#films',     'Films',     '<path d="M4 5h16v14H4z"/><path d="M4 9h16M8 5v4M12 5v4M16 5v4"/>'],
    ['premiere',  'premiere.php',        'Première',  '<path d="M12 3l2.6 5.6 6 .7-4.5 4.1 1.2 6L12 16.4 6.7 19.4l1.2-6L3.4 9.3l6-.7z"/>'],
    ['downloads', 'films.php#downloads', 'Downloads', '<path d="M12 4v11"/><path d="M7 10l5 5 5-5"/><path d="M5 20h14"/>'],
    ['home',      './',                  'Begin',     '<path d="M4 11l8-7 8 7"/><path d="M6 10v10h12V10"/>'],
  ];
  $ico = fn($p) => '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $p . '</svg>';
  echo '<header class="appbar"><a class="home" href="./"><span aria-hidden="true">←</span> Toverspreuken</a>';
  echo '<nav class="appnav" aria-label="Hoofdmenu">';
  foreach ($items as [$k, $href, $lab, $p]) if ($k !== 'home') echo '<a href="' . $href . '"' . ($k === $huidig ? ' aria-current="page"' : '') . '>' . $ico($p) . '<span>' . $lab . '</span></a>';
  echo '</nav><a class="uit" href="login.php?uit=1">Uitloggen</a></header>';
  echo '<nav class="tabbar" aria-label="Snel naar">';
  foreach ($items as [$k, $href, $lab, $p]) echo '<a href="' . $href . '"' . ($k === $huidig ? ' aria-current="page"' : '') . '>' . $ico($p) . '<span>' . $lab . '</span></a>';
  echo '</nav>';
}
