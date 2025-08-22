<?php
# Connexion à la BD
include '../connexion/connexion.php'; //
# Appel de la page qui fait les affichages
require_once('../models/select/select-cotisation.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Cotisations</title>
    <?php require_once('style.php') ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2e7u3Vd4vS8m8s0IeL+Vz3t5K1l/fB3o/C5O7C8w0+W9H1l5P8Lq4J5q1A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 flex h-screen overflow-hidden">

    <?php require_once('aside.php') ?>

    <div class="flex-1 flex flex-col">
        <header class="flex items-center justify-between bg-white dark:bg-gray-800 shadow px-6 py-4">
            <h2 class="text-xl font-bold text-orange-600">Cotisations</h2>
            <div class="flex items-center gap-4">
                <button onclick="toggleDarkMode()" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                    <i class="fas fa-sun w-6 h-6 text-yellow-500 dark:hidden"></i>
                    <i class="fas fa-moon w-6 h-6 text-gray-400 hidden dark:inline-block"></i>
                </button>
                <img src="https://i.pravatar.cc/40" class="w-9 h-9 rounded-full cursor-pointer ring-2 ring-orange-500" />
            </div>
        </header>

        <main class="p-6 overflow-auto">
            <button onclick="openModal('modalEdit')" 
                class="mb-6 px-5 py-2.5 bg-orange-600 text-white font-medium rounded-lg shadow hover:bg-orange-700 transition flex items-center gap-2">
                <i class="fas fa-plus-circle"></i>
                Nouvelle Cotisation
            </button>

            <?php if (isset($_SESSION['msg']) && !empty($_SESSION['msg'])) { ?>
                <div class="mb-4">
                    <div class="bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-200 px-4 py-3 rounded-lg shadow text-center flex items-center gap-2">
                        <i class="fas fa-check-circle"></i>
                        <?= $_SESSION['msg'] ?>
                    </div>
                </div>
            <?php } unset($_SESSION['msg']); ?>

            <?php if (isset($_GET["idCotisation"])) { ?>
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg max-w-3xl mx-auto">
                    <h2 class="text-2xl font-bold mb-6 text-center text-gray-800 dark:text-gray-100"><?= $title ?></h2>
                    <form class="space-y-6" action="<?= $url ?>" method="POST" enctype="multipart/form-data">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block mb-2 font-medium">Déscription <span class="text-red-600">*</span></label>
                                <div class="relative">
                                    <i class="fas fa-pencil-alt absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 dark:text-gray-500"></i>
                                    <input type="text" name="description" required 
                                        value="<?= isset($_GET['idCotisation']) ? $tab['description'] : '' ?>" 
                                        class="w-full pl-10 pr-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-orange-500 focus:outline-none dark:bg-gray-700 dark:border-gray-600"/>
                                </div>
                            </div>
                            <div>
                                <label class="block mb-2 font-medium">Montant <span class="text-red-600">*</span></label>
                                <div class="relative">
                                    <i class="fas fa-dollar-sign absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 dark:text-gray-500"></i>
                                    <input type="text" name="montant" required 
                                        value="<?= isset($_GET['idCotisation']) ? $tab['montant'] : '' ?>" 
                                        class="w-full pl-10 pr-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-orange-500 focus:outline-none dark:bg-gray-700 dark:border-gray-600"/>
                                </div>
                            </div>
                            <div>
                                <label class="block mb-2 font-medium">Type de cotisation <span class="text-red-600">*</span></label>
                                <div class="relative">
                                    <i class="fas fa-list-check absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 dark:text-gray-500"></i>
                                    <select name="type" required class="w-full pl-10 pr-4 py-2 border rounded-lg dark:bg-gray-700 dark:border-gray-600">
                                        <?php while ($type = $getType->fetch()) {
                                            if (isset($_GET['idCotisation']) && $TypeModif == $type['id']) { ?>
                                                <option value="<?= $type['id'] ?>" selected><?= $type['description'] ?></option>
                                            <?php } else { ?>
                                                <option value="<?= $type['id'] ?>"><?= $type['description'] ?></option>
                                            <?php } } ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-end gap-3">
                            <a href="cotisation.php" class="px-5 py-2.5 rounded-lg border dark:border-gray-600 bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 hover:bg-gray-300 dark:hover:bg-gray-600">Annuler</a>
                            <button type="submit" name="Valider" class="px-5 py-2.5 bg-orange-600 text-white rounded-lg shadow hover:bg-orange-700">Modifier</button>
                        </div>
                    </form>
                </div>
            <?php } else { ?>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
                <table id="userTable" class="w-full text-left border-collapse">
                    <thead class="bg-gray-100 dark:bg-gray-700">
                        <tr>
                            <th class="p-3">#</th>
                            <th class="p-3">Date</th>
                            <th class="p-3">Description</th>
                            <th class="p-3">Type</th>
                            <th class="p-3">Montant</th>
                            <th class="p-3 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $num=0; while ($Cotisation = $getData->fetch()) { $num++; ?>
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                <td class="p-3"><?= $num ?></td>
                                <td class="p-3"><?= $Cotisation["date"] ?></td>
                                <td class="p-3"><?= $Cotisation["description"] ?></td>
                                <td class="p-3"><?= $Cotisation["TypeDescription"] ?></td>
                                <td class="p-3 font-semibold"><?= $Cotisation["montant"] ?> FC</td>
                                <td class="p-3 flex justify-center gap-4">
                                    <a href="cotisation.php?idCotisation=<?= $Cotisation["id"] ?>" class="text-blue-600 hover:text-blue-800 transition"><i class="fa-solid fa-pen-to-square"></i></a>
                                    <button onclick="openDeleteModal('<?= $Cotisation['id'] ?>')" class="text-red-600 hover:text-red-800 transition"><i class="fa-solid fa-trash-can"></i></button>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <?php } ?>
        </main>
    </div>

    <div id="modalEdit" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 hidden">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg w-full max-w-2xl animate-fadeIn">
            <h2 class="text-xl font-bold mb-6 text-center text-gray-800 dark:text-gray-100">Nouvelle cotisation</h2>
            <form action="<?= $url ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block mb-2 font-medium">Déscription <span class="text-red-600">*</span></label>
                        <div class="relative">
                            <i class="fas fa-pencil-alt absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 dark:text-gray-500"></i>
                            <input type="text" name="description" required class="w-full pl-10 pr-4 py-2 border rounded-lg dark:bg-gray-700 dark:border-gray-600"/>
                        </div>
                    </div>
                    <div>
                        <label class="block mb-2 font-medium">Montant <span class="text-red-600">*</span></label>
                        <div class="relative">
                            <i class="fas fa-dollar-sign absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 dark:text-gray-500"></i>
                            <input type="text" name="montant" required class="w-full pl-10 pr-4 py-2 border rounded-lg dark:bg-gray-700 dark:border-gray-600"/>
                        </div>
                    </div>
                    <div>
                        <label class="block mb-2 font-medium">Type de cotisation <span class="text-red-600">*</span></label>
                        <div class="relative">
                            <i class="fas fa-list-check absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 dark:text-gray-500"></i>
                            <select name="type" required class="w-full pl-10 pr-4 py-2 border rounded-lg dark:bg-gray-700 dark:border-gray-600">
                                <?php while ($type = $getType->fetch()) { ?>
                                    <option value="<?= $type['id'] ?>"><?= $type['description'] ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closeModal('modalEdit')" class="px-5 py-2.5 rounded-lg border dark:border-gray-600 bg-gray-200 dark:bg-gray-700">Annuler</button>
                    <button type="submit" name="Valider" class="px-5 py-2.5 bg-orange-600 text-white rounded-lg shadow hover:bg-orange-700">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalDelete" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-[100] hidden">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-xl max-w-sm w-full text-center animate-fadeIn">
            <h3 class="text-xl font-bold mb-4">Confirmer la suppression</h3>
            <p class="mb-6 text-gray-600 dark:text-gray-300">Êtes-vous sûr de vouloir supprimer cet élément ?</p>
            <input type="hidden" id="hiddenDeleteId" value="">
            <div class="flex justify-center gap-4">
                <button onclick="closeModal('modalDelete')" class="px-5 py-2 bg-gray-300 dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded-lg hover:bg-gray-400 dark:hover:bg-gray-600">Annuler</button>
                <a id="confirmDeleteButton" href="#" class="px-5 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">Supprimer</a>
            </div>
        </div>
    </div>

    <?php require_once('script.php') ?>
</body>
</html>