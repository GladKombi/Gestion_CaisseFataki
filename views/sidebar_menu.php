<?php
    session_start();
    if(!isset($_SESSION['user'])){
        header("location:/jerryson/");
    }
?>
<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-30 w-64 bg-gray-900 dark:bg-gray-900 text-white transform transition-transform duration-300 ease-in-out md:relative md:translate-x-0">
    <div class="flex items-center justify-center px-4 py-6">
        <i class="fa-solid fa-screwdriver-wrench text-3xl text-red-600 mr-3"></i>
        <span class="text-2xl font-bold">Jerryson</span>
    </div>
    <nav class="mt-5">
    <a href="/jerryson/quincaillerie" class="flex items-center px-6 py-3 mt-2 text-gray-400 hover:bg-gray-700 hover:text-white">
            <i class="fa-solid fa-chart-pie mr-3"></i>
            <span>Tableau de bord</span>
        </a>
    <a href="/jerryson/quincaillerie/produits" class="flex items-center px-6 py-3 mt-2 text-gray-400 hover:bg-gray-700 hover:text-white">
            <i class="fa-solid fa-box-archive mr-3"></i>
            <span>Produits</span>
        </a>
    <a href="/jerryson/quincaillerie/achats" class="flex items-center px-6 py-3 mt-2 text-gray-400 hover:bg-gray-700 hover:text-white">
            <i class="fa-solid fa-dolly mr-3"></i>
            <span>Achats (Entrées)</span>
        </a>
    <a href="/jerryson/quincaillerie/ventes" class="flex items-center px-6 py-3 mt-2 text-gray-400 hover:bg-gray-700 hover:text-white">
            <i class="fa-solid fa-cart-shopping mr-3"></i>
            <span>Ventes (Sorties)</span>
        </a>
    <a href="/jerryson/quincaillerie/ventes_reserve" class="flex items-center px-6 py-3 mt-2 text-gray-400 hover:bg-gray-700 hover:text-white">
                <i class="fa-solid fa-boxes-stacked mr-3"></i>
                <span>Ventes à Réserve</span>
            </a>
    <a href="/jerryson/quincaillerie/rapports" class="flex items-center px-6 py-3 mt-2 text-gray-400 hover:bg-gray-700 hover:text-white">
            <i class="fa-solid fa-file-invoice mr-3"></i>
            <span>Rapports</span>
        </a>
      <!--   <a href="/jerryson/quincaillerie/identifiants" class="flex items-center px-6 py-3 mt-2 text-gray-400 hover:bg-gray-700 hover:text-white">
            <i class="fa-solid fa-user mr-3"></i>
            <span>Identifiants</span>
        </a> -->
    <a href="/jerryson/" class="flex items-center px-6 py-3 mt-2 text-gray-400 hover:bg-gray-700 hover:text-white">
            <i class="fa-solid fa-right-from-bracket mr-3"></i>
            <span>Déconnexion</span>
        </a>
    </nav>
</aside>