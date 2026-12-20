# De Spreukenmaker · despreukenmaker.nl

Website bij de gastles over AI en agents voor de Plato-groep (groep 7) van KC Kloosterveen, december 2026.

## Wat staat erin
- `index.php` – de reis door de les als scroll-film: scrollen spoelt door de trailer (`film.js`, beelden in `assets/film/`), met de zes levels eroverheen; inloggen en contact
- `films.php` – films, tekeningen, illustraties en downloads (achter wachtwoord)
- `premiere.php` – premièrepagina met trailer en vijf films
- `spreukenmaker.html` – de spreukenmaker (openbaar)
- `contact.php` – contactformulier naar maarten@despreukenmaker.nl
- `file.php` – geeft beveiligde bestanden alleen af na inloggen
- `private/` – films, beelden en PDF's; afgeschermd met `.htaccess`

## Installeren (Vimexx / PHP-hosting)
1. Kopieer `config.example.php` naar `config.php` en zet daar het wachtwoord in.
2. Upload alles naar `public_html` (inclusief de verborgen `private/.htaccess`).
3. Maak de mailbox `maarten@despreukenmaker.nl` aan voor het contactformulier.

## Een premièrefilm toevoegen
Zet de mp4 in `private/media/` en vul in `premiere.php` bij die film `'film' => 'bestandsnaam.mp4'` in.

## Privacy
Deze repository bevat voornamen en tekeningen van kinderen. Houd hem **privé**.
