
<?php

$nom = "";
$edat = "";
$mail = "";
$errors = [];

// Comprovem si el formulari s'ha enviat correctament.
if ($_SERVER["REQUEST_METHOD"] == "POST") {
// Si sí, recuperem les dades i comprovem que no hi ha errors.
    $nom = $_POST["nom"] ?? "";
    $edat = $_POST["edat"] ?? "";
    $mail = $_POST["mail"] ?? "";
// Els errors són: camps buits.
// 'empty' comprova si la variable existeix o si té un valor NULL.
// 'trim' elimina els espais en blanc. Si hi han errors, s'afegeixen a la llista vuida.
    if (empty(trim($nom))) {
        $errors[] = "El nom és obligatori";
    }

    if (empty(trim($edat))) {
        $errors[] = "L'edat és obligatòria";
    }

    if (empty(trim($mail))) {
        $errors[] = "El mail és obligatori";
    }
// Si el compte ha donat com a resultat un total de 0 errors, mostrem les dades.
    if (count($errors) == 0) {
        echo "Benvingut/da, " . htmlspecialchars($nom) . "<br>";
        echo "La teva edat és: " . htmlspecialchars($edat) . "<br>";
        echo "El teu mail és: " . htmlspecialchars($mail) . "<br>";
    }
}

// Recorrem cada un dels errors, i si sí que hi han, el mostrem amb vermell.
foreach ($errors as $error) {
    echo "<p style='color:red'>" . $error . "</p>";
}

?>
