<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Paginación</title>
    </head>
    <body>
        <p>
            <a href="?opcion=insertar">Insertar</a> |
            <a href="?opcion=modificar">Modificar</a> |
            <a href="?opcion=borrar">Borrar</a>
        </p>
        <table style="border: 1px solid black;">
            <tr style="border: 1px solid black;">
                <th style="border: 1px solid black;">ID</th>
                <th style="border: 1px solid black;">Coche</th>
            </tr>
            <!-- "Pintar" las tuplas de base de datos -->
            <?php foreach ($tupla as $row): ?>
                <tr style="border: 1px solid black;">
                    <td style="border: 1px solid black;"><?php echo $row["id"]; ?></td>
                    <td style="border: 1px solid black;"><?php echo htmlspecialchars($row["coche"]); ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <p>Página <?php echo $pag; ?> de <?php echo $totalPaginas; ?></p>

        <?php if ($pag > 1): ?>
            <a href="?opcion=consultar&pag=<?php echo $pag - 1; ?>&mostrar=<?php echo $mostrar; ?>">Anterior</a>
        <?php endif; ?>

        <?php if ($pag < $totalPaginas): ?>
            <a href="?opcion=consultar&pag=<?php echo $pag + 1; ?>&mostrar=<?php echo $mostrar; ?>">Siguiente</a>
        <?php endif; ?>

        <form action="" method="get">
            <input type="hidden" name="opcion" value="consultar">
            <label for="mostrar">Mostrar</label>
            <select name="mostrar" id="mostrar">
                <option value="10"  <?php if ($mostrar == 10)  echo "selected"; ?>>10</option>
                <option value="25"  <?php if ($mostrar == 25)  echo "selected"; ?>>25</option>
                <option value="50"  <?php if ($mostrar == 50)  echo "selected"; ?>>50</option>
                <option value="100" <?php if ($mostrar == 100) echo "selected"; ?>>100</option>
            </select>
            <input type="submit" name="enviar" value="enviar">
        </form>
    </body>
</html>