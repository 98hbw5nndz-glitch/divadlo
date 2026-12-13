# Imaginární divadlo

Školní projekt - webová stránka divadla.

Web divadla má nadcházející termíny představení s obsazením a herce s jejich rolemi. Na každý termín je možné objednat vstupenky. Objednávka se uloží do databáze a ukáže se na stránce přijatých objednávek.

Návrh databáze je v [docs/Navrh_databaze.md](docs/Navrh_databaze.md).

Data představení, herců a termínů jsou testovací a vkládá je seeder. Web nemá administraci, platbu ani odesílání e-mailů.

Použité technologie:

- PHP
- SQLite
- Laravel
- CSS

## Spuštění

```sh
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Webová stránka je pak k dispozici na adrese http://localhost:8000

## Další příkazy

Znovu vytvořit databázi a naplní ji testovacími daty

```sh
php artisan migrate:fresh --seed
```

Formátování

```sh
php vendor/bin/pint
```

## Zdroje obrázků

Obrázky jsou pro web oříznuté a zmenšené.

- `romeo-a-julie.jpg`: Ford Madox Brown, obraz *Romeo a Julie*, volné dílo, [Wikimedia Commons](https://commons.wikimedia.org/wiki/File:Romeo_and_juliet_brown.jpg)
- `lakomec.jpg`: Petr Chodura, fotografie z inscenace *Lakomec*, [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0), [Wikimedia Commons](https://commons.wikimedia.org/wiki/File:Lakomec-49.jpg)
- `rur.jpg`: Charles Verschuuren, plakát Federal Theatre Project k *R.U.R.* (1936–1939), bez známých omezení, [Library of Congress](https://www.loc.gov/pictures/item/96524672/)
- `divadlo.jpg`: Diego Delso, Národní divadlo v Praze, [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0), [Wikimedia Commons](https://commons.wikimedia.org/wiki/File:Teatro_Nacional,_Praga,_Rep%C3%BAblica_Checa,_2022-07-02,_DD_212.jpg)
- `herec.svg`: vlastní
