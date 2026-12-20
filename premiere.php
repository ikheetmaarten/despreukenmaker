<?php
require __DIR__ . '/auth.php';
require __DIR__ . '/appnav.php';
if (!is_logged_in()) { header('Location: ./?naar=premiere#inloggen'); exit; }
$m = fn($f) => 'file.php?f=' . rawurlencode($f);
$dl = fn($f) => 'file.php?d=media&dl=1&f=' . rawurlencode($f);

// De vijf premièrefilms. Zet een film live door de mp4 in private/media te zetten
// en de bestandsnaam bij 'film' in te vullen (bijvoorbeeld 'parfis.mp4').
// 'poster' = plaatje in private/media; laat leeg voor het spreukenmaker-logo.
$premiere = [
  ['nr' => 1, 'titel' => 'Parfis the movie', 'tekst' => 'Diep in een grot ligt iemand te slapen. Wat gebeurt er als hij wakker wordt?', 'poster' => 'parfis-poster.jpg', 'film' => null],
  ['nr' => 2, 'titel' => 'Het leven van een egel', 'tekst' => 'Midden in het bos vinden twee vrienden een klein egeltje. Wat gaat er met hem gebeuren?', 'poster' => 'egel-poster.jpg', 'film' => null],
  ['nr' => 3, 'titel' => 'Film 3', 'tekst' => 'De titel blijft nog even geheim.', 'poster' => null, 'film' => null],
  ['nr' => 4, 'titel' => 'Film 4', 'tekst' => 'De titel blijft nog even geheim.', 'poster' => null, 'film' => null],
  ['nr' => 5, 'titel' => 'Film 5', 'tekst' => 'De titel blijft nog even geheim.', 'poster' => null, 'film' => null],
];
$live = count(array_filter($premiere, fn($f) => $f['film']));
?>
<!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="utf-8">
<meta name="robots" content="noindex, nofollow">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Première · De Spreukenmaker</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=PT+Sans:wght@400;700&family=Cormorant+Garamond:wght@500;600&display=swap">
<link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
<style>

