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

            //Consulta
            $sql = "SELECT * FROM productos"; 

            //Ejecuta la consulta y en $resultado devuelve la tabla resultado
            $resultado = mysqli_query($conexion, $sql);

            //mysqli_fetch_assoc devuelve una fila
            while ($fila = mysqli_fetch_assoc($resultado)) {
                //$fila es un array, dónde cada elemento es un campo de la fila
                echo "ID: ".$fila["id"]."<br>";
                echo "Nombre: ".$fila["nombre_producto"]."<br>";
                echo "Precio: ".$fila["precio"]." euros<br>";
                echo "<hr>";
            }
            //Libero la tabla de resultados de la select
            mysqli_free_result($resultado);

            $sql = "SELECT * FROM productos WHERE precio > 1000";

            $resultado = mysqli_query($conexion, $sql);

            if (mysqli_num_rows($resultado) > 0) {

                while ($fila = mysqli_fetch_assoc($resultado)) {

                    echo $fila["nombre_producto"]."<br>";

                }

            } else {

                echo "No se han encontrado productos";

            }
            mysqli_free_result($resultado);

            //Para las funciones utiliza un alias
            $sql = "SELECT MAX(precio) as maximo FROM productos";
            $resultado = mysqli_query($conexion, $sql);
            //Esta consulta sólo devuelve una fila
            $fila = mysqli_fetch_assoc($resultado);
            //accedo a $fila con el nombre del alias
            echo "El precio máximo de la tabla es ".$fila["maximo"]."<br>";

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