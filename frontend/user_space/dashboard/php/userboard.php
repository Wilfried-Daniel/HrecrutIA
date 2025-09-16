</html>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Candidat</title>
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
                    <div class="cursor-pointer flex flex-col items-center justify-center" onclick="window.location.href='userboard.php'" ;>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="w-7 h-7 text-orange-500">
                            <path fill="currentColor" d="M3 13h1v7c0 1.103.897 2 2 2h12c1.103 0 2-.897 2-2v-7h1a1 1 0 0 0 .707-1.707l-9-9a1 1 0 0 0-1.414 0l-9 9A1 1 0 0 0 3 13m7 7v-5h4v5zm2-15.586l6 6V15l.001 5H16v-5c0-1.103-.897-2-2-2h-4c-1.103 0-2 .897-2 2v5H6v-9.586z" />
                        </svg>
                        <p class="text-sm text-orange-500 font-semibold max-md:hidden">Accueil</p>
                    </div>
                    <!-- test qcm -->
                    <div class="cursor-pointer flex flex-col items-center justify-center" onclick="window.location.href='../../test/php/test.php'" ;>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="w-7 h-7 text-gray-50">
                            <path fill="currentColor" d="M5 21q-.825 0-1.412-.587T3 19V5q0-.825.588-1.412T5 3h4.2q.325-.9 1.088-1.45T12 1t1.713.55T14.8 3H19q.825 0 1.413.588T21 5v6.7q-.475-.225-.975-.387T19 11.075V5H5v14h6.05q.075.55.238 1.05t.387.95zm0-3v1V5v6.075V11zm2-1h4.075q.075-.525.238-1.025t.362-.975H7zm0-4h6.1q.8-.75 1.788-1.25T17 11.075V11H7zm0-4h10V7H7zm5-4.75q.325 0 .538-.213t.212-.537t-.213-.537T12 2.75t-.537.213t-.213.537t.213.538t.537.212M18 23q-2.075 0-3.537-1.463T13 18t1.463-3.537T18 13t3.538 1.463T23 18t-1.463 3.538T18 23m-.5-2h1v-2.5H21v-1h-2.5V15h-1v2.5H15v1h2.5z" />
                        </svg>
                        <p class="text-sm text-gray-50 font-semibold max-md:hidden">Tests</p>
                    </div>
                    <!-- resultats des tests -->
                    <div class="cursor-pointer flex flex-col items-center justify-center" onclick="window.location.href='../../test_realised/php/test_realise.php'" ;>
                        <svg xmlns="http://www.w3.org/2000/svg" width="2048" height="2048" viewBox="0 0 2048 2048" class="w-7 h-7 text-gray-50">
                            <path fill="currentColor" d="M384 1792v-128h1664v128zM0 384V256h128v128zm0 1024v-128h128v128zm384 0v-128h1664v128zm0-1152h1664v128H384zm0 512V640h1664v128z" />
                        </svg>
                        <p class="text-sm text-gray-50 font-semibold max-md:hidden">Résultats</p>
                    </div>
                    <!-- profil  -->
                    <div class="cursor-pointer flex flex-col items-center justify-center" onclick="window.location.href='../../profil/php/profil.php'" ;>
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
                        <div class="w-full bg-orange-200 flex items-center gap-2 p-1.5 rounded-[8px]" onclick="window.location.href='userboard.php'" ;>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="w-7 h-7 text-orange-700">
                                <path fill="currentColor" d="M3 13h1v7c0 1.103.897 2 2 2h12c1.103 0 2-.897 2-2v-7h1a1 1 0 0 0 .707-1.707l-9-9a1 1 0 0 0-1.414 0l-9 9A1 1 0 0 0 3 13m7 7v-5h4v5zm2-15.586l6 6V15l.001 5H16v-5c0-1.103-.897-2-2-2h-4c-1.103 0-2 .897-2 2v5H6v-9.586z" />
                            </svg>
                            <p class="font-semibold text-orange-700 text-lg">Accueil</p>
                        </div>
                        <!-- test qcm -->
                        <div class="w-full flex items-center gap-2 p-1.5" onclick="window.location.href='../../test/php/test.php'" ;>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="w-7 h-7 text-gray-500">
                                <path fill="currentColor" d="M5 21q-.825 0-1.412-.587T3 19V5q0-.825.588-1.412T5 3h4.2q.325-.9 1.088-1.45T12 1t1.713.55T14.8 3H19q.825 0 1.413.588T21 5v6.7q-.475-.225-.975-.387T19 11.075V5H5v14h6.05q.075.55.238 1.05t.387.95zm0-3v1V5v6.075V11zm2-1h4.075q.075-.525.238-1.025t.362-.975H7zm0-4h6.1q.8-.75 1.788-1.25T17 11.075V11H7zm0-4h10V7H7zm5-4.75q.325 0 .538-.213t.212-.537t-.213-.537T12 2.75t-.537.213t-.213.537t.213.538t.537.212M18 23q-2.075 0-3.537-1.463T13 18t1.463-3.537T18 13t3.538 1.463T23 18t-1.463 3.538T18 23m-.5-2h1v-2.5H21v-1h-2.5V15h-1v2.5H15v1h2.5z" />
                            </svg>
                            <p class="font-semibold text-gray-500 text-lg">Tests</p>
                        </div>
                        <!-- resultats des test -->
                        <div class="w-full flex items-center gap-2 p-1.5" onclick="window.location.href='../../test_realised/php/test_realise.php'" ;>
                            <svg xmlns="http://www.w3.org/2000/svg" width="2048" height="2048" viewBox="0 0 2048 2048" class="w-7 h-7 text-gray-500">
                                <path fill="currentColor" d="M384 1792v-128h1664v128zM0 384V256h128v128zm0 1024v-128h128v128zm384 0v-128h1664v128zm0-1152h1664v128H384zm0 512V640h1664v128z" />
                            </svg>
                            <p class="font-semibold text-gray-500 text-lg">Resultats</p>
                        </div>
                        <!-- profil  -->
                        <div class="w-full flex items-center gap-2 p-1.5" onclick="window.location.href='../../profil/php/profil.php'" ;>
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
                                <p class="text-center text-sm font-medium md:text-left md:text-lg">Wilfried Daniel BOHOUSSOU</p>
                                <p class="text-center text-[13px] text-gray-500 md:text-left md:text-[15px]">Senior Software Engineer</p>
                            </div>
                            <div>
                                <a href="../../profil/php/profil.php">
                                    <button class="text-sm text-gray-50 font-medium px-2 py-1 bg-orange-500 rounded-[5px] cursor-pointer md:px-4 md:py-1.5">
                                        Voir mon profil
                                    </button>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- tests completés et score -->
                    <div class="mt-3 flex items-center gap-1.5 p-1.5 md:gap-2.5 md:px-9 lg:px-6 lg:gap-4">
                        <!-- tests completés -->
                        <div class="w-1/2 bg-gray-300 space-y-1.5 py-1.5 rounded-[10px] flex flex-col items-center md:py-2.5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="2048" height="2048" viewBox="0 0 2048 2048" class="w-8 h-8 text-orange-500 bg-gray-300 rounded-full p-1 md:w-10 md:h-10">
                                <path fill="currentColor" d="m1491 595l90 90l-749 749l-365-365l90-90l275 275zM1024 0q141 0 272 36t245 103t207 160t160 208t103 245t37 272q0 141-36 272t-103 245t-160 207t-208 160t-245 103t-272 37q-141 0-272-36t-245-103t-207-160t-160-208t-103-244t-37-273q0-141 36-272t103-245t160-207t208-160T751 37t273-37m0 1920q123 0 237-32t214-90t182-141t140-181t91-214t32-238q0-123-32-237t-90-214t-141-182t-181-140t-214-91t-238-32q-123 0-237 32t-214 90t-182 141t-140 181t-91 214t-32 238q0 123 32 237t90 214t141 182t181 140t214 91t238 32" />
                            </svg>
                            <p class="font-[jost] font-medium text-gray-800 md:text-lg md:font-semibold">TESTS COMPLETES</p>
                            <p class="font-[jost] font-medium md:text-xl">12</p>
                        </div>
                        <!-- score  -->
                        <div class="w-1/2 bg-orange-300 space-y-1.5 py-1.5 rounded-[10px] flex flex-col items-center md:py-2.5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="w-8 h-8 text-gray-500 bg-gray-300 rounded-full p-1 md:w-10 md:h-10">
                                <path fill="currentColor" d="M20 12a2 2 0 0 0-.703.133l-2.398-1.963c.059-.214.101-.436.101-.67C17 8.114 15.886 7 14.5 7S12 8.114 12 9.5c0 .396.1.765.262 1.097l-2.909 3.438A2 2 0 0 0 9 14c-.179 0-.348.03-.512.074l-2.563-2.563C5.97 11.348 6 11.179 6 11c0-1.108-.892-2-2-2s-2 .892-2 2s.892 2 2 2c.179 0 .348-.03.512-.074l2.563 2.563A2 2 0 0 0 7 16c0 1.108.892 2 2 2s2-.892 2-2c0-.237-.048-.46-.123-.671l2.913-3.442c.227.066.462.113.71.113a2.5 2.5 0 0 0 1.133-.281l2.399 1.963A2 2 0 0 0 18 14c0 1.108.892 2 2 2s2-.892 2-2s-.892-2-2-2" />
                            </svg>
                            <p class="font-[jost] font-medium text-gray-800 md:text-lg md:font-semibold">NOTE MOYENNE</p>
                            <p class="font-[jost] font-medium md:text-xl">88%</p>
                        </div>
                    </div>

                    <!-- tests à venir -->
                    <div class="w-full mt-3 px-2 md:px-9 lg:px-6">
                        <h2 class="font-semibold text-lg font-[jost] mb-1 md:text-xl md:mb-3">Listes des Tests</h2>
                        <!-- line 1 -->
                        <div class="w-full py-1 flex items-center justify-between border-b-1 border-gray-400 mb-1.5 md:mb-3">
                            <!-- texte  -->
                            <div class="flex flex-col items-start gap-1">
                                <div class="text-sm text-gray-900 font-medium md:text-[16px]">Développeur full-stack (Angular, Spring-boot)</div>
                                <div class="flex items-center justify-start">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 w-3 h-3 md:w-4 md:h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                    <span class="text-[13px] text-gray-600 font-[jost] md:text-[14px]">, 25 Octobre 2025</span>
                                </div>
                            </div>
                            <!-- boutons  -->
                            <a href="">
                                <button class="bg-orange-500 text-sm text-gray-50 px-2 py-1 cursor-pointer rounded-[9px] md:px-3 md:py-2 md:text-[14px]">
                                    commencer
                                </button>
                            </a>
                        </div>
                        <!-- line 2 -->
                        <div class="w-full py-1 flex items-center justify-between border-b-1 border-gray-400 mb-1.5 md:mb-3">
                            <!-- texte  -->
                            <div class="flex flex-col items-start gap-1">
                                <div class="text-sm text-gray-900 font-medium md:text-[16px]">UI/UX Designer</div>
                                <div class="flex items-center justify-start">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 w-3 h-3 md:w-4 md:h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                    <span class="text-[13px] text-gray-600 font-[jost] md:text-[14px]">, 01 Décembre 2025</span>
                                </div>
                            </div>
                            <!-- boutons  -->
                            <a href="">
                                <button class="bg-orange-500 text-sm text-gray-50 px-2 py-1 cursor-pointer rounded-[9px] md:px-3 md:py-2 md:text-[14px]">
                                    commencer
                                </button>
                            </a>
                        </div>
                        <!-- line 3 -->
                        <div class="w-full py-1 flex items-center justify-between border-b-1 border-gray-400 mb-1.5 md:mb-3">
                            <!-- texte  -->
                            <div class="flex flex-col items-start gap-1">
                                <div class="text-sm text-gray-900 font-medium md:text-[16px]">Développeur back-end Java</div>
                                <div class="flex items-center justify-start">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 w-3 h-3 md:w-4 md:h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                    <span class="text-[13px] text-gray-600 font-[jost] md:text-[14px]">, 03 Mars 2026</span>
                                </div>
                            </div>
                            <!-- boutons  -->
                            <a href="">
                                <button class="bg-orange-500 text-sm text-gray-50 px-2 py-1 cursor-pointer rounded-[9px] md:px-3 md:py-2 md:text-[14px]">
                                    commencer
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