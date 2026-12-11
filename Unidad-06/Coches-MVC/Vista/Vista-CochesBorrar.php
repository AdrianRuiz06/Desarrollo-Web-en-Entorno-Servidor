<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Formulario de baja de coches</title>
    </head>
    <body>
        <form action="?opcion=borrar" method="post">
            <?php
            if(isset($errorNoExiste) && $errorNoExiste):
            ?>
                <p style="color:red;">No existe ningún coche con ese ID</p>
            <?php
            endif;
            ?>
            <?php
            if(isset($errorId) && $errorId):
            ?>
                <p style="color:red;">El campo ID está vacío o no es válido</p>
            <?php
            endif;
            ?>
            <label for="id">ID: </label>
            <input type="number" id="id" name="id" value="<?php if(isset($id)) echo $id; else echo ""; ?>"><br>
            <input type="submit" name="formBorrarCoche" value="Borrar coche">
        </form>
    </body>
</html>
