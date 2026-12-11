<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Formulario de alta de coches</title>
    </head>
    <body>
        <form action="?opcion=insertar" method="post">
            <?php
            if(isset($errorCoche) && $errorCoche):
            ?>
                <p style="color:red;">El campo coche está vacío o no es válido</p>
            <?php
            endif;
            ?>
            <label for="coche">Coche: </label>
            <input type="text" id="coche" name="coche" value="<?php if(isset($coche)) echo $coche; else echo ""; ?>"><br>
            <input type="submit" name="formInsertarCoche" value="Insertar coche">
        </form>
    </body>
</html>