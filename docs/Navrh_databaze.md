# Návrh databáze

## Vztahy mezi tabulkami


**Herci a představení:**
- Vazba M:N. Herec hraje ve více představeních a představení má více herců.
- Propojuje je tabulka `actor_performance`, kde je u každého řádku i role.

**Představení a termíny:**
- Vazba 1:N. Představení se hraje v několika termínech, každý termín patří k jednomu představení.

**Termíny a objednávky:**
- Vazba 1:N. Na jeden termín může být víc objednávek, každá objednávka je na jeden termín.

Když se smaže herec, představení nebo termín, smažou se i řádky, které na něj odkazují, díky `cascadeOnDelete`.

## Tabulka herci: actors
1. id, integer
2. name, string
3. description, text, nullable

## Tabulka představení: performances
1. id, integer
2. name, string
3. description, text
4. genre, string
5. duration, integer, délka v minutách
6. director, string

## Vazební tabulka: actor_performance
1. actor_id, integer, cizí klíč na actors
2. performance_id, integer, cizí klíč na performances
3. role, string

## Termíny: showings
1. id, integer
2. performance_id, integer, cizí klíč na performances
3. starts_at, dateTime
4. stage, string, scéna

## Objednávky: orders
1. id, integer
2. showing_id, integer, cizí klíč na showings
3. name, string
4. email, string
5. tickets, integer
