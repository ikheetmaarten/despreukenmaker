<?php
require __DIR__ . '/auth.php';
require __DIR__ . '/appnav.php';
if (!is_logged_in()) { $naar = ($_GET['naar'] ?? '') === 'downloads' ? '?naar=downloads' : ''; header('Location: ./' . $naar . '#inloggen'); exit; }
$m = fn($f) => 'file.php?f=' . rawurlencode($f);
$dl = fn($f, $d = 'media') => 'file.php?d=' . $d . '&dl=1&f=' . rawurlencode($f);
$slug = fn($n) => 'film-' . trim(preg_replace('/[^a-z0-9]+/', '-', strtolower(iconv('UTF-8', 'ASCII//TRANSLIT', $n))), '-');
// [naam, tekening, illustratie, film, tweede film]
$kids = [
 ['Abel','abel-1','abel','abel-2',null],['Abel 2','wessel','wessel-1','wessel-2',null],['Daan','daan','daan-1','daan-2',null],['Evani','evani','evani-1','evani-2',null],
 ['Fiene','fiene','fiene-1','fiene-1',null],['Finn','finn','finn-1','finn-2',null],['Flynn','flinn','flinn-1','flinn-2',null],
 ['Floyd','floyd','floyd-1','floyd-2',null],['Isolde','isolde','isolde-1','isolde-2',null],['Juul','juul','juul-1','juul-2',null],
 ['Link','link','link-1','link-2',null],['Lukas','lukas','lukas-1','lukas-2',null],['Quinn','quinn','quinn-1','quinn-2',null],
 ['Siem','siem','siem-1','siem-2',null],['Siem 2','wessel-3','wessel-4','wessel-4','wessel-5'],
 ['Thijs','thijs','thijs-1','thijs-2',null],['Wessel','zon','zon-1','zon',null],
];
$mars = [['Iedereen op Mars · deel 1','samen-1'],['Iedereen op Mars · deel 2','samen-2'],['Iedereen op Mars · deel 3','samen-3'],['Marsman de Derde · op ontdekking','marsman-1'],['Marsman de Derde · in het donker','marsman-2']];
$teams = [
 ['Hoe leefden de hobbitmensen?','Agent Professor Famelicus · codewoord “Sokken op Mars”',[['Presentatie','hobbitmensen.pdf'],['De hele chat met de agent','chat-hobbitmensen.pdf']]],
 ['Leven op Mars','Agent Marsman de Derde · codewoord “mars”',[['Presentatie','leven-op-mars.pdf'],['Het gesprek met de AI','marsmannetjes-prompt-hulp.pdf']]],
 ['Leven bij 200 °C','Agent Meneer Gekkie',[['Presentatie','meneer-gekkie-200-graden.pdf'],['Het gesprek met de agent','ruimtezoektocht-meneer-gekkie.pdf']]],
 ['De prehistorische reuzenpinguïn','Presentatie om zelf verder in te vullen',[['Presentatie','reuzenpinguin.pdf']]],
 ['Het leven van een egel','Van het eerste nest tot het einde van zijn leven',[['Presentatie','het-leven-van-een-egel.pdf']]],
];
$les = [['De presentatie van de ochtend','presentatie-ai-onderzoeksdag.pdf'],['De werkbladen','werkbladen.pdf'],['Van tekening naar illustratie (de prompts)','van-tekening-naar-illustratie.pdf']];
?>
<!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="utf-8">
<meta name="robots" content="noindex, nofollow">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>De films · Plato</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=PT+Sans:wght@400;700&display=swap">
<link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
<style>
.sec{padding:clamp(28px,4vw,56px) max(5vw,20px)}
.wrap{max-width:1240px;margin:0 auto}
.sec h1,.sec h2{font-size:clamp(32px,5vw,56px);line-height:1.02;margin:0 0 10px;font-weight:800}
.intro{color:var(--soft);max-width:64ch;margin:0 0 28px}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,300px),1fr));gap:28px}
.kid{padding:18px;display:flex;flex-direction:column;gap:12px}
.kid h3{margin:0;font-size:24px;text-align:center}
.kid .stack{max-width:100%}
.links{display:flex;flex-wrap:wrap;gap:8px;justify-content:center}
.mars{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,340px),1fr));gap:24px}
.mars .card{overflow:hidden}
.mars video{width:100%;aspect-ratio:16/9;object-fit:contain;background:#000;display:block}
.mars .cb{padding:14px 16px;display:flex;flex-direction:column;gap:10px}
.mars h3{margin:0;font-size:20px}
.teams{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,420px),1fr));gap:20px}
.team{padding:22px;display:flex;flex-direction:column;gap:10px}
.team h3{margin:0;font-size:22px}
.team p{margin:0;color:var(--pink);font-size:15px}
</style>
<link rel="icon" href="favicon.svg" type="image/svg+xml"><link rel="icon" href="favicon.ico" sizes="any"><link rel="apple-touch-icon" href="apple-touch-icon.png">
</head>
<body class="has-tabbar">
<canvas id="sky" aria-hidden="true"></canvas>
<?php app_nav('films'); ?>
<main>
<section class="sec" id="films" aria-labelledby="hf"><div class="wrap">
<p class="kick">Level 5 · Tot leven wekken</p>
<h1 id="hf">De films van de klas</h1>
<p class="intro">Tik op een plaatje om te zien hoe een tekening een film werd. Verderop: <a href="#mars">Samen op Mars</a>, <a href="#onderzoek">het onderzoek</a> en <a href="#lesmateriaal">lesmateriaal</a>.</p>
<nav class="namen" aria-labelledby="hnamen"><h2 id="hnamen">Zoek je film</h2><p>Tik op een naam.</p><ul>
<?php foreach ($kids as [$n]): ?><li><a href="#<?= e($slug($n)) ?>"><?= e($n) ?></a></li><?php endforeach; ?>
</ul></nav>
<div class="grid">
<?php foreach ($kids as [$n, $d, $i, $v, $v2]): $layers = array_values(array_filter([[$d,'img','Tekening'], $i ? [$i,'img','Illustratie'] : null, $v ? [$v,'vid','Film'] : null, $v2 ? [$v2,'vid','Film 2'] : null])); ?>
<article class="card kid" id="<?= e($slug($n)) ?>">
<h3><?= e($n) ?></h3>
<div class="stack" data-stack role="group" aria-label="<?= e($n) ?>: klik voor de volgende stap">
<?php foreach ($layers as [$f, $t, $lab]): ?>
<div class="layer<?= $t === 'vid' ? ' contain' : '' ?>"><?php if ($t === 'img'): ?><img loading="lazy" src="<?= e($m($f . '.jpg')) ?>" alt="<?= e($lab . ' van ' . $n) ?>"><?php else: ?><video preload="none" src="<?= e($m($f . '.mp4')) ?>" poster="<?= e($m($f . '-poster.jpg')) ?>" loop playsinline controls aria-label="<?= e($lab . ' van ' . $n) ?>"></video><?php endif; ?></div>
<?php endforeach; ?>
</div>
<div class="steps"><?php foreach ($layers as $k => [, , $lab]): ?><button type="button"><?= ($k + 1) . ' · ' . e($lab) ?></button><?php endforeach; ?></div>
<div class="save"><span>Opslaan</span>
<?php if ($v): ?><a href="<?= e($dl($v . '.mp4')) ?>" aria-label="Film van <?= e($n) ?> opslaan">Film</a><?php endif; ?>
<?php if ($v2): ?><a href="<?= e($dl($v2 . '.mp4')) ?>" aria-label="Film 2 van <?= e($n) ?> opslaan">Film 2</a><?php endif; ?>
<a href="<?= e($dl($d . '.jpg')) ?>" aria-label="Tekening van <?= e($n) ?> opslaan">Tekening</a>
<?php if ($i): ?><a href="<?= e($dl($i . '.jpg')) ?>" aria-label="Illustratie van <?= e($n) ?> opslaan">Illustratie</a><?php endif; ?>
</div>
<a class="terug" href="#hnamen">↑ Andere naam kiezen</a>
</article>
<?php endforeach; ?>
</div>
</div></section>

