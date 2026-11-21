
<?php

$comentari = "";

// Comprovem que s'ha enviat el formulari correctament i recuperem el valor.
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $comentari = $_POST["comentari"] ?? "";
// Mostrem el comentari.
    echo "<h3>El teu comentari és:</h3>";
/* La part més important per al funcionament del formulari:
/ Aquesta funció transforma caràcters d'HTML per a no interpretar-los com a codi.
*/
    echo htmlspecialchars($comentari);
}

/* Exemple:
/ Si s'ecriu: <h1>Hola</h1>, no es mostrarà com a títol, sino tal i com està escrit.
*/

?>
