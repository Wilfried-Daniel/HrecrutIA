

// Sélectionner tous les éléments statut et deadline
const statusElements = document.querySelectorAll('[id^="statut"]');
const deadlineElements = document.querySelectorAll('[id^="deadline"]');

// Parcourir chaque paire d'éléments
for (let i = 0; i < statusElements.length; i++) {
    const isActif = statusElements[i];
    const deadlineDate = deadlineElements[i];
    
    // Convertir la date du texte en objet Date
    const deadline = new Date(deadlineDate.textContent);
    const now = new Date();
    
    if (deadline >= now) {
        isActif.innerText = "actif";
        isActif.style.fontWeight = "bold";
        isActif.style.color = "green";
    } else {
        isActif.innerText = "expiré";
        isActif.style.fontWeight = "bold"; // Correction : fontWeight, pas "red"
        isActif.style.color = "red";
    }
}