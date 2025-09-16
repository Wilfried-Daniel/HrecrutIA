
</html><!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Candidat</title>
    <link rel="stylesheet" href="../../../../src/output.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>

<body class="relative">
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
                <aside class="w-[22%] bg-gray-100 border-1 border-gray-400 min-h-[100vh] p-1 max-lg:hidden">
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
                <div class="w-full lg:w-[78%]">
                    <!-- LISTE DES TESTS  -->
                    <h2 class="font-[jost] font-medium text-[22px] text-center text-gray-800 mb-2 md:font-semibold md:text-3xl lg:hidden">
                        LISTES DES TESTS
                    </h2>

                    <!-- bloc tests -->
                    <div class="md:flex md:flex-row md:flex-wrap md:items-center lg:flex lg:flex-row lg:flex-wrap lg:items-center">

                        <div class="w-[90%] mx-auto mt-5 p-2 shadow-[0px_0px_8px_0px_rgba(0,_0,_0,_0.1)] rounded-[10px] flex flex-col items-center space-y-5 md:px-5 md:w-[40%] lg:w-[40%]">
                            <!-- nom des tests et statut  -->
                            <div class="w-full flex items-center justify-between border-b-2 pb-2 border-gray-200">
                                <h4 class="w-[75%] text-[15px] font-semibold">Développeur full-stack (Angular, Spring-boot)</h4>
                                <p id="statut" class="text-sm">terminé</p>
                            </div>
                            <!-- job, deadline et statut  -->
                            <div class="w-full space-y-1.5">
                                <!-- job -->
                                <div class="w-full flex items-center gap-2">
                                    <i class="fa-solid fa-briefcase text-gray-400"></i>
                                    <p  class="font-semibold">
                                        <span>Job :</span> <span class="text-gray-400">Développeur full-stack</span>
                                    </p>
                                </div>
                                <!-- deadline  -->
                                <div class="w-full flex items-center gap-2">
                                    <i class="fa-solid fa-calendar-days text-gray-400"></i>
                                    <p class="font-semibold">Deadline : <span class="text-gray-400">25 Octobre 2025</span></p>
                                </div>
                                <!-- statut  -->
                                <div class="w-full flex items-center gap-2">
                                    <span class="font-semibold">Statut :</span> <span id="statuts">terminé</span>
                                </div>
                            </div>
                            <!-- bouton (le texte du bouton sera injecté par JavaScript) -->
                            <div class="w-full flex flex-col items-center border-t-2 pt-2 border-gray-200">
                                <button id="boutonStart" class="py-1.5 px-3 rounded-lg text-sm cursor-pointer">       
                                </button>
                            </div>
                        </div>
                        <div class="w-[90%] mx-auto mt-5 p-2 shadow-[0px_0px_8px_0px_rgba(0,_0,_0,_0.1)] rounded-[10px] flex flex-col items-center space-y-5 md:px-5 md:w-[40%] lg:w-[40%]">
                            <!-- nom des tests et statut  -->
                            <div class="w-full flex items-center justify-between border-b-2 pb-2 border-gray-200">
                                <h4 class="w-[75%] text-[15px] font-semibold">Développeur full-stack (Angular, Spring-boot)</h4>
                                <p id="statut" class="text-sm">en-cours</p>
                            </div>
                            <!-- job, deadline et statut  -->
                            <div class="w-full space-y-1.5">
                                <!-- job -->
                                <div class="w-full flex items-center gap-2">
                                    <i class="fa-solid fa-briefcase text-gray-400"></i>
                                    <p  class="font-semibold">
                                        <span>Job :</span> <span class="text-gray-400">Développeur full-stack</span>
                                    </p>
                                </div>
                                <!-- deadline  -->
                                <div class="w-full flex items-center gap-2">
                                    <i class="fa-solid fa-calendar-days text-gray-400"></i>
                                    <p class="font-semibold">Deadline : <span class="text-gray-400">25 Octobre 2025</span></p>
                                </div>
                                <!-- statut  -->
                                <div class="w-full flex items-center gap-2">
                                    <span class="font-semibold">Statut :</span> <span id="statuts">en-cours</span>
                                </div>
                            </div>
                            <!-- bouton  -->
                            <div>
                                <button id="boutonStart">
                                    Commencer
                                </button>
                            </div>
                        </div>
                        <div class="w-[90%] mx-auto mt-5 p-2 shadow-[0px_0px_8px_0px_rgba(0,_0,_0,_0.1)] rounded-[10px] flex flex-col items-center space-y-5 md:px-5 md:w-[40%] lg:w-[40%]">
                            <!-- nom des tests et statut  -->
                            <div class="w-full flex items-center justify-between border-b-2 pb-2 border-gray-200">
                                <h4 class="w-[75%] text-[15px] font-semibold">Développeur full-stack (Angular, Spring-boot)</h4>
                                <p id="statut" class="text-sm">en-cours</p>
                            </div>
                            <!-- job, deadline et statut  -->
                            <div class="w-full space-y-1.5">
                                <!-- job -->
                                <div class="w-full flex items-center gap-2">
                                    <i class="fa-solid fa-briefcase text-gray-400"></i>
                                    <p  class="font-semibold">
                                        <span>Job :</span> <span class="text-gray-400">Développeur full-stack</span>
                                    </p>
                                </div>
                                <!-- deadline  -->
                                <div class="w-full flex items-center gap-2">
                                    <i class="fa-solid fa-calendar-days text-gray-400"></i>
                                    <p class="font-semibold">Deadline : <span class="text-gray-400">25 Octobre 2025</span></p>
                                </div>
                                <!-- statut  -->
                                <div class="w-full flex items-center gap-2">
                                    <span class="font-semibold">Statut :</span> <span id="statuts">en-cours</span>
                                </div>
                            </div>
                        </div>
                        <div class="w-[90%] mx-auto mt-5 p-2 shadow-[0px_0px_8px_0px_rgba(0,_0,_0,_0.1)] rounded-[10px] flex flex-col items-center space-y-5 md:px-5 md:w-[40%] lg:w-[40%]">
                            <!-- nom des tests et statut  -->
                            <div class="w-full flex items-center justify-between border-b-2 pb-2 border-gray-200">
                                <h4 class="w-[75%] text-[15px] font-semibold">Développeur full-stack (Angular, Spring-boot)</h4>
                                <p id="statut" class="text-sm">en-cours</p>
                            </div>
                            <!-- job, deadline et statut  -->
                            <div class="w-full space-y-1.5">
                                <!-- job -->
                                <div class="w-full flex items-center gap-2">
                                    <i class="fa-solid fa-briefcase text-gray-400"></i>
                                    <p  class="font-semibold">
                                        <span>Job :</span> <span class="text-gray-400">Développeur full-stack</span>
                                    </p>
                                </div>
                                <!-- deadline  -->
                                <div class="w-full flex items-center gap-2">
                                    <i class="fa-solid fa-calendar-days text-gray-400"></i>
                                    <p class="font-semibold">Deadline : <span class="text-gray-400">25 Octobre 2025</span></p>
                                </div>
                                <!-- statut  -->
                                <div class="w-full flex items-center gap-2">
                                    <span class="font-semibold">Statut :</span> <span id="statuts">en-cours</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </section>
        </section>
    </main>

    <!-- modale pour afficher le resultat  -->
    <div id="resultModale" class="hidden fixed inset-0 w-full h-screen bg-gray-900 opacity-95 z-10">
        <div class="w-full h-screen flex items-center justify-center">
            <div class="relative bg-white p-5 flex flex-col items-center rounded-lg w-[70%] md:w-[50%] lg:w-[40%]">
                <!-- titre -->
                <h3 class="font-semibold text-lg mb-3 md:text-xl">Résultats</h3>
                <button id="closeModale" class="font-bold text-2xl absolute right-4 top-2">✕</button>
                <!-- resultats positifs -->
                <div class="flex flex-col items-center">
                    <p class="text-center mb-4 leading-5 text-sm md:text-lg">
                        Félicitations, Vous avez obtenu(e) une moyenne supérieure à 50%
                    </p>
                    <i class="fa-solid fa-circle-check text-green-600 text-3xl"></i>
                </div>
                <!-- resultats négatifs -->
                <div class="flex flex-col items-center">
                    <p class="text-center mb-4 leading-5 text-sm md:text-lg">
                        Désolé, Vous avez obtenu(e) une moyenne inférieure à 50%
                    </p>
                    <i class="fa-solid fa-circle-xmark text-red-600 text-3xl"></i>
                </div>
                <button id="modaleBtn" class="px-15 py-1.5 text-white font-semibold rounded-[10px] bg-orange-500 mt-5 cursor-pointer">
                    OK
                </button>
            </div>
        </div>
    </div>



    <!-- script pour afficher le menu en version mobile  -->
    <script src="../js/display_menu.js"></script>
    <!-- pour le style du script mais aussi pour rediriger le candidat en fn de luy bouton des cartes de test -->
    <script src="../js/statut.js"></script>
</body>

</html>