<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="csslogin.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <title>Document</title>
</head>
<body>

    <nav ><a href="registro.php" style="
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
            font-size: 27px;">Registrarse</a></nav>
    
<?php
$tipo = $_GET['tipo'] ?? '';
if ($tipo === "error") {
    echo '<br><p style="font-size: 17px;margin-bottom: 30px;color: #8f8e8e; font-family: DMSans;">
            ❌ Usuario o contraseña incorrectos
          </p>';
}
?>
    <div class="con1">
        <div class="con">
            <h style="font-size: 44px;margin-bottom: 20px;color: #8f8e8e; font-family: Poppins;">Iniciar sesión</h>
            <h1 style="font-size: 17px;margin-bottom: 30px;color: #8f8e8e; font-family: DMSans;">Inicia sesión para continuar</h1>
        </div>
        
        <form action="login2.php" method="GET">
            <h1 style="margin-left: 85px;font-size: 17px;color: #8f8e8e; font-family: PoppinsLight;">USUARIO</h1>
            <input name="usuario" class="campo" type="text"  required><br>
            <h1  style="margin-left: 85px;font-size: 17px;color: #8f8e8e; font-family: PoppinsLight;">PASSWORD</h1>
            <input name="contrasena" class="campo" type="password"  required><br>
            <div class="con">                
                <button type="submit" class="enviar">Iniciar Sesión</button>
            </div>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
</body>
</html>

    