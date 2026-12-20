<?php
// Contactformulier: stuurt een vraag naar maarten@despreukenmaker.nl
require __DIR__ . '/auth.php';
const NAAR = 'maarten@despreukenmaker.nl';
function terug($s) { header('Location: ./?contact=' . $s . '#contact'); exit; }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') terug('');
// Spam-vallen: verborgen veld moet leeg zijn, en het formulier moet langer dan 3 seconden open hebben gestaan
if (!empty($_POST['website']) || (time() - (int)($_POST['t'] ?? 0)) < 3) terug('ok');
// Hooguit 3 berichten per bezoek per uur
$_SESSION['contact'] = array_filter($_SESSION['contact'] ?? [], fn($t) => $t > time() - 3600);
if (count($_SESSION['contact']) >= 3) terug('teveel');

$naam   = trim(mb_substr(strip_tags($_POST['naam'] ?? ''), 0, 80));
$email  = trim($_POST['email'] ?? '');
$vraag  = trim(mb_substr(strip_tags($_POST['vraag'] ?? ''), 0, 3000));
if ($naam === '' || $vraag === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) terug('mist');

$naam = preg_replace('/[\r\n]+/', ' ', $naam);
$onderwerp = '=?UTF-8?B?' . base64_encode('Vraag via despreukenmaker.nl van ' . $naam) . '?=';
$tekst = "Naam: $naam\nE-mail: $email\n\n$vraag\n\n-- \nVerstuurd via het contactformulier op despreukenmaker.nl";
$headers = implode("\r\n", [
  'From: De Spreukenmaker <' . NAAR . '>',
  'Reply-To: ' . $email,
  'Content-Type: text/plain; charset=UTF-8',
  'Content-Transfer-Encoding: 8bit',
]);
if (mail(NAAR, $onderwerp, $tekst, $headers, '-f' . NAAR)) {
  $_SESSION['contact'][] = time();
  terug('ok');
}
terug('fout');
