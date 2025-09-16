<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
    <link rel="stylesheet" href="../../../src/output.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    <header class="w-full bg-gray-600 shadow-xl/10">
        <div class="w-full max-w-[1440px] px-5 py-3 mx-auto flex items-center justify-between max-md:py-2">
            <!-- logo -->
            <div class="text-gray-300 text-3xl font-bold tracking-[3px] max-md:text-xl max-lg:text-2xl">
                <span class="text-orange-500">Hrecrut</span><span class="text-gray-900">IA</span>
            </div>

            <!-- MENU POUR MOBILE -->
            <div id="mobile" class="md:hidden">
                <i class="fa-solid fa-bars text-lg"></i>
            </div>
            <!-- élements du menu  -->
            <div id="list-mobile" class="hidden flex-col bg-gray-600 absolute top-10 -right-0.5 rounded-lg p-5 md:hidden">
                <ul
                    class="flex flex-col items-center justify-between gap-10 text-gray-500 text-lg font-medium cursor-pointer dark:text-gray-50 max-lg:gap-5 max-lg:text-md">
                    <li
                        class="relative after:content-[''] after:absolute after:-bottom-2 after:left-0 after:w-0 after:h-[2px] after:bg-orange-400 after:transition-all after:duration-500 hover:after:w-3/4">
                        <a href="#accueil">Accueil</a>
                    </li>
                    <li
                        class="relative after:content-[''] after:absolute after:-bottom-2 after:left-0 after:w-0 after:h-[2px] after:bg-orange-400 after:transition-all after:duration-500 hover:after:w-3/4">
                        <a href="#fonctionnalite">Fonctionnalités</a>
                    </li>
                    <li
                        class="relative after:content-[''] after:absolute after:-bottom-2 after:left-0 after:w-0 after:h-[2px] after:bg-orange-400 after:transition-all after:duration-500 hover:after:w-3/4">
                        <a href="#temoignage">Témoignages</a>
                    </li>
                    <li
                        class="relative after:content-[''] after:absolute after:-bottom-2 after:left-0 after:w-0 after:h-[2px] after:bg-orange-400 after:transition-all after:duration-500 hover:after:w-3/4">
                        <a href="#apropos">A propos</a>
                    </li>
                </ul>
            </div>

            <!-- MENU POUR DESKTOP -->
            <!-- élements du menu  -->
            <div class="hidden lg:flex">
                <ul
                    class="flex items-center justify-between gap-10 text-gray-500 text-lg font-medium cursor-pointer dark:text-gray-50 max-lg:gap-5 max-lg:text-md">
                    <li
                        class="relative after:content-[''] after:absolute after:-bottom-2 after:left-0 after:w-0 after:h-[2px] after:bg-orange-400 after:transition-all after:duration-500 hover:after:w-3/4">
                        <a href="#accueil">Accueil</a>
                    </li>
                    <li
                        class="relative after:content-[''] after:absolute after:-bottom-2 after:left-0 after:w-0 after:h-[2px] after:bg-orange-400 after:transition-all after:duration-500 hover:after:w-3/4">
                        <a href="#fonctionnalite">Fonctionnalités</a>
                    </li>
                    <li
                        class="relative after:content-[''] after:absolute after:-bottom-2 after:left-0 after:w-0 after:h-[2px] after:bg-orange-400 after:transition-all after:duration-500 hover:after:w-3/4">
                        <a href="#temoignage">Témoignages</a>
                    </li>
                    <li
                        class="relative after:content-[''] after:absolute after:-bottom-2 after:left-0 after:w-0 after:h-[2px] after:bg-orange-400 after:transition-all after:duration-500 hover:after:w-3/4">
                        <a href="#apropos">A propos</a>
                    </li>
                </ul>
            </div>

            <!-- les boutons  -->
            <div class="space-x-3 max-md:hidden">
                <a href="../../connexion/php/connexion.php">
                    <button class="px-5 py-2 border-1 bg-gray-600 font-semibold rounded-[10px] cursor-pointer hover:bg-gray-500 duration-500 transition-bg">
                        Connexion
                    </button>
                </a>
                <a href="../../inscription/php/inscription.php">
                    <button class="text-gray-100 px-5 py-2 bg-orange-600 font-semibold rounded-[10px] cursor-pointer hover:bg-orange-500 duration-500 transition-bg">
                        Inscription
                    </button>
                </a>
            </div>
        </div>
    </header>

    <!-- corps  -->
    <main>
        <!-- Accueil -->
        <section class="w-full">
            <section id="accueil" class="w-full max-w-[1280px] mx-auto px-5 pb-5 bg-[url(../frontend/accueil/images/selection.jpg)] bg-cover bg-center flex flex-col items-center justify-center max-md:bg-none max-md:px-1 max-md:pb-2">
                <h1 class="text-center text-gray-900 text-5xl leading-[1.2] font-bold pt-10 px-5 max-md:text-2xl max-lg:text-3xl">
                    Transformez votre processus de recrutement grâce à des évaluations surveillées basées sur l'IA
                </h1>
                <p class="text-center text-xl text-gray-800 mt-10 px-5 max-md:hidden max-lg:text-lg max-lg:mt-5 max-lg:px-2">
                    HrecrutIA propose des tests sécurisés, efficaces et équitables pour un recrutement plus intelligent. Simplifiez la sélection des candidats et garantissez l'intégrité des évaluations.
                </p>
                <div class="space-x-3 my-10 max-sm:flex max-sm:flex-col max-sm:items-center max-sm:justify-center max-sm:gap-2 max-md:space-x-1 max-md:my-5">
                    <a href="../../inscription/php/inscription.php">
                        <button class="text-gray-100 px-5 py-3 bg-orange-600 font-semibold rounded-[10px] cursor-pointer hover:bg-orange-500 duration-500 transition-bg max-md:text-sm max-md:px-3 max-md:py-2 max-md:rounded-[7px]">
                            Commencez gratuitement
                        </button>
                    </a>
                    <a href="#fonctionnalite">
                        <button class="px-5 py-3 border-1 bg-gray-500 font-semibold rounded-[10px] cursor-pointer hover:bg-gray-600 duration-500 transition-bg max-md:text-sm max-md:px-3 max-md:py-2 max-md:rounded-[7px]">
                            En savoir plus
                        </button>
                    </a>
                </div>
            </section>
        </section>

        <!-- fonctionnalités  -->
        <section class="full bg-gray-50">
            <section id="fonctionnalite" class="w-full max-w-[1280px] mx-auto px-3 py-10 flex flex-col items-center max-md:px-1 max-md:py-5 max-lg:px-1">
                <h1 class="text-center text-3xl text-gray-800 font-bold mb-10 max-sm:mb-5 max-md:text-2xl max-lg:text-2xl">
                    Révolutionnez votre recrutement grâce à l'IA
                </h1>
                <div class="w-[82%] mx-auto pt-5 flex flex-col items-center gap-10 max-sm:gap-5 max-md:w-[95%] max-md:pt-2 max-lg:w-[95%] max-lg:pt-3">
                    <!-- première ligne  -->
                    <div class="w-full flex items-start justify-between max-md:flex-col max-md:gap-5 max-lg:gap-10">
                        <!-- Surveillance assistée par l'IA -->
                        <div class="w-100 flex flex-col items-center space-y-3 max-sm:w-full max-md:space-y-1 max-lg:w-90 max-lg:space-y-2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-orange-500 w-10 h-10">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 3v1.5M4.5 8.25H3m18 0h-1.5M4.5 12H3m18 0h-1.5m-15 3.75H3m18 0h-1.5M8.25 19.5V21M12 3v1.5m0 15V21m3.75-18v1.5m0 15V21m-9-1.5h10.5a2.25 2.25 0 0 0 2.25-2.25V6.75a2.25 2.25 0 0 0-2.25-2.25H6.75A2.25 2.25 0 0 0 4.5 6.75v10.5a2.25 2.25 0 0 0 2.25 2.25Zm.75-12h9v9h-9v-9Z" />
                            </svg>
                            <h2 class="text-center text-xl font-bold max-md:text-lg max-lg:font-semibold">
                                Surveillance assistée par l'IA
                            </h2>
                            <p class="text-center text-gray-700 text-md max-md:text-sm ">
                                Garantissez l'intégrité des examens grâce à une surveillance avancée par l'IA et à la détection en temps réel des anomalies pendant les évaluations.
                            </p>
                        </div>
                        <!-- Évaluations sécurisées -->
                        <div class="w-100 flex flex-col items-center space-y-3 max-sm:w-full max-sm:space-y-1 max-lg:w-90 max-lg:space-y-2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-orange-600 w-10 h-10">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                            </svg>
                            <h2 class="text-center text-xl font-bold max-sm:text-lg max-lg:font-semibold">
                                Évaluations sécurisées
                            </h2>
                            <p class="text-center text-gray-700 text-md max-sm:text-sm">
                                Prévenez la tricherie grâce à des mesures de sécurité robustes, à la vérification d'identité et à des outils anti-plagiat.
                            </p>
                        </div>
                    </div>
                    <!-- deuxième ligne  -->
                    <div class="w-full flex items-start justify-between max-sm:flex-col max-md:gap-5 max-lg:gap-10">
                        <!-- Création de quiz personnalisables -->
                        <div class="w-100 flex flex-col items-center space-y-3 max-sm:w-full max-sm:space-y-1 max-lg:w-90 max-lg:space-y-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="text-orange-600 w-10 h-10">
                                <path fill="currentColor" d="M5.616 20q-.672 0-1.144-.472T4 18.385V5.615q0-.67.472-1.143Q4.944 4 5.616 4h4.7q-.137-.766.366-1.383Q11.184 2 12 2q.835 0 1.338.617T13.685 4h4.7q.67 0 1.143.472q.472.472.472 1.144v5.95q-.263-.091-.504-.148q-.24-.056-.496-.112v-5.69q0-.231-.192-.424T18.384 5H5.616q-.231 0-.424.192T5 5.616v12.769q0 .23.192.423t.423.192h5.666q.036.28.093.521q.057.24.147.479zM5 18v1V5v6.306v-.075zm2.5-1.73h3.96q.055-.257.15-.497l.2-.504H7.5zm0-3.77h6.58q.493-.346.971-.586q.478-.241 1.026-.378V11.5H7.5zm0-3.77h9v-1h-9zM12 4.443q.325 0 .538-.212t.212-.538t-.213-.537T12 2.942t-.537.213t-.213.537t.213.538t.537.212m6 17.674q-1.671 0-2.835-1.165Q14 19.787 14 18.116t1.165-2.836T18 14.116t2.836 1.164T22 18.116q0 1.67-1.164 2.835Q19.67 22.116 18 22.116M17.616 21h.769v-2.5h2.5v-.77h-2.5v-2.5h-.77v2.5h-2.5v.77h2.5z" />
                            </svg>
                            <h2 class="text-center text-xl font-bold max-sm:text-lg max-lg:font-semibold">
                                Création de quiz personnalisables
                            </h2>
                            <p class="text-center text-gray-700 text-md max-sm:text-sm">
                                Créez facilement des questionnaires à choix multiples adaptés à vos besoins spécifiques en matière d'emploi et évaluez les compétences clés.
                            </p>
                        </div>
                        <!-- Expérience candidat améliorée -->
                        <div class="w-100 flex flex-col items-center space-y-3 max-sm:w-full max-sm:space-y-1 max-lg:w-90 max-lg:space-y-2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-orange-600 w-10 h-10">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                            </svg>
                            <h2 class="text-center text-xl font-bold max-sm:text-lg max-lg:font-semibold">
                                Expérience candidat améliorée
                            </h2>
                            <p class="text-center text-gray-700 text-md max-sm:text-sm">
                                Offrez une expérience de test fluide et conviviale qui reflète positivement votre marque employeur.
                            </p>
                        </div>
                    </div>
                </div>
            </section>
        </section>

        <!-- Temoignages -->
        <section class="w-full bg-gray-100">
            <section id="temoignage" class="w-full max-w-[1280px] mx-auto px-3 py-15 flex flex-col items-center max-md:py-5 max-lg:py-10">
                <h1 class="text-center text-3xl text-gray-800 font-bold mb-15 max-md:text-2xl max-md:mb-5 max-lg:text-2xl max-lg:mb-10">
                    Ce que disent nos utilisateurs
                </h1>
                <!-- la div des temoignages  -->
                <div class="w-[92%] mx-auto flex items-start justify-between max-md:flex-col max-md:items-center max-md:gap-8 max-lg:gap-10">
                    <!-- premier temoignage  -->
                    <div class="w-[30%] flex flex-col items-center justify-start gap-5 max-md:w-[98%] max-md:gap-1">
                        <p class="text-center text-md italic max-lg:text-sm">
                            "HrecrutIA a transformé notre processus de recrutement. La surveillance par l'IA est incroyablement précise, ce qui nous a permis d'économiser d'innombrables heures tout en garantissant l'intégrité de l'évaluation."
                        </p>
                        <div class="w-full flex items-center justify-center gap-5 max-md:gap-3">
                            <div class="w-20 h-20 max-md:flex max-md:items-center max-md:justify-center">
                                <img src="../images/1.jpg" alt="photo DRH" class="object-fit rounded-full">
                            </div>
                            <div>
                                <h4 class="text-center text-md font-bold">Irié Bi Anthony</h4>
                                <p class="text-center text-sm">Directeur RH, Tech Innovateurs Inc.</p>
                            </div>
                        </div>
                    </div>
                    <!-- deuxième temoignage  -->
                    <div class="w-[30%] flex flex-col items-center justify-start gap-5 max-md:w-[98%] max-md:gap-3">
                        <p class="text-center text-md italic max-lg:text-sm">
                            "En tant que candidat, l'expérience du test a été transparente et simple. J'étais convaincu que mes résultats reflétaient fidèlement mes capacités."
                        </p>
                        <div class="w-full flex items-center justify-center gap-5 max-md:text-sm">
                            <div class="w-17 h-17 max-md:flex max-md:items-center max-md:justify-center">
                                <img src="../images/2.jpg" alt="photo candidat" class="object-fit rounded-full">
                            </div>
                            <div>
                                <h4 class="text-center text-md font-bold">Paul Diarra</h4>
                                <p class="text-center text-sm">Ingénieur logiciel</p>
                            </div>
                        </div>
                    </div>
                    <!-- troisième temoignage  -->
                    <div class="w-[30%] flex flex-col items-center justify-start gap-5 max-md:w-[98%] max-md:gap-3">
                        <p class="text-center text-md italic max-lg:text-sm">
                            "Les analyses fournies par HrecrutIA changent la donne. Nous pouvons identifier les forces et les faiblesses, ce qui rend nos décisions d'embauche beaucoup plus stratégiques."
                        </p>
                        <div class="w-full flex items-center justify-center gap-5 max-md:text-sm">
                            <div class="w-25 h-25 max-md:flex max-md:items-center max-md:justify-center">
                                <img src="../images/3.jpg" alt="photo RH" class="object-fit rounded-full">
                            </div>
                            <div>
                                <h4 class="text-center text-md font-bold">Ashley Matene Yao</h4>
                                <p class="text-center text-sm">Responsable du recrutement, Solutions globales</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </section>

        <!-- rejoignez-nous  -->
        <section class="w-full bg-gray-600">
            <section id="apropos" class="w-full max-w-[1280px] mx-auto py-15 flex flex-col items-center justify-center max-md:py-5 max-lg:py-10">
                <div class="w-[55%] flex flex-col items-center justify-center space-y-8 max-md:w-[90%] max-md:space-y-4 max-lg:space-y-6">
                    <h3 class="text-center text-3xl text-orange-500 font-bold max-md:text-xl max-lg:text-2xl">
                        Prêt à trouver votre prochain grand employé ?
                    </h3>
                    <p class="text-center text-xl text-gray-100 max-md:text-sm max-lg:text-lg">
                        Rejoignez les centaines d'entreprises qui font confiance à HrecrutIA pour une évaluation sécurisée, efficace et intelligente des talents.
                    </p>
                    <a href="../../inscription/php/inscription.php">
                        <button class="text-gray-100 px-5 py-3 bg-orange-600 font-semibold rounded-[10px] cursor-pointer hover:bg-orange-500 duration-500 transition-bg max-md:text-sm max-md:py-2 max-lg:text-md">
                            Commencez dès aujourd'hui
                        </button>
                    </a>
                </div>
            </section>
        </section>
    </main>

    <!-- footer -->
    <footer class="w-full bg-gray-100 max-sm:hidden">
        <div class="w-full max-w-[1440px] mx-auto py-5 px-10 flex items-center justify-between max-lg:py-3 max-lg:px-5">
            <!-- liens -->
            <ul class="flex items-center justify-center gap-10 text-gray-500 text-lg font-medium cursor-pointer max-lg:gap-5 max-lg:text-sm">
                <li
                    class="relative">
                    <a href="">Mentions Légales</a>
                </li>
                <li
                    class="relative">
                    <a href="">Conditions d'utilisations</a>
                </li>
                <li
                    class="relative">
                    <a href="">Nous contacter</a>
                </li>
            </ul>
            <!-- reseaux-sociaux  -->
            <div class="flex items-center justify-center space-x-5">
                <!-- facebook -->
                <a href="https://www.facebook.com">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 2h-3a5 5 0 0 0-5 5v3H6v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
                    </svg>
                </a>
                <!-- insta -->
                <a href="https://www.instagram.com">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                            <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
                            <path d="M16 11.37A4 4 0 1 1 12.63 8A4 4 0 0 1 16 11.37m1.5-4.87h.01" />
                        </g>
                    </svg>
                </a>
                <!-- linkedin -->
                <a href="https://www.linkedin.com">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <path fill="currentColor" fill-rule="evenodd" d="M5 1.25a2.75 2.75 0 1 0 0 5.5a2.75 2.75 0 0 0 0-5.5M3.75 4a1.25 1.25 0 1 1 2.5 0a1.25 1.25 0 0 1-2.5 0m-1.5 4A.75.75 0 0 1 3 7.25h4a.75.75 0 0 1 .75.75v13a.75.75 0 0 1-.75.75H3a.75.75 0 0 1-.75-.75zm1.5.75v11.5h2.5V8.75zM9.25 8a.75.75 0 0 1 .75-.75h4a.75.75 0 0 1 .75.75v.434l.435-.187a7.8 7.8 0 0 1 2.358-.595C20.318 7.4 22.75 9.58 22.75 12.38V21a.75.75 0 0 1-.75.75h-4a.75.75 0 0 1-.75-.75v-7a1.25 1.25 0 0 0-2.5 0v7a.75.75 0 0 1-.75.75h-4a.75.75 0 0 1-.75-.75zm1.5.75v11.5h2.5V14a2.75 2.75 0 1 1 5.5 0v6.25h2.5v-7.87c0-1.904-1.661-3.408-3.57-3.234a6.3 6.3 0 0 0-1.904.48l-1.48.635a.75.75 0 0 1-1.046-.69V8.75z" clip-rule="evenodd" />
                    </svg>
                </a>
            </div>
        </div>
    </footer>


    <!-- le script pour afficher les éléménts de la liste de l'header sur mobile  -->
     <script src="../js/menu_mobile.js"></script>
</body>

</html>