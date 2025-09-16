// <!--JavaScript pour afficher/masquer le mot de passe -->

function togglePasswordVisibility(inputId, iconElement) {
    const input = document.getElementById(inputId);
    if (!input || !iconElement) return;

    const showing = input.type === "text";
    // bascule le type
    input.type = showing ? "password" : "text";

    // Met à jour les classes Font Awesome (eye <-> eye-slash) et le style (regular <-> solid)
    if (showing) {
        iconElement.classList.remove("fa-eye-slash");
        iconElement.classList.add("fa-eye");
        iconElement.classList.remove("fa-solid");
        iconElement.classList.add("fa-regular");
    } else {
        iconElement.classList.remove("fa-eye");
        iconElement.classList.add("fa-eye-slash");
        iconElement.classList.remove("fa-regular");
        iconElement.classList.add("fa-solid");
    }
}