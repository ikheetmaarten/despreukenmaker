<?php require __DIR__ . '/auth.php'; $in = is_logged_in(); $fout = isset($_GET['fout']); $contact = $_GET['contact'] ?? ''; $naar = in_array($_GET['naar'] ?? '', ['downloads', 'premiere'], true) ? $_GET['naar'] : ''; ?>
<!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="utf-8">
<meta name="robots" content="noindex, nofollow">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Toverspreuken voor computers · Plato</title>
<script>
// Kies vóór het tekenen tussen de 3D-wereld en de 2D-versie, zodat er niets verspringt.
(function(){var h=document.documentElement,q=location.search,ok=false;
try{var c=document.createElement('canvas');ok=!!(c.getContext('webgl2')||c.getContext('webgl'));}catch(e){}
var reduce=matchMedia('(prefers-reduced-motion: reduce)').matches,save=navigator.connection&&navigator.connection.saveData,weak=(navigator.deviceMemory||8)<=2;
if(q.indexOf('2d')>-1)ok=false;if(q.indexOf('force3d')>-1)ok=true;else if(reduce||save||weak)ok=false;
h.classList.add(ok?'w3d':'w2d');})();
</script>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=PT+Sans:wght@400;700&display=swap">
<link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
<style>
.hero{min-height:100vh;display:flex;align-items:center;padding:48px max(5vw,20px)}
.hero h1{font-size:clamp(44px,8vw,104px);line-height:.98;font-weight:800;margin:0;max-width:11ch;text-wrap:balance}
.hero h1 span{color:#f67cb8}
.hero p.lede{font-size:clamp(18px,2vw,22px);color:#d9d2ea;max-width:52ch;margin:24px 0 32px}
.hero .row{display:flex;flex-wrap:wrap;gap:12px}
.scrollhint{position:absolute;left:50%;bottom:28px;transform:translateX(-50%);color:var(--soft);font-size:14px;animation:bob 2s ease-in-out infinite}
@keyframes bob{50%{transform:translate(-50%,8px)}}
.rail{position:fixed;right:max(2vw,12px);top:50%;transform:translateY(-50%);z-index:5;display:flex;flex-direction:column;gap:22px;padding:6px}
.rail::before{content:"";position:absolute;left:50%;top:14px;bottom:14px;width:2px;background:rgba(255,255,255,.18);transform:translateX(-50%)}
.rail i{position:absolute;left:50%;top:14px;width:2px;background:var(--mag);transform:translateX(-50%);max-height:calc(100% - 28px)}
.rail a{position:relative;width:30px;height:30px;border-radius:50%;display:grid;place-items:center;font:700 13px 'Montserrat',Arial,sans-serif;color:#fff;text-decoration:none;background:#2a2140;border:2px solid rgba(255,255,255,.4);transition:background .3s,box-shadow .3s}
.rail a.done{background:var(--mag);border-color:#fff;box-shadow:var(--glow)}
@media(max-width:700px){.rail{display:none}}
.level{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:64px max(5vw,20px)}
.fly{width:min(1100px,100%);display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:clamp(24px,4vw,56px);align-items:center;will-change:transform,opacity}
@media(max-width:820px){.fly{grid-template-columns:minmax(0,1fr)}}
.badge{display:inline-grid;place-items:center;width:88px;height:88px;border-radius:50%;background:var(--mag);color:#fff;font-size:46px;font-weight:800;box-shadow:var(--glow);margin-bottom:18px}
.level h2{font-size:clamp(34px,5vw,60px);line-height:1.02;margin:0 0 16px;font-weight:800;text-wrap:balance}
.level p{color:#e2dcef;margin:0 0 14px;max-width:52ch}
.panel{padding:24px}
.chips{display:flex;flex-wrap:wrap;gap:10px}
.chip{border-radius:12px;padding:14px 16px;background:rgba(255,255,255,.07);border:1px solid var(--line)}
.chip b{display:block;font-family:'Montserrat',Arial,sans-serif;color:#fff}
.chip span{font-size:15px;color:var(--soft)}
.vs{display:grid;grid-template-columns:1fr auto 1fr;gap:14px;align-items:center;text-align:center}
.vs .chip{min-height:150px;display:flex;flex-direction:column;justify-content:center}
.vs strong{font:800 28px 'Montserrat',Arial,sans-serif;color:var(--mag)}
.gate{min-height:90vh;display:flex;align-items:center;justify-content:center;padding:64px 20px}
.gate .card{width:min(520px,100%);padding:clamp(24px,4vw,44px);text-align:center;box-shadow:var(--glow)}
.gate h2{font-size:clamp(30px,4vw,44px);line-height:1.05;margin:0 0 10px}
.gate p{color:var(--soft);margin:0 0 22px}
.gate form{display:flex;flex-direction:column;gap:12px}
.gate input{font:18px 'PT Sans',Arial,sans-serif;padding:14px 16px;border-radius:8px;border:1px solid var(--line);background:rgba(0,0,0,.35);color:#fff;min-height:50px;text-align:center}
.gate .err{color:#ff9cc9;font-weight:700}
.gate.arrive .card{animation:spitout 1.1s cubic-bezier(.22,.61,.36,1) both}
@keyframes spitout{from{opacity:0;transform:scale(.15) rotate(-25deg);filter:blur(12px)}60%{opacity:1;filter:blur(0)}to{opacity:1;transform:none}}
footer{padding:28px max(5vw,20px) 40px;color:var(--soft);font-size:15px;text-align:center}

/* ===== 3D-wereld: scrollen = vliegen langs zwevende eilanden ===== */
#world{position:fixed;inset:0;width:100%;height:100%;z-index:0;display:none}
.w3d #world{display:block}
.w3d #sky{display:none}
.w3d .hero,.w3d main,.w3d footer{position:relative;z-index:1}
.w3d .level{min-height:140vh;justify-content:flex-start}
.w3d .level:nth-of-type(even){justify-content:flex-end}
.w3d .fly{width:min(560px,100%);grid-template-columns:minmax(0,1fr);gap:20px;padding:clamp(22px,3vw,34px);border-radius:22px;background:rgba(15,8,25,.78);-webkit-backdrop-filter:blur(14px);backdrop-filter:blur(14px);border:1px solid rgba(255,255,255,.1);box-shadow:0 24px 70px rgba(0,0,0,.45);transform:none!important;opacity:1!important}
.w3d .fly .badge{width:64px;height:64px;font-size:32px;margin-bottom:12px}
.w3d .level h2{font-size:clamp(30px,4vw,46px)}
.w3d .hero h1{text-shadow:0 4px 40px rgba(15,8,25,.8)}
.w3d .hero p.lede{text-shadow:0 2px 16px rgba(15,8,25,.95)}
.w3d .gate{position:relative;z-index:1;min-height:110vh}
.w3d .gate .card{background:rgba(15,8,25,.82);-webkit-backdrop-filter:blur(14px);backdrop-filter:blur(14px)}
.w3d .contact .card{background:rgba(15,8,25,.86)}
.w3d .scrollhint{font-weight:700;color:#fff}
@media (max-width:820px),(max-aspect-ratio:9/10){
 .w3d .level,.w3d .level:nth-of-type(even){min-height:175vh;justify-content:center;align-items:flex-end;padding-bottom:12vh}
 .w3d .fly{background:rgba(15,8,25,.86)}
}
.w3d .loading3d{position:fixed;left:50%;bottom:24px;transform:translateX(-50%);z-index:2;font:700 14px 'Montserrat',Arial,sans-serif;color:var(--soft);transition:opacity .6s}
.w3d-ready .loading3d,.w2d .loading3d{opacity:0;pointer-events:none}
</style>
<link rel="icon" href="favicon.svg" type="image/svg+xml"><link rel="icon" href="favicon.ico" sizes="any"><link rel="apple-touch-icon" href="apple-touch-icon.png">
</head>
<body>
<canvas id="sky" aria-hidden="true"></canvas>
<canvas id="world" aria-hidden="true"></canvas>
<p class="loading3d" aria-hidden="true">De wereld wordt geladen…</p>
<nav class="rail" aria-label="Levels"><i id="railfill"></i><a href="#l1">1</a><a href="#l2">2</a><a href="#l3">3</a><a href="#l4">4</a><a href="#l5">5</a><a href="#l6">6</a></nav>

<header class="hero">
<div>
<p class="kick">De AI-onderzoeksdag · Plato groep 7 · KC Kloosterveen · 10 december 2026</p>
<h1>Toverspreuken voor <span>computers</span></h1>
<p class="lede">Op één ochtend leerden de kinderen een AI de juiste opdrachten geven, bouwden ze hun eigen onderzoeksagent en brachten ze hun tekeningen tot leven. Vlieg mee door de zes levels.</p>
<?php if ($in): ?><div class="row prim"><a class="btn" data-hole href="films.php">Bekijk de films</a><a class="btn ghost" data-hole href="premiere.php">Naar de première</a></div>
<div class="quick"><a href="#l1">Start de reis ↓</a><a data-hole href="films.php#downloads">Downloads</a><a data-hole href="spreukenmaker.html">De spreukenmaker</a><a href="#contact">Contact</a></div>
<?php else: ?><div class="row prim"><a class="btn" data-hole href="#inloggen">Bekijk de films</a><a class="btn ghost" data-hole data-naar="premiere" href="#inloggen">Naar de première</a></div>
<div class="quick"><a href="#l1">Start de reis ↓</a><a data-hole data-naar="downloads" href="#inloggen">Downloads</a><a data-hole href="spreukenmaker.html">De spreukenmaker</a><a href="#contact">Contact</a></div>
<?php endif; ?>
</div>
<span class="scrollhint" aria-hidden="true">scroll of veeg om te vliegen ↓</span>
</header>

<main>
<section class="level" id="l1" aria-labelledby="h1l"><div class="fly">
<div><div class="badge">1</div><p class="kick">Level 1 · Verwonderen</p><h2 id="h1l">Bedenk een goede vraag</h2>
<p>Elk team koos een onderwerp en maakte er een echte onderzoeksvraag van: een vraag die begint met wie, wat, waar, wanneer, waarom of hoe.</p>
<p>Daarna lieten ze de AI meedenken met een geheime spreuk: de AI stelt eerst drie vragen terug, en schrijft dan een betere opdracht.</p></div>
<div class="card panel"><p class="kick">De meta-spreuk</p><div class="spell">Ik wil dat jij mij helpt een goede opdracht (prompt) te schrijven voor een AI.
Mijn onderwerp is: <b>de hobbitmensen</b>
Ik wil weten: <b>hoe ze leefden</b>
Stel mij eerst 3 vragen om mijn opdracht beter te maken.
Schrijf daarna de beste prompt die je kunt maken.</div></div>
</div></section>

<section class="level" id="l2" aria-labelledby="h2l"><div class="fly">
<div><div class="badge">2</div><p class="kick">Level 2 · Agent bouwen</p><h2 id="h2l">Bouw je eigen onderzoeksagent</h2>
<p>Een agent is een AI met een rol, een opdracht en regels, die zelf op zoek gaat. Elk team gaf zijn agent een naam, een persoonlijkheid en een geheim codewoord.</p>
<p>De agent mocht pas antwoorden als het team na 15 minuten zelf zoeken het codewoord typte.</p></div>
<div class="chips">
<div class="chip card"><b>Professor Famelicus</b><span>Stoere, hongerige FBI-agent · codewoord “Sokken op Mars”</span></div>
<div class="chip card"><b>Marsman de Derde</b><span>Speciale agent voor de Rode Planeet · codewoord “mars”</span></div>
<div class="chip card"><b>Meneer Gekkie</b><span>Verstrooide ruimte-onderzoeker die altijd zijn bril kwijt is</span></div>
</div>
</div></section>

<section class="level" id="l3" aria-labelledby="h3l"><div class="fly">
<div><div class="badge">3</div><p class="kick">Level 3 · Onderzoeken</p><h2 id="h3l">Mens tegen machine</h2>
<p>Twee kinderen stuurden de agent, twee zochten zelf op hun Chromebook. Daarna vergeleken ze: vond de AI hetzelfde? Noemde hij echte bronnen? Zei hij eerlijk wat hij niet wist?</p>
<p>Team Hobbitmensen ontdekte zo dat hun bron verouderd was: nieuw onderzoek uit 2026 zegt iets anders.</p></div>
<div class="vs"><div class="chip card"><b>Zelf zoeken</b><span>Chromebook, 3 feiten met bron</span></div><strong>vs</strong><div class="chip card"><b>De agent</b><span>3 bronnen, sterren van 1 tot 5</span></div></div>
</div></section>

<section class="level" id="l4" aria-labelledby="h4l"><div class="fly">
<div><div class="badge">4</div><p class="kick">Level 4 · Samenvatten</p><h2 id="h4l">Vat samen, verzin niets</h2>
<p>Eerst schreven de teams zelf hun conclusie. Daarna maakte de AI er een samenvatting van vijf zinnen van, met één belangrijke regel erbij.</p></div>
<div class="card panel"><p class="kick">De regel die alles verandert</p><div class="spell">Gebruik alleen feiten die in onze conclusie of in het antwoord van de agent staan.
<b>Verzin niets nieuws.</b></div><p style="margin-top:14px;color:var(--soft)">Waarom moet je dat tegen een AI zeggen? Omdat hij anders de gaten opvult met dingen die heel echt klinken.</p></div>
</div></section>

<section class="level" id="l5" aria-labelledby="h5l"><div class="fly">
<div><div class="badge">5</div><p class="kick">Level 5 · Tot leven wekken</p><h2 id="h5l">Van tekening naar film</h2>
<p>Elk kind tekende een personage. De AI maakte er eerst een illustratie van, en daarna een echte animatiefilm. Klik op het beeld of de knoppen en kijk hoe het werkt.</p>
<p style="color:var(--soft)">Dit voorbeeld is het monster van Abel. Alle films van de klas staan achter de inlog.</p></div>
<div><div class="stack" data-stack role="group" aria-label="Van tekening naar film, klik voor de volgende stap">
<div class="layer"><img src="assets/demo-tekening.jpg" alt="Kindertekening van een harig monster met hoorns"></div>
<div class="layer"><video src="assets/demo-tot-leven.mp4" poster="assets/demo-tot-leven.jpg" muted loop playsinline aria-label="Het monster komt tot leven"></video></div>
<div class="layer"><video src="assets/demo-film.mp4" poster="assets/demo-film.jpg" muted loop playsinline aria-label="Het monster wandelt over het strand"></video></div>
</div>
<div class="steps"><button type="button">1 · Tekening</button><button type="button">2 · Tot leven</button><button type="button">3 · Film</button></div></div>
</div></section>

<section class="level" id="l6" aria-labelledby="h6l"><div class="fly">
<div><div class="badge">6</div><p class="kick">Level 6 · Presenteren</p><h2 id="h6l">Filmpremière!</h2>
<p>Met één spreuk maakte elk team een presentatie: de vraag, wat ze ontdekten, en het belangrijkste van de dag: wat de AI goed deed en wat niet. Daarna alle films op het grote scherm.</p></div>
<div class="chips">
<div class="chip card"><b>Hoe leefden de hobbitmensen?</b><span>Kalksteengrot op Flores, en waarschijnlijk restjes-eters</span></div>
<div class="chip card"><b>Leven op Mars</b><span>Geen groene mannetjes, wel misschien bacteriën</span></div>
<div class="chip card"><b>Leven bij 200 °C</b><span>Zeer onwaarschijnlijk, ook over 2000 jaar</span></div>
<div class="chip card"><b>De reuzenpinguïn</b><span>Hoe wetenschappers met fossielen meten</span></div>
<div class="chip card"><b>Het leven van een egel</b><span>De oudste egel in een Deens onderzoek werd 16 jaar</span></div>
</div>
</div></section>

<section class="gate" id="inloggen" aria-labelledby="hgate"><div class="card">
<p class="kick">Missie voltooid</p>
<?php if ($in): ?>
<h2 id="hgate">Welkom terug!</h2><p>Je bent ingelogd. Alle films, tekeningen en downloads staan klaar.</p>
<div class="row" style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap"><a class="btn" href="films.php">Naar de films</a><a class="btn ghost" href="premiere.php">Naar de première</a><a class="btn ghost" href="films.php#downloads">Naar de downloads</a></div>
<?php else: ?>
<h2 id="hgate">Naar de films</h2><p>Alle films, tekeningen, presentaties en downloads staan achter een wachtwoord. Die heb je van de juf gekregen.</p>
<form method="post" action="login.php">
<input type="hidden" name="naar" value="<?= e($naar) ?>">
<label for="pw" class="kick" style="margin:0">Wachtwoord</label>
<div class="pwrow"><input id="pw" name="wachtwoord" type="password" autocomplete="current-password" autocapitalize="off" spellcheck="false" required aria-describedby="pwhulp"><button type="button" id="toon" aria-pressed="false" aria-controls="pw">Toon</button></div>
<p class="hulp" id="pwhulp">Geen wachtwoord? Vraag het aan de juf.</p>
<?php if ($fout): ?><p class="err" role="alert">Dat wachtwoord klopt niet. Probeer het nog eens.</p><?php endif; ?>
<button class="btn" type="submit" style="justify-content:center">Inloggen</button>
</form>
<?php endif; ?>
</div></section>
<section class="sec contact" id="contact" aria-labelledby="hcontact"><div class="card">
<p class="kick">Contact</p>
<h2 id="hcontact">Een vraag?</h2>
<p>Over de les, de films of het wachtwoord? Stuur een berichtje, dan krijg je antwoord van Maarten. <b>Ben je een kind?</b> Vraag dan je ouders om te helpen.</p>
<?php if ($contact === 'ok'): ?><p class="ok" role="status">Bedankt! Je bericht is verstuurd.</p>
<?php else: ?>
<?php if ($contact === 'mist'): ?><p class="err" role="alert">Vul je naam, een goed e-mailadres en je vraag in.</p><?php elseif ($contact === 'teveel'): ?><p class="err" role="alert">Je hebt al een paar berichten gestuurd. Probeer het later nog eens.</p><?php elseif ($contact === 'fout'): ?><p class="err" role="alert">Versturen lukte niet. Mail direct naar <a href="mailto:maarten@despreukenmaker.nl">maarten@despreukenmaker.nl</a>.</p><?php endif; ?>
<form method="post" action="contact.php">
<input type="hidden" name="t" value="<?= time() ?>">
<div class="hp" aria-hidden="true"><label>Website <input name="website" tabindex="-1" autocomplete="off"></label></div>
<label for="c-naam">Je naam</label><input id="c-naam" name="naam" autocomplete="name" maxlength="80" required>
<label for="c-mail">Je e-mailadres</label><input id="c-mail" name="email" type="email" autocomplete="email" inputmode="email" required>
<label for="c-vraag">Je vraag</label><textarea id="c-vraag" name="vraag" rows="5" maxlength="3000" required></textarea>
<button class="btn" type="submit">Verstuur</button>
</form>
<?php endif; ?>
<p class="mailalt">Liever zelf mailen? <a href="mailto:maarten@despreukenmaker.nl">maarten@despreukenmaker.nl</a></p>
</div></section>
</main>

<footer>Zelf een spreuk maken? Probeer <a href="spreukenmaker.html">de spreukenmaker</a>. · Vragen? <a href="#contact">Neem contact op</a>. · Gemaakt voor de Plato-groep van KC Kloosterveen.</footer>
<script src="app.js?v=<?= filemtime(__DIR__ . '/app.js') ?>"></script>
<script>
if (document.documentElement.classList.contains('w3d')) {
  import('./world3d.js?v=<?= filemtime(__DIR__ . '/world3d.js') ?>').catch(function (e) {
    var h = document.documentElement; h.classList.remove('w3d'); h.classList.add('w2d');
    var w = document.getElementById('world'); if (w) w.remove(); console.info('[wereld] 2D-versie:', e);
  });
}
</script>
</body>
</html>
