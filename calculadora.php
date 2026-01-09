<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500&family=Poppins:wght@300;400&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background: #ffffff;
        font-family: 'Poppins', sans-serif;
        color: #646464;
    }

    /* 🔵 MENÚ SUPERIOR */
    .menu-superior {
        width: 100%;
        height: 60px;
        background: #49D8E8;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 30px;
        padding: 0 20px;
        border-radius: 0 0 10px 10px;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 2000;
    }

    .menu-superior a {
        color: white;
        font-weight: bold;
        text-decoration: none;
        font-size: 17px;
    }

    .calc-container {
        width: 90%;
        max-width: 1000px;
        margin: auto;
        margin-top: 100px; /* Baja el contenido para que no tape el menú */
    }

    .calc-title {
        font-family: 'Baloo 2', cursive;
        font-size: 40px;
        text-align: center;
        color: #000;
        margin-top: 25px;
        margin-bottom: 40px;
    }

    label {
        font-size: 13px;
        letter-spacing: 1px;
        font-weight: 500;
        color: #646464;
    }

    .input-box {
        background: #f3f3f3;
        border-radius: 10px;
        border: none;
        padding: 8px;
        height: 40px;
        width: 100%;
    }
    .input-box:focus {
        outline: none;
        border: 1px solid #c7c7c7;
    }

    .radio-label {
        font-size: 14px;
        margin-right: 10px;
    }

    .calc-btn {
        background: #49D8E8;
        border: none;
        width: 200px;
        height: 45px;
        border-radius: 10px;
        color: #fff;
        display: block;
        margin: 40px auto;
        font-weight: bold;
        transition: .2s;
    }
    .calc-btn:hover {
        background: #30b6c4;
    }

    /* Radio cuadrado */
    input[type="radio"] {
        appearance: none;
        -webkit-appearance: none;
        background-color: #fff;
        border: 2px solid #888;
        width: 16px;
        height: 16px;
        border-radius: 4px;
        cursor: pointer;
        margin-right: 5px;
    }

    input[type="radio"]:checked {
        background-color: #49D8E8;
        border-color: #49D8E8;
    }
</style>
</head>

<body>
    <?php  $usuario = $_GET['usuario'] ?? '';?>

    <!-- 🔵 MENÚ SUPERIOR -->
    <div class="menu-superior">
        <a href="login.php" style="font-size: 27px;">Cerrar sesión</a>
        <a href=<?php echo '"homepage.php?usuario='.$usuario.'"';?> style="
            font-size: 27px;">Inicio</a>
    </div>
<form method="get" action="tabla.php">
    <input type="hidden" name="usuario" value="<?php echo htmlspecialchars($usuario); ?>">
    <div class="calc-container">

        <h2 class="calc-title">Calculadora</h2>

        <div class="row">

            <!-- TIEMPO DE TRABAJO -->
            <div class="col-lg-6 mb-4">
                <label>TIEMPO DE TRABAJO</label>
                <div class="d-flex gap-2 mt-2">
                    <input name="ddias" class="input-box" type="number" placeholder="Días">
                    <input name="dhoras" class="input-box" type="number" placeholder="Horas">
                    <input name="dmin" class="input-box" type="number" placeholder="Min">
                </div>

                <label class="mt-4">¿SE TE DIFICULTÓ? </label>
                <select name="dificultad"  class="input-box mt-2">
                    <option value="100">Sí</option>
                    <option value="10">No</option>
                    <option value="75">Mucho</option>
                    <option value="25">Poco</option>
                    <option value="50">Más o menos</option>
                </select>
            </div>

            <!-- CÓMO TE QUEDÓ + PRECIO -->
            <div class="col-lg-6 mb-4">

                <label>¿CÓMO TE QUEDÓ?</label>
                <div class="mt-2">
                    <input type="radio" name="queda" value="10"><label class="radio-label">MMM...</label>
                    <input type="radio" name="queda" value="25"><label class="radio-label">Regular</label>
                    <input type="radio" name="queda" value="50"><label class="radio-label">Bien</label>
                    <br><br>
                    <input type="radio" name="queda" value="75"><label class="radio-label">Excelente</label>
                    <input type="radio" name="queda" value="100"><label class="radio-label">Hermosura</label>
                </div>

                <label class="mt-4">GASTO MATERIAL</label>
                <input name="precio" type="number" class="input-box mt-2" placeholder="$$$$$$$$">
                
            </div>
            
        </div>

        <div class="row">

            <!-- CALIDAD DEL ESTAMBRE -->
            <div class="col-lg-6 mb-4">
                <label>CALIDAD DEL ESTAMBRE</label>
                <select name="calidadestambre" class="input-box mt-2">
                    <option value="80">MMM...</option>
                    <option value="85">Regular</option>
                    <option value="90">Bien</option>
                    <option value="95">Muy buena</option>
                    <option value="100">Buenísima</option>
                </select>
                <div >
                <br><label class="col-lg-2">Total</label>
                <label class=" input-box">
                    <?php $prix = $_GET['precio'] ?? '';
                         if(!empty($prix)){
                            echo $prix;    
                        } 
                    ?></label>
                </div>
            </div>

        </div>
        

        <button type="submit" class="calc-btn">Calcular</button>

    </div>
</form>
</body>
</html>
