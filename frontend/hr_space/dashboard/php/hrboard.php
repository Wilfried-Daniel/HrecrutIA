<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Recruteur</title>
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
                    <div class="cursor-pointer flex flex-col items-center justify-center" onclick="window.location.href='hrboard.php'" ;>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="w-7 h-7 text-orange-500">
                            <path fill="currentColor" d="M3 13h1v7c0 1.103.897 2 2 2h12c1.103 0 2-.897 2-2v-7h1a1 1 0 0 0 .707-1.707l-9-9a1 1 0 0 0-1.414 0l-9 9A1 1 0 0 0 3 13m7 7v-5h4v5zm2-15.586l6 6V15l.001 5H16v-5c0-1.103-.897-2-2-2h-4c-1.103 0-2 .897-2 2v5H6v-9.586z" />
                        </svg>
                        <p class="text-sm text-orange-500 font-semibold max-md:hidden">Accueil</p>
                    </div>
                    <!-- ajouter test qcm -->
                    <div class="cursor-pointer flex flex-col items-center justify-center" onclick="window.location.href='../../test/php/test.php'" ;>
                        <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 21 21" class="w-7 h-7 text-gray-50">
                            <g fill="none" fill-rule="evenodd" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1">
                                <path d="M10 4.5H5.5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V11" />
                                <path d="M17.5 3.467a1.46 1.46 0 0 1-.017 2.05L10.5 12.5l-3 1l1-3l6.987-7.046a1.41 1.41 0 0 1 1.885-.104zm-2 2.033l.953 1" />
                            </g>
                        </svg>
                        <p class="text-sm text-gray-50 font-semibold max-md:hidden">Créer un test</p>
                    </div>
                    <!-- listes des tests  -->
                    <div class="cursor-pointer flex flex-col items-center justify-center" onclick="window.location.href='../../tests_listes/php/listes.php'" ;>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="w-7 h-7 text-gray-50">
                            <path fill="currentColor" d="M3 19v-2.077h2.077V19zm4.846 0v-2.077H21V19zM3 13.038v-2.077h2.077v2.077zm4.846 0v-2.077H21v2.078zM3 7.077V5h2.077v2.077zm4.846 0V5H21v2.077z" />
                        </svg>
                        <p class="text-sm text-gray-50 font-semibold max-md:hidden">Liste des tests</p>
                    </div>
                    <!-- resultats  -->
                    <div class="cursor-pointer flex flex-col items-center justify-center" onclick="window.location.href='../../resultats/php/resultat.php'" ;>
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
                        <div class="w-full bg-orange-200 flex items-center gap-2 p-1.5 rounded-[8px]" onclick="window.location.href='hrboard.php'" ;>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="w-7 h-7 text-orange-700">
                                <path fill="currentColor" d="M3 13h1v7c0 1.103.897 2 2 2h12c1.103 0 2-.897 2-2v-7h1a1 1 0 0 0 .707-1.707l-9-9a1 1 0 0 0-1.414 0l-9 9A1 1 0 0 0 3 13m7 7v-5h4v5zm2-15.586l6 6V15l.001 5H16v-5c0-1.103-.897-2-2-2h-4c-1.103 0-2 .897-2 2v5H6v-9.586z" />
                            </svg>
                            <p class="font-semibold text-orange-700 text-lg">Accueil</p>
                        </div>
                        <!-- test qcm -->
                        <div class="w-full flex items-center gap-2 p-1.5" onclick="window.location.href='../../test/php/test.php'" ;>
                            <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 21 21" class="w-7 h-7 text-gray-500">
                                <g fill="none" fill-rule="evenodd" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1">
                                    <path d="M10 4.5H5.5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V11" />
                                    <path d="M17.5 3.467a1.46 1.46 0 0 1-.017 2.05L10.5 12.5l-3 1l1-3l6.987-7.046a1.41 1.41 0 0 1 1.885-.104zm-2 2.033l.953 1" />
                                </g>
                            </svg>
                            <p class="font-semibold text-gray-500 text-lg">Créer un test</p>
                        </div>
                        <!-- listes des tests -->
                        <div class="w-full flex items-center gap-2 p-1.5" onclick="window.location.href='../../tests_listes/php/listes.php'" ;>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="w-7 h-7 text-gray-500">
                                <path fill="currentColor" d="M3 19v-2.077h2.077V19zm4.846 0v-2.077H21V19zM3 13.038v-2.077h2.077v2.077zm4.846 0v-2.077H21v2.078zM3 7.077V5h2.077v2.077zm4.846 0V5H21v2.077z" />
                            </svg>
                            <p class="font-semibold text-gray-500 text-lg">Liste des tests</p>
                        </div>
                        <!-- resultats  -->
                        <div class="w-full flex items-center gap-2 p-1.5" onclick="window.location.href='../../resultats/php/resultat.php'" ;>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="w-7 h-7 text-gray-500">
                                <path fill="currentColor" fill-rule="evenodd" d="M16.33 3.75H6.67c-.535 0-.98 0-1.345.03c-1.411.115-2.432 1.164-2.545 2.545c-.03.365-.03.812-.03 1.345v8.66c0 .535 0 .98.03 1.345c.03.38.098.736.27 1.073a2.75 2.75 0 0 0 1.202 1.202c.337.172.693.24 1.073.27c.365.03.81.03 1.344.03h9.662c.534 0 .98 0 1.344-.03c.38-.03.736-.098 1.073-.27a.75.75 0 0 0-.68-1.336c-.091.046-.228.088-.516.111c-.295.024-.68.025-1.252.025H6.7c-.572 0-.957 0-1.253-.025c-.287-.023-.424-.065-.514-.111a1.25 1.25 0 0 1-.547-.547c-.046-.09-.088-.227-.111-.515c-.024-.295-.025-.68-.025-1.252V8.25h14.486q.012.625.014 1.25a.75.75 0 1 0 1.5 0q0-.28-.003-.558c-.007-.67-.027-1.807-.091-2.618c-.113-1.424-1.072-2.43-2.481-2.544c-.365-.03-.81-.03-1.345-.03m2.352 3c-.048-.797-.278-1.406-1.13-1.475c-.295-.024-.68-.025-1.252-.025H6.7c-.572 0-.957 0-1.253.025c-.818.067-1.163.68-1.189 1.475z" clip-rule="evenodd" />
                                <path fill="currentColor" d="M6.5 9.25a.75.75 0 0 0 0 1.5h6a.75.75 0 0 0 0-1.5z" />
                                <path fill="currentColor" fill-rule="evenodd" d="M17 10.25a3.25 3.25 0 1 0 1.706 6.017l1.264 1.263a.75.75 0 1 0 1.06-1.06l-1.263-1.264A3.25 3.25 0 0 0 17 10.25m-1.75 3.25a1.75 1.75 0 1 1 3.5 0a1.75 1.75 0 0 1-3.5 0" clip-rule="evenodd" />
                                <path fill="currentColor" d="M6.5 11.25a.75.75 0 0 0 0 1.5h3a.75.75 0 0 0 0-1.5zm0 3a.75.75 0 0 0 0 1.5h5a.75.75 0 0 0 0-1.5zm0 2a.75.75 0 0 0 0 1.5h3a.75.75 0 0 0 0-1.5z" />
                            </svg>
                            <p class="font-semibold text-gray-500 text-lg">Resultats</p>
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
                    <!-- TABLEAU DE BORD  -->
                    <h2 class="font-[jost] font-medium text-[22px] text-center text-gray-800 mb-2 md:font-semibold md:text-3xl lg:hidden">
                        TABLEAU DE BORD
                    </h2>
                    <!-- bloc profil -->
                    <div class="w-[90%] mx-auto mt-5 p-2 shadow-[0px_0px_8px_0px_rgba(0,_0,_0,_0.1)] rounded-[10px] flex flex-col items-center space-y-3 md:px-5 md:flex-row md:items-center md:gap-5 lg:w-[95%]">
                        <!-- Image  -->
                        <div class="bg-amber-500 w-15 h-15 rounded-full md:w-18 md:h-18">
                            <img src="" alt="pp" object-fit>
                        </div>
                        <!-- texte et bouton  -->
                        <div class="space-y-2 flex flex-col items-center md:w-[90%] md:flex-row md:items-center md:justify-between">
                            <div class="">
                                <p class="text-center text-sm font-medium md:text-left md:text-lg">Daniel John JAMES</p>
                                <p class="text-center text-[13px] text-gray-500 md:text-left md:text-[15px]">Human Resources EY</p>
                            </div>
                            <div>
                                <a href="">
                                    <button class="text-sm text-gray-50 font-medium px-2 py-1 bg-orange-500 rounded-[5px] cursor-pointer md:px-4 md:py-1.5">
                                        Voir mon profil
                                    </button>
                                </a>
                            </div>
                        </div>
                    </div>

                    <h2 class="font-[jost] font-medium text-[20px] text-left text-gray-800 ml-3 my-2 md:ml-10 md:text-[22px] lg:ml-5">
                        Aperçu
                    </h2>

                    <!-- infos tests actifs et candidats en attente -->
                    <div class="w-full flex items-center justify-between px-2 mb-5 md:px-9 lg:px-5">
                        <!-- tests actifs   -->
                        <div class="w-[48%] h-[100px] bg-gray-300 p-2 shadow-[0px_0px_8px_0px_rgba(0,_0,_0,_0.1)] rounded-[10px] flex flex-col justify-between md:p-3 md:h-[130px] lg:p-4 lg:h-[140px]">
                            <div class="flex items-center justify-between">
                                <h4 class="font-medium text-sm md:text-lg">Tests Actifs</h4>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 bg-orange-200 rounded-lg p-1 text-orange-600 md:w-9 md:h-9">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z" />
                                </svg>
                            </div>
                            <div>
                                <p class="font-medium text-3xl md:text-5xl">5</p>
                                <p class="text-[12px] font-extralight md:text-[16px] md:font-light">tests en cours</p>
                            </div>
                        </div>

                        <!-- candidats en attente -->
                        <div class="w-[48%] h-[100px] bg-orange-200 p-2 shadow-[0px_0px_8px_0px_rgba(0,_0,_0,_0.1)] rounded-[10px] flex flex-col justify-between md:p-3 md:h-[130px] lg:p-4 lg:h-[140px]">
                            <div class="flex items-center justify-between">
                                <h4 class="font-medium text-sm md:text-lg">Candidatures</h4>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 bg-gray-400 rounded-lg p-1 text-gray-100 md:w-9 md:h-9">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" />
                                </svg>
                            </div>
                            <div>
                                <p class="font-medium text-3xl md:text-5xl">8</p>
                                <p class="text-[12px] font-extralight md:text-[16px] md:font-light">en attente</p>
                            </div>
                        </div>
                    </div>

                    <h2 class="font-[jost] font-medium text-[20px] text-left text-gray-800 ml-3 my-2 md:ml-10 md:text-[22px] lg:ml-5">
                        Actions rapides
                    </h2>

                    <!-- créer quiz et explorer candidat -->
                    <div class="w-full flex flex-col items-center px-2 md:flex-row md:gap-8 md:px-9 lg:px-5">
                        <!-- créer quiz  -->
                        <div class="w-[98%] mx-auto h-[140px] bg-white p-3 shadow-[0px_0px_8px_0px_rgba(0,_0,_0,_0.1)] space-y-3 rounded-[10px] mb-5 flex flex-col md:mb-0 md:h-[180px] md:space-y-5 lg:p-4 lg:h-[190px]">
                            <div class="flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-orange-500 md:w-9 md:h-9">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                                <h4 class="font-medium text-[sm] md:text-lg">Créer un nouveau test</h4>
                            </div>
                            <p class="text-[13px] leading-4 md:text-[16px] md:leading-5">
                                Concevez des évaluations à choix multiples complètes pour vos postes vacants.
                            </p>
                            <a href="">
                                <button class="w-full text-sm text-orange-500 border-1 border-orange-500 rounded-[6px] py-1 cursor-pointer">
                                    Créer un quiz
                                </button>
                            </a>
                        </div>

                        <!-- explorer candidat -->
                        <div class="w-[98%] mx-auto h-[140px] bg-white p-3 shadow-[0px_0px_8px_0px_rgba(0,_0,_0,_0.1)] space-y-3 rounded-[10px] flex flex-col md:h-[180px] md:space-y-5 lg:p-4 lg:h-[190px]">
                            <div class="flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="text-orange-500 md:w-9 md:h-9">
                                    <g fill="currentColor" fill-rule="evenodd" clip-rule="evenodd">
                                        <path d="M11.835 18.666a13.3 13.3 0 0 0-1.817-1.298h.09c.347-.146.668-.349.949-.6c.288-.25.537-.543.738-.868c.37-.623.566-1.333.57-2.057a2.6 2.6 0 0 0 1.517-.27a7 7 0 0 0 2.217-2.096a14 14 0 0 1 1.717-2.107c.84-.45 1.719-.824 2.626-1.118q.372-.194.689-.47c.391-.36.704-.8.918-1.287c.212-.478.32-.995.32-1.518a.32.32 0 0 0-.64 0c-.02.439-.124.87-.309 1.268c-.19.382-.454.722-.779.998a2.4 2.4 0 0 1-.549.34a17.3 17.3 0 0 0-2.795 1.098c-.909.64-1.997 2.566-3.295 3.585a1.77 1.77 0 0 1-2.336.16c-.58-.39-.31-.93 0-1.518c.629-1.129 1.657-2.417 1.717-3.605a2.2 2.2 0 0 0-.72-1.827c-1.277-1.208-2.405-1.148-3.264-.499a5.15 5.15 0 0 0-1.667 3.714c-.12 0-.23-.05-.35-.06a4.5 4.5 0 0 0-1.358.15a5.6 5.6 0 0 1 .18-1.807a19.5 19.5 0 0 1 .899-2.995a4.1 4.1 0 0 1 2.765-2.746a7.2 7.2 0 0 1 2.466-.11c1.348.12 2.746.39 4.044.4h1.308c.999-.06 1.997-.16 2.995-.22a.32.32 0 0 0 0-.64l-2.586.02h-1.697C15.13.614 13.772.255 12.404.096a7.4 7.4 0 0 0-2.825.09A4.99 4.99 0 0 0 6.244 3.57a22.6 22.6 0 0 0-.729 3.235a6.2 6.2 0 0 0-.04 2.167a3.9 3.9 0 0 0-1.368.908a5.14 5.14 0 0 0-1.367 3.195a4.88 4.88 0 0 0 1.597 4.084c-.496.332-.952.72-1.358 1.158a5.6 5.6 0 0 0-.669.949a6.6 6.6 0 0 0-.47 1.048a11.8 11.8 0 0 0-.548 2.566a.32.32 0 1 0 .629.12c.216-.79.503-1.559.858-2.297c.15-.31.31-.599.48-.898s.35-.57.539-.859a10.3 10.3 0 0 1 1.138-1.408a4.1 4.1 0 0 0 1.657.5a.32.32 0 0 0 .38-.28a.33.33 0 0 0-.29-.36c-1.747-.26-3.095-1.927-2.855-4.263a4.16 4.16 0 0 1 1.507-2.905a3.35 3.35 0 0 1 2.067-.7a7.7 7.7 0 0 1 1.827.27a4.1 4.1 0 0 1 1.388.86a3.7 3.7 0 0 0-.26.648a1.66 1.66 0 0 0 .72 1.997q.299.207.638.34c-.14.92-.63 1.75-1.367 2.316a6 6 0 0 1-.71.509a6 6 0 0 1-1.996.749a.28.28 0 0 0-.26.3a.28.28 0 0 0 .3.269a6.5 6.5 0 0 0 1.567-.13q.998.858 1.897 1.817q.658.658 1.208 1.408a4.13 4.13 0 0 1 .999 2.746a.32.32 0 0 0 .27.37a.33.33 0 0 0 .369-.28a4.57 4.57 0 0 0-.749-3.435a7.7 7.7 0 0 0-1.408-1.618M9.46 9.13a6 6 0 0 0-1.138-.359a4.34 4.34 0 0 1 1.517-3.185c.61-.4 1.358-.32 2.187.54c.829.858.38 1.527-.08 2.326c-.33.569-.729 1.148-1.068 1.687A4.8 4.8 0 0 0 9.459 9.13" />
                                        <path d="M22.219 20.642a6 6 0 0 0-.41-.908a4.5 4.5 0 0 0-.579-.819a5.7 5.7 0 0 0-1.078-.958q.305-.223.55-.51a4.18 4.18 0 0 0 .548-3.864a4.33 4.33 0 0 0-2.865-2.496a.28.28 0 0 0-.36.17a.28.28 0 0 0 .17.37a3.64 3.64 0 0 1 2.197 2.336c.105.397.135.81.09 1.218a3.6 3.6 0 0 1-.67 1.717a2.7 2.7 0 0 1-.918.69c-.54.31-1.154.472-1.777.468a3.76 3.76 0 0 1-2.756-1.497a.32.32 0 0 0-.449-.05a.33.33 0 0 0 0 .46a4.47 4.47 0 0 0 3.205 1.996c.85.06 1.7-.127 2.446-.54q.495.545.899 1.16q.24.358.449.718c.15.25.28.5.41.759q.465.965.758 1.997a.32.32 0 0 0 .38.25a.32.32 0 0 0 .25-.255a.3.3 0 0 0 0-.125a10 10 0 0 0-.49-2.287" />
                                    </g>
                                </svg>
                                <h4 class="font-medium text-[sm] md:text-lg">Explorer les candidats</h4>
                            </div>
                            <p class="text-[13px] leading-4 md:text-[16px] md:leading-5">
                                Gérez les candidatures et examinez les résultats des tests.
                            </p>
                            <a href="">
                                <button class="w-full text-sm text-orange-500 border-1 border-orange-500 rounded-[6px] py-1 cursor-pointer">
                                    Afficher le pipeline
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