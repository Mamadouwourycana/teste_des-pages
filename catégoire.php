<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $categorie = trim($_POST["categorie"]);
    $description = trim($_POST["description"]);

    if (!empty($categorie)) {
        $_SESSION["categories"][] = [
            "categorie" => $categorie,
            "description" => $description
        ];
    }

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
    <title>Mom</title>
</head>

<body>

    <section class="w-[30%] h-[300px] bg-[#01452F] mx-auto mt-5 rounded">

        <h3 class="font-['Playfair_Display'] font-bold text-[#FCC005] flex justify-center items-center">
            Ajouter une catégorie
        </h3>

        <p class="font-['Playfair_Display'] text-[#FCC005] flex justify-center items-center">
            Créez une nouvelle catégorie
        </p>

        <!-- les formulaires -->
        <section>

            <form action="" method="POST">

                <label for="categorie" class="text-[#FCC005] ml-5">
                    Nom de la catégorie <span class="text-red-500">*</span>
                </label>

                <div class="w-[70%] h-[30px] border border-gray-300 ml-5 rounded-lg">
                    <input
                        type="text"
                        id="categorie"
                        name="categorie"
                        required
                        class="w-full h-full outline-none ml-2"
                        placeholder="Ex : Informatique">
                </div>

                <label for="description" class="text-[#FCC005] ml-5 mt-2">
                    Description
                </label>

                <div class="w-[70%] h-[40px] border border-gray-300 ml-5 rounded-lg mt-2">
                    <input
                        type="text"
                        id="description"
                        name="description"
                        class="w-full h-full outline-none ml-2"
                        placeholder="Ex : Informatique">
                </div>

                <!-- les deux buttons -->
                <div class="flex items-center gap-4 mt-15 ml-25">

                    <a href="Dad.php" class="px-5 py-2 border border-gray-300 rounded-lg text-gray-600">
                        Annuler
                    </a>

                    <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg">
                        + Ajouter la catégorie
                    </button>

                </div>

            </form>

        </section>

    </section>

</body>

</html>