<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Formulario de modificación de coches</title>
    </head>
    <body>
        <form action="?opcion=modificar" method="post">
            <?php
            if(isset($errorNoExiste) && $errorNoExiste):
            ?>
                <p style="color:red;">No existe ningún coche con ese ID o el nombre es el mismo</p>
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
            <?php
            if(isset($errorCoche) && $errorCoche):
            ?>
                <p style="color:red;">El campo coche está vacío o no es válido</p>
            <?php
            endif;
            ?>
            <label for="coche">Nuevo nombre: </label>
            <input type="text" id="coche" name="coche" value="<?php if(isset($coche)) echo $coche; else echo ""; ?>"><br>
            <input type="submit" name="formActualizarCoche" value="Modificar coche">
        </form>
    </body>
</html>
