<?php
require __DIR__ . '/auth.php';
if (isset($_GET['uit'])) { $_SESSION = []; session_destroy(); header('Location: ./#inloggen'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $pw = (string)($_POST['wachtwoord'] ?? '');
  if (hash_equals($SITE_PASSWORD, $pw)) {
    session_regenerate_id(true);
    $_SESSION['plato_ok'] = true;
    $naar = $_POST['naar'] ?? '';
    header('Location: ' . ($naar === 'premiere' ? 'premiere.php' : 'films.php' . ($naar === 'downloads' ? '#downloads' : ''))); exit;
  }
  sleep(1);
  $naar = in_array($_POST['naar'] ?? '', ['downloads', 'premiere'], true) ? $_POST['naar'] : '';
  header('Location: ./?fout=1' . ($naar ? '&naar=' . $naar : '') . '#inloggen'); exit;
}
header('Location: ./#inloggen');
