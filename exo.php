<?php
function age (int $age) : void {
    $age = (int) readline("Veuillez entre l'age");
if ($age >= 18) {
    echo "Vous êtes majeur";
} else {
    echo "vous êtes mineur";
}

}

?>
