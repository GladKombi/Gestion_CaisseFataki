<?php
# Connexion à la BD
include '../connexion/connexion.php';

// Récupération des totaux pour aujourd'hui
$date_today = date('Y-m-d');
$sql = "SELECT type, SUM(montant) as total FROM mouvement WHERE DATE(date) = :date GROUP BY type";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':date', $date_today);
$stmt->execute();
$totaux = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calcul du solde en caisse
$sql_solde = "SELECT SUM(montant) as solde FROM mouvement";
$stmt_solde = $pdo->prepare($sql_solde);
$stmt_solde->execute();
$solde = $stmt_solde->fetchColumn();

$entrées = 0;
$sorties = 0;
foreach ($totaux as $total) {
    if ($total['type'] === 'entrée') {
        $entrées = $total['total'];
    } elseif ($total['type'] === 'sortie') {
        $sorties = $total['total'];
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Trusflash_construction</title>
    <?php require_once('style.php') ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-white dark:bg-gray-900 text-gray-800 dark:text-white flex h-screen overflow-hidden">

    <!-- SIDEBAR -->
    <?php require_once('aside.php') ?>

    <div class="flex-1 flex flex-col">
        <!-- NAVBAR -->
       <div class="flex-1 flex flex-col">
        <header class="sticky top-0 z-30 flex items-center justify-between bg-white dark:bg-gray-800 shadow-sm px-6 py-3 border-b border-gray-200 dark:border-gray-700">
            <h2 class="text-xl font-bold text-orange-600 flex items-center gap-2">
                <i class="fas fa-wallet"></i>
                Administration
            </h2>
            <div class="flex items-center gap-4">
                <button onclick="toggleDarkMode()" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                    <i class="bi bi-sun-fill w-5 h-5 text-yellow-500 dark:hidden"></i>
                    <i class="bi bi-moon-fill w-5 h-5 text-gray-400 hidden dark:inline-block"></i>
                </button>
                <div class="relative">
                    <img src="https://i.pravatar.cc/40" class="w-9 h-9 rounded-full cursor-pointer ring-2 ring-orange-500" />
                    <span class="absolute top-0 right-0 block h-2.5 w-2.5 rounded-full bg-green-500 ring-2 ring-white"></span>
                </div>
            </div>
        </header>

        <!-- MAIN -->
        <main class="p-4 overflow-auto">
            <div class="container mx-auto">
                <h1 class="text-2xl font-bold mb-6 text-center mt-10">Bienvenue sur Trusflash_construction</h1>
                
                <h2 class="text-xl font-bold mt-10">Situation de la Caisse</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                    <div class="bg-orange-600 p-4 rounded-lg">
                        <h3 class="text-lg font-semibold">Total des Entrées Ajourd'hui</h3>
                        <p class="text-2xl font-bold"><?= $entrées ?> $</p>
                    </div>
                    <div class="bg-orange-600 p-4 rounded-lg">
                        <h3 class="text-lg font-semibold">Total des Sorties</h3>
                        <p class="text-2xl font-bold"><?= $sorties ?> $</p>
                    </div>
                    <div class="bg-orange-600 p-4 rounded-lg">
                        <h3 class="text-lg font-semibold">Solde disponible en Caisse</h3>
                        <p class="text-2xl font-bold"><?= $solde ?> $</p>
                    </div>
                </div>

                <div class="mt-6">
                    <canvas id="caisseChart" width="400" height="200"></canvas>
                </div>
            </div>
        </main>
    </div>

    <script>
        const ctx = document.getElementById('caisseChart').getContext('2d');
        const caisseChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Entrées', 'Sorties'],
                datasets: [{
                    label: 'Montants en $',
                    data: [<?= $entrées ?>, <?= $sorties ?>],
                    backgroundColor: [
                        'rgba(75, 192, 192, 0.2)',
                        'rgba(255, 99, 132, 0.2)'
                    ],
                    borderColor: [
                        'rgba(75, 192, 192, 1)',
                        'rgba(255, 99, 132, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>

    <?php require_once('script.php') ?>
</body>

</html>