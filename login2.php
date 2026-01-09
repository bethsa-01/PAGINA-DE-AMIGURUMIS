<?php 
include "conexion.php";
$conn->set_charset("utf8");

// Usar GET en lugar de POST
$usuario = $_GET['usuario'] ?? '';
$contra  = $_GET['contrasena'] ?? '';

if ($usuario && $contra) {

    $sql = "SELECT * FROM usuario WHERE usuario = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Error en prepare(): " . $conn->error);
    }

    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $result = $stmt->get_result();
    if($result->num_rows > 0){
        $fila = $result->fetch_assoc();
        // Verificar contraseña si está hasheada
            // Redirigir usando el nombre de usuario
            $text =  "homepage.php?usuario=".$fila['id'];
            header("Location:".$text);
            exit();
    } else {
        // Usuario no encontrado
        header("Location: login.php?tipo=error");
        exit();
    }

    $stmt->close();
    $conn->close();

} else {
    echo "<p>No se recibieron los datos de usuario y/o contraseña</p>";
}
?>
