<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once '../../../backend/inscription/traitement_inscription.php';

?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="../../../src/output.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body class="h-[100vh] relative flex items-center justify-center bg-gray-100">
    <!-- en-tete  -->
    <header class="w-full bg-gray-600 shadow-xl/10 fixed top-0 left-0 right-0">
        <div class="w-full max-w-[1440px] px-5 py-2 mx-auto">
            <!-- logo -->
            <a href="../../accueil/php/index.php">
                <div class="text-gray-300 text-xl font-bold tracking-[3px] xl:text-3xl">
                    <span class="text-orange-500">Hrecrut</span><span class="text-gray-900">IA</span>
                </div>
            </a>
        </div>
    </header>

    <!-- corps  -->
    <main class="w-full mt-6 xl:mt-0">
        <section class="w-[80%] max-w-[1280px] mx-auto px-5 flex items-center justify-center shadow-[0px_1px_4px_1px_rgba(0,_0,_0,_0.1)] rounded-[10px] max-md:w-full max-md:px-0.5 max-md:shadow-[0px_0px_0px_0px_rgba(0,_0,_0,_0.1)]">
            <!-- image de la page  -->
            <div class="w-[45%] p-8 max-sm:hidden max-md:hidden">
                <img src="../images/register.png" alt="" class="object-fit">
            </div>

            <!-- formulaire d'inscription  -->
            <div class="w-[55%] py-5 px-5 space-y-2 flex flex-col items-center max-md:w-[95%] max-md:px-3">
                <h2 class="text-center text-3xl font-bold max-md:text-2xl">
                    Créez votre compte HrecrutIA
                </h2>
                <p class="text-center text-sm mb-4 leading-[1.2] max-md:text-md xl:text-lg ">
                    Rejoignez des milliers de candidats et de recruteurs qui rationalisent leur processus d'embauche.
                </p>
                <form action="inscription.php" method="post" class="w-full space-y-1.5 xl:space-y-2">
                    <!-- nom d'utilisateur -->
                    <div class="relative flex flex-col items-start justify-center gap-1">
                        <label for="nom_utilisateur" class="text-sm font-semibold xl:text-md">Nom d'utilisateur :</label>
                        <div class="w-full">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" class="w-5 h-5 text-gray-900 absolute top-7.5 left-2 ">
                                <path fill="currentColor" d="M9 11.041v-.825c1.102-.621 2-2.168 2-3.716C11 4.015 11 2 8 2S5 4.015 5 6.5c0 1.548.898 3.095 2 3.716v.825c-3.392.277-6 1.944-6 3.959h14c0-2.015-2.608-3.682-6-3.959" />
                            </svg>
                            <input type="text" id="nom_utilisateur" name="nom_utilisateur" value="<?= htmlspecialchars($_POST['nom_utilisateur'] ?? '') ?>" class="w-full px-10 py-1 text-sm border-1 border-gray-400 outline-none rounded-[5px] xl:text-md" placeholder="votre nom d'utilisateur" required>
                        </div>
                        <div id="erreur-nom" class="text-sm italic"><?= $erreurs['nom_utilisateur'] ?? '' ?></div>
                    </div>

                    <!-- email -->
                    <div class=" relative flex flex-col items-start justify-center gap-1">
                        <label for="email" class="text-sm font-semibold xl:text-md">Email :</label>
                        <div class="w-full">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" class="w-5 h-5 text-gray-900 absolute top-7.5 left-2 ">
                                <path fill="currentColor" d="M19 14.5v-9c0-.83-.67-1.5-1.5-1.5H3.49c-.83 0-1.5.67-1.5 1.5v9c0 .83.67 1.5 1.5 1.5H17.5c.83 0 1.5-.67 1.5-1.5m-1.31-9.11c.33.33.15.67-.03.84L13.6 9.95l3.9 4.06c.12.14.2.36.06.51c-.13.16-.43.15-.56.05l-4.37-3.73l-2.14 1.95l-2.13-1.95l-4.37 3.73c-.13.1-.43.11-.56-.05c-.14-.15-.06-.37.06-.51l3.9-4.06l-4.06-3.72c-.18-.17-.36-.51-.03-.84s.67-.17.95.07l6.24 5.04l6.25-5.04c.28-.24.62-.4.95-.07" />
                            </svg>
                            <input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" class="w-full px-10 py-1 text-sm border-1 border-gray-400 outline-none rounded-[5px] xl:text-md" placeholder="votre adresse email" required>
                        </div>
                        <div id="erreur-email" class="text-sm italic"><?= $erreurs['email'] ?? '' ?></div>
                    </div>

                    <!-- fonction -->
                    <div class="relative flex flex-col items-start justify-center gap-1">
                        <label for="fonction" class="text-sm font-semibold xl:text-md">Vous êtes :</label>
                        <div class="w-full">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="w-5 h-5 text-gray-900 absolute top-7.5 left-2">
                                <path fill="currentColor" d="M4 22q-.825 0-1.412-.587T2 20V9q0-.825.588-1.412T4 7h5V4q0-.825.588-1.412T11 2h2q.825 0 1.413.588T15 4v3h5q.825 0 1.413.588T22 9v11q0 .825-.587 1.413T20 22zm2-4h6v-.45q0-.425-.238-.788T11.1 16.2q-.5-.225-1.012-.337T9 15.75t-1.088.113T6.9 16.2q-.425.2-.663.563T6 17.55zm8-1.5h4V15h-4zM9 15q.625 0 1.063-.437T10.5 13.5t-.437-1.062T9 12t-1.062.438T7.5 13.5t.438 1.063T9 15m5-1.5h4V12h-4zM11 9h2V4h-2z" />
                            </svg>
                            <select name="fonction" id="fonction" class="w-full px-10 py-1 text-sm border-1 border-gray-400 outline-none rounded-[5px] xl:text-md" required>
                                <option value="">-- Choisissez votre position --</option>
                                <option value="recruteur">Recruteur</option>
                                <option value="candidat">Candidat</option>
                            </select>
                        </div>
                        <div id="erreur-fonction" class="text-sm italic"><?= $erreurs['fonction'] ?? '' ?></div>
                    </div>

                    <!-- mot_de_passe -->
                    <div class="relative flex flex-col items-start justify-center gap-1">
                        <label for="mdp" class="text-sm font-semibold xl:text-md">Mot de passe :</label>
                        <div class="w-full">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="w-5 h-5 text-gray-900 absolute top-7.5 left-2 ">
                                <path fill="currentColor" fill-rule="evenodd" d="M7 7c0-2.762 2.238-5 5-5s5 2.238 5 5v3h.4c.88 0 1.6.72 1.6 1.6v7c0 1.32-1.08 2.4-2.4 2.4H7.4C6.08 21 5 19.92 5 18.6v-7c0-.88.72-1.6 1.6-1.6H7zm8 0v3H9V7c0-1.658 1.342-3 3-3s3 1.342 3 3m-3 5.25a1.75 1.75 0 0 0-.75 3.332V18a.75.75 0 0 0 1.5 0v-2.418A1.75 1.75 0 0 0 12 12.25" clip-rule="evenodd" />
                            </svg>
                            <input type="password" name="mdp" id="mdp" class="w-full px-10 py-1 text-sm border-1 border-gray-400 outline-none rounded-[5px] xl:text-md" placeholder="Votre mot de passe" required autocomplete="off">
                            <i class="fa-regular fa-eye absolute top-8 right-3 text-gray-600" onclick="togglePasswordVisibility('mdp', this)"></i>
                        </div>
                        <div id="erreur-mdp" class="text-sm italic"><?= $erreurs['mdp'] ?? '' ?></div>
                        <div id="niveau-mdp" class="text-sm italic"></div>
                    </div>

                    <!-- confirm mot_de_passe -->
                    <div class="relative flex flex-col items-start justify-center gap-1">
                        <label for="confirm_mdp" class="text-sm font-semibold xl:text-md">Confirmation du mot de passe :</label>
                        <div class="w-full">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="w-5 h-5 text-gray-900 absolute top-7.5 left-2 ">
                                <path fill="currentColor" fill-rule="evenodd" d="M7 7c0-2.762 2.238-5 5-5s5 2.238 5 5v3h.4c.88 0 1.6.72 1.6 1.6v7c0 1.32-1.08 2.4-2.4 2.4H7.4C6.08 21 5 19.92 5 18.6v-7c0-.88.72-1.6 1.6-1.6H7zm8 0v3H9V7c0-1.658 1.342-3 3-3s3 1.342 3 3m-3 5.25a1.75 1.75 0 0 0-.75 3.332V18a.75.75 0 0 0 1.5 0v-2.418A1.75 1.75 0 0 0 12 12.25" clip-rule="evenodd" />
                            </svg>
                            <input type="password" name="confirm_mdp" id="confirm_mdp" class="w-full px-10 py-1 text-sm border-1 border-gray-400 outline-none rounded-[5px] xl:text-md" placeholder="Répétez votre mot de passe" required autocomplete="off">
                            <i class="fa-regular fa-eye absolute top-8 right-3 text-gray-600" onclick="togglePasswordVisibility('confirm_mdp', this)"></i>
                        </div>
                        <div id="erreur-confirm_mdp" class="text-sm italic"><?= $erreurs['confirm_mdp'] ?? '' ?></div>
                    </div>

                    <!-- bouton submit -->
                    <input type="submit" name="envoyer" class="w-full px-10 py-1.5 mt-1 text-md text-gray-50 font-semibold bg-orange-500 outline-none rounded-[5px] cursor-pointer">

                    <div class="text-center text-sm mt-1 xl:text-md xl:mt-2">
                        vous avez déja un compte ?
                        <a href="../../connexion/php/connexion.php" class="text-blue-600">Connectez-vous</a>
                    </div>
                </form>
            </div>
        </section>
    </main>

    <!-- le script pour la validation du formulaire coté navigateur avec les expressions regulières de Js  -->
    <script src="../js/inscription_validate.js"></script>
    <!-- le script pour l'affichage et le masquage des mots de passe     -->
    <script src="../js/visibilite_mdp.js"></script>
</body>

</html>