<section class="sec" id="mars" aria-labelledby="hm"><div class="wrap">
<p class="kick">Bonus</p><h2 id="hm">Samen op Mars</h2>
<p class="intro">Alle personages samen in één film, en de onderzoeksagent van team Mars in actie.</p>
<div class="mars">
<?php foreach ($mars as [$n, $v]): ?>
<article class="card"><video preload="none" controls playsinline src="<?= e($m($v . '.mp4')) ?>" poster="<?= e($m($v . '-poster.jpg')) ?>" aria-label="<?= e($n) ?>"></video>
<div class="cb"><h3><?= e($n) ?></h3><div class="links" style="justify-content:flex-start"><a class="btn" href="<?= e($dl($v . '.mp4')) ?>">Film opslaan</a></div></div></article>
<?php endforeach; ?>
</div>
</div></section>

<section class="sec" id="onderzoek" aria-labelledby="ho"><div class="wrap">
<p class="kick">Levels 1 tot 4 en 6</p><h2 id="ho">Het onderzoek</h2>
<p class="intro">De presentaties van de teams en de gesprekken met hun onderzoeksagent.</p>
<div class="teams">
<?php foreach ($teams as [$t, $a, $files]): ?>
<article class="card team"><h3><?= e($t) ?></h3><p><?= e($a) ?></p><div class="links" style="justify-content:flex-start">
<?php foreach ($files as [$l, $f]): ?><a class="btn" href="<?= e($dl($f, 'downloads')) ?>"><?= e($l) ?> (PDF)</a><?php endforeach; ?>
</div></article>
<?php endforeach; ?>
</div>
</div></section>

