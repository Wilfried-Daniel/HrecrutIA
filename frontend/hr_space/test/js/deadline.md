# Explication du code `updateQuizStatus()` (tableau)

| Ligne | Code | Explication |
|-------|------|-------------|
| 1 | `function updateQuizStatus() {` | Déclare la fonction qui met à jour le statut des quizzes. |
| 2 | `const statusElements = document.querySelectorAll('.statut');` | Récupère tous les éléments HTML `.statut` (colonne de statut). |
| 3 | `const deadlineElements = document.querySelectorAll('.deadline');` | Récupère tous les éléments HTML `.deadline` (colonne de date limite). |
| 5 | `for (let i = 0; i < statusElements.length; i++) {` | Boucle sur tous les quizzes. |
| 6 | `const isActif = statusElements[i];` | Récupère l’élément statut correspondant au quiz courant. |
| 9 | `if (isActif.dataset.expired === "true") continue;` | Ignore les quizzes déjà expirés pour optimiser les performances. |
| 11 | `const rawDate = deadlineElements[i].textContent.trim();` | Récupère le texte de la deadline et supprime les espaces superflus. |
| 12 | `if (!rawDate) continue;` | Ignore le quiz si la date est vide. |
| 14 | `let deadline = new Date(rawDate);` | Convertit la date brute en objet JavaScript `Date`. |
| 16 | `deadline.setHours(23, 59, 59, 999);` | Étend la deadline à la fin de la journée (23:59:59.999). |
| 18 | `const now = new Date();` | Crée un objet `Date` correspondant à l’heure actuelle. |
| 20-31 | `if (deadline >= now) { ... } else { ... }` | Compare la deadline à la date actuelle : <br> - Si future → `"actif"` (vert, gras). <br> - Si dépassée → `"expiré"` (rouge, gras) et ajoute `data-expired="true"`. |
| 32 | `}` | Fin de la boucle `for`. |
| 33 | `}` | Fin de la fonction `updateQuizStatus`. |
| 36-41 | `document.addEventListener("DOMContentLoaded", function() { ... });` | Exécute la fonction après le chargement de la page et lance un `setInterval` pour mettre à jour les statuts toutes les minutes. |

---

✅ **Résumé du fonctionnement :**  
- Les statuts des quizzes sont calculés correctement au chargement.  
- Les quizzes expirés ne sont plus recalculés (`data-expired="true"`).  
- Les statuts s’actualisent automatiquement chaque minute, sans recharger la page.
