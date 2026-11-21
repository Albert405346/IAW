
<?php

/* Amb el següent condicional i la funció isset comprovem que:
/ la variable està definida i té un valor que no és NULL.
*/

/* Mostrem amb títul h2 les opcions seleccionades, dins d'una llista HTML. */

if (isset($_POST["Aficions"])) {
    echo "<h2>Has seleccionat les següents aficions:</h2>";
    echo "<ul>";

/* Per a que cada opció ocupi un punt diferent, les recorrem amb un bucle foreach.
/ En cas de que no hi hagin opcions seleccionades, mostrem el missatge:
*/

    foreach ($_POST["Aficions"] as $Aficio) {
        echo "<li>" . htmlspecialchars($Aficio) . "</li>";
    }
    echo "</ul>";
} else {
    echo "No has seleccionat cap afició!";
}

?>
