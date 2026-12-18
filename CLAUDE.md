@AGENTS.md

## Contraintes académiques non négociables

Les couches MVC (ADR-0001) et les règles de commentaires (doc technique § 2.4, y compris les fichiers annotés étape par étape) sont validées avec l'enseignant référent ; aucune autre règle n'est imposée. Ponytail ne supprime, ne fusionne ni ne contourne jamais ces couches ni ces commentaires, même pour raccourcir un diff.

## Ponytail

- Niveau `full` uniquement (fixé dans `.claude/settings.json`). Le mode `ultra` est interdit sur ce projet.
- Un raccourci assumé se marque `TODO(simplif): <la limite>, <quand l'améliorer>`, jamais `shortcut:`. Registre : `/ponytail-debt TODO(simplif)`.
