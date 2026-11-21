
<?php
$nom = $_POST["nom"];
$edat = $_POST["edat"];
$mail = $_POST["mail"];
$ciutat = $_POST["ciutat"]; // Per a rebre el valor d'un menú desplegable, utilitzem el mateix mecanisme.

echo "Benvingut!, " . $nom . "<br>";
echo "La teva edat és: " . $edat . "<br>";
echo "El teu mail és: " . $mail . "<br>";
echo "La teva ciutat és: " . $ciutat;
?>
