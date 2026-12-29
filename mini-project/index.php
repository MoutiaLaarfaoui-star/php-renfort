<?php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/ajouter.php';

$sql = "SELECT * FROM accessoires";

$stm = $pdo->query($sql);
$velos = $stm->fetchAll(PDO::FETCH_ASSOC);

function formatnumber($num){
    return number_format($num / 100, 2, ',', '');
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Ajouter un vélo</title>
</head>
<body>


<div class="mx-auto max-w-7xl p-4 sm:p-6 lg:p-10">

    <!-- HEADER -->
    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="text-sm font-semibold uppercase tracking-wider text-emerald-600">
                Gestion de boutique
            </span>
            <h1 class="mt-2 text-3xl font-extrabold text-gray-900">
                Accessoires
            </h1>
            <p class="mt-2 text-sm text-gray-500">
                Gérez vos produits, vos prix et votre stock facilement.
            </p>
        </div>

        <div class="flex items-center gap-2 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700">
            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
            Gestion du stock
        </div>
    </div>
    <?php if (!empty($erreurs)): ?>

     <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4">

         <div class="mb-3 flex items-center gap-2">
             <span class="text-red-600">⚠</span>
             <h3 class="font-bold text-red-800">
                 Veuillez corriger les erreurs :
             </h3>
         </div>

         <ul class="list-inside list-disc space-y-2 text-sm text-red-700">
             <?php foreach ($erreurs as $erreur): ?>
                 <li><?= htmlspecialchars($erreur) ?></li>
             <?php endforeach; ?>
         </ul>

     </div>

    <?php endif; ?>

    <!-- CONTENT -->
    <div class="grid items-start gap-6 lg:grid-cols-[350px_1fr]">


        <!-- FORM CARD -->
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="bg-emerald-800 p-6 text-white">
                <div class="mb-3 flex h-11 w-11 items-center justify-center rounded-xl bg-white/15 text-xl">
                    +
                </div>

                <h2 class="text-xl font-bold">
                    Nouvel accessoire
                </h2>

                <p class="mt-1 text-sm text-emerald-100">
                    Ajouter un produit à votre catalogue.
                </p>
            </div>


            <form action="" method="POST" class="space-y-5 p-6">

                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Nom du produit
                    </label>

                    <input
                        type="text"
                        name="nom"
                        placeholder="Ex : Casque"
                        required
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm outline-none transition focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-100"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Prix (DH)
                    </label>

                    <input
                        type="number"
                        name="prix_jour"
                        placeholder="Ex : 1000"
                        min="1"
                        required
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm outline-none transition focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-100"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Quantité en stock
                    </label>

                    <input
                        type="number"
                        name="stock"
                        placeholder="Ex : 10"
                        min="0"
                        required
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm outline-none transition focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-100"
                    >
                </div>

                <button
                    type="submit"
                    name="submit"
                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-700 px-5 py-3.5 font-bold text-white shadow-sm transition hover:bg-emerald-800 active:scale-[0.98]"
                >
                    <span class="text-lg">+</span>
                    Ajouter l'accessoire
                </button>

            </form>
        </div>

        <!-- TABLE CARD -->
        <div class="min-w-0 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 p-6">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">
                        Liste des accessoires
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Consultez les produits disponibles.
                    </p>
                </div>

                <span class="rounded-lg bg-emerald-50 px-3 py-2 text-xs font-bold text-emerald-700">
                    Catalogue
                </span>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full min-w-[500px] text-left text-sm">

                    <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                        <tr>
                            <th class="px-6 py-4 font-bold">Produit</th>
                            <th class="px-6 py-4 font-bold">Prix</th>
                            <th class="px-6 py-4 font-bold">Stock</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        <?php foreach ($velos as $velo): ?>

                            <tr class="transition hover:bg-emerald-50/50">

                                <td class="px-6 py-5">
                                    <div class="font-bold text-gray-800">
                                        <?= htmlspecialchars($velo['nom']) ?>
                                    </div>
                                    <div class="mt-1 text-xs text-gray-400">
                                        Accessoire
                                    </div>
                                </td>

                                <td class="px-6 py-5">
                                    <span class="font-bold text-gray-800">
                                        <?= htmlspecialchars(formatnumber($velo['prix_jour'])) ?>
                                    </span>
                                    <span class="text-xs text-gray-400">DH</span>
                                </td>

                                <td class="px-6 py-5">

                                    <?php if ($velo['stock'] > 0): ?>

                                        <span class="inline-flex items-center gap-2 rounded-full bg-green-50 px-3 py-1.5 text-xs font-bold text-green-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                            <?= htmlspecialchars($velo['stock']) ?> en stock
                                        </span>

                                    <?php else: ?>

                                        <span class="inline-flex items-center gap-2 rounded-full bg-red-50 px-3 py-1.5 text-xs font-bold text-red-600">
                                            <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                            Rupture de stock
                                        </span>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <?php if (empty($velos)): ?>
                <div class="p-10 text-center">
                    <p class="font-semibold text-gray-600">
                        Aucun accessoire disponible.
                    </p>
                    <p class="mt-1 text-sm text-gray-400">
                        Ajoutez votre premier produit avec le formulaire.
                    </p>
                </div>
            <?php endif; ?>

        </div>

    </div>
</div>

    





</body>
</html>