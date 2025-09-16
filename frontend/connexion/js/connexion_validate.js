// Valider l'email 
document.getElementById('email').addEventListener('input', function () {
    const emailInput = this;
    const errorElement = document.getElementById('erreur-email');
    const emailValue = emailInput.value.trim();

    // Expression régulière pour validation email
    const regex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

    if (emailValue === '') {
        errorElement.textContent = "L'email est obligatoire";
        emailInput.style.border = "2px solid red";
    } else if (!regex.test(emailValue)) {
        errorElement.textContent = "Veuillez entrer une adresse email valide (exemple@domaine.com)";
        emailInput.style.border = "2px red solid";
    } else {
        errorElement.textContent = "";
        emailInput.style.border = "1px gray solid";
    }
});



// Validation du mot de passe
document.getElementById('mdp').addEventListener('input', function () {
    const mdpInput = this;
    const errorElement = document.getElementById('erreur-mdp');
    const mdpValue = mdpInput.value;

    // Règles de validation (REGEX)
    const hasMinLength = mdpValue.length >= 8;

    // Messages d'erreur
    if (mdpValue === '') {
        errorElement.textContent = "Le mot de passe est obligatoire.";
        mdpInput.style.border = "2px red solid";
    } else if (!hasMinLength) {
        errorElement.textContent = "Le mot de passe doit contenir au moins 8 caractères";
        mdpInput.style.border = "2px red solid";
    } else {
        errorElement.textContent = "";
        mdpInput.style.border = "1px gray solid";
    }
});