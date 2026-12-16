<?php
session_start();

$produits = $_SESSION["produits"] ?? [];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>MOM</title>
</head>

<body class="bg-[#F3E9DC]">
    

    <section class="w-[98%] min-h-[50px] bg-[#0F4C5C] mx-auto flex items-center justify-between px-5 py-2 text-[#F3E9DC] rounded">
        <h3 class="font-bold font-['playfair-display'] ">Boutique</h3>
        <section class="flex gap-2 text-sm font-medium">
            <a href="catégoire.php" class="px-4 py-2 rounded-full bg-[#F3E9DC] text-[#0F4C5C] font-['playfair-display']"> + Ajout catégorie </a>
            <a href="ajout.php" class="px-4 py-2 rounded-full bg-[#F2A541] text-[#1B1F23] font-['playfair-display']"> + Ajout Produit</a>
        </section>
    </section>

    <!-- Le texte et les trois icones -->

    <section class="flex items-center justify-between px-5 py-2">
        <div>
            <h3 class="text-lg font-bold font-['Playfair_Display'] text-3xl">Boutique</h3>
            <p class="text-lg font-bold font-['Playfair_Display'] text-3xl">4 produits en catalogue</p>
        </div>

        <!-- les trois buttons -->
        <section class="flex items-center gap-2 mt-2">
            <form action="" method="GET">
                <div class="w-[200px] h-[40px] border border-[#0F4C5C] rounded-full px-4">
                    <input
                        type="text"
                        name="rechercher"
                        placeholder="Rechercher un produit"
                        class="w-full h-full outline-none">
                </div>
            </form>

            <a href="" class="px-4 py-2 rounded-full bg-[#F2A541] text-[#0F4C5C] font-['Playfair_Display']">Toutes les catégories</a>
            <a href="" class="px-4 py-2 rounded-full bg-[#F2A541] text-[#0F4C5C] font-['Playfair_Display']">Filtrer</a>
        </section>
    </section>
    
    <!-- les trois cards qui montant la totalite des produits -->
<section class="flex items-center justify-between px-5 py-2 gap-2">
    <div class="w-[26%] h-[70px] bg-[#E8F0FE] rounded flex gap-6  ">
        <div class="w-[40px] h-[40px] bg-[#2563EB] rounded-full ml-2 mt-2 flex justify-center items-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="2em" height="2em" viewBox="0 0 24 24">
  <path d="M0 0h24v24H0z" fill="none" />
  <path fill="#fff" d="m13 12.6l6-3.4V13c.7 0 1.4.1 2 .4V7.5c0-.4-.2-.7-.5-.9l-7.9-4.4c-.2-.1-.4-.2-.6-.2s-.4.1-.6.2L3.5 6.6c-.3.2-.5.5-.5.9v9c0 .4.2.7.5.9l7.9 4.4c.2.1.4.2.6.2s.4-.1.6-.2l.9-.5c-.3-.6-.4-1.3-.5-2M12 4.2l6 3.3l-2 1.1l-5.9-3.4zm-1 15.1l-6-3.4V9.2l6 3.4zm1-8.5L6 7.5l2-1.2l6 3.5zM23 18v2h-8v-2z" />
</svg>
        </div>
        <!-- parent -->
         <section>
            <h3 class="font-['displayfair-display'] font-bold mt-2">4</h3>
            <p class="font-['displayfair-display'] ">Total produits</p>
         </section>
    </div>
    <div class="w-[26%] h-[70px] bg-[#DDF7EC] rounded flex gap-6 ">
        <div class="w-[40px] h-[40px] bg-[#10B981] rounded-full ml-2 mt-2 flex justify-center items-center ">
            <svg xmlns="http://www.w3.org/2000/svg" width="2em" height="2em" viewBox="0 0 24 24">
  <path d="M0 0h24v24H0z" fill="none" />
  <path fill="#fff" fill-rule="evenodd" d="M18.03 7.97a.75.75 0 0 1 0 1.06l-7 7a.75.75 0 0 1-1.06 0l-4-4a.75.75 0 1 1 1.06-1.06l3.47 3.47l6.47-6.47a.75.75 0 0 1 1.06 0" clip-rule="evenodd" />
