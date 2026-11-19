# Návrh databáze

## Tabulka herci: actors
1. id, integer
2. name, string
3. description, text, nullable

## Tabulka představení: performances
1. id, integer
2. name, string
3. description, text

## Vazební tabulka: actor_performance
1. actor_id, integer, cizí klíč na actors
2. performance_id, integer, cizí klíč na performances
3. role, string

## Termíny: showings
1. id, integer
2. performance_id, integer, cizí klíč na performances
3. starts_at, dateTime

## Objednávky: orders
1. id, integer
2. showing_id, integer, cizí klíč na showings
3. name, string
4. email, string
5. tickets, integer
