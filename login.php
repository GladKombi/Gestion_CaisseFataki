<?php
# Connexion à la BD
include 'connexion/connexion.php';

?>
<!DOCTYPE html>
<html lang="fr" class="dark">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Connexion - Trusflash_Construction</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    // Vérifie si un thème est enregistré
    if (localStorage.getItem('theme') === 'light') {
      document.documentElement.classList.remove('dark');
    } else {
      document.documentElement.classList.add('dark');
    }

    // Fonction toggle
    function toggleTheme() {
      if (document.documentElement.classList.contains('dark')) {
        document.documentElement.classList.remove('dark');
        localStorage.setItem('theme', 'light');
      } else {
        document.documentElement.classList.add('dark');
        localStorage.setItem('theme', 'dark');
      }
    }
  </script>
</head>

<body class="min-h-screen bg-gray-100 dark:bg-black flex items-center justify-center transition-colors duration-300">
  <div class="absolute top-4 right-4">
    <button onclick="toggleTheme()"
      class="px-3 py-1 rounded-lg border border-gray-400 dark:border-gray-600 bg-white dark:bg-gray-800 text-sm text-gray-800 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-700 transition">
      🌓 Mode
    </button>
  </div>

  <div class="w-full max-w-md bg-white dark:bg-gray-900 rounded-2xl shadow-xl p-8 transition-colors duration-300">
    <!-- Logo / Titre -->
    <div class="text-center mb-6">
      <div class="w-16 h-16 bg-orange-500 rounded-full flex items-center justify-center mx-auto">
        <img src="img/logo.jpg" alt="">
        <!-- <span class="text-white font-bold text-2xl">T</span> -->
      </div>
      <h1 class="mt-4 text-2xl font-bold text-gray-800 dark:text-gray-100">Connexion</h1>
      <p class="text-sm text-gray-500 dark:text-gray-400">Accédez à votre espace Trusflash_Construction</p>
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
    <?php unset($_SESSION['msg']);
    }
    ?>

    <!-- Formulaire -->
    <form action="models/login.php" method="POST" class="space-y-5">
      <!-- Email -->
      <div>
        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Adresse e-mail</label>
        <input type="email" id="email" name="email" required
          class="mt-1 w-full px-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-orange-500 focus:outline-none dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700" />
      </div>

      <!-- Mot de passe -->
      <div>
        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Mot de passe</label>
        <input type="password" id="password" name="password" required
          class="mt-1 w-full px-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-orange-500 focus:outline-none dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700" />
      </div>

      <!-- Bouton connexion -->
      <button type="submit"
        class="w-full bg-orange-500 text-white py-2 px-4 rounded-lg font-semibold hover:bg-orange-600 transition">
        Se connecter
      </button>
    </form>

    <!-- Lien inscription -->
    <p class="mt-6 text-center text-sm text-gray-600 dark:text-gray-400">
      Tout les droits sont réservés &copy; <span id="year"></span> Trusflash_Construction. <br>
    </p>
  </div>
</body>

</html>