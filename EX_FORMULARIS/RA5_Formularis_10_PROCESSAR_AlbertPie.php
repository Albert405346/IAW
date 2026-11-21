
<?php

$nom = ""; // Rebem les dades del formulari.
$edat = "";
$mail = "";
$assumpte = "";
$missatge = "";

$errors = []; // Inicialitzem un llista buida a la que guardarem el errors.

if ($_SERVER["REQUEST_METHOD"] == "POST") { // Comprovem que s'ha rebut el formulari i el mètode és POST.
    $nom = $_POST["nom"] ?? ""; // Recuperem els valors.
    $edat = $_POST["edat"] ?? "";
    $mail = $_POST["mail"] ?? "";
    $assumpte = $_POST["assumpte"] ?? "";
    $missatge = $_POST["missatge"] ?? "";

    if (empty(trim($nom))) { // Posteriorment, comprovem que cap està buit.
        $errors[] = "El nom és requereix com a dada per a completar el formulari.";
    } 

    if (empty(trim($edat))) {
        $errors[] = "L'edat és requereix com a dada per a completar el formulari.";
    }

    if (empty(trim($mail))) {
        $errors[] = "L'adreça de correu electrònic és requereix com a dada per a completar el formulari.";
    }

    if (empty(trim($assumpte))) {
        $errors[] = "L'assumpte és requereix com a dada per a completar el formulari.";
    }

    if (empty(trim($missatge))) {
        $errors[] = "El missatge és requereix com a dada per a completar el formulari.";
    }

    if (count($errors) == 0) { // Si no es troba cap error, mostrem els resultats.
        echo "<h2>Confirmació: el formulari s'ha enviat i validat correctament.</h2>";
        echo "El teu nom: " . htmlspecialchars($nom) . "<br>";
        echo "La teva edat: " . htmlspecialchars($edat) . "<br>";
        echo "La teva adreça de corre electrònic: " . htmlspecialchars($mail) . "<br>";
        echo "El teu assumpte: " . htmlspecialchars($assumpte) . "<br>";
        echo "El teu missatge: " . htmlspecialchars($missatge) . "<br>";
    }

}

foreach ($errors as $error) { // Si es trobem errors, els mostrem en vermell.
        echo "<p style='color:red'>" . $error . "</p>";
    }

if (filter_var($mail, FILTER_VALIDATE_EMAIL)) { // Comprovem la validessa de l'adreça de correu electrònic introduida.
    echo "El correu electrònic és vàlid: " . $mail;
} else {
    echo "<p style= 'color:red'>" . "El correu electrònic no és vàlid. Introdueix una adreça amb el format correcte." . "</p>";
}

?>
