<?php
// Geeft beveiligde bestanden alleen aan wie is ingelogd. Ondersteunt doorspoelen in video's.
require __DIR__ . '/auth.php';
if (!is_logged_in()) { http_response_code(403); exit('Log eerst in.'); }
session_write_close();
$dir = ($_GET['d'] ?? 'media') === 'downloads' ? 'downloads' : 'media';
$name = basename((string)($_GET['f'] ?? ''));
if ($name === '' || !preg_match('/^[a-z0-9._-]+$/', $name)) { http_response_code(404); exit; }
$path = __DIR__ . "/private/$dir/$name";
if (!is_file($path)) { http_response_code(404); exit; }
$types = ['mp4' => 'video/mp4', 'jpg' => 'image/jpeg', 'pdf' => 'application/pdf'];
$ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
$size = filesize($path); $start = 0; $end = $size - 1;
header('Content-Type: ' . ($types[$ext] ?? 'application/octet-stream'));
header('Accept-Ranges: bytes');
header('Cache-Control: private, max-age=86400');
header('Content-Disposition: ' . (isset($_GET['dl']) ? 'attachment' : 'inline') . '; filename="' . $name . '"');
if (isset($_SERVER['HTTP_RANGE']) && preg_match('/bytes=(\d*)-(\d*)/', $_SERVER['HTTP_RANGE'], $m)) {
  if ($m[1] === '' && $m[2] !== '') { $start = max(0, $size - (int)$m[2]); }
  else { $start = (int)$m[1]; if ($m[2] !== '') $end = min((int)$m[2], $size - 1); }
  if ($start > $end || $start >= $size) { http_response_code(416); header("Content-Range: bytes */$size"); exit; }
  http_response_code(206);
  header("Content-Range: bytes $start-$end/$size");
}
header('Content-Length: ' . ($end - $start + 1));
$fp = fopen($path, 'rb'); fseek($fp, $start); $left = $end - $start + 1;
while ($left > 0 && !feof($fp)) { $chunk = fread($fp, min(65536, $left)); echo $chunk; $left -= strlen($chunk); flush(); }
fclose($fp);
