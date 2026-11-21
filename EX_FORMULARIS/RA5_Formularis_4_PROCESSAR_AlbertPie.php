
<?php
$nom = $_POST["nom"];
$edat = $_POST["edat"];
$mail = $_POST["mail"];

echo "Benvingut!, " . $nom . "<br>";
echo "La teva edat és: " . $edat . "<br>";
echo "El teu mail és: " . $mail . "<br>";

/* Amb el següent condicional i la funció '(filter_var($mail, FILTER_VALIDATE_EMAIL))', comprovem si l'adreça és correcta:
/ Depén de si ho és  o no, mostrem amb el resultat després de l'enviament els següent missatges.
*/ 

if (filter_var($mail, FILTER_VALIDATE_EMAIL)) {
    echo "El correu electrònic és vàlid: " . $mail;
} else {
    echo "Error: El correu electrònic no és vàlid.";
}

?>