<section class="sec" id="lesmateriaal" aria-labelledby="hl"><div class="wrap">
<p class="kick">Voor ouders en leerkrachten</p><h2 id="hl">Lesmateriaal</h2>
<p class="intro">Thuis verder? Dit gebruikten we tijdens de les.</p>
<div class="teams">
<?php foreach ($les as [$l, $f]): ?><article class="card team"><h3><?= e($l) ?></h3><div class="links" style="justify-content:flex-start"><a class="btn" href="<?= e($dl($f, 'downloads')) ?>">Downloaden (PDF)</a></div></article><?php endforeach; ?>
<article class="card team"><h3>De spreukenmaker</h3><div class="links" style="justify-content:flex-start"><a class="btn" href="spreukenmaker.html">Openen</a></div></article>
</div>
</div></section>

<section class="sec" id="downloads" aria-labelledby="hd"><div class="wrap">
<p class="kick">Alles op één plek</p><h2 id="hd">Alle downloads</h2>
<p class="intro">Klik op een knop om het bestand direct op te slaan.</p>
<div class="card team" style="margin-bottom:20px"><h3>Films van de klas</h3><div class="links" style="justify-content:flex-start">
<?php foreach ($kids as [$n, , , $v, $v2]): if ($v): ?><a class="btn" href="<?= e($dl($v . '.mp4')) ?>"><?= e($n) ?></a><?php endif; if ($v2): ?><a class="btn" href="<?= e($dl($v2 . '.mp4')) ?>"><?= e($n) ?> (2)</a><?php endif; endforeach; ?>
<?php foreach ($mars as [$n, $v]): ?><a class="btn" href="<?= e($dl($v . '.mp4')) ?>"><?= e($n) ?></a><?php endforeach; ?>
</div></div>
<div class="card team" style="margin-bottom:20px"><h3>Tekeningen en illustraties</h3><div class="links" style="justify-content:flex-start">
<?php foreach ($kids as [$n, $d, $i]): ?><a class="btn ghost" href="<?= e($dl($d . '.jpg')) ?>">Tekening <?= e($n) ?></a><?php if ($i): ?><a class="btn ghost" href="<?= e($dl($i . '.jpg')) ?>">Illustratie <?= e($n) ?></a><?php endif; endforeach; ?>
</div></div>
<div class="card team"><h3>Presentaties, onderzoek en lesmateriaal (PDF)</h3><div class="links" style="justify-content:flex-start">
<?php foreach ($teams as [$t, , $files]): foreach ($files as [$l, $f]): ?><a class="btn" href="<?= e($dl($f, 'downloads')) ?>"><?= e($t . ' · ' . $l) ?></a><?php endforeach; endforeach; ?>
<?php foreach ($les as [$l, $f]): ?><a class="btn" href="<?= e($dl($f, 'downloads')) ?>"><?= e($l) ?></a><?php endforeach; ?>
</div></div>
</div></section>
</main>
<footer class="appfoot">Vragen over de films of de les? <a href="./#contact">Neem contact op</a> of mail <a href="mailto:maarten@despreukenmaker.nl">maarten@despreukenmaker.nl</a>.</footer>
<script src="app.js?v=<?= filemtime(__DIR__ . '/app.js') ?>"></script>
</body>
</html>
