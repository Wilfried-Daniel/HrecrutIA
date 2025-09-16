// SCRIPT POUR VERIFIER QUE LE CANDIDAT REPOND A TOUTES LES QUESTIONS AVANT VALIDATION
  // On récupère les éléments utiles
  const submitBtn = document.getElementById("submitBtn");
  const textErreur = document.getElementById("textRemplirForm");

  // Fonction pour vérifier les réponses
  function checkQuestions() {
    // On suppose que tout est rempli au départ
    let toutRempli = true;

    // Pour chaque question (de q1 à q10)
    for (let i = 1; i <= 10; i++) {
      // Récupérer toutes les cases de la question i
      const cases = document.querySelectorAll(`input[name="q${i}"]`);

      // Vérifier si au moins une case est cochée
      let cochee = false;
      cases.forEach(c => {
        if (c.checked) cochee = true;
      });

      // Si aucune case n'est cochée → pas tout rempli
      if (!cochee) {
        toutRempli = false;
      }
    }

    // Si tout est rempli → activer bouton et cacher le message
    if (toutRempli) {
      submitBtn.disabled = false;
      submitBtn.style.opacity = "1";
      textErreur.textContent = "";
    } else {
      // Sinon → désactiver bouton et afficher le message
      submitBtn.disabled = true;
      submitBtn.style.opacity = "0.5";
      textErreur.textContent = "⚠️ Répondez à toutes les questions avant de soumettre.";
    }
  }

  // On ajoute un écouteur sur TOUTES les cases pour relancer la vérification
  document.querySelectorAll("input[type='checkbox']").forEach(c => {
    c.addEventListener("change", checkQuestions);
  });

  // Vérifier une première fois au chargement
  checkQuestions();










//  Explication détaillée 

// 1) Récupérer les éléments utiles
//    document.getElementById("submitBtn") récupère le bouton « Soumettre ».
//    document.getElementById("textRemplirForm") récupère la zone où on mettra le message d’erreur rouge.
//    → Ces deux références permettent de modifier le bouton et le message depuis le script.

// 2) La fonction checkQuestions()
//    Cette fonction vérifie question par question si au moins une case est cochée.
//    On utilise une boucle for (let i = 1; i <= 10; i++) : cela signifie « pour q1, q2, ..., q10 ». Si tu as plus ou moins de questions, change le 10.
//    Pour chaque numéro i :
//      _document.querySelectorAll(\input[name="q${i}"]`)trouve toutes les cases (NodeList) associées à la questionqi`.
//      _On parcourt ces cases et si l’une d’elles a .checked === true, on marque la question comme « cochée » (cochee = true).
//      _Si aucune case n’est cochée, on met toutRempli = false pour indiquer qu’il manque une réponse.

// 3) Activer / désactiver le bouton
//    Si toutRempli est vrai (toutes les questions ont au moins une réponse) :
//      submitBtn.disabled = false : le bouton devient cliquable.
//      submitBtn.style.opacity = "1" : on remet l’opacité normale (visuel).
//      textErreur.textContent = "" : on efface le message d’erreur.
//    Sinon :
//      submitBtn.disabled = true : le bouton est désactivé (le navigateur empêche l’envoi).
//      submitBtn.style.opacity = "0.5" : on le grise visuellement.
//      textErreur.textContent = "…" : on affiche le message demandant de répondre à toutes les questions.

// 4) Écouteurs sur les cases
//    document.querySelectorAll("input[type='checkbox']") prend toutes les cases de la page.
//    Pour chacune, on fait addEventListener("change", checkQuestions) — ça veut dire : « à chaque fois que la case change (cochée/décochée), relance la vérification ».
//    → Ainsi le bouton s’active automatiquement dès que l’utilisateur complète toutes les questions.

// 5) Vérification initiale
//    checkQuestions() est appelé une première fois au chargement. Sans ça, le bouton pourrait rester actif si l’HTML par défaut a des cases cochées ou non. Cette première vérification met le bon état dès le départ.