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

            $sql = "INSERT INTO productos (nombre_producto, precio, categoria_id) VALUES ('Disco externo 2TB', 89.95, 3)";

            mysqli_query($conexion, $sql);

            echo "Productos insertados: " . mysqli_affected_rows($conexion)."<br>";

            $id = mysqli_insert_id($conexion);

            echo "Identificador del producto insertado: " . $id."<br>";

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