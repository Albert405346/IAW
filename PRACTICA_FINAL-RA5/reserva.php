
<?php
require_once __DIR__ . '/dades.php'; // Enllacem aquest arxiu amb el que allotja l'array, del qual es recolliràn les dades.

// CONSTANTS
const DESCOMPTE_ESTUDIANT = 20;
const DESCOMPTE_GRUP = 10;

$errors = []; // Llista on guardarem els errors trobats.

// RECOLLIR LES DADES
if ($_SERVER["REQUEST_METHOD"] == "POST") {

/* El nom de la variable ha ser el mateix que el present al camp name="" del formulari.
/ Els símbols ?? "", en cas de que l'element al formulari no tingui valor, li assignem un cadena de text buida.
*/


    $nom = $_POST["nom"] ?? ""; 
    $activitat = $_POST["activitat"] ?? "";
    $participants = $_POST["participants"] ?? "";
    $estudiant = $_POST["estudiant"] ?? "";
    $condicions = $_POST["condicions"] ?? "";

    // VALIDAR EL NOM
    // 'empty' --> Comprova si una variable existeix o si té un vlor buit/fals. 
    // 'trim' --> Elimina espais en blanc.
    if (empty(trim($nom))) { 
        $errors[] = "El nom no pot estar buit!"; 
    }

    // VALIDAR L'ACTIVITAT
    // '!array_key_exists' --> Comprova si una clau existeix dins de l'array.
    if (!array_key_exists($activitat, $activitats)) {
        $errors[] = "El codi de l'activitat no existeix!";
    }

    // VALIDAR PARTICIPANTS
    // 'filter_Var' --> Valida el valor d'una variable.
    // 'FILTER_VALIDATE_INT' --> Valida si el valor de la variable és un enter (INT).
    $participantsValids = filter_var($participants, FILTER_VALIDATE_INT);

    if ($participantsValids === false || $participantsValids < 1 || $participantsValids > 5) {
        $errors[] = "El nombre de participants ha de ser un enter de l'1 al 5!";
    }

    // VALIDAR ESTUDIANT
    // '!in_array' --> També valida l'existència d'una camp dins un array. Aquí, comprova el valor introduit.
    if (!in_array($estudiant, ["Sí", "No"], true)) {
        $errors[] = "Has de seleccionar si ets estudiant del centre!";
    }

    // VALIDAR CONDICIONS
    if ($condicions != "Accepto") {
        $errors[] = "Has d'acceptar les condicions!";
    }

} else {
    $errors[] = "No s'han rebut dades del formulari.";
}

// COMPROVAR SI HI HA ERRORS
// 'count' --> Conmptar elements.
if (count($errors) > 0) {

    echo "<h1>S'han trobat errors!</h1>";
    echo "<ul>";

    foreach ($errors as $error) {
        echo "<li style='color:red'>" . htmlspecialchars($error) . "</li>";
    }

    echo "</ul>";
    echo '<a href="activitats.php">Tornar al formulari</a>';

} else {

    // COMPROVAR DISPONIBILITAT
    if ($activitats[$activitat]["places"] == 0) {

        echo "<h1>Aquesta activitat està completa!</h1>";
        echo '<a href="activitats.php">Tornar al formulari</a>';

    } elseif ($participantsValids > $activitats[$activitat]["places"]) {

        echo "<h1>No hi ha prou places per a aquesta reserva!</h1>";
        echo '<a href="activitats.php">Tornar al formulari</a>';

    } else {

        // CALCULAR IMPORT INICIAL
        $preuInicial = $activitats[$activitat]["preu"] * $participantsValids;

        // APLICAR DESCOMPTE
        if ($estudiant == "Sí") {

            $descompte = DESCOMPTE_ESTUDIANT;

        } elseif ($participantsValids >= 4 && $participantsValids <= 5) {

            $descompte = DESCOMPTE_GRUP;

        } else {

            $descompte = 0;

        }

        // CALCULAR IMPORT DEL DESCOMPTE I TOTAL
        $importDescompte = $preuInicial * $descompte / 100;
        $preuFinal = $preuInicial - $importDescompte;

?>

<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Resum de la reserva</title>
    <link rel="stylesheet" href="CSS/arxiuCSS.css"> <!--Enllaçem, també, reserva.php amb la fulla d'estils-->
</head>
<body>
    <main>
        <h1>Resum de la reserva</h1>
        <h2>Reserva possible</h2>
        <p>La reserva s'ha realitzat correctament!</p>
            <table border="1" cellpadding="8">
                <tr>
                    <th>Concepte</th>
                    <th>Resultat</th>
                </tr>
                <tr>
                    <td>Nom de la persona responsable</td>
<!--'htmlespecialchars':  Convertir caràcters HTML per evitar que siguin interpretats com a codi.-->
                    <td><?= htmlspecialchars($nom) ?></td>
                </tr>
                <tr>
                    <td>Nom de l'activitat</td>
                    <td><?= htmlspecialchars($activitats[$activitat]["nom"]) ?></td>
                </tr>
                <tr>
                    <td>Nombre de participants</td>
                    <td><?= $participantsValids ?></td>
                </tr>
                <tr>
                    <td>Preu per persona</td>
<!--'number_formar': Formateja números com a text abans d'imprimir-los.-->
                    <td><?= number_format($activitats[$activitat]["preu"], 2, ',', '.') ?> €</td>
                </tr>
                <tr>
                    <td>Import inicial</td>
                    <td><?= number_format($preuInicial, 2, ',', '.') ?> €</td>
                </tr>
                <tr>
                    <td>Percentatge de descompte</td>
                    <td><?= $descompte ?> %</td>
                </tr>
                <tr>
                    <td>Import del descompte</td>
                    <td><?= number_format($importDescompte, 2, ',', '.') ?> €</td>
                </tr>
                <tr>
                    <th>Total final</th>
                    <th><?= number_format($preuFinal, 2, ',', '.') ?> €</th>
                </tr>
            </table>
            <br>
            <a href="activitats.php">Tornar a la pàgina d'activitats</a>
        </main>
    </body>
</html>

<?php
    } // Tanca l'else que calcula els imports i aplica els descomptes.
} // Tanca l'else que comprova la disponibilitat.

/* Els anteriors tancaments, incorporen la pàgina HTML final dins del codi PHP.
/ Aquesta es mostra si no hi han errors, la disponibilitat és positiva i s'han calculat els preus e imports correctament. 
*/

?> 