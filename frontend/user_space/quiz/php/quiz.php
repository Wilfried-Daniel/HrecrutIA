
</html><!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz</title>
    <link rel="stylesheet" href="../../../../src/output.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>

<body>
    <header class="w-full bg-gray-600 shadow-xl/10">
        <div class="w-full max-w-[1440px] mx-auto py-1.5 px-5 flex items-center justify-between md:py-2.5 md:px-8 lg:px-10">
            <!-- logo  -->
            <div class="text-gray-300 text-xl font-bold tracking-[3px] md:text-2xl lg:text-3xl">
                <span class="text-orange-500">Hrecrut</span><span class="text-gray-900">IA</span>
            </div>

            <!-- MENU MOBILE -->
            <div id="mobile" class="lg:hidden">
                <i class="fa-solid fa-bars text-gray-50 text-lg"></i>
            </div>
            <!-- liste deroulante  -->
            <div id="list-mobile" class="hidden absolute top-10 left-0 right-0 bg-gray-600 py-2 px-8  lg:hidden">
                <!-- j'ai ajouté cette div a cause du hidden au dessus il y avait conflit entre "hidden" et "flex"  -->
                <div class="flex items-center justify-between">
                    <!-- accueil  -->
                    <div class="cursor-pointer flex flex-col items-center justify-center" onclick="window.location.href='../../dashboard/php/userboard.php'";>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="w-7 h-7 text-gray-50">
                            <path fill="currentColor" d="M3 13h1v7c0 1.103.897 2 2 2h12c1.103 0 2-.897 2-2v-7h1a1 1 0 0 0 .707-1.707l-9-9a1 1 0 0 0-1.414 0l-9 9A1 1 0 0 0 3 13m7 7v-5h4v5zm2-15.586l6 6V15l.001 5H16v-5c0-1.103-.897-2-2-2h-4c-1.103 0-2 .897-2 2v5H6v-9.586z" />
                        </svg>
                        <p class="text-sm text-gray-50 font-semibold max-md:hidden">Accueil</p>
                    </div>
                    <!-- test qcm -->
                    <div class="cursor-pointer flex flex-col items-center justify-center" onclick="window.location.href='test.php'";>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="w-7 h-7 text-orange-500">
                            <path fill="currentColor" d="M5 21q-.825 0-1.412-.587T3 19V5q0-.825.588-1.412T5 3h4.2q.325-.9 1.088-1.45T12 1t1.713.55T14.8 3H19q.825 0 1.413.588T21 5v6.7q-.475-.225-.975-.387T19 11.075V5H5v14h6.05q.075.55.238 1.05t.387.95zm0-3v1V5v6.075V11zm2-1h4.075q.075-.525.238-1.025t.362-.975H7zm0-4h6.1q.8-.75 1.788-1.25T17 11.075V11H7zm0-4h10V7H7zm5-4.75q.325 0 .538-.213t.212-.537t-.213-.537T12 2.75t-.537.213t-.213.537t.213.538t.537.212M18 23q-2.075 0-3.537-1.463T13 18t1.463-3.537T18 13t3.538 1.463T23 18t-1.463 3.538T18 23m-.5-2h1v-2.5H21v-1h-2.5V15h-1v2.5H15v1h2.5z" />
                        </svg>
                        <p class="text-sm text-orange-500 font-semibold max-md:hidden">Tests</p>
                    </div>
                    <!-- resultats des tests -->
                    <div class="cursor-pointer flex flex-col items-center justify-center" onclick="window.location.href='../../test_realised/php/test_realise.php'" ;>
                        <svg xmlns="http://www.w3.org/2000/svg" width="2048" height="2048" viewBox="0 0 2048 2048" class="w-7 h-7 text-gray-50">
                            <path fill="currentColor" d="M384 1792v-128h1664v128zM0 384V256h128v128zm0 1024v-128h128v128zm384 0v-128h1664v128zm0-1152h1664v128H384zm0 512V640h1664v128z" />
                        </svg>
                        <p class="text-sm text-gray-50 font-semibold max-md:hidden">Résultats</p>
                    </div>
                    <!-- profil  -->
                    <div class="cursor-pointer flex flex-col items-center justify-center" onclick="window.location.href='../../profil/php/profil.php'";>
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" class="w-7 h-7 text-gray-50">
                            <path fill="currentColor" fill-rule="evenodd" d="M1.573 1.573A.25.25 0 0 1 1.75 1.5h1.5a.75.75 0 0 0 0-1.5h-1.5A1.75 1.75 0 0 0 0 1.75v1.5a.75.75 0 0 0 1.5 0v-1.5a.25.25 0 0 1 .073-.177M14 10.75a.75.75 0 0 0-1.5 0v1.5a.25.25 0 0 1-.25.25h-1.5a.75.75 0 0 0 0 1.5h1.5A1.75 1.75 0 0 0 14 12.25zM.75 10a.75.75 0 0 1 .75.75v1.5a.25.25 0 0 0 .25.25h1.5a.75.75 0 0 1 0 1.5h-1.5A1.75 1.75 0 0 1 0 12.25v-1.5A.75.75 0 0 1 .75 10m10-10a.75.75 0 0 0 0 1.5h1.5a.25.25 0 0 1 .25.25v1.5a.75.75 0 0 0 1.5 0v-1.5A1.75 1.75 0 0 0 12.25 0zM7 7.776a4.42 4.42 0 0 0-4.145 2.879c-.112.299.127.595.446.595h7.397c.319 0 .557-.296.445-.595A4.42 4.42 0 0 0 7 7.776m2.208-3.315a2.21 2.21 0 1 1-4.421 0a2.21 2.21 0 0 1 4.421 0" clip-rule="evenodd" />
                        </svg>
                        <p class="text-sm text-gray-50 font-semibold max-md:hidden">Profil</p>
                    </div>
                    <!-- deconnexion -->
                    <div class="cursor-pointer flex flex-col items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="w-7 h-7 text-gray-50">
                            <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 12l-4-4m4 4l-4 4m4-4H9m5 9a9 9 0 1 1 0-18" />
                        </svg>
                        <p class="text-sm text-gray-50 font-semibold max-md:hidden">Déconnexion</p>
                    </div>
                </div>
            </div>


            <!-- NAVBARRE LAPTOP ET DESKTOP  -->
            <div class="max-lg:hidden bg-amber-400 w-9 h-9 rounded-full">
                <img src="" alt="pp" class="object-fit">
            </div>
        </div>
    </header>


    <main>
        <section class="w-full">
            <section id="accueil" class="w-full max-w-[1280px] mx-auto py-3 flex items-start lg:py-0">
                <!-- POUR ELEMENT DE MENU LAPTOP ET DESKTOP  -->
                <aside class="w-[22%] bg-gray-100 border-1 border-gray-400 min-h-[100vh] p-1 max-lg:hidden lg:hidden">
                    <div class="w-full p-2 flex flex-col items-start gap-3">
                        <!-- accueil  -->
                        <div class="w-full flex items-center gap-2 p-1.5" onclick="window.location.href='../../dashboard/php/userboard.php'";>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="w-7 h-7 text-gray-500">
                                <path fill="currentColor" d="M3 13h1v7c0 1.103.897 2 2 2h12c1.103 0 2-.897 2-2v-7h1a1 1 0 0 0 .707-1.707l-9-9a1 1 0 0 0-1.414 0l-9 9A1 1 0 0 0 3 13m7 7v-5h4v5zm2-15.586l6 6V15l.001 5H16v-5c0-1.103-.897-2-2-2h-4c-1.103 0-2 .897-2 2v5H6v-9.586z" />
                            </svg>
                            <p class="font-semibold text-gray-500 text-lg">Accueil</p>
                        </div>
                        <!-- test qcm -->
                        <div class="w-full flex items-center gap-2 p-1.5 bg-orange-200 rounded-[8px]" onclick="window.location.href='test.php'";>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="w-7 h-7 text-orange-700">
                                <path fill="currentColor" d="M5 21q-.825 0-1.412-.587T3 19V5q0-.825.588-1.412T5 3h4.2q.325-.9 1.088-1.45T12 1t1.713.55T14.8 3H19q.825 0 1.413.588T21 5v6.7q-.475-.225-.975-.387T19 11.075V5H5v14h6.05q.075.55.238 1.05t.387.95zm0-3v1V5v6.075V11zm2-1h4.075q.075-.525.238-1.025t.362-.975H7zm0-4h6.1q.8-.75 1.788-1.25T17 11.075V11H7zm0-4h10V7H7zm5-4.75q.325 0 .538-.213t.212-.537t-.213-.537T12 2.75t-.537.213t-.213.537t.213.538t.537.212M18 23q-2.075 0-3.537-1.463T13 18t1.463-3.537T18 13t3.538 1.463T23 18t-1.463 3.538T18 23m-.5-2h1v-2.5H21v-1h-2.5V15h-1v2.5H15v1h2.5z" />
                            </svg>
                            <p class="font-semibold text-orange-700 text-lg">Tests</p>
                        </div>
                        <!-- resultats des test -->
                        <div class="w-full flex items-center gap-2 p-1.5" onclick="window.location.href='../../test_realised/php/test_realise.php'" ;>
                            <svg xmlns="http://www.w3.org/2000/svg" width="2048" height="2048" viewBox="0 0 2048 2048" class="w-7 h-7 text-gray-500">
                                <path fill="currentColor" d="M384 1792v-128h1664v128zM0 384V256h128v128zm0 1024v-128h128v128zm384 0v-128h1664v128zm0-1152h1664v128H384zm0 512V640h1664v128z" />
                            </svg>
                            <p class="font-semibold text-gray-500 text-lg">Resultats</p>
                        </div>
                        <!-- profil  -->
                        <div class="w-full flex items-center gap-2 p-1.5" onclick="window.location.href='../../profil/php/profil.php'";>
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" class="w-7 h-7 text-gray-500">
                                <path fill="currentColor" fill-rule="evenodd" d="M1.573 1.573A.25.25 0 0 1 1.75 1.5h1.5a.75.75 0 0 0 0-1.5h-1.5A1.75 1.75 0 0 0 0 1.75v1.5a.75.75 0 0 0 1.5 0v-1.5a.25.25 0 0 1 .073-.177M14 10.75a.75.75 0 0 0-1.5 0v1.5a.25.25 0 0 1-.25.25h-1.5a.75.75 0 0 0 0 1.5h1.5A1.75 1.75 0 0 0 14 12.25zM.75 10a.75.75 0 0 1 .75.75v1.5a.25.25 0 0 0 .25.25h1.5a.75.75 0 0 1 0 1.5h-1.5A1.75 1.75 0 0 1 0 12.25v-1.5A.75.75 0 0 1 .75 10m10-10a.75.75 0 0 0 0 1.5h1.5a.25.25 0 0 1 .25.25v1.5a.75.75 0 0 0 1.5 0v-1.5A1.75 1.75 0 0 0 12.25 0zM7 7.776a4.42 4.42 0 0 0-4.145 2.879c-.112.299.127.595.446.595h7.397c.319 0 .557-.296.445-.595A4.42 4.42 0 0 0 7 7.776m2.208-3.315a2.21 2.21 0 1 1-4.421 0a2.21 2.21 0 0 1 4.421 0" clip-rule="evenodd" />
                            </svg>
                            <p class="font-semibold text-gray-500 text-lg">Profil</p>
                        </div>
                        <!-- deconnexion -->
                        <div class="w-full flex items-center gap-2 p-1.5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="w-7 h-7 text-gray-500">
                                <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 12l-4-4m4 4l-4 4m4-4H9m5 9a9 9 0 1 1 0-18" />
                            </svg>
                            <p class="font-semibold text-gray-500 text-lg">Déconnexion</p>
                        </div>
                    </div>
                </aside>

                <!-- LA DIV POUR LE CONTENU  -->
                <div class="w-full lg:w-[100%]">
                    <!-- LISTE DES TESTS  -->
                    <h2 class="font-[jost] font-medium text-[22px] text-center text-gray-800 mb-2 md:font-semibold md:text-3xl lg:mt-3">
                        Quiz
                    </h2>

                    <!-- la div du contenu maintenant -->
                    <div class="flex flex-col items-center px-1.5 md:px-5 lg:relative  lg:h-[74vh] lg:max-h-[74vh]">
                        <!-- les énoncés -->
                        <p class="text-[15px] text-center font-[500] mb-1 md:text-xl">Veuillez lire attentivement les énoncés et répondre à toutes les questions</p>
                        <p class="text-sm text-center mb-4 md:text-lg"><span class="font-medium">NB :</span> Une surveillance via proctoring est possible</p>

                        <!-- div pour temps, caméra et texte de surveillance -->
                        <div class="w-full h-50 bg-blue-800 space-y-1 mb-5 sticky top-0 left-0 right-0 lg:absolute lg:left-5 lg:bottom-0 lg:top-30 lg:w-[28%] lg:[h-75%] lg:mb-0">
                            <!-- temps -->
                            <div class="w-full h-[15%] bg-pink-700 flex items-center justify-center lg:h-10">
                                <p class="md:text-md">Temps restant :  <span>62:00</span></p>
                            </div>
                            <!-- caméra -->
                            <div class="w-full h-[65%] bg-pink-700 lg:h-50"></div>
                            <!-- text  -->
                             <p class="w-full h-[20%] bg-green-600 lg:h-20"></p>
                        </div>

                        <!-- le formulaire pour le qcm  -->
                        <form action="" method="post" id="formulaire" class="lg:w-[65%] lg:h-[90%] lg:absolute lg:right-5 lg:bottom-0 lg:top-20 lg:overflow-y-auto">

                            <p class="text-sm text-center font-[500] mb-2 md:text-lg">⚠️Une ou plusieurs réponses sont possibles⚠️</p>

                            <!-- question 1 -->
                            <div class="flex flex-col items-start text-sm my-2 pb-2 border-b-2 border-b-gray-200 md:text-[16px] md:my-3">
                                <label class="mb-1 font-medium">
                                    1) Quelle annotation Spring Boot est utilisée pour marquer une classe comme étant un contrôleur REST qui gère les requêtes HTTP ?
                                </label>
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" id="q1a" name="q1" class="mt-1">
                                        <label for="q1a">a) @Service</label>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" id="q1b" name="q1" class="mt-1">
                                        <label for="q1b">b) @Component</label>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" id="q1c" name="q1" class="mt-1">
                                        <label for="q1c">c) @RestController</label>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" id="q1d" name="q1" class="mt-1">
                                        <label for="q1d">d) @Repository</label>
                                    </div>
                                </div>
                            </div>

                            <!-- question 2  -->
                            <div class="flex flex-col items-start text-sm my-2 pb-2 border-b-2 border-b-gray-200 md:text-[16px] md:my-3">
                                <label class="mb-1 font-medium">
                                    2) Angular utilise le two-way data binding par défaut avec la syntaxe [(ngModel)]
                                </label>
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" id="q2a" name="q2" class="mt-1">
                                        <label for="q2a">a) Vrai</label>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" id="q2b" name="q2" class="mt-1">
                                        <label for="q2b">b) Faux</label>
                                    </div>
                                </div>
                            </div>

                            <!-- question 3 -->
                            <div class="flex flex-col items-start text-sm my-2 pb-2 border-b-2 border-b-gray-200 md:text-[16px] md:my-3">
                                <label class="mb-1 font-medium">
                                    3) Quels sont les avantages principaux de l'utilisation de JPA / Hibernate avec Spring Boot ? (Plusieurs réponses possibles)
                                </label>
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" id="q3a" name="q3" class="mt-1">
                                        <label for="q3a">a) Abstraction de la couche de persistance et indépendance vis-à-vis du SGBD</label>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" id="q3b" name="q3" class="mt-1">
                                        <label for="q3b">b) Mapping Objet-Relationnel (ORM) pour manipuler des données sous forme d'objets Java</label>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" id="q3c" name="q3" class="mt-1">
                                        <label for="q3c">c) Meilleures performances que l'écriture manuelle de requêtes SQL natives dans tous les cas</label>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" id="q3d" name="q3" class="mt-1">
                                        <label for="q3d">d) Gestion automatique des transactions</label>
                                    </div>
                                </div>
                            </div>

                            <!-- question 4 -->
                            <div class="flex flex-col items-start text-sm my-2 pb-2 border-b-2 border-b-gray-200 md:text-[16px] md:my-3">
                                <label class="mb-1 font-medium">
                                    4) Quelle est la différence fondamentale entre les requêtes HTTP : GET et POST ?
                                </label>
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" id="q4a" name="q4" class="mt-1">
                                        <label for="q4a">a) GET est plus sécurisé que POST.</label>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" id="q4b" name="q4" class="mt-1">
                                        <label for="q4b">b) GET est conçu pour récupérer des données (idempotent), tandis que POST est conçu pour envoyer des données afin de créer ou mettre à jour une ressource (non idempotent).</label>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" id="q4c" name="q4" class="mt-1">
                                        <label for="q4c">c) POST ne peut pas contenir de corps de requête.</label>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" id="q4d" name="q4" class="mt-1">
                                        <label for="q4d">d) GET a une limite de taille de payload plus grande que POST.</label>
                                    </div>
                                </div>
                            </div>

                            <!-- question 5 -->
                            <div class="flex flex-col items-start text-sm my-2 pb-2 border-b-2 border-b-gray-200 md:text-[16px] md:my-3">
                                <label class="mb-1 font-medium">
                                    5) Quel est le principal objectif du pattern DTO (Data Transfer Object) dans une application Spring Boot ?
                                </label>
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" id="q5a" name="q5" class="mt-1">
                                        <label for="q5a">a) Valider la syntaxe SQL.</label>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" id="q5b" name="q5" class="mt-1">
                                        <label for="q5b">b) Remplacer entièrement les entités JPA.</label>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" id="q5c" name="q5" class="mt-1">
                                        <label for="q5c">c) Structurer les données échangées entre le client et le serveur, souvent en exposant un modèle différent de l'entité métier.</label>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" id="q5d" name="q5" class="mt-1">
                                        <label for="q5d">d) Configurer la connexion à la base de données.</label>
                                    </div>
                                </div>
                            </div>

                            <!-- question 6 -->
                            <div class="flex flex-col items-start text-sm my-2 pb-2 border-b-2 border-b-gray-200 md:text-[16px] md:my-3">
                                <label class="mb-1 font-medium">
                                    6) Spring Security et les CORS (Cross-Origin Resource Sharing) sont deux mécanismes qui doivent être configurés côté serveur (Spring Boot) pour permettre à une application Angular hébergée sur un domaine différent d'accéder à l'API.
                                </label>
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" id="q6a" name="q6" class="mt-1">
                                        <label for="q6a">a) Vrai</label>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" id="q6b" name="q6" class="mt-1">
                                        <label for="q6b">b) Faux</label>
                                    </div>
                                </div>
                            </div>

                            <!-- question 7 -->
                            <div class="flex flex-col items-start text-sm my-2 pb-2 border-b-2 border-b-gray-200 md:text-[16px] md:my-3">
                                <label class="mb-1 font-medium">
                                    7) Quels sont les rôles du décorateur @Input() dans un composant Angular ? (Plusieurs réponses possibles)
                                </label>
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" id="q7a" name="q7" class="mt-1">
                                        <label for="q7a">a) Permettre à un composant parent de passer des données à un composant enfant.</label>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" id="q7b" name="q7" class="mt-1">
                                        <label for="q7b">b) Émettre un événement du composant enfant vers le composant parent.</label>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" id="q7c" name="q7" class="mt-1">
                                        <label for="q7c">c) Déclarer une propriété comme liaison de données entrante.</label>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" id="q7d" name="q7" class="mt-1">
                                        <label for="q7d">d) Déclencher la détection de changements dans le composant.</label>
                                    </div>
                                </div>
                            </div>

                            <!-- question 8 -->
                            <div class="flex flex-col items-start text-sm my-2 pb-2 border-b-2 border-b-gray-200 md:text-[16px] md:my-3">
                                <label class="mb-1 font-medium">
                                    8) Quel outil est couramment utilisé avec Spring Boot pour automatiser le build, la gestion des dépendances et le packaging de l'application ?
                                </label>
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" id="q8a" name="q8" class="mt-1">
                                        <label for="q8a">a) npm (Node Package Manager)</label>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" id="q8b" name="q8" class="mt-1">
                                        <label for="q8b">b) Maven ou Gradle</label>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" id="q8c" name="q8" class="mt-1">
                                        <label for="q8c">c) Docker</label>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" id="q8d" name="q8" class="mt-1">
                                        <label for="q8d">d) Jenkins</label>
                                    </div>
                                </div>
                            </div>

                            <!-- question 9 -->
                            <div class="flex flex-col items-start text-sm my-2 pb-2 border-b-2 border-b-gray-200 md:text-[16px] md:my-3">
                                <label class="mb-1 font-medium">
                                    9) Expliquez brièvement la différence entre un Service et un Composant dans Angular.
                                </label>
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" id="q9a" name="q9" class="mt-1">
                                        <label for="q9a">a) Un Service gère l'interface utilisateur, tandis qu'un Composant contient la logique métier.</label>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" id="q9b" name="q9" class="mt-1">
                                        <label for="q9b">b) Un Composant est destiné à gérer une partie de la vue (HTML) et l'interaction utilisateur, tandis qu'un Service est un singleton utilisé pour partager des données et de la logique métier entre plusieurs composants.</label>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" id="q9c" name="q9" class="mt-1">
                                        <label for="q9c">c) Ils sont identiques et les termes sont interchangeables.</label>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" id="q9d" name="q9" class="mt-1">
                                        <label for="q9d">d) Un Service doit toujours être injecté dans le module racine, contrairement à un Composant</label>
                                    </div>
                                </div>
                            </div>

                            <!-- question 10 -->
                            <div class="flex flex-col items-start text-sm my-2 pb-2 border-b-2 border-b-gray-200 md:text-[16px] md:my-3">
                                <label class="mb-1 font-medium">
                                    10) Il est considéré comme une bonne pratique de souscrire manuellement à un Observable dans un composant Angular et de se désabonner dans la méthode ngOnDestroy pour éviter les fuites de mémoire.
                                </label>
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" id="q10a" name="q10" class="mt-1">
                                        <label for="q10a">a) Vrai</label>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" id="q10b" name="q10" class="mt-1">
                                        <label for="q10b">b) Faux</label>
                                    </div>
                                </div>
                            </div>

                            <!-- Bouton -->
                            <div class="flex flex-col items-center text-sm my-2">
                                <div id="textRemplirForm" class="italic text-sm mb-1 font-medium text-red-500">

                                </div>
                                <div class="w-full">
                                    <button id="submitBtn" type="submit" class="w-full py-1 text-center text-white font-semibold rounded-[5px] bg-orange-500 cursor-pointer transition-all duration-300 hover:bg-orange-600 md:text-lg md:py-1.5 md:rounded-[10px]">
                                        Soumettre
                                    </button>    
                                </div>
                                    
                            </div>
                        </form>
                    </div>

                    
                    
                </div>
            </section>
        </section>
    </main>

    <!-- script pour afficher le menu en version mobile  -->
    <script src="../js/display_menu.js"></script>
    <!-- script pour vérifier que l'utilisateur a rempli tous les champs avant soumission -->
    <script src="../js/quizValidation.js"></script>
</body>

</html>