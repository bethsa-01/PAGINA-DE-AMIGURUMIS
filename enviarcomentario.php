<?php 
include "conexion.php";
$conn->set_charset("utf8");

$patron = $_GET['patron'] ?? '';
$usuario = $_GET['usuario'] ?? '';
$comentario  = $_GET['coment'] ?? '';

if (!empty($usuario) && !empty($patron) && !empty($comentario)) {

    $sql = "INSERT INTO comentario (usuarioid, fechapubli, amigurumiid, comentario) VALUES (?, NOW(), ?, ?)";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Error en prepare(): " . $conn->error);
    }

    // "sis": s = string, i = integer, s = string
    $stmt->bind_param("sis", $usuario, $patron, $comentario);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {        
            $text =  "patron.php?usuario=".$usuario."&patron=".$patron;
            header("Location:".$text);
    } else {
        echo "No se pudo insertar el comentario.";
    }

    $stmt->close();
    $conn->close();

} else {
    echo "Faltan datos: usuario, patrón o comentario.";
}
?>
