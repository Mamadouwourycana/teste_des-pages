<?php
$mat = [
    [1, 2, 3],
    [4, 5, 6],
    [7, 8, 9]
];
$lignes = 3;
$sommeprin = 0;
$sommesec = 0;
// Diagonale principale (rouge)
for ($i = 0; $i < $lignes; $i++) {
    $sommeprin = $sommeprin + $mat[$i][$i];
}
echo "<\n>La somme de la diagonale principale est : " . $sommeprin;
echo "\n";
// Diagonale secondaire (bleu)
for ($i = 0; $i < $lignes; $i++) {
    $sommesec = $sommesec + $mat[$i][$lignes - 1 - $i];
}
echo "\n>La somme de la diagonale secondaire est : " . $sommesec;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>diagonale</title>
</head>
<body>
    for
</body>
</html>