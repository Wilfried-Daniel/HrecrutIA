// SCRIPT POUR GERER LE STYLE DES STATUTS EN FONCTION

// SCRIPT POUR STATUT DANS LA SECONDE SECTION DE LA DIV DES TEST 
const testStatut = document.getElementById('statut');

if (testStatut) {
    // récupérer la valeur utile (pour <input> use value, sinon textContent)
        const isCompleted = testStatut.textContent.trim().normalize('NFC').toLowerCase();

        // recuperer l'ID du bouton
        const textBtn = document.getElementById('boutonStart');
    
        switch (isCompleted) {
            case 'en-cours':
                testStatut.style.color = 'blue';
                testStatut.style.fontWeight = '500';
                testStatut.style.padding = '5px';
                testStatut.style.borderRadius = '10px';
                testStatut.style.backgroundColor = 'rgba(0,0,255,0.09)';
                textBtn.innerText = 'Commencer';
                textBtn.style.color = 'white';
                textBtn.style.fontWeight = '500';
                textBtn.style.backgroundColor = 'rgba(0,100,255)';
                break;
            case 'terminé':
                testStatut.style.color = 'green';
                testStatut.style.fontWeight = '500';
                testStatut.style.padding = '5px';
                testStatut.style.borderRadius = '10px';
                testStatut.style.backgroundColor = 'rgba(0,128,0,0.09)';
                textBtn.innerText = 'Voir resultat';
                textBtn.style.color = 'white';
                textBtn.style.fontWeight = '500';
                textBtn.style.backgroundColor = 'rgba(0,135,0)';
                break;
            default:
                testStatut.style.color = 'red';
                testStatut.style.fontWeight = '500';
                testStatut.style.padding = '5px';
                testStatut.style.borderRadius = '10px';
                testStatut.style.backgroundColor = 'rgba(255,0,0,0.2)';
                break;
        }
}

// SCRIPT POUR STATUT DANS LA SECONDE SECTION DE LA DIV DES TEST (LE DETAIL JOB, STATUT...)
const testStatuts = document.getElementById('statuts');

if (testStatuts) {
    const isExpired = testStatuts.textContent.trim().normalize('NFC').toLowerCase();
    
        switch (isExpired) {
            case 'en-cours':
                testStatuts.style.color = 'blue';
                testStatuts.style.fontWeight = '500';
                break;
            case 'terminé':
                testStatuts.style.color = 'green';
                testStatuts.style.fontWeight = '500';
                break;
            default:
                testStatuts.style.color = 'red';
                testStatuts.style.fontWeight = '500';
                break;
        }
}


// SCRIPT POUR STATUT DANS LA troisieme SECTION DE LA DIV DES TEST (BOUTON)
const btnStart = document.getElementById('boutonStart');

if (btnStart) {
    const isStart = btnStart.textContent.trim().normalize('NFC').toLowerCase();
    
        switch (isStart) {
            case 'commencer':
                testStatuts.style.color = 'blue';
                testStatuts.style.fontWeight = '500';
                break;
            case 'voir resultat':
                testStatuts.style.color = 'green';
                testStatuts.style.fontWeight = '500';
                break;
            default:
                testStatuts.style.color = '';
                testStatuts.style.fontWeight = '';
                break;
        }
}




// REDIRIGER LE CANDIDAT EN FONCTION DU BOUTON
document.addEventListener('DOMContentLoaded', () => {
  const btnStart = document.getElementById('boutonStart');
  const close = document.getElementById('closeModale');
  const btnModale = document.getElementById('modaleBtn');
  const displayModale = document.getElementById('resultModale');

  // Fermer la modale au clic sur "close"
  close.addEventListener("click", () => {
    displayModale.style.display = "none";
  });

  // Cacher le bouton de la modale si on clique dessus
  btnModale.addEventListener("click", () => {
    displayModale.style.display = "none";
  });

  // Vérifier le texte du bouton AU MOMENT DU CLIC
  btnStart.addEventListener("click", () => {
    if (btnStart.textContent.trim().toLowerCase() === "commencer") {
      window.location.href = "../../quiz/php/quiz.php";
    } 
    else if (btnStart.textContent.trim().toLowerCase() === "voir resultat") {
      displayModale.style.display = "flex";
    }
  });
});