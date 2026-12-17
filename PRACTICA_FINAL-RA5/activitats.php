<!DOCTYPE html>

<!--PORTAL HTML: taula i formulari-->

<?php
require_once __DIR__ . '/dades.php'; // Enllaçem aquest arxiu amb el que allotja l'array, del qual es recolliràn les dades.
?>

<html lang="ca">
    <head>
        <meta charset="UTF-8">
        <title>Formulari d'Extraescolar</title>
        <link rel="stylesheet" href="CSS/arxiuCSS.css"> <!--Enllaçem la fulla d'estils-->
    </head>
    <body>
        <main>
            <h1>Activitats</h1>
            <section>  
                <table border="1" cellpadding="8"> <!--Taula amb HTML-->
                    <tr>
                        <th>Activitat</th>
                        <th>Preu per persona</th>
                        <th>Places disponibles</th>
                        <th>Estat</th>
                    </tr>
                    
                    <!--TAULES AMB FOREACH-->

                    <?php foreach ($activitats as $activitat): // Recorrem les activitat registre a registre. ?> 
                    <tr>
                        <td><?= $activitat["nom"]  // Accedim al valor per a mostrar-lo dins una fila HTML. ?></td> 
                        <td><?= $activitat["preu"] ?></td>
                        <td><?= $activitat["places"] ?></td>
                        
                        <!--CONDICIONAL PER A DETERMINAR L'ESTAT-->
                        
                        <td>
                            <?php // Accedim al registre, i, si aquest és major o menor a 0, es mostrarà:
                                if ($activitat["places"] > 0){
                                    echo "Disponible";
                                } else {
                                    echo "Completa";
                                }
                            ?>
                        </td>
                    <?php endforeach; // Els bucles es tanquen, sempre, d'aquesta manera. ?> 
                    </tr>
                </table>
            <p>Activitats totals: <?= count($activitats) ?></p>
            </section>
            <br><br>
            <section>
                <h2>Formulari per a reservar:</h2> 
                <form  action="reserva.php" method="POST">
                    <label for="nom">Nom de la persona responsable</label>
                    <input type="text" id="nom" name="nom" required>
                    <br><br>
                    
                    <!--FOREACH PER A GENERAR EL MENÚ DESPLEGABLE-->
                    
                    <select id="activitat" name="activitat" required>
                        <option value="" disabled selected>Tria una activitat</option>
                        <?php foreach ($activitats as $codi => $activitat): ?>
                            <option value="<?= $codi ?>">
                                <?= $codi // Per a accedir al valor identificatiu d'un apartat dins l'array, fem servir '$codi'. ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <br><br>
                    <label for="participants">Nombre de participants</label> <!--Opció: number, reng de l'1 al 5-->
                    <input type="number" id="participants" name="participants" min="1" max="5">
                    <br><br>
                    <select id="estudiant" name="estudiant" required> <!--Opció: menú desplegable-->
                        <option>Estudiant del centre?</option>
                        <option value="Sí">Sí</option>
                        <option value="No">No</option>
                    </select>
                    <br><br>
                    <fieldset>
                        <legend>Acceptació de les condicions</legend> <!--Opció: casella de selecció (radio)-->
                        <label><input type="radio" name="condicions" value="Accepto">Accepto</label>
                        <label><input type="radio" name="condicions" value="Denego">Denego</label>
                    </fieldset>
                    <br><br>
                    <button type="submit">Enviar formulari</button> <!--Botó HTML-->
                </form>
            </section>
        </main>
    </body>
</html>