</svg>
        </div>
         <!-- parent -->
         <section>
            <h3 class="font-['displayfair-display'] font-bold mt-2">3</h3>
            <p class="font-['displayfair-display'] ">Disponibles</p>
         </section>
    </div>
    <div class="w-[26%] h-[70px] bg-[#FCE4EC] rounded flex gap-6 ">
        <div class="w-[40px] h-[40px] bg-[#F43F5E] rounded-full ml-2 mt-2 flex justify-center items-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="2em" height="2em" viewBox="0 0 24 24">
  <path d="M0 0h24v24H0z" fill="none" />
  <path fill="none" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m16 16l-4-4m0 0L8 8m4 4l4-4m-4 4l-4 4" />
</svg>
        </div>
         <!-- parent -->
         <section>
            <h3 class="font-['displayfair-display'] font-bold mt-2">1</h3>
            <p class="font-['displayfair-display'] ">indisponible</p>
         </section>
    </div>
    <div class="w-[26%] h-[70px] bg-[#EFE7FF] rounded flex gap-6  ">
        <div class="w-[40px] h-[40px] bg-[#7C3AED] rounded-full ml-2 mt-2 flex justify-center items-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="2em" height="2em" viewBox="0 0 16 16">
  <path d="M0 0h16v16H0z" fill="none" />
  <path fill="#fff" d="M11.356 4.66a.774.774 0 0 1-1.089 0a.76.76 0 0 1 0-1.081a.774.774 0 0 1 1.09 0c.3.299.3.783 0 1.081m-8.82 4.5a1.99 1.99 0 0 1 0-2.83L7.294 1.6a2.02 2.02 0 0 1 1.415-.586L11.974 1a2.007 2.007 0 0 1 2.022 2.015l-.025 3.373a2 2 0 0 1-.59 1.4l-4.689 4.66a2.02 2.02 0 0 1-2.847 0zm.711-2.123a.996.996 0 0 0 0 1.415l3.31 3.29c.393.39 1.03.39 1.424 0L12.67 7.08a1 1 0 0 0 .295-.7l.024-3.373A1.004 1.004 0 0 0 11.98 2l-3.265.014a1 1 0 0 0-.707.293zM1.997 9.75a2 2 0 0 0 .46 2.115l1.964 1.964a4 4 0 0 0 5.657 0l3.482-3.482a1.5 1.5 0 0 0 .44-1.06v-.78l-3.922 3.922q-.102.104-.211.197l-.496.496a3 3 0 0 1-4.243 0l-.498-.499a4 4 0 0 1-.208-.194l-1.965-1.964a2 2 0 0 1-.46-.715" />
</svg>



        </div>
         <!-- parent -->
         <section>
            <h3 class="font-['displayfair-display'] font-bold mt-2">3</h3>
            <p class="font-['displayfair-display'] ">Catégories</p>
         </section>
    </div>
