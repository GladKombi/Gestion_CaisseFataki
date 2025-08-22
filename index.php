<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Caisse – Trusflash_Construction</title>
  <meta name="description" content="Page d'accueil moderne pour l'application de caisse Trusflash_Construction : suivi des encaissements, dépenses, chantiers et rapports." />
  <script>
    (() => {
      const stored = localStorage.getItem('theme');
      const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
      if (stored === 'dark' || (!stored && prefersDark)) {
        document.documentElement.classList.add('dark');
      } else {
        document.documentElement.classList.remove('dark');
      }
    })();
  </script>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
              50: '#fff7ed', 100: '#ffedd5', 200: '#fed7aa', 300: '#fdba74', 400: '#fb923c',
              500: '#f97316', 600: '#ea580c', 700: '#c2410c', 800: '#9a3412', 900: '#7c2d12'
            },
            darkbrand: {
              900: '#0a0a0a', 800: '#171717', 700: '#262626', 600: '#404040'
            }
          },
          boxShadow: {
            soft: '0 10px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1)'
          }
        }
      },
      darkMode: 'class'
    }
  </script>
  <style>
    .glass { backdrop-filter: blur(10px); background: linear-gradient(180deg, rgba(255,255,255,.7), rgba(255,255,255,.35)); }
    .dark .glass { background: linear-gradient(180deg, rgba(10,10,10,.7), rgba(10,10,10,.35)); }
  </style>
