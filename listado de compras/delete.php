<?php  
include("connection.php");
$con = connection();

if (!$con) {
    die("Error en la conexión a la base de datos.");
}

if (!isset($_GET['id'])) {
    die("No se indicó el Id a eliminar.");
}

$id = $_GET['id'];

if (!is_numeric($id)) {
    die("Id inválido.");
}

$sql = "DELETE FROM producto WHERE id='$id'";
$elim = mysqli_query($con, $sql);

if($elim){
    header("Location: index.php");
    exit();
} else {
    echo "Error al eliminar: " . mysqli_error($con);
}
?>