</section>

    <!-- les titres -->

    <div class="w-[98%] h-[50px] bg-[#0F4C5C] rounded mx-auto grid grid-cols-[80px_2fr_1fr_1.2fr_0.6fr_1fr_1fr] items-center mt-1">

        <h3 class="text-white font-['playfair_Display'] text-center">Image</h3>
        <h3 class="text-white font-['playfair_Display'] text-center">Nom du produit</h3>
        <h3 class="text-white font-['playfair_Display'] text-center">Catégories</h3>
        <h3 class="text-white font-['playfair_Display'] text-center">Prix</h3>
        <h3 class="text-white font-['playfair_Display'] text-center">Stock</h3>
        <h3 class="text-white font-['playfair_Display'] text-center">Statut</h3>
        <h3 class="text-white font-['playfair_Display'] text-center">Action</h3>

    </div>

    <!-- les produits en bas -->

    <section class="w-[98%] mx-auto grid grid-cols-[80px_2fr_1fr_1.2fr_0.6fr_1fr_1fr] items-center py-3 border-b border-[#124F5E]/20">

        <div class="w-[80px] h-[80px] bg-[#0F4C5C] rounded overflow-hidden">
            <img src="ordi.jpg" alt="photo" class="w-full h-full object-cover rounded">
        </div>

        <h3 class="font-['playfair_display'] text-center">Ordinateur portable HP</h3>

        <div class="flex justify-center">
            <button type="button" class="px-2 py-1 rounded-full bg-[#F2A541] text-[#EDE9FE] font-['playfair_display'] text-xs">Informatique</button>
        </div>

        <h3 class="font-['playfair_display'] text-center">200 000 FCFA</h3>
        <h3 class="font-['playfair_display'] text-center">15</h3>

        <div class="flex justify-center">
            <button class="px-2 py-1 rounded-full bg-[#F2A541] text-[#0F4C5C] font-['playfair_display'] text-xs">En stock</button>
        </div>

        <div class="flex justify-center gap-2">

            <div class="w-[30px] h-[30px] bg-[#0875E1] rounded">
                <svg xmlns="http://www.w3.org/2000/svg" width="1,5em" height="1,5em" viewBox="0 0 24 24">
                    <path d="M0 0h24v24H0z" fill="none" />
                    <g fill="none" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                        <path d="M21.257 10.962c.474.62.474 1.457 0 2.076C19.764 14.987 16.182 19 12 19s-7.764-4.013-9.257-5.962a1.69 1.69 0 0 1 0-2.076C4.236 9.013 7.818 5 12 5s7.764 4.013 9.257 5.962" />
                        <circle cx="12" cy="12" r="3" />
                    </g>
                </svg>
            </div>

            <div class="w-[30px] h-[30px] bg-[#7028E8] rounded">
                <svg xmlns="http://www.w3.org/2000/svg" width="1,5em" height="1,5em" viewBox="0 0 32 32">
                    <path d="M0 0h32v32H0z" fill="none" />
                    <path fill="none" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m30 7l-5-5L5 22l-2 7l7-2Zm-9-1l5 5ZM5 22l5 5Z" />
                </svg>
            </div>

            <div class="w-[30px] h-[30px] bg-[#E91E3A] rounded">
                <svg xmlns="http://www.w3.org/2000/svg" width="1,5em" height="1,5em" viewBox="0 0 24 24">
                    <path d="M0 0h24v24H0z" fill="none" />
                    <path fill="#fff" d="M21 6h-5V4.33A2.42 2.42 0 0 0 13.5 2h-3A2.42 2.42 0 0 0 8 4.33V6H3a1 1 0 0 0 0 2h1v11a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V8h1a1 1 0 0 0 0-2M10 16a1 1 0 0 1-2 0v-4a1 1 0 0 1 2 0Zm0-11.67c0-.16.21-.33.5-.33h3c.29 0 .5.17.5.33V6h-4ZM16 16a1 1 0 0 1-2 0v-4a1 1 0 0 1 2 0Z" />
                </svg>
            </div>

        </div>
    </section>

    <!-- les produits en bas deux -->

    <section class="w-[98%] mx-auto grid grid-cols-[80px_2fr_1fr_1.2fr_0.6fr_1fr_1fr] items-center py-3 border-b border-[#124F5E]/20">

        <div class="w-[80px] h-[80px] bg-[#0F4C5C] rounded">
            <img src="Casque.jpg" alt="photo" class="w-full h-full object-cover rounded">
        </div>

        <h3 class="font-['playfair_display'] text-center">Casque Bluetooth</h3>

        <div class="flex justify-center">
            <button type="button" class="px-2 py-1 rounded-full bg-[#6D28D9] text-[#EDE9FE] font-['playfair_display'] text-xs">Audio</button>
        </div>

        <h3 class="font-['Times_New_Roman'] text-center">100 000 FCFA</h3>
        <h3 class="font-['Times_New_Roman'] text-center">50</h3>

        <div class="flex justify-center">
            <button class="px-2 py-1 rounded-full bg-[#F2A541] text-[#0F4C5C] font-['playfair_display'] text-xs">En stock</button>
        </div>

        <div class="flex justify-center gap-2">

            <div class="w-[30px] h-[30px] bg-[#0875E1] rounded">
                <svg xmlns="http://www.w3.org/2000/svg" width="1,5em" height="1,5em" viewBox="0 0 24 24">
                    <path d="M0 0h24v24H0z" fill="none" />
                    <g fill="none" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                        <path d="M21.257 10.962c.474.62.474 1.457 0 2.076C19.764 14.987 16.182 19 12 19s-7.764-4.013-9.257-5.962a1.69 1.69 0 0 1 0-2.076C4.236 9.013 7.818 5 12 5s7.764 4.013 9.257 5.962" />
                        <circle cx="12" cy="12" r="3" />
                    </g>
                </svg>
            </div>

            <div class="w-[30px] h-[30px] bg-[#7028E8] rounded">
                <svg xmlns="http://www.w3.org/2000/svg" width="1,5em" height="1,5em" viewBox="0 0 32 32">
                    <path d="M0 0h32v32H0z" fill="none" />
                    <path fill="none" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m30 7l-5-5L5 22l-2 7l7-2Zm-9-1l5 5ZM5 22l5 5Z" />
                </svg>
            </div>

            <div class="w-[30px] h-[30px] bg-[#E91E3A] rounded">
                <svg xmlns="http://www.w3.org/2000/svg" width="1,5em" height="1,5em" viewBox="0 0 24 24">
                    <path d="M0 0h24v24H0z" fill="none" />
                    <path fill="#fff" d="M21 6h-5V4.33A2.42 2.42 0 0 0 13.5 2h-3A2.42 2.42 0 0 0 8 4.33V6H3a1 1 0 0 0 0 2h1v11a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V8h1a1 1 0 0 0 0-2M10 16a1 1 0 0 1-2 0v-4a1 1 0 0 1 2 0Zm0-11.67c0-.16.21-.33.5-.33h3c.29 0 .5.17.5.33V6h-4ZM16 16a1 1 0 0 1-2 0v-4a1 1 0 0 1 2 0Z" />
                </svg>
            </div>

        </div>
    </section>

    <!-- les produits trois en bas -->

    <section class="w-[98%] mx-auto grid grid-cols-[80px_2fr_1fr_1.2fr_0.6fr_1fr_1fr] items-center py-3 border-b border-[#124F5E]/20">

        <div class="w-[80px] h-[80px] bg-[#0F4C5C] rounded">
            <img src="Telephone.jpg" alt="photo" class="w-full h-full object-cover rounded">
        </div>

        <h3 class="font-['playfair_display'] text-center">Smarthphone Samsung</h3>

        <div class="flex justify-center">
            <button type="button" class="px-2 py-1 rounded-full bg-[#09974E] text-[#EDE9FE] font-['playfair_display'] text-xs">Téléphone</button>
        </div>

        <h3 class="font-['Times_New_Roman'] text-center">150 000 FCFA</h3>
        <h3 class="font-['Times_New_Roman'] text-center">20</h3>

        <div class="flex justify-center">
            <button class="px-2 py-1 rounded-full bg-[#F2A541] text-[#0F4C5C] font-['playfair_display'] text-xs">En stock</button>
        </div>

        <div class="flex justify-center gap-2">

            <div class="w-[30px] h-[30px] bg-[#0875E1] rounded">
                <svg xmlns="http://www.w3.org/2000/svg" width="1,5em" height="1,5em" viewBox="0 0 24 24">
                    <path d="M0 0h24v24H0z" fill="none" />
                    <g fill="none" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                        <path d="M21.257 10.962c.474.62.474 1.457 0 2.076C19.764 14.987 16.182 19 12 19s-7.764-4.013-9.257-5.962a1.69 1.69 0 0 1 0-2.076C4.236 9.013 7.818 5 12 5s7.764 4.013 9.257 5.962" />
                        <circle cx="12" cy="12" r="3" />
                    </g>
                </svg>
            </div>

            <div class="w-[30px] h-[30px] bg-[#7028E8] rounded">
                <svg xmlns="http://www.w3.org/2000/svg" width="1,5em" height="1,5em" viewBox="0 0 32 32">
                    <path d="M0 0h32v32H0z" fill="none" />
                    <path fill="none" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m30 7l-5-5L5 22l-2 7l7-2Zm-9-1l5 5ZM5 22l5 5Z" />
                </svg>
            </div>

            <div class="w-[30px] h-[30px] bg-[#E91E3A] rounded">
                <svg xmlns="http://www.w3.org/2000/svg" width="1,5em" height="1,5em" viewBox="0 0 24 24">
                    <path d="M0 0h24v24H0z" fill="none" />
                    <path fill="#fff" d="M21 6h-5V4.33A2.42 2.42 0 0 0 13.5 2h-3A2.42 2.42 0 0 0 8 4.33V6H3a1 1 0 0 0 0 2h1v11a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V8h1a1 1 0 0 0 0-2M10 16a1 1 0 0 1-2 0v-4a1 1 0 0 1 2 0Zm0-11.67c0-.16.21-.33.5-.33h3c.29 0 .5.17.5.33V6h-4ZM16 16a1 1 0 0 1-2 0v-4a1 1 0 0 1 2 0Z" />
                </svg>
            </div>

        </div>
    </section>

    <!-- les produits quatre en bas -->

    <section class="w-[98%] mx-auto grid grid-cols-[80px_2fr_1fr_1.2fr_0.6fr_1fr_1fr] items-center py-3 border-b border-[#124F5E]/20">

        <div class="w-[80px] h-[80px] bg-[#0F4C5C] rounded">
            <img src="Basket.jpg" alt="photo" class="w-full h-full object-cover rounded">
        </div>

        <h3 class="font-['playfair_display'] text-center">Baskets Nike</h3>

        <div class="flex justify-center">
            <button type="button" class="px-2 py-1 rounded-full bg-[#EF700D] text-[#EDE9FE] font-['playfair_display'] text-xs">Mode</button>
        </div>

        <h3 class="font-['Times_New_Roman'] text-center">15 000 FCFA</h3>
        <h3 class="font-['Times_New_Roman'] text-center">30</h3>

        <div class="flex justify-center">
            <button class="px-2 py-1 rounded-full bg-[#F2A541] text-[#0F4C5C] font-['playfair_display'] text-xs">En stock</button>
        </div>

        <div class="flex justify-center gap-2">

            <div class="w-[30px] h-[30px] bg-[#0875E1] rounded">
                <svg xmlns="http://www.w3.org/2000/svg" width="1,5em" height="1,5em" viewBox="0 0 24 24">
                    <path d="M0 0h24v24H0z" fill="none" />
                    <g fill="none" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                        <path d="M21.257 10.962c.474.62.474 1.457 0 2.076C19.764 14.987 16.182 19 12 19s-7.764-4.013-9.257-5.962a1.69 1.69 0 0 1 0-2.076C4.236 9.013 7.818 5 12 5s7.764 4.013 9.257 5.962" />
                        <circle cx="12" cy="12" r="3" />
                    </g>
                </svg>
            </div>

            <div class="w-[30px] h-[30px] bg-[#7028E8] rounded">
                <svg xmlns="http://www.w3.org/2000/svg" width="1,5em" height="1,5em" viewBox="0 0 32 32">
                    <path d="M0 0h32v32H0z" fill="none" />
                    <path fill="none" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m30 7l-5-5L5 22l-2 7l7-2Zm-9-1l5 5ZM5 22l5 5Z" />
                </svg>
            </div>

            <div class="w-[30px] h-[30px] bg-[#E91E3A] rounded">
                <svg xmlns="http://www.w3.org/2000/svg" width="1,5em" height="1,5em" viewBox="0 0 24 24">
                    <path d="M0 0h24v24H0z" fill="none" />
                    <path fill="#fff" d="M21 6h-5V4.33A2.42 2.42 0 0 0 13.5 2h-3A2.42 2.42 0 0 0 8 4.33V6H3a1 1 0 0 0 0 2h1v11a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V8h1a1 1 0 0 0 0-2M10 16a1 1 0 0 1-2 0v-4a1 1 0 0 1 2 0Zm0-11.67c0-.16.21-.33.5-.33h3c.29 0 .5.17.5.33V6h-4ZM16 16a1 1 0 0 1-2 0v-4a1 1 0 0 1 2 0Z" />
                </svg>
            </div>

        </div>
    </section>


    <!-- AFFICHAGE DES PRODUITS AJOUTÉS AVEC PHP -->

    <?php foreach ($produits as $produit): ?>

        <section class="w-[98%] mx-auto grid grid-cols-[80px_2fr_1fr_1.2fr_0.6fr_1fr_1fr] items-center py-3 border-b border-[#124F5E]/20">

            <div class="w-[80px] h-[80px] bg-[#0F4C5C] rounded overflow-hidden">
                <img src="<?= htmlspecialchars($produit['image'] ?? '') ?>" alt="photo" class="w-full h-full object-cover rounded">
            </div>

            <h3 class="font-['playfair_display'] text-center">
                <?= htmlspecialchars($produit['nom'] ?? '') ?>
            </h3>

            <div class="flex justify-center">
                <button type="button" class="px-2 py-1 rounded-full bg-[#F2A541] text-[#EDE9FE] font-['playfair_display'] text-xs">
                    <?= htmlspecialchars($produit['categorie'] ?? '') ?>
                </button>
            </div>

            <h3 class="font-['playfair_display'] text-center">
                <?= htmlspecialchars($produit['prix'] ?? '') ?> FCFA
            </h3>

            <h3 class="font-['playfair_display'] text-center">
                <?= htmlspecialchars($produit['stock'] ?? '') ?>
            </h3>

            <div class="flex justify-center">
                <button class="px-2 py-1 rounded-full bg-[#F2A541] text-[#0F4C5C] font-['playfair_display'] text-xs">
                    <?= htmlspecialchars($produit['statut'] ?? '') ?>
                </button>
            </div>

            <div class="flex justify-center gap-2">

                <div class="w-[30px] h-[30px] bg-[#0875E1] rounded">
                    <svg xmlns="http://www.w3.org/2000/svg" width="1,5em" height="1,5em" viewBox="0 0 24 24">
                        <path d="M0 0h24v24H0z" fill="none" />
                        <g fill="none" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                            <path d="M21.257 10.962c.474.62.474 1.457 0 2.076C19.764 14.987 16.182 19 12 19s-7.764-4.013-9.257-5.962a1.69 1.69 0 0 1 0-2.076C4.236 9.013 7.818 5 12 5s7.764 4.013 9.257 5.962" />
                            <circle cx="12" cy="12" r="3" />
                        </g>
                    </svg>
                </div>

                <div class="w-[30px] h-[30px] bg-[#7028E8] rounded">
                    <svg xmlns="http://www.w3.org/2000/svg" width="1,5em" height="1,5em" viewBox="0 0 32 32">
                        <path d="M0 0h32v32H0z" fill="none" />
                        <path fill="none" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m30 7l-5-5L5 22l-2 7l7-2Zm-9-1l5 5ZM5 22l5 5Z" />
                    </svg>
                </div>

                <div class="w-[30px] h-[30px] bg-[#E91E3A] rounded">
                    <svg xmlns="http://www.w3.org/2000/svg" width="1,5em" height="1,5em" viewBox="0 0 24 24">
                        <path d="M0 0h24v24H0z" fill="none" />
                        <path fill="#fff" d="M21 6h-5V4.33A2.42 2.42 0 0 0 13.5 2h-3A2.42 2.42 0 0 0 8 4.33V6H3a1 1 0 0 0 0 2h1v11a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V8h1a1 1 0 0 0 0-2M10 16a1 1 0 0 1-2 0v-4a1 1 0 0 1 2 0Zm0-11.67c0-.16.21-.33.5-.33h3c.29 0 .5.17.5.33V6h-4ZM16 16a1 1 0 0 1-2 0v-4a1 1 0 0 1 2 0Z" />
                    </svg>
                </div>

            </div>

        </section>

    <?php endforeach; ?>

</body>

</html>