<aside class="w-64 bg-white dark:bg-gray-800 hidden md:block shadow-md">
    <div class="p-6">
        <h1 class="text-xl font-bold text-orange">Trusflash_construction</h1>
    </div>
    <nav class="px-4">
        <ul class="space-y-2">

            <li>
                <a href="home.php" class="flex items-center p-2 text-gray-700 dark:text-white hover:bg-blue-100 dark:hover:bg-gray-700 rounded">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M3 7h18M3 12h18M3 17h18" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    Acceuil
                </a>
            </li>
            <?php if ($_SESSION['user_fonction'] == "caissier") { ?>
                <li>
                    <a href="mouvement.php" class="flex items-center p-2 text-gray-700 dark:text-white hover:bg-blue-100 dark:hover:bg-gray-700 rounded">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M3 7h18M3 12h18M3 17h18" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        Mouvements caisse
                    </a>
                </li>
                <li>
                    <a href="client.php" class="flex items-center p-2 text-gray-700 dark:text-white hover:bg-blue-100 dark:hover:bg-gray-700 rounded">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M3 7h18M3 12h18M3 17h18" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        Client
                    </a>
                </li>
                <li>
                    <a href="services.php" class="flex items-center p-2 text-gray-700 dark:text-white hover:bg-blue-100 dark:hover:bg-gray-700 rounded">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M3 7h18M3 12h18M3 17h18" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        Factiuer un service
                    </a>
                </li>
                <li>
                    <div class="group">
                        <button onclick="document.getElementById('rapportMenu').classList.toggle('hidden')" class="w-full flex items-center justify-between p-2 text-gray-700 dark:text-white hover:bg-blue-100 dark:hover:bg-gray-700 rounded focus:outline-none">
                            <span class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M3 3h18v18H3V3z" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                Rapport
                            </span>
                            <svg class="w-4 h-4 transition-transform group-hover:rotate-90" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                        <ul id="rapportMenu" class="ml-6 mt-2 space-y-1 hidden">
                            <li><a href="Journal-mouvement.php" class="block p-2 text-sm text-gray-600 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 rounded">Journal des mouvements caisse</a></li>
                            <li><a href="journal-details.php" class="block p-2 text-sm text-gray-600 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 rounded">Journal detail</a></li>

                        </ul>
                    </div>
                </li>
            <?php

            } else {
            ?>
                <li>
                    <a href="user.php" class="flex items-center p-2 text-gray-700 dark:text-white hover:bg-blue-100 dark:hover:bg-gray-700 rounded">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M3 7h18M3 12h18M3 17h18" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        Utilisateurs
                    </a>
                </li>
                <li>
                    <div class="group">
                        <button onclick="document.getElementById('rapportMenu').classList.toggle('hidden')" class="w-full flex items-center justify-between p-2 text-gray-700 dark:text-white hover:bg-blue-100 dark:hover:bg-gray-700 rounded focus:outline-none">
                            <span class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M3 3h18v18H3V3z" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                Rapport
                            </span>
                            <svg class="w-4 h-4 transition-transform group-hover:rotate-90" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                        <ul id="rapportMenu" class="ml-6 mt-2 space-y-1 hidden">
                            <li><a href="Journal-mouvement.php" class="block p-2 text-sm text-gray-600 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 rounded">Journal des mouvements caisse</a></li>
                            <li><a href="journal-details.php" class="block p-2 text-sm text-gray-600 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 rounded">Journal detail</a></li>

                        </ul>
                    </div>
                </li>
            <?php
            } ?>

            <li>
                <a href="../models/log-out.php" class="flex items-center p-2 text-gray-700 dark:text-white hover:bg-blue-100 dark:hover:bg-gray-700 rounded">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M3 7h18M3 12h18M3 17h18" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    Deconnexion
                </a>
            </li>

        </ul>

    </nav>
</aside>