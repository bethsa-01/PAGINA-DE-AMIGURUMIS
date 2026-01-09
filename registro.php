<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="csslogin.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Registro</title>
</head>
<?php
$tipo = $_GET['tipo'] ?? '';
if ($tipo === "usuariocorto") {
    echo '<br><p style="font-size: 17px;margin-bottom: 30px;color: #8f8e8e; font-family: DMSans;">
            ❌ Nombre de usuario menor a 6 caracteres 
          </p>';
}
if ($tipo === "usuarioregistrado") {
    echo '<br><p style="font-size: 17px;margin-bottom: 30px;color: #8f8e8e; font-family: DMSans;">
            ❌ El usuario ya está registrado con ese correo
          </p>';
}
if ($tipo === "contcorta") {
    echo '<br><p style="font-size: 17px;margin-bottom: 30px;color: #8f8e8e; font-family: DMSans;">
            ❌ La contraseña debe tener más de 6 caracteres
          </p>';
}
if ($tipo === "errorregistro") {
    echo '<br><p style="font-size: 17px;margin-bottom: 30px;color: #8f8e8e; font-family: DMSans;">
            ❌ Error al registrar usuario
          </p>';
}
if ($tipo === "completarcampos") {
    echo '<br><p style="font-size: 17px;margin-bottom: 30px;color: #8f8e8e; font-family: DMSans;">
            ❌ Error al registrar usuario
          </p>';
}
?>
<body>
    <nav>
    <nav><a href="login.php" style="
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
           background-color: #38c7d4;
            padding: 8px 20px;
            z-index: 2000;
            display: flex;
            justify-content: flex-end;
            gap: 30px;
            color: white;
            font-weight: bold;
            text-decoration: none;
            font-size: 27px;">Ingresar</a></nav></nav>
    <div class="con1">
        <div class="con">
            <h style="font-size: 44px;margin-bottom: 20px;color: #8f8e8e; font-family: Poppins;">Crear cuenta</h>
            <h1 style="font-size: 17px;margin-bottom: 30px;color: #8f8e8e; font-family: DMSans;">Regístrate para continuar</h1>
        </div>
        
        <form action="registro2.php">

            <h1 style="margin-left: 85px;font-size: 17px;color: #8f8e8e; font-family: PoppinsLight;">USUARIO </h1>
            <input name="usuario" class="campo" type="text" required><br>
            
            <h1 style="margin-left: 85px;font-size: 17px;color: #8f8e8e; font-family: PoppinsLight;">EMAIL</h1>
            <input name="email" class="campo" type="text" required><br>

            <h1 style="margin-left: 85px;font-size: 17px;color: #8f8e8e; font-family: PoppinsLight;">CONTRASEÑA</h1>
            <input name="password" class="campo" type="password" required><br>

            <div class="con">
                <button type="submit" class="enviar">Registrar</button>
            </div>

            <!-- Nuevo -->
            <p style="margin-top: 20px; text-align:center; color:#8f8e8e; font-family:PoppinsLight;">
                ¿Ya tienes cuenta?
                <a href="login.html" style="text-decoration:none; color:#7a7a7a; font-weight:bold;">Inicia sesión aquí</a>
            </p>

        </form>
    </div>
</body>
</html>
