<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        

        try {

            //Conexión a la base de datos
            //servidor, usuario, clave, base de datos
            $conexion = mysqli_connect("db", "dbuser", "redes", "tienda");

            //cambiar el juego de caracteres
            mysqli_set_charset($conexion, "utf8");

            $sql = "DELETE FROM productos WHERE id = 20";

            mysqli_query($conexion, $sql);

            if (mysqli_affected_rows($conexion) > 0) {

                echo "Producto eliminado correctamente";

            } else {

                echo "El producto no existe";

            }

        } catch (mysqli_sql_exception $e) {
            echo "Error al acceder a la base de datos";

        } finally {
            //Si existe conexión cierrala
            if (isset($conexion)) {
                //Cerrar conexión
                mysqli_close($conexion);

            }

        }

?>



</body>
</html>