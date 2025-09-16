// Valider le nom 
document.getElementById('nom_utilisateur').addEventListener('input', function() {
    const nomInput = this;
    const errorElement = document.getElementById('erreur-nom');
    const nomValue = nomInput.value.trim();
    
    // Expression régulière:
    // - ^ = début de chaîne
    // - [a-zA-ZÀ-ÿ] = lettres minuscules/majuscules et accents
    // - '- ' = autorise l'apostrophe, le trait d'union et l'espace
    // - {2,} = au moins 2 caractères
    // - $ = fin de chaîne
    const regex = /^[a-zA-ZÀ-ÿ\- ']{2,}$/;
    
    if (nomValue === '') {
        errorElement.textContent = "Le nom d'utilisateur est obligatoire.";
        nomInput.style.borderColor = "red";
    } else if (!regex.test(nomValue)) {
        errorElement.textContent = "Le nom d'utilisateur doit contenir au moins 2 lettres.";
        nomInput.style.border = "2px red solid";
    } else {
        errorElement.textContent = "";
        nomInput.style.border = "1px gray solid";
    }
});


// Valider l'email 
document.getElementById('email').addEventListener('input', function() {
    const emailInput = this;
    const errorElement = document.getElementById('erreur-email');
    const emailValue = emailInput.value.trim();
    
    // Expression régulière pour validation email
    const regex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    
    if (emailValue === '') {
        errorElement.textContent = "L'email est obligatoire.";
        emailInput.style.borderColor = "red";
    } else if (!regex.test(emailValue)) {
        errorElement.textContent = "Veuillez entrer une adresse mail valide (ex: exemple@domaine.com)";
            emailInput.style.border = "2px red solid";
    } else {
        errorElement.textContent = "";
        emailInput.style.border = "1px gray solid";
    }
});


// Valider le champ fonction 
document.getElementById('fonction').addEventListener('click', function() {
    const fonctionInput = this;
    const errorElement = document.getElementById('erreur-fonction');
    const fonctionValue = fonctionInput.value.trim().toLowerCase();

    if (fonctionValue === '') {
        errorElement.textContent = "Veuillez choisir une fonction dans la liste.";
        fonctionInput.style.border = "2px red solid";
    } else if (fonctionValue !== 'recruteur' && fonctionValue !== 'candidat') {
        errorElement.textContent = "La fonction choisie n'est pas autorisée.";
        fonctionInput.style.border = "2px red solid";
    } else {
        errorElement.textContent = "";
        fonctionInput.style.border = "1px gray solid";
    }
});


// valider le champ mot de passe 
document.getElementById('mdp').addEventListener('input', function() {
    const mdpInput = this;
    const errorElement = document.getElementById('erreur-mdp');
    const strengthElement = document.getElementById('niveau-mdp');
    const mdpValue = mdpInput.value;
    
    // Règles de validation
    const hasMinLength = mdpValue.length >= 8;
    const hasUpperCase = /[A-Z]/.test(mdpValue);
    const hasLowerCase = /[a-z]/.test(mdpValue);
    const hasNumber = /[0-9]/.test(mdpValue);
    const hasSpecialChar = /[!@#$%^&*(),.?":{}|<>]/.test(mdpValue);

    // Messages d'erreur
    if (mdpValue === '') {
        errorElement.textContent = "Le mot de passe est obligatoire";
        strengthElement.textContent = "";
        mdpInput.style.border = "2px red solid";
    } else if (!hasMinLength) {
        errorElement.textContent = "Le mot de passe doit contenir au moins 8 caractères";
        strengthElement.textContent = "";
        mdpInput.style.border = "2px red solid";
    } else if (!hasUpperCase) {
        errorElement.textContent = "Le mot de passe doit contenir au moins une lettre majuscule";
        strengthElement.textContent = "";
        mdpInput.style.border = "2px red solid";
    } else if (!hasLowerCase) {
        errorElement.textContent = "Le mot de passe doit contenir au moins une lettre minuscule";
        strengthElement.textContent = "";
        mdpInput.style.border = "2px red solid";
    } else if (!hasNumber) {
        errorElement.textContent = "Le mot de passe doit contenir au moins un chiffre";
        strengthElement.textContent = "";
        mdpInput.style.border = "2px red solid";
    } else if (!hasSpecialChar) {
        errorElement.textContent = "Le mot de passe doit contenir au moins un caractère spécial";
        strengthElement.textContent = "";
        mdpInput.style.border = "2px red solid";
    } else {
        errorElement.textContent = "";
        
        // Indicateur de force
        let strength = 0;
        if (hasMinLength) strength++;
        if (hasUpperCase) strength++;
        if (hasLowerCase) strength++;
        if (hasNumber) strength++;
        if (hasSpecialChar) strength++;
        
        // Affichage de la force
        let strengthText = "";
        let strengthColor = "";
        switch(strength) {
            case 0:
            case 1:
                strengthText = "Faible";
                strengthColor = "red";
                break;
            case 2:
            case 3:
                strengthText = "Moyen";
                strengthColor = "orange";
                break;
            case 4:
            case 5:
                strengthText = "Fort";
                strengthColor = "green";
                break;
        }
        
        strengthElement.textContent = `Niveau du mot de passe: ${strengthText}`;
        strengthElement.style.color = strengthColor;
        mdpInput.style.border = `1px gray solid`;
        // passwordInput.style.border = `2px ${strengthColor} solid`;
    }
});


// Valider le champ de confirmation de mot de passe 
document.getElementById('confirm_mdp').addEventListener('input', validatePasswordConfirmation);
document.getElementById('mdp').addEventListener('input', validatePasswordConfirmation);

function validatePasswordConfirmation() {
    const password = document.getElementById('mdp').value;
    const confirmPassword = document.getElementById('confirm_mdp').value;
    const errorElement = document.getElementById('erreur-confirm_mdp');
    
    if (confirmPassword === '') {
        errorElement.textContent = "Veuillez confirmer votre mot de passe";
        document.getElementById('confirm_mdp').style.border = "2px red solid";
    } else if (password !== confirmPassword) {
        errorElement.textContent = "Les mots de passe ne correspondent pas";
        document.getElementById('confirm_mdp').style.border = "2px red solid";
    } else {
        errorElement.textContent = "";
        document.getElementById('confirm_mdp').style.border = "1px gray solid";
    }
}