/* Het doek */
.stage{position:relative;max-width:1240px;margin:8px auto 0;padding:0 max(3vw,16px)}
.stage{position:relative}
.screen{position:relative;aspect-ratio:16/9;border-radius:18px;overflow:hidden;background:#12061f;box-shadow:0 0 0 1px rgba(255,255,255,.08),0 30px 90px rgba(229,12,126,.28),0 0 140px rgba(143,92,255,.18)}
.screen video{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block}
.curtain{position:absolute;top:0;bottom:0;width:51%;z-index:3;pointer-events:none;
 background:repeating-linear-gradient(90deg,#5c0a35 0 22px,#8d1352 22px 40px,#6b0c3e 40px 58px);
 box-shadow:inset 0 -40px 60px rgba(0,0,0,.45);transition:transform 1.8s cubic-bezier(.7,0,.2,1)}
.curtain.l{left:0;transform-origin:left}
.curtain.r{right:0;transform-origin:right}
.open .curtain.l{transform:translateX(-102%)}
.open .curtain.r{transform:translateX(102%)}
.valance{position:absolute;left:0;right:0;top:0;height:6%;z-index:4;background:radial-gradient(circle at 50% 0,#a3195f 70%,transparent 72%) 0 100%/48px 26px repeat-x,linear-gradient(#a3195f,#7a0f47) 0 0/100% calc(100% - 13px) no-repeat;filter:drop-shadow(0 4px 6px rgba(0,0,0,.4))}
.sound{position:absolute;right:calc(max(3vw,16px) + 14px);bottom:14px;z-index:5;border:0;border-radius:999px;background:rgba(0,0,0,.55);color:#fff;font:700 14px 'Montserrat',Arial,sans-serif;padding:10px 16px;min-height:44px;cursor:pointer;backdrop-filter:blur(6px)}
.sound:hover{background:var(--mag)}
@media (max-width:600px){.sound{position:static;display:flex;margin:10px auto 0;background:var(--mag)}.screen{border-radius:12px}}
.stage{margin-top:16px}

.marquee{text-align:center;padding:clamp(28px,5vw,56px) 20px 8px}
.marquee .kick{letter-spacing:.32em}
.marquee h1{font-family:'Cormorant Garamond',Georgia,serif;font-weight:600;font-size:clamp(44px,8vw,104px);letter-spacing:.08em;margin:.1em 0 .1em;line-height:1}
.marquee p{color:var(--soft);max-width:60ch;margin:0 auto}
.bulbs{display:flex;justify-content:center;gap:14px;margin:18px 0 0}
.bulbs i{width:10px;height:10px;border-radius:50%;background:#f6b73c;box-shadow:0 0 12px #f6b73c;animation:blink 1.2s infinite}
.bulbs i:nth-child(2n){animation-delay:.6s}
@keyframes blink{50%{opacity:.25;box-shadow:none}}

.sec{padding:clamp(28px,4vw,56px) max(5vw,20px)}
.wrap{max-width:1240px;margin:0 auto}
.reel{display:grid;grid-template-columns:repeat(6,1fr);gap:24px}
.film{grid-column:span 3;position:relative;display:flex;flex-direction:column;overflow:hidden;padding:0}
.film.big{grid-column:span 6}

@media (max-width:600px){.reel{grid-template-columns:1fr}.film,.film.big{grid-column:auto}}
.poster{position:relative;aspect-ratio:16/9;background:#12061f center/cover no-repeat;overflow:hidden}
.film.big .poster{aspect-ratio:21/9}
.poster img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
.poster.wait img{filter:saturate(.75) brightness(.55)}
.poster .lock{position:absolute;inset:0;display:grid;place-items:end center;padding-bottom:18px!important;text-align:center;padding:16px}
.poster .lock span{font:800 13px 'Montserrat',Arial,sans-serif;letter-spacing:.22em;text-transform:uppercase;background:rgba(17,17,19,.7);border:1px solid rgba(255,255,255,.25);border-radius:999px;padding:10px 18px;backdrop-filter:blur(4px)}
.nr{position:absolute;left:14px;top:12px;z-index:2;font:800 13px 'Montserrat',Arial,sans-serif;letter-spacing:.18em;background:var(--mag);border-radius:999px;padding:6px 12px}
.play{position:absolute;inset:0;margin:auto;width:84px;height:84px;border-radius:50%;border:0;background:rgba(229,12,126,.92);color:#fff;font-size:30px;cursor:pointer;box-shadow:0 0 0 10px rgba(229,12,126,.25);transition:transform .2s}
.play:hover{transform:scale(1.08)}
.fb{padding:16px 18px 20px;display:flex;flex-direction:column;gap:6px}
.fb h3{margin:0;font-size:22px}
.film.big .fb h3{font-family:'Cormorant Garamond',Georgia,serif;font-size:clamp(30px,4vw,46px);letter-spacing:.04em}
.fb p{margin:0;color:var(--soft)}
.fb .btn{align-self:flex-start;margin-top:6px;min-height:40px;padding:8px 14px;font-size:14px}

/* Bioscoopzaal */
.zaal{position:fixed;inset:0;z-index:50;background:rgba(5,2,10,.94);display:none;place-items:center;padding:20px}
.zaal.on{display:grid}
.zaal video{width:min(1200px,100%);max-height:84vh;border-radius:12px;background:#000}
.zaal button{position:absolute;right:18px;top:18px;min-height:44px;border:0;border-radius:999px;padding:10px 18px;font:700 15px 'Montserrat',Arial,sans-serif;background:#fff;color:#111;cursor:pointer}
@media (prefers-reduced-motion:reduce){.curtain{transition:none}.bulbs i{animation:none}}
</style>
<link rel="icon" href="favicon.svg" type="image/svg+xml"><link rel="icon" href="favicon.ico" sizes="any"><link rel="apple-touch-icon" href="apple-touch-icon.png">
</head>
<body class="has-tabbar">
<canvas id="sky" aria-hidden="true"></canvas>
<?php app_nav('premiere'); ?>
<main>
<section class="stage" aria-label="Trailer">
<div class="screen" id="screen">
<video id="intro" src="assets/premiere-trailer.mp4" poster="assets/premiere-logo.jpg" muted playsinline preload="auto"></video>
<div class="valance" aria-hidden="true"></div>
<div class="curtain l" aria-hidden="true"></div><div class="curtain r" aria-hidden="true"></div>
</div>
<button class="sound" id="sound" type="button">▶ Trailer met geluid</button>
</section>

<div class="marquee">
<p class="kick">De Spreukenmaker presenteert</p>
<h1>Première</h1>
<p><?= $live ? $live . ' van de 5 films draaien al. Pak de popcorn erbij!' : 'Vijf films van Plato groep 7. Binnenkort gaat het doek open.' ?></p>
<div class="bulbs" aria-hidden="true"><?= str_repeat('<i></i>', 9) ?></div>
</div>

<section class="sec" aria-labelledby="hf"><div class="wrap">
<h2 id="hf" class="vh" style="position:absolute;left:-9999px">De vijf films</h2>
<div class="reel">
<?php foreach ($premiere as $i => $f): $poster = $f['poster'] ? $m($f['poster']) : 'assets/premiere-' . ($i % 2 ? 'cast' : 'logo') . '.jpg'; ?>
<article class="card film<?= $i === 0 ? ' big' : '' ?>">
<div class="poster<?= $f['film'] ? '' : ' wait' ?>">
<img src="<?= e($poster) ?>" alt="" loading="<?= $i ? 'lazy' : 'eager' ?>">
<span class="nr">FILM <?= (int)$f['nr'] ?></span>
<?php if ($f['film']): ?>
<button class="play" type="button" data-film="<?= e($m($f['film'])) ?>" aria-label="Speel <?= e($f['titel']) ?> af">▶</button>
<?php else: ?>
<div class="lock"><span>Binnenkort in première</span></div>
<?php endif; ?>
</div>
<div class="fb">
<h3><?= e($f['titel']) ?></h3>
<p><?= e($f['tekst']) ?></p>
<?php if ($f['film']): ?><a class="btn ghost" href="<?= e($dl($f['film'])) ?>">Film opslaan</a><?php endif; ?>
</div>
</article>
<?php endforeach; ?>
</div>
</div></section>
</main>
<footer class="appfoot">Vragen over de films of de les? <a href="./#contact">Neem contact op</a> of mail <a href="mailto:maarten@despreukenmaker.nl">maarten@despreukenmaker.nl</a>.</footer>

<div class="zaal" id="zaal" role="dialog" aria-modal="true" aria-label="Film kijken">
<video id="zaalvid" controls playsinline></video>
<button type="button" id="dicht">Sluiten ✕</button>
</div>

<script src="app.js?v=<?= filemtime(__DIR__ . '/app.js') ?>"></script>
<script>
(()=>{const scr=document.getElementById('screen'),v=document.getElementById('intro'),s=document.getElementById('sound');
 const go=()=>{scr.classList.add('open');v.currentTime=0;v.play().catch(()=>{})};
 setTimeout(go,600);
 v.addEventListener('ended',()=>{v.poster='assets/premiere-trailer-eind.jpg'});
 s.addEventListener('click',()=>{v.muted=false;v.controls=true;v.currentTime=0;v.play().catch(()=>{});s.textContent='♪ Speelt met geluid'});
 const z=document.getElementById('zaal'),zv=document.getElementById('zaalvid'),d=document.getElementById('dicht');let back=null;
 const close=()=>{zv.pause();zv.removeAttribute('src');zv.load();z.classList.remove('on');back&&back.focus()};
 document.querySelectorAll('[data-film]').forEach(b=>b.addEventListener('click',()=>{back=b;v.pause();zv.src=b.dataset.film;z.classList.add('on');zv.play().catch(()=>{});d.focus()}));
 d.addEventListener('click',close);z.addEventListener('click',e=>{if(e.target===z)close()});
 addEventListener('keydown',e=>{if(e.key==='Escape'&&z.classList.contains('on'))close()});
})();
</script>
</body>
</html>
