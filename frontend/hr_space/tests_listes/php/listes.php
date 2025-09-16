<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listes des tests</title>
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
                    <div class="cursor-pointer flex flex-col items-center justify-center" onclick="window.location.href='../../dashboard/php/hrboard.php'";>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="w-7 h-7 text-gray-50">
                            <path fill="currentColor" d="M3 13h1v7c0 1.103.897 2 2 2h12c1.103 0 2-.897 2-2v-7h1a1 1 0 0 0 .707-1.707l-9-9a1 1 0 0 0-1.414 0l-9 9A1 1 0 0 0 3 13m7 7v-5h4v5zm2-15.586l6 6V15l.001 5H16v-5c0-1.103-.897-2-2-2h-4c-1.103 0-2 .897-2 2v5H6v-9.586z" />
                        </svg>
                        <p class="text-sm text-gray-50 font-semibold max-md:hidden">Accueil</p>
                    </div>
                    <!-- ajouter test qcm -->
                    <div class="cursor-pointer flex flex-col items-center justify-center" onclick="window.location.href='../../test/php/test.php'";>
                        <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 21 21" class="w-7 h-7 text-gray-50" >
                            <g fill="none" fill-rule="evenodd" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1">
                                <path d="M10 4.5H5.5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V11" />
                                <path d="M17.5 3.467a1.46 1.46 0 0 1-.017 2.05L10.5 12.5l-3 1l1-3l6.987-7.046a1.41 1.41 0 0 1 1.885-.104zm-2 2.033l.953 1" />
                            </g>
                        </svg>
                        <p class="text-sm text-gray-50 font-semibold max-md:hidden">Créer un test</p>
                    </div>
                    <!-- listes des tests  -->
                    <div class="cursor-pointer flex flex-col items-center justify-center" onclick="window.location.href='listes.php'";>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="w-7 h-7 text-orange-500">
                            <path fill="currentColor" d="M3 19v-2.077h2.077V19zm4.846 0v-2.077H21V19zM3 13.038v-2.077h2.077v2.077zm4.846 0v-2.077H21v2.078zM3 7.077V5h2.077v2.077zm4.846 0V5H21v2.077z" />
                        </svg>
                        <p class="text-sm text-orange-500 font-semibold max-md:hidden">Liste des tests</p>
                    </div>
                    <!-- Resultats  -->
                    <div class="cursor-pointer flex flex-col items-center justify-center" onclick="window.location.href='../../resultats/php/resultat.php'";>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="w-7 h-7 text-gray-50">
                            <path fill="currentColor" fill-rule="evenodd" d="M16.33 3.75H6.67c-.535 0-.98 0-1.345.03c-1.411.115-2.432 1.164-2.545 2.545c-.03.365-.03.812-.03 1.345v8.66c0 .535 0 .98.03 1.345c.03.38.098.736.27 1.073a2.75 2.75 0 0 0 1.202 1.202c.337.172.693.24 1.073.27c.365.03.81.03 1.344.03h9.662c.534 0 .98 0 1.344-.03c.38-.03.736-.098 1.073-.27a.75.75 0 0 0-.68-1.336c-.091.046-.228.088-.516.111c-.295.024-.68.025-1.252.025H6.7c-.572 0-.957 0-1.253-.025c-.287-.023-.424-.065-.514-.111a1.25 1.25 0 0 1-.547-.547c-.046-.09-.088-.227-.111-.515c-.024-.295-.025-.68-.025-1.252V8.25h14.486q.012.625.014 1.25a.75.75 0 1 0 1.5 0q0-.28-.003-.558c-.007-.67-.027-1.807-.091-2.618c-.113-1.424-1.072-2.43-2.481-2.544c-.365-.03-.81-.03-1.345-.03m2.352 3c-.048-.797-.278-1.406-1.13-1.475c-.295-.024-.68-.025-1.252-.025H6.7c-.572 0-.957 0-1.253.025c-.818.067-1.163.68-1.189 1.475z" clip-rule="evenodd" />
                            <path fill="currentColor" d="M6.5 9.25a.75.75 0 0 0 0 1.5h6a.75.75 0 0 0 0-1.5z" />
                            <path fill="currentColor" fill-rule="evenodd" d="M17 10.25a3.25 3.25 0 1 0 1.706 6.017l1.264 1.263a.75.75 0 1 0 1.06-1.06l-1.263-1.264A3.25 3.25 0 0 0 17 10.25m-1.75 3.25a1.75 1.75 0 1 1 3.5 0a1.75 1.75 0 0 1-3.5 0" clip-rule="evenodd" />
                            <path fill="currentColor" d="M6.5 11.25a.75.75 0 0 0 0 1.5h3a.75.75 0 0 0 0-1.5zm0 3a.75.75 0 0 0 0 1.5h5a.75.75 0 0 0 0-1.5zm0 2a.75.75 0 0 0 0 1.5h3a.75.75 0 0 0 0-1.5z" />
                        </svg>
                        <p class="text-sm text-gray-50 font-semibold max-md:hidden">Candidats et Resultats</p>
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
                        <div class="w-full flex items-center gap-2 p-1.5" onclick="window.location.href='../../dashboard/php/hrboard.php'";>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="w-7 h-7 text-gray-500">
                                <path fill="currentColor" d="M3 13h1v7c0 1.103.897 2 2 2h12c1.103 0 2-.897 2-2v-7h1a1 1 0 0 0 .707-1.707l-9-9a1 1 0 0 0-1.414 0l-9 9A1 1 0 0 0 3 13m7 7v-5h4v5zm2-15.586l6 6V15l.001 5H16v-5c0-1.103-.897-2-2-2h-4c-1.103 0-2 .897-2 2v5H6v-9.586z" />
                            </svg>
                            <p class="text-gray-500 font-semibold text-lg">Accueil</p>
                        </div>
                        <!-- test qcm -->
                        <div class="w-full flex items-center gap-2 p-1.5" onclick="window.location.href='../../test/php/test.php'";>
                            <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 21 21" class="w-7 h-7 text-gray-500">
                                <g fill="none" fill-rule="evenodd" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1">
                                    <path d="M10 4.5H5.5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V11" />
                                    <path d="M17.5 3.467a1.46 1.46 0 0 1-.017 2.05L10.5 12.5l-3 1l1-3l6.987-7.046a1.41 1.41 0 0 1 1.885-.104zm-2 2.033l.953 1" />
                                </g>
                            </svg>
                            <p class="font-semibold text-gray-500 text-lg">Créer un test</p>
                        </div>
                        <!-- listes des tests -->
                        <div class="w-full bg-orange-200 rounded-[8px] flex items-center gap-2 p-1.5" onclick="window.location.href='listes.php'" ;>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="w-7 h-7 text-orange-700">
                                <path fill="currentColor" d="M3 19v-2.077h2.077V19zm4.846 0v-2.077H21V19zM3 13.038v-2.077h2.077v2.077zm4.846 0v-2.077H21v2.078zM3 7.077V5h2.077v2.077zm4.846 0V5H21v2.077z" />
                            </svg>
                            <p class="font-semibold text-orange-700 text-lg">Liste des tests</p>
                        </div>
                        <!-- resultat  -->
                        <div class="w-full flex items-center gap-2 p-1.5" onclick="window.location.href='../../resultats/php/resultat.php'";>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="w-7 h-7 text-gray-500">
                                <path fill="currentColor" fill-rule="evenodd" d="M16.33 3.75H6.67c-.535 0-.98 0-1.345.03c-1.411.115-2.432 1.164-2.545 2.545c-.03.365-.03.812-.03 1.345v8.66c0 .535 0 .98.03 1.345c.03.38.098.736.27 1.073a2.75 2.75 0 0 0 1.202 1.202c.337.172.693.24 1.073.27c.365.03.81.03 1.344.03h9.662c.534 0 .98 0 1.344-.03c.38-.03.736-.098 1.073-.27a.75.75 0 0 0-.68-1.336c-.091.046-.228.088-.516.111c-.295.024-.68.025-1.252.025H6.7c-.572 0-.957 0-1.253-.025c-.287-.023-.424-.065-.514-.111a1.25 1.25 0 0 1-.547-.547c-.046-.09-.088-.227-.111-.515c-.024-.295-.025-.68-.025-1.252V8.25h14.486q.012.625.014 1.25a.75.75 0 1 0 1.5 0q0-.28-.003-.558c-.007-.67-.027-1.807-.091-2.618c-.113-1.424-1.072-2.43-2.481-2.544c-.365-.03-.81-.03-1.345-.03m2.352 3c-.048-.797-.278-1.406-1.13-1.475c-.295-.024-.68-.025-1.252-.025H6.7c-.572 0-.957 0-1.253.025c-.818.067-1.163.68-1.189 1.475z" clip-rule="evenodd" />
                                <path fill="currentColor" d="M6.5 9.25a.75.75 0 0 0 0 1.5h6a.75.75 0 0 0 0-1.5z" />
                                <path fill="currentColor" fill-rule="evenodd" d="M17 10.25a3.25 3.25 0 1 0 1.706 6.017l1.264 1.263a.75.75 0 1 0 1.06-1.06l-1.263-1.264A3.25 3.25 0 0 0 17 10.25m-1.75 3.25a1.75 1.75 0 1 1 3.5 0a1.75 1.75 0 0 1-3.5 0" clip-rule="evenodd" />
                                <path fill="currentColor" d="M6.5 11.25a.75.75 0 0 0 0 1.5h3a.75.75 0 0 0 0-1.5zm0 3a.75.75 0 0 0 0 1.5h5a.75.75 0 0 0 0-1.5zm0 2a.75.75 0 0 0 0 1.5h3a.75.75 0 0 0 0-1.5z" />
                            </svg>
                            <p class="text-gray-500 font-semibold text-lg">Resultats</p>
                        </div>
                        <!-- deconnexion -->
                        <div class="w-full flex items-center gap-2 p-1.5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="w-7 h-7 text-gray-500">
                                <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 12l-4-4m4 4l-4 4m4-4H9m5 9a9 9 0 1 1 0-18" />
                            </svg>
                            <p class=" font-semibold text-gray-500 text-lg">Déconnexion</p>
                        </div>
                    </div>
                </aside>

                <!-- LA DIV POUR LE CONTENU  -->
                <div class="w-full lg:w-[78%]">
                    <!-- LISTE DES TESTS ET BOUTON ADD -->
                    <div class="w-[90%] mx-auto flex flex-col items-center">
                        <!-- listes  -->
                        <h2 class="font-[jost] font-medium text-[22px] text-center text-gray-800 mb-5 md:font-semibold md:text-3xl lg:hidden">
                            LISTES DES TESTS
                        </h2>

                        <!-- boutons  -->
                        <a href="">
                            <button class="text-sm text-gray-50 font-medium px-3 py-1.5 bg-orange-500 rounded-[5px] my-5 cursor-pointer">
                               + Créer un nouveau test
                            </button>
                        </a>
                    </div>
                    
                    <h2 class="font-[jost] font-medium text-[20px] text-left text-gray-800 ml-3 my-2 md:ml-10 md:text-[22px] lg:ml-5">
                        Tests
                    </h2>

                    <!-- tableau de visualisation des tests  -->
                    <div class="w-full p-1 mt-5 flex flex-col md:w-[95%] md:mx-auto ">
                        <!-- les entetes -->
                        <div class="w-full mb-1 bg-gray-100 font-medium flex items-center md:p-1">
                            <h4 class="w-[42%] text-sm md:w-[37%] md:text-lg">Nom</h4>
                            <h4 class="w-[22%] text-sm text-center md:w-[18%] md:text-lg">Deadline</h4>
                            <h4 class="max-md:hidden w-[15%] text-sm text-center md:text-lg">Candidats</h4>
                            <h4 class="w-[18%]  text-sm text-center md:w-[15%] md:text-lg">Statut</h4>
                            <h4 class="w-[18%] text-sm text-center md:w-[15%] md:text-lg">Actions</h4>
                        </div>
                        <!-- le corps -->
                        <div class="w-full pb-1 mb-1 border-b-1 border-b-gray-200 flex items-center gap-1 md:p-1">
                            <p class="w-[42%] text-[12px] md:w-[37%] md:text-[15px]">Développeur full-stack (Angular, Spring-boot)</p>
                            <p class="w-[22%] text-[12px] text-center md:w-[18%] md:text-[15px]">25-10-2025</p>
                            <p class="max-md:hidden text-[12px] text-center w-[15%] md:text-[15px]">15</p>
                            <p class="w-[18%]  text-[12px] text-center md:w-[15%] md:text-[15px]">actif</p>
                            <a href="../../resultats/php/resultat.php" class="w-[18%] text-center md:w-[15%]">
                                <button class="w-[90%] mx-auto text-[12px] text-orange-500 cursor-pointer border-1 border-orange-500 rounded-[5px] md:text-[15px]">
                                    Voir
                                </button>
                            </a>
                        </div>
                        <div class="w-full pb-1 mb-1 border-b-1 border-b-gray-200 flex items-center gap-1 md:p-1">
                            <p class="w-[42%] text-[12px] md:w-[37%] md:text-[15px]">Développeur full-stack (Angular, Spring-boot)</p>
                            <p class="w-[22%] text-[12px] text-center md:w-[18%] md:text-[15px]">25-10-2025</p>
                            <p class="max-md:hidden text-[12px] text-center w-[15%] md:text-[15px]">15</p>
                            <p class="w-[18%]  text-[12px] text-center md:w-[15%] md:text-[15px]">actif</p>
                            <a href="" class="w-[18%] text-center md:w-[15%]">
                                <button class="w-[90%] mx-auto text-[12px] text-orange-500 cursor-pointer border-1 border-orange-500 rounded-[5px] md:text-[15px]">
                                    Voir
                                </button>
                            </a>
                        </div>
                    </div>

                </div>
            </section>
        </section>
    </main>

    <!-- script pour afficher le menu en version mobile  -->
    <script src="../js/display_menu.js"></script>
</body>

</html>