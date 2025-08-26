<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire de Mouvements de Caisse</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
</head>
<body class="bg-gray-100 p-6">

    <h1 class="text-2xl font-bold mb-6">Ajouter un Mouvement de Caisse</h1>

    <form action="/submit_mouvement" method="POST" class="bg-white p-6 rounded-lg shadow-md">
        <div class="mb-4">
            <label for="date_mouvement" class="block text-gray-700">Date du Mouvement</label>
            <input type="date" id="date_mouvement" name="date_mouvement" required class="border border-gray-300 p-2 w-full rounded">
        </div>
        
        <div class="mb-4">
            <label for="type_mouvement" class="block text-gray-700">Type de Mouvement</label>
            <select id="type_mouvement" name="type_mouvement" required class="border border-gray-300 p-2 w-full rounded">
                <option value="entrée">Entrée</option>
                <option value="sortie">Sortie</option>
            </select>
        </div>
        
        <div class="mb-4">
            <label for="montant" class="block text-gray-700">Montant</label>
            <input type="number" id="montant" name="montant" required step="0.01" class="border border-gray-300 p-2 w-full rounded">
        </div>
        
        <div class="mb-4">
            <label for="description" class="block text-gray-700">Description</label>
            <textarea id="description" name="description" rows="3" class="border border-gray-300 p-2 w-full rounded"></textarea>
        </div>
        
        <button type="submit" class="bg-orange-500 text-white px-4 py-2 rounded hover:bg-orange-600">Ajouter le Mouvement</button>
    </form>

</body>
</html>