function updateQuizStatus() {
    const statusElements = document.querySelectorAll('.statut');
    const deadlineElements = document.querySelectorAll('.deadline');

    for (let i = 0; i < statusElements.length; i++) {
        const isActif = statusElements[i];

        // Si le quiz est déjà marqué expiré, on ne fait rien
        if (isActif.dataset.expired === "true") continue;

        const rawDate = deadlineElements[i].textContent.trim();
        if (!rawDate) continue;

        let deadline = new Date(rawDate);
        // Étendre la deadline à la fin de la journée (23:59:59)
        deadline.setHours(23, 59, 59, 999);

        const now = new Date();

        if (deadline >= now) {
            isActif.innerText = "actif";
            isActif.style.fontWeight = "bold";
            isActif.style.color = "green";
        } else {
            isActif.innerText = "expiré";
            isActif.style.fontWeight = "bold";
            isActif.style.color = "red";

            // Marquer cet élément comme expiré pour ne plus le recalculer
            isActif.dataset.expired = "true";
        }
    }
}

// Mise à jour initiale et automatique
document.addEventListener("DOMContentLoaded", function() {
    updateQuizStatus();

    // Mise à jour toutes les minutes
    setInterval(updateQuizStatus, 60000);
});
