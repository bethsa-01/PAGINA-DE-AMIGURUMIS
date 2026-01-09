<?php
// registro2.php
include "conexion.php"; 
$conn->set_charset("utf8");

// Validar que los campos se envíen
if(isset($_GET['usuario'], $_GET['email'], $_GET['password'])) {

    $correo   = $_GET['email'] ?? '';
    $usuario  = $_GET['usuario'] ?? '';
    $password = $_GET['password'] ?? '';

    $errores = [];

    // Validación nombre de usuario
    if(strlen($usuario) < 3 || strlen($usuario) > 30) {
        header("Location:registro.php?tipo=usuariocorto");
        exit;
    }

    // Validación email
    if(!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "Email no válido.";
    }

    // Validación contraseña mínima
    if(strlen($password) < 6) {
        header("Location:registro.php?tipo=contcorta");
        exit;
    }

    // Revisar si el correo ya existe
    $stmt = $conn->prepare("SELECT id FROM usuario WHERE correo = ?");
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $stmt->store_result();
    if($stmt->num_rows > 0) {
        header("Location:registro.php?tipo=usuarioregistrado");
        exit;
    }
    $stmt->close();

    // Revisar si el nombre de usuario ya existe
    $stmt = $conn->prepare("SELECT id FROM usuario WHERE usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $stmt->store_result();
    if($stmt->num_rows > 0) {
        header("Location:registro.php?tipo=usuarioregistrado");
        exit;
    }
    $stmt->close();

    // Si hay errores, mostrar y detener
    if(!empty($errores)) {
        foreach($errores as $error) {
            echo "<p style='color:red;'>$error</p>";
        }
        echo "<p><a href='registro.php'>Volver al registro</a></p>";
        exit;
    }

    // Insertar usuario
    $stmt = $conn->prepare("INSERT INTO usuario (usuario, correo, contrasena) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $usuario, $correo, $password);

    if($stmt->execute()) {
        header("Location:homepage.php?usuario=".$usuario);
        exit;
    } else {
        header("Location:registro.php?tipo=errorregistro");
        exit;
    }

    $stmt->close();
    $conn->close();

} else {if ($tipo === "completarcampos") {
    echo '<br><p style="font-size: 17px;margin-bottom: 30px;color: #8f8e8e; font-family: DMSans;">
            ❌ Completar campos
          </p>';
}
}
?>