</head>
<body class="bg-white text-gray-900 antialiased dark:bg-darkbrand-900 dark:text-gray-100">
  <!-- Navigation -->
  <header class="fixed inset-x-0 top-0 z-50 border-b border-gray-200/60 bg-white/80 backdrop-blur dark:border-white/10 dark:bg-darkbrand-900/70">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8">
      <a href="#accueil" class="group flex items-center gap-2">
        <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-brand-600 text-white shadow-soft">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
            <path d="M10 2a7 7 0 0 0-7 7v4.586l-1.707 1.707A1 1 0 0 0 2 17h20a1 1 0 0 0 .707-1.707L21 13.586V9a7 7 0 0 0-7-7h-4Z"/>
          </svg>
        </span>
        <div>
          <p class="text-sm font-semibold leading-4">Trusflash_Construction</p>
          <p class="text-xs text-gray-500 dark:text-gray-400">Caisse & Suivi financier</p>
        </div>
      </a>

      <nav class="hidden items-center gap-8 md:flex">
        <a href="#fonctionnalites" class="text-sm font-medium text-gray-700 hover:text-brand-700 dark:text-gray-300 dark:hover:text-white">Fonctionnalités</a>
        <a href="#kpis" class="text-sm font-medium text-gray-700 hover:text-brand-700 dark:text-gray-300 dark:hover:text-white">Indicateurs</a>
        <a href="#process" class="text-sm font-medium text-gray-700 hover:text-brand-700 dark:text-gray-300 dark:hover:text-white">Comment ça marche</a>
        <a href="#contact" class="text-sm font-medium text-gray-700 hover:text-brand-700 dark:text-gray-300 dark:hover:text-white">Contact</a>
      </nav>

      <div class="flex items-center gap-2">
        <button id="themeToggle" class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm font-medium shadow-sm hover:border-brand-300 hover:bg-brand-50 dark:border-white/10 dark:bg-darkbrand-800 dark:hover:bg-darkbrand-700" title="Basculer le thème">
          <svg id="sun" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4 hidden dark:inline"><path d="M12 18a6 6 0 1 0 0-12 6 6 0 0 0 0 12Z"/><path d="M12 2v2m0 16v2M4 12H2m20 0h-2M5.64 5.64 4.22 4.22m15.56 15.56-1.42-1.42M18.36 5.64l1.42-1.42M4.22 19.78l1.42-1.42"/></svg>
          <svg id="moon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4 dark:hidden"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z"/></svg>
          <span class="hidden sm:inline">Thème</span>
        </button>
        <a href="#" class="hidden rounded-xl bg-brand-600 px-4 py-2 text-sm font-semibold text-white shadow-soft hover:bg-brand-700 md:inline-block">Se connecter</a>
        <button class="inline-flex rounded-xl border border-brand-600/30 px-4 py-2 text-sm font-semibold text-brand-700 hover:bg-brand-50 dark:text-brand-300 dark:hover:bg-darkbrand-800 md:hidden" id="menuBtn">Menu</button>
      </div>
    </div>

    <div id="mobileMenu" class="md:hidden hidden border-t border-gray-200/60 bg-white px-4 py-3 dark:border-white/10 dark:bg-darkbrand-900">
      <nav class="flex flex-col gap-3">
        <a href="#fonctionnalites" class="text-sm font-medium">Fonctionnalités</a>
        <a href="#kpis" class="text-sm font-medium">Indicateurs</a>
        <a href="#process" class="text-sm font-medium">Comment ça marche</a>
        <a href="#contact" class="text-sm font-medium">Contact</a>
        <a href="#" class="rounded-xl bg-brand-600 px-4 py-2 text-sm font-semibold text-white shadow-soft hover:bg-brand-700">Se connecter</a>
      </nav>
    </div>
  </header>

  <!-- Hero -->
  <section id="accueil" class="relative isolate pt-28">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
      <div class="absolute inset-0 bg-gradient-to-b from-brand-50 via-white to-white dark:from-darkbrand-900 dark:via-darkbrand-900 dark:to-darkbrand-900"></div>
      <div class="absolute left-1/2 top-24 -z-10 h-64 w-[36rem] -translate-x-1/2 rounded-full bg-brand-500/20 blur-3xl dark:bg-brand-600/20"></div>
    </div>

    <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
      <div class="grid items-center gap-10 md:grid-cols-2">
        <div>
          <span class="inline-flex items-center gap-2 rounded-full border border-brand-600/30 bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-700 dark:border-white/10 dark:bg-darkbrand-800 dark:text-brand-300">
            <span class="inline-block h-2 w-2 animate-pulse rounded-full bg-brand-500"></span>
            Nouvelle version • Rapports journaliers
          </span>
          <h1 class="mt-4 text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
            La caisse qui suit vos <span class="text-brand-700 dark:text-brand-400">encaissements</span> & <span class="text-brand-600">dépenses</span>
          </h1>
          <p class="mt-4 text-base leading-7 text-gray-600 dark:text-gray-300">
            Centralisez la trésorerie de <strong>Trusflash_Construction</strong> : chantiers, fournisseurs, avances, pièces justificatives et tableaux de bord clairs. Visualisez le solde en temps réel et prenez des décisions plus vite.
          </p>
          <div class="mt-6 flex flex-wrap items-center gap-3">
            <a href="#fonctionnalites" class="rounded-xl bg-brand-600 px-5 py-3 text-sm font-semibold text-white shadow-soft hover:bg-brand-700">Démarrer</a>
            <a href="#kpis" class="rounded-xl border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-800 hover:bg-gray-50 dark:border-white/10 dark:text-gray-100 dark:hover:bg-darkbrand-800">Voir la démo</a>
          </div>
        </div>

        <div class="relative">
          <div class="glass rounded-3xl p-5 shadow-soft ring-1 ring-gray-200/60 dark:ring-white/10">
            <div class="grid grid-cols-2 gap-4">
              <div class="rounded-2xl bg-white p-4 ring-1 ring-gray-200/60 dark:bg-darkbrand-800 dark:ring-white/10">
                <h3 class="text-xs font-semibold text-gray-500">Encaissements (jour)</h3>
                <p class="mt-3 text-2xl font-extrabold tracking-tight">1 245 000 FC</p>
              </div>
              <div class="rounded-2xl bg-white p-4 ring-1 ring-gray-200/60 dark:bg-darkbrand-800 dark:ring-white/10">
                <h3 class="text-xs font-semibold text-gray-500">Dépenses (jour)</h3>
                <p class="mt-3 text-2xl font-extrabold tracking-tight">890 000 FC</p>
              </div>
              <div class="rounded-2xl bg-white p-4 ring-1 ring-gray-200/60 dark:bg-darkbrand-800 dark:ring-white/10">
                <h3 class="text-xs font-semibold text-gray-500">Solde caisse</h3>
                <p class="mt-3 text-2xl font-extrabold tracking-tight">7 340 500 FC</p>
              </div>
              <div class="rounded-2xl bg-white p-4 ring-1 ring-gray-200/60 dark:bg-darkbrand-800 dark:ring-white/10">
                <h3 class="text-xs font-semibold text-gray-500">Chantiers actifs</h3>
                <p class="mt-3 text-2xl font-extrabold tracking-tight">6</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Le reste du contenu (fonctionnalités, KPIs, process, footer) reste identique mais toutes les classes brand-* se réfèrent maintenant à l'orange configuré ci-dessus, et le mode sombre utilise le noir. -->

  <script>
    document.getElementById('themeToggle').addEventListener('click', () => {
      const isDark = document.documentElement.classList.toggle('dark');
      localStorage.setItem('theme', isDark ? 'dark' : 'light');
    });
    const menuBtn = document.getElementById('menuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    menuBtn?.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));
    document.getElementById('year').textContent = new Date().getFullYear();
  </script>
</body>
</html>
