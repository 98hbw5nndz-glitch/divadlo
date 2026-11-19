# Návrh databáze

# Tabulka herci
Actors table
1. Identifikátor - id. Typ: integer
2. Jméno - name. Typ: string
3. Popis - description. Typ: text

# Tabulka představení
Performances table
1. Název - name - Typ: string
2. Popis - description - Typ: text
3. Datum - date - Typ: date. Nulovatelné (nullable) pole. Mělo by mít představení list/pole datumů kdy je, a nebo by měl mít program vlastní tabulku? Podle čeho to určit a rozhodnout.

# Propojovací tabulka herci v představení
actor_performance
1. ID herce - Typ: foreign key
2. ID představení - Typ: foreign key
3. Role - role - Typ: string
