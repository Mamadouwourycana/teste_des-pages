<?php
session_start();

$categories = $_SESSION["categories"] ?? [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nom = $_POST["nom"];
    $categorie = $_POST["categorie"];
    $prix = $_POST["prix"];
    $stock = $_POST["stock"];
    $description = $_POST["description"];

    $statut = isset($_POST["statut"]) ? "Disponible" : "Indisponible";

    // Récupération de l'image
    $image = "";

    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {

        $dossier = "images/";

        if (!is_dir($dossier)) {
            mkdir($dossier, 0777, true);
        }

        $extension = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
        $nomImage = uniqid() . "." . $extension;

        $cheminImage = $dossier . $nomImage;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $cheminImage)) {
            $image = $cheminImage;
        }
    }

    // Enregistrement du produit
    $_SESSION["produits"][] = [
        "nom" => $nom,
        "categorie" => $categorie,
        "prix" => $prix,
        "stock" => $stock,
        "description" => $description,
        "statut" => $statut,
        "image" => $image
    ];

    header("Location: Dad.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Ajout</title>
</head>

<body class="bg-[#080D17]">

<h3 class="font-['Playfair_Display'] text-white ml-50">Ajouter un produit</h3>

<p class="font-['Playfair_Display'] text-white ml-50">
    Remplissez le formulaire pour ajouter un nouveau produit
</p>

<section class="w-[80%] h-[420px] bg-white mx-auto flex gap-5 p-5 rounded mt-5">

<form action="" method="POST" enctype="multipart/form-data" class="flex gap-5 w-full">

    <!-- Partie gauche : Couleurs -->
    <section class="w-[40%] flex gap-4 mt-5">

        <div class="w-full h-[170px] bg-[#0D1225]">
            <img src="panier.jpg" alt="photo">
        </div>

        <!-- Zone de téléchargement -->
        <div class="w-full h-[250px] border border-dashed border-[#454B75] rounded-xl bg-[#111630] flex flex-col items-center justify-center gap-2">

            <svg xmlns="http://www.w3.org/2000/svg"
                width="38" height="38" viewBox="0 0 24 24"
                fill="none" stroke="white" stroke-width="1.5"
                stroke-linecap="round" stroke-linejoin="round">

                <rect x="3" y="3" width="18" height="18" rx="2"/>
                <circle cx="8.5" cy="8.5" r="1.5"/>
                <path d="m21 15-5-5L5 21"/>

            </svg>

            <p class="text-white text-sm font-medium">Choisir une image</p>

            <p class="text-gray-400 text-xs">ou glisser-déposer ici</p>

            <label for="image" class="bg-[#6035F5] hover:bg-[#704AFF] text-white text-xs px-5 py-2 rounded-lg cursor-pointer">
                Parcourir les fichiers
            </label>

            <input
                type="file"
                id="image"
                name="image"
                accept="image/*"
                class="hidden"
            >

        </div>

    </section>

    <!-- Partie droite : Formulaire -->

    <div class="flex-1">

        <div class="grid grid-cols-2 gap-x-4 gap-y-3">

            <!-- Nom du produit -->
            <div class="flex flex-col gap-2">

                <label for="nom" class="font-['Playfair_Display']">
                    Nom du produit <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    id="nom"
                    name="nom"
                    placeholder="Ex : Ordinateur Portable HP"
                    required
                    class="w-full h-[40px] border border-[#252B45] rounded-lg px-3 bg-[#0D1225] text-white text-sm outline-none">

            </div>

            <!-- Catégorie -->
            <div class="flex flex-col gap-2">

                <label for="categorie" class="font-['Playfair_Display']">
                    Catégorie <span class="text-red-500">*</span>
                </label>

                <select
                    id="categorie"
                    name="categorie"
                    required
                    class="w-full h-[40px] border border-[#252B45] rounded-lg px-3 bg-[#0D1225] text-white text-sm outline-none">

                    <option value="">Sélectionner une catégorie</option>

                    <?php foreach ($categories as $cat) : ?>

                        <option value="<?= htmlspecialchars($cat["categorie"]) ?>">
                            <?= htmlspecialchars($cat["categorie"]) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <!-- Prix -->
            <div class="flex flex-col gap-2">

                <label for="prix" class="font-['Playfair_Display']">
                    Prix (FCFA) <span class="text-red-500">*</span>
                </label>

                <input
                    type="number"
                    id="prix"
                    name="prix"
                    placeholder="Ex : 450000"
                    required
                    class="w-full h-[40px] border border-[#252B45] rounded-lg px-3 bg-[#0D1225] text-white text-sm outline-none">

            </div>

            <!-- Stock -->
            <div class="flex flex-col gap-2">

                <label for="stock" class="font-['Playfair_Display']">
                    Stock <span class="text-red-500">*</span>
                </label>

                <input
                    type="number"
                    id="stock"
                    name="stock"
                    placeholder="Ex : 15"
                    required
                    class="w-full h-[40px] border border-[#252B45] rounded-lg px-3 bg-[#0D1225] text-white text-sm outline-none">

            </div>

        </div>

        <!-- Description -->
        <div class="flex flex-col gap-2 mt-3">

            <label for="description" class="font-['Playfair_Display']">
                Description
            </label>

            <textarea
                id="description"
                name="description"
                placeholder="Décrivez brièvement votre produit..."
                class="w-full h-[65px] border border-[#252B45] rounded-lg px-3 py-2 bg-[#0D1225] text-white text-sm outline-none resize-y"
            ></textarea>

        </div>

        <!-- Statut -->
        <div class="flex items-center gap-3 mt-3">

            <label for="statut" class="font-['Playfair_Display']">
                Statut
            </label>

            <label class="flex items-center gap-2 cursor-pointer">

                <input
                    type="checkbox"
                    id="statut"
                    name="statut"
                    value="disponible"
                    checked
                    class="sr-only peer">

                <span class="w-[28px] h-[15px] bg-gray-500 rounded-full relative
                    after:content-[''] after:absolute after:w-[11px] after:h-[11px]
                    after:bg-white after:rounded-full after:top-[2px] after:left-[2px]
                    after:transition-all peer-checked:bg-emerald-500
                    peer-checked:after:translate-x-[13px]">
                </span>

                <span class="text-sm font-['Playfair_Display']">Disponible</span>

            </label>

        </div>

        <!-- Boutons -->
        <div class="flex items-center gap-4 mt-5">

            <button type="submit"
                class="bg-[#6035F5] text-white px-6 py-3 rounded-lg hover:bg-[#704AFF]">

                Enregistrer le produit

            </button>

            <button type="reset"
                class="flex items-center gap-2 border border-[#252B45] px-6 py-3 rounded-lg">

                <svg xmlns="http://www.w3.org/2000/svg"
                    width="2em" height="2em"
                    viewBox="0 0 24 24">

                    <path d="M0 0h24v24H0z" fill="none" />

                    <path fill="#404040" d="M19.07 4.93a9.9 9.9 0 0 0-3.18-2.14a10.12 10.12 0 0 0-7.79 0c-1.19.5-2.26 1.23-3.18 2.14S3.28 6.92 2.78 8.11A9.95 9.95 0 0 0 1.99 12h2c0-1.08.21-2.13.63-3.11c.4-.95.98-1.81 1.72-2.54c.73-.74 1.59-1.31 2.54-1.71c1.97-.83 4.26-.83 6.23 0c.95.4 1.81.98 2.54 1.72c.17.17.33.34.48.52L16 9.01h6V3l-2.45 2.45c-.15-.18-.31-.36-.48-.52m.3 10.18c-.4.95-.98 1.81-1.72 2.54c-.73.74-1.59 1.31-2.54 1.71c-1.97.83-4.26.83-6.23 0c-.95-.4-1.81-.98-2.54-1.72c-.17-.17-.33-.34-.48-.52l2.13-2.13H2v6l2.45-2.45c.15.18.31.36.48.52c.92.92 1.99 1.64 3.18 2.14c1.23.52 2.54.79 3.89.79s2.66-.26 3.89-.79c1.19-.5 2.26-1.23 3.18-2.14s1.64-1.99 2.14-3.18c.52-1.23.79-2.54.79-3.89h-2c0 1.08-.21 2.13-.63 3.11Z" />

                </svg>

                Réinitialiser

            </button>

        </div>

    </div>

</form>

</section>

</body>
</html>