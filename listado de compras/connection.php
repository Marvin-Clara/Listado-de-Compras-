<?php
function connection() {
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db = "listado_de_productos";
    $port = 3306;

    $connect = mysqli_connect($host, $user, $pass, $db, $port);

    if (!$connect) {
        die("Error de conexión: " . mysqli_connect_error());
    }

    return $connect;
}
?>
