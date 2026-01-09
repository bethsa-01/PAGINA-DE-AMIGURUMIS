<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patrón - Mini Miffy</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        /* ===== MENÚ SUPERIOR ===== */
        .menu-superior {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
           //background-color: #38c7d4;
            padding: 8px 20px;
            z-index: 2000;
            display: flex;
            justify-content: flex-end;
            gap: 30px;
        }

        .menu-superior a {
            color: white;
            font-weight: bold;
            text-decoration: none;
            font-size: 17px;
        }


        /* ===== PARALLAX ===== */
        .parallax {
            background-image: url("ImagenesAmigurumis/amigurumi.jpg");
            height: 180px;
            background-attachment: fixed;
            background-position: center;
            background-size: cover;
            position: relative;
        }

        /* Contenedor de botones + título */
        .barra-parallax {
            padding: ;
            position: absolute;
            bottom: 15px; 
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .barrabotones-parallax {
            padding: 20px;
            position: absolute;
            bottom: 20px; 
            left: 600px;
            display: flex;
            justify-content: space-between;
            align-items: right;
        }
        /* Botones */
        .boton-parallax {
        background: rgba(49, 179, 190, 0.85); 
        border: none;
        padding: 10px 20px;
        border-radius: 12px;
        font-size: 18px;
        font-weight: bold;
        color: white;
        backdrop-filter: blur(2px); 
        transition: 0.3s;
        }
        .barrabotones-parallax:abajo{
            bottom:10px;
        }


        .boton-parallax:hover {
            background: rgba(255, 255, 255, 0.28);
        }

        /* Título central */
        .titulo-parallax {
            background: rgba(49, 179, 190, 0.85);
            padding: 10px 25px;
            border-radius: 20px;
            font-size: 30px;
            color: white;
            margin-left:100px;
            font-weight: bold;
            opacity: 0.92;
        }

        /* ===== TITULOS NORMALES ===== */
        h2.titulo-normal {
            font-size: 26px;
            font-weight: 700;
            margin-top: 40px;
            color: black;
        }

        /* ===== TITULOS AZULES DE PARTES ===== */
        .titulo-parte {
            background-color: #2aa1b0; /* azul oscuro como el PDF */
            color: white;
            font-weight: bold;
            padding: 8px 30px;
            border-radius: 20px;
            display: inline-block;
            margin: 40px auto 20px;
            font-size: 20px;
            text-align: center;
        }
        .contenedor-centro {
            text-align: center;
        }

        /* ===== BOTÓN COMENTAR ===== */
        .btn-comentar {
            background-color: #6b6b6b;
            border: none;
            padding: 7px 15px;
            border-radius: 20px;
            font-weight: bold;
            color: white;
        }

        .comentario {
            background-color: #e5fafa;
            padding: 10px 15px;
            border-radius: 10px;
            margin-bottom: 10px;
        }

    </style>
</head>

<body>

    
    


    
    <?php 
    include "conexion.php";
    $usuario = $_GET['usuario'] ?? '';
    $patron = $_GET['patron'] ?? '';
    $sqlpatron = "SELECT * FROM amigurumi where id=".$patron.";";
    $resultadopatron = $conn->query($sqlpatron);

    if($resultadopatron->num_rows > 0){
        
    while($filapatron = $resultadopatron->fetch_assoc()){
    
    ?>
    
    <!-- MENÚ SUPERIOR -->
    <div class="menu-superior">
        <a href="login.php">Cerrar sesión</a>
        <a href=<?php echo '"homepage.php?usuario='.$usuario.'"';?>>Inicio</a>
         <a <?php echo 'href="calculadora.php?usuario='.$usuario.'"' ?>>Calculadora*
                
            </a>
    </div>
    
    <!-- PARALLAX -->
    <div class="parallax">

        <div class="barra-parallax">
            <div style="width:100%; height:300px; background-color:black;  position: absolute;">
             
                <img src=<?php echo '"'.$filapatron['imagen'].'"';?>; 
            
                    style="opacity:0.5;width:100%; height:300px; object-fit: cover; display:block; position:absolute; top:0; left:0;">
            </div>

            <!-- Centro -->
            <div class="titulo-parallax"><?php echo $filapatron['nombre'];?></div>
        </div>

        <!-- Contenedor de botones en columna -->
        <div class="barrabotones-parallax" style="position: absolute; top:40%; left: 80%; transform: translateX(-50%); display: flex; flex-direction: column; gap: 10px; ">
            <button class="boton-parallax" onclick="window.location.href='<?php echo $filapatron['pdflink'];?>'">
                Descargar
            </button>
            <button class="boton-parallax" onclick="window.open(<?php if($filapatron['tutorial']!== ''){echo 'no hay tutorial';} else{echo $filapatron['tutorial'];}?>)">
                Tutorial
            </button>
        </div>
    </div>
</div>
        <?php }}?>


    </div>


    <!-- CONTENIDO -->
    <div class="container mt-4">

        <!-- MATERIAL -->
        <h2 class="titulo-normal" style="
            margin-top:200px;">Materiales</h2>

            <ul>
                <?php 
                    $sqlestambre = "SELECT * FROM amigurumi left join estambre on id=amigurumiid where id=".$patron.";";
                    $resultadoestambre = $conn->query($sqlestambre);
                    if($resultadoestambre->num_rows > 0){
                        while($filaestambre = $resultadoestambre->fetch_assoc()){
                            echo '<li>Color '.$filaestambre['color'].'</li><ul>';
                                if($filaestambre['tipo']!= NULL) echo '<li>Material estambre: '.$filaestambre['tipo'].' '.$filaestambre['porcentaje'].'%</li>';
                                if($filaestambre['cantidad']!= NULL) echo '<li>Cantidad de estambre: '.$filaestambre['cantidad'].' m</li>';
                                if($filaestambre['tamanoaguja']!= NULL) echo '<li>Tamaño de la aguja: '.$filaestambre['tamanoaguja'].' mm</li>';
                                if($filaestambre['marca']!= NULL) echo '<li>Marca: '.$filaestambre['marca'].' mm</li>';
                                
                            echo '</ul>';
                        }
                    }
                    $sqlmateriales = "SELECT * FROM materiales where amigurumiid=".$patron.";";
                    $resultadomateriales = $conn->query($sqlmateriales);
                    if($resultadomateriales->num_rows > 0){
                        while($filamateriales = $resultadomateriales->fetch_assoc()){
                            if($filamateriales['material']!= NULL) echo '<li>'.$filamateriales['material'].'</li>';                            
                        }
                    
                    }
            
                ?>
            </ul>


        <!-- ABREVIACIONES -->
        <h2 class="titulo-normal">Abreviaciones</h2>

        <ul>
            <?php 
            $sqlabrev = "SELECT * FROM patronabreviaturas where amigurumiid=".$patron.";";
            $resultadoabrev = $conn->query($sqlabrev);
            if($resultadoabrev->num_rows > 0){
                while($filaabrev = $resultadoabrev->fetch_assoc()){
                    echo '<li>'.$filaabrev['abreviaturas'].' = '.$filaabrev['significados'].'</li>';
                }
            }
            ?>
            
        </ul>
        <?php 
            $sqlseccion = "SELECT * FROM seccion where amigurumiid=".$patron.";";
            $resultadoseccion = $conn->query($sqlseccion);
            if($resultadoseccion->num_rows > 0){
                while($filaseccion = $resultadoseccion->fetch_assoc()){
                    echo '
                        <div class="contenedor-centro" >
                            <div class="titulo-parte">'.$filaseccion['nombre'].'</div>
                        </div>
                        <p style="300px">'.$filaseccion['patron'].'
                        </p>';
                }
            }
            ?>  

        <!-- COMENTARIOS -->
        <h2 class="titulo-normal">Comentarios</h2>

            <form  method="GET" action="enviarcomentario.php" class="d-flex">
                <input type="hidden" name="usuario" value="<?php echo htmlspecialchars($usuario); ?>">
                <input type="hidden" name="patron" value="<?php echo htmlspecialchars($patron); ?>">
                <input name="coment" class="form-control" placeholder="Escribe tu comentario...">
                <button type="submit" class="btn-comentar ms-2">Enviar</button>
            </form>
        <div id="listaComentarios" class="mt-3">
        <?php 
            $sqlcomentario = "SELECT * FROM comentario c inner join usuario  u on c.usuarioid = u.id where amigurumiid=".$patron.";";
            $resultadocomentario = $conn->query($sqlcomentario);
            if($resultadocomentario->num_rows > 0){
                while($filascomentario = $resultadocomentario->fetch_assoc()){
                    echo '<div class="comentario">  <b>'.$filascomentario['usuario'].':<br></b> <pre>'.$filascomentario['comentario'].'</div><br><br>';
                }
            }
            ?>
            
        </div>

    </div>

</body>
</html>
