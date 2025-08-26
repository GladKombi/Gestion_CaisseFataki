<?php
# Connexion à la BD
include '../connexion/connexion.php';

// Récupération des clients
$sql_clients = "SELECT * FROM clients where statut = 0 ORDER BY id DESC";
$stmt_clients = $pdo->prepare($sql_clients);
$stmt_clients->execute();
$clients = $stmt_clients->fetchAll(PDO::FETCH_ASSOC);

// Récupération des services
$sql_services = "SELECT services.*,clients.nom,clients.prenom FROM services, clients WHERE services.client= clients.id and services.statut = 0
                 ORDER BY services.id DESC";
$stmt_services = $pdo->prepare($sql_services);
$stmt_services->execute();
$services = $stmt_services->fetchAll(PDO::FETCH_ASSOC);
$url = "../models/add/add_service_post.php";
$updateUrl = "../models/updat/up-service-post.php";
?>
<!DOCTYPE html>
<html lang="fr" class="h-full">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Gestion des Services</title>
    <?php require_once('style.php') ?>
</head>

<body class="bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 flex h-full font-inter">

    <?php require_once('aside.php') ?>

    <div class="flex-1 flex flex-col">
        <header class="sticky top-0 z-30 flex items-center justify-between bg-white dark:bg-gray-800 shadow-sm px-6 py-3 border-b border-gray-200 dark:border-gray-700">
            <h2 class="text-xl font-bold text-orange-600 flex items-center gap-2">
                <i class="fas fa-concierge-bell"></i>
                Gestion des Services
            </h2>
            <div class="flex items-center gap-4">
                <button onclick="toggleDarkMode()" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                    <i class="bi bi-sun-fill w-5 h-5 text-yellow-500 dark:hidden"></i>
                    <i class="bi bi-moon-fill w-5 h-5 text-gray-400 hidden dark:inline-block"></i>
                </button>
            </div>
        </header>

        <main class="flex-1 p-6 overflow-auto bg-gray-50 dark:bg-gray-900">
            <div class="max-w-7xl mx-auto">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
                    <div>
                        <h3 class="text-2xl font-semibold text-gray-800 dark:text-gray-100">Liste des Services</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Gérez vos services en toute simplicité</p>
                    </div>
                    <button onclick="openModal('modalAddService')" class="px-5 py-2.5 bg-orange-600 text-white font-medium rounded-lg shadow hover:bg-orange-700 transition flex items-center gap-2">
                        <i class="fas fa-plus-circle"></i>
                        Ajouter un Service
                    </button>
                </div>

                <?php if (isset($_SESSION['msg']) && !empty($_SESSION['msg'])) { ?>
                    <div class="w-full mt-3 mb-2">
                        <div id="alertMessage" class="bg-blue-100 text-blue-800 p-4 rounded-md shadow-md relative">
                            <button class="absolute top-1 right-1 text-blue-500 hover:text-blue-700" onclick="closeAlert()">
                                <i class="fas fa-times"></i>
                            </button>
                            <strong>Notification:</strong> <?= htmlspecialchars($_SESSION['msg']) ?>
                        </div>
                    </div>

                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const alert = document.getElementById('alertMessage');
                            alert.classList.remove('scale-0', 'opacity-0');
                            alert.classList.add('scale-100', 'opacity-100');
                        });

                        function closeAlert() {
                            const alert = document.getElementById('alertMessage');
                            alert.classList.add('scale-0', 'opacity-0');
                            setTimeout(() => {
                                alert.style.display = 'none';
                            }, 300);
                        }
                    </script>
                    <style>
                        #alertMessage {
                            transition: transform 0.3s ease, opacity 0.3s ease;
                        }
                    </style>
                    <?php unset($_SESSION['msg']); } 
                ?>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden border border-gray-200 dark:border-gray-700">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-gray-50 dark:bg-gray-700/50">
                                <tr>
                                    <th class="p-4 font-semibold text-gray-600 dark:text-gray-300 text-sm uppercase">#</th>
                                    <th class="p-4 font-semibold text-gray-600 dark:text-gray-300 text-sm uppercase">Date</th>
                                    <th class="p-4 font-semibold text-gray-600 dark:text-gray-300 text-sm uppercase">Client</th>
                                    <th class="p-4 font-semibold text-gray-600 dark:text-gray-300 text-sm uppercase">Description</th>
                                    <th class="p-4 font-semibold text-gray-600 dark:text-gray-300 text-sm uppercase">Montant</th>
                                    <th class="p-4 text-center font-semibold text-gray-600 dark:text-gray-300 text-sm uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                <?php
                                $num = 0;
                                foreach ($services as $service) {
                                    $num++;
                                ?>
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-150">
                                        <td class="p-4 font-medium"><?= $num ?></td>
                                        <td class="p-4"><?= date("d/m/Y", strtotime($service["date"])) ?></td>
                                        <td class="p-4"><?= htmlspecialchars($service["nom"]." ".$service["prenom"]) ?></td> <!-- Assurez-vous d'avoir ce champ -->
                                        <td class="p-4"><?= htmlspecialchars($service["description"]) ?></td>
                                        <td class="p-4 font-semibold"><?= number_format($service["montant"], 2, ',', ' ') ?> FC</td>
                                        <td class="p-4">
                                            <div class="flex justify-center gap-3">
                                                <button onclick="openEditModal(<?= htmlspecialchars(json_encode($service), ENT_QUOTES, 'UTF-8') ?>)"
                                                    class="text-orange-600 hover:text-orange-800 transition p-2 rounded-lg hover:bg-orange-50 dark:hover:bg-orange-900/20"
                                                    title="Modifier">
                                                    <i class="bi bi-pencil-square"></i>
                                                </button>
                                                <button onclick="openDeleteModal('<?= $service['id'] ?>')"
                                                    class="text-red-600 hover:text-red-800 transition p-2 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20"
                                                    title="Supprimer">
                                                    <i class="bi bi-trash-fill"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <?php if ($num === 0): ?>
                    <div class="text-center py-12">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-orange-100 text-orange-600 mb-4 dark:bg-orange-900/30 dark:text-orange-400">
                            <i class="fas fa-concierge-bell text-xl"></i>
                        </div>
                        <h3 class="text-lg font-medium text-gray-800 dark:text-gray-200 mb-2">Aucun service enregistré</h3>
                        <p class="text-gray-500 dark:text-gray-400 mb-4">Commencez par ajouter votre premier service</p>
                        <button onclick="openModal('modalAddService')" class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition inline-flex items-center gap-2">
                            <i class="fas fa-plus"></i> Ajouter un service
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <!-- Modal Add Service -->
    <div id="modalAddService" class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center z-50 hidden transition-opacity duration-300">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl w-full max-w-2xl mx-4 animate-scaleIn">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Facturer un Service</h2>
                <button onclick="closeModal('modalAddService')" class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <form action="<?= $url ?>" method="POST" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block mb-2 font-medium text-gray-700 dark:text-gray-300">Client <span class="text-red-600">*</span></label>
                        <select name="client_id" required class="w-full border rounded-lg dark:bg-gray-700 dark:border-gray-600 focus:ring-2 focus:ring-orange-500 focus:border-transparent transition">
                            <option value="">Sélectionnez un client</option>
                            <?php foreach ($clients as $client): ?>
                                <option value="<?= $client['id'] ?>"><?= htmlspecialchars($client['nom']) . ' ' . htmlspecialchars($client['prenom']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block mb-2 font-medium text-gray-700 dark:text-gray-300">Description <span class="text-red-600">*</span></label>
                        <input type="text" name="description" required class="w-full border rounded-lg dark:bg-gray-700 dark:border-gray-600 focus:ring-2 focus:ring-orange-500 focus:border-transparent transition" />
                    </div>
                    <div>
                        <label class="block mb-2 font-medium text-gray-700 dark:text-gray-300">Montant <span class="text-red-600">*</span></label>
                        <input type="number" name="montant" required step="0.01" class="w-full border rounded-lg dark:bg-gray-700 dark:border-gray-600 focus:ring-2 focus:ring-orange-500 focus:border-transparent transition" />
                    </div>
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <button type="button" onclick="closeModal('modalAddService')" class="px-5 py-2.5 rounded-lg border dark:border-gray-600 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 transition">Annuler</button>
                    <button type="submit" name="Valider" class="px-5 py-2.5 bg-orange-600 text-white rounded-lg shadow hover:bg-orange-700 transition flex items-center gap-2">
                        <i class="fas fa-save"></i>
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Service -->
    <div id="modalEditService" class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center z-50 hidden transition-opacity duration-300">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl w-full max-w-2xl mx-4 animate-scaleIn">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Modifier un Service</h2>
                <button onclick="closeModal('modalEditService')" class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <form id="editServiceForm" action="<?= $updateUrl; ?>" method="POST" class="space-y-6">
                <input type="hidden" name="id" id="editServiceId">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block mb-2 font-medium text-gray-700 dark:text-gray-300">Client <span class="text-red-600">*</span></label>
                        <select name="client_id" id="editServiceClientId" required class="w-full border rounded-lg dark:bg-gray-700 dark:border-gray-600 focus:ring-2 focus:ring-orange-500 focus:border-transparent transition">
                            <?php foreach ($clients as $client): ?>
                                <option value="<?= $client['id'] ?>"><?= htmlspecialchars($client['nom']) . ' ' . htmlspecialchars($client['prenom']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block mb-2 font-medium text-gray-700 dark:text-gray-300">Description <span class="text-red-600">*</span></label>
                        <input type="text" name="description" id="editServiceDescription" required class="w-full border rounded-lg dark:bg-gray-700 dark:border-gray-600 focus:ring-2 focus:ring-orange-500 focus:border-transparent transition" />
                    </div>
                    <div>
                        <label class="block mb-2 font-medium text-gray-700 dark:text-gray-300">Montant <span class="text-red-600">*</span></label>
                        <input type="number" name="montant" id="editServiceMontant" required step="0.01" class="w-full border rounded-lg dark:bg-gray-700 dark:border-gray-600 focus:ring-2 focus:ring-orange-500 focus:border-transparent transition" />
                    </div>
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <button type="button" onclick="closeModal('modalEditService')" class="px-5 py-2.5 rounded-lg border dark:border-gray-600 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 transition">Annuler</button>
                    <button type="submit" name="Valider" class="px-5 py-2.5 bg-orange-600 text-white rounded-lg shadow hover:bg-orange-700 transition flex items-center gap-2">
                        <i class="fas fa-save"></i>
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Delete -->
    <div id="modalDelete" class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center z-[100] hidden transition-opacity duration-300">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl max-w-md w-full mx-4 text-center animate-scaleIn">
            <div class="w-16 h-16 rounded-full bg-red-100 dark:bg-red-900/30 flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold mb-2 text-gray-800 dark:text-gray-100">Confirmer la suppression</h3>
            <p class="mb-6 text-gray-600 dark:text-gray-300">Êtes-vous sûr de vouloir supprimer cet élément ? Cette action est irréversible.</p>
            <div class="flex justify-center gap-4">
                <button onclick="closeModal('modalDelete')" class="px-5 py-2.5 bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition">Annuler</button>
                <a id="confirmDeleteButton" href="#" class="px-5 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition flex items-center gap-2">
                    <i class="fas fa-trash"></i>
                    Supprimer
                </a>
            </div>
        </div>
    </div>

    <?php require_once('script.php') ?>
    <script>
        function openModal(modalId) {
            document.getElementById(modalId).classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        function openDeleteModal(id) {
            const deleteButton = document.getElementById('confirmDeleteButton');
            deleteButton.href = `../models/delete/delete_service.php?id=${id}`;
            openModal('modalDelete');
        }

        function openEditModal(service) {
            document.getElementById('editServiceId').value = service.id;
            document.getElementById('editServiceClientId').value = service.client_id; // Assurez-vous que client_id est présent
            document.getElementById('editServiceDate').value = service.date;
            document.getElementById('editServiceDescription').value = service.description;
            document.getElementById('editServiceMontant').value = service.montant;

            openModal('modalEditService');
        }

        // Fermer les modals en appuyant sur Échap
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeModal('modalAddService');
                closeModal('modalEditService');
                closeModal('modalDelete');
            }
        });
    </script>

    <style>
        .font-inter {
            font-family: 'Inter', sans-serif;
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .animate-scaleIn {
            animation: scaleIn 0.2s ease-out forwards;
        }

        /* Scrollbar personnalisée */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .dark ::-webkit-scrollbar-track {
            background: #374151;
        }

        ::-webkit-scrollbar-thumb {
            background: #c5c5c5;
            border-radius: 3px;
        }

        .dark ::-webkit-scrollbar-thumb {
            background: #6b7280;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #a5a5a5;
        }

        .dark ::-webkit-scrollbar-thumb:hover {
            background: #9ca3af;
        }
    </style>
</body>

</html>