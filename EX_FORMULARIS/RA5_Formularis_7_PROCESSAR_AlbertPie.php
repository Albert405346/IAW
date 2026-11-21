
<?php
$nom = $_POST["nom"];
$edat = $_POST["edat"];
$mail = $_POST["mail"];
$sexe = $_POST["sexe"]; // Per a rebre el valor d'un botó radio, utilitzem el mateix mecanisme.

echo "Benvingut!, " . $nom . "<br>";
echo "La teva edat és: " . $edat . "<br>";
echo "El teu mail és: " . $mail . "<br>";
echo "El teu sexe és: " . $sexe;
?>
