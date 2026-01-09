<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="csshp.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Patrones</title>
</head>
<body>
<?php $usuario = $_GET['usuario'] ?? '';?>
    <nav>
        <div class="menu-superior">
            <a href="login.php"  style="
                position: fixed;
                top: 0;
                right: 230px;
                width: 20%;
                padding: 8px 20px;
                z-index: 2000;
                display: flex;
                justify-content: flex-end;
                gap: 30px;
                color: white;
                font-weight: bold;
                text-decoration: none;
                font-size: 27px;">Cerrar sesión</a>

            <a <?php echo 'href="calculadora.php?usuario='.$usuario.'"' ?> style="
                position: fixed;
                top: 0;
                right: 0;
                width: 10%;
                padding: 8px 20px;
                z-index: 2000;
                display: flex;
                justify-content: flex-end;
                gap: 30px;
                color: white;
                font-weight: bold;
                text-decoration: none;
                font-size: 27px;">Calculadora
                
            </a>
                
        </div>
                
    </nav>
  

    <h1 class="titulo">PATRONES</h1>

    <div class="container-fluid d-flex flex-column">
        <div class="row">

            <!-- ================= FILTROS ================= -->
            <div class="col-2" style="background-color: white; border-right: 1px solid black;">
                <h1 style="font-size: 28px; font-family: HKGrotesk; margin-top: 20px;">Filtros</h1>

                    <form method="GET" action="homepage.php" style="padding: 10px;">
                         <input type="hidden" name="usuario" value="<?php echo htmlspecialchars($usuario); ?>">
                        <h4>Nivel de dificultad</h4>
                        <ul>
                            <li>Principiante <input type="checkbox" name="nd[]" value="principiante"></li>
                            <li>Intermedio <input type="checkbox" name="nd[]" value="intermedio"></li>
                            <li>Avanzado <input type="checkbox" name="nd[]" value="avanzado"></li>
                        </ul>
                        <br>

                        <label>Material </label>
                        <ul>
                            <li>Cantidad de estambre (metros):
                                <input type="number" name="mt">
                            </li>
                            <li>Tipo de estambre
                                <ul>
                                    <li>Algodón <input type="checkbox" name="te[]" value="algodon"></li>
                                    <li>Lana <input type="checkbox" name="te[]" value="lana"></li>
                                    <li>Acrílico <input type="checkbox" name="te[]" value="acrilico"></li>
                                    <li>Mezcla <input type="checkbox" name="te[]" value="mezcla"></li>
                                </ul>
                            </li>

                            <li>Grosor
                                <ul>
                                    <li>Fino <input type="checkbox" name="g[]" value="fino"></li>
                                    <li>Medio <input type="checkbox" name="g[]" value="medio"></li>
                                    <li>Grueso <input type="checkbox" name="g[]" value="intermedio"></li>
                                    <li>Avanzado <input type="checkbox" name="g[]" value="avanzado"></li>
                                </ul>
                            </li>
                        </ul>
                        <br>

                        <label>Aguja sugerida (mm):</label>
                        <input type="number" name="agu"><br>

                        <ul>
                            <li>Tamaño del proyecto
                                <ul>
                                    <li>Menos de un día <input type="checkbox" name="tp[]" value="menos de un dia"></li>
                                    <li>1-7 días <input type="checkbox" name="tp[]" value="1-7 dias"></li>
                                    <li>Más de una semana <input type="checkbox" name="tp[]" value="mas de una semana"></li>
                                </ul>
                            </li>
                        </ul>

                        <button type="submit" class="enviar">Aplicar filtros</button>
                    </form>

            </div>

            <!-- ================= CARRUSELES ================= -->
            <div class="col-9" style="background-color: white; margin-left: 10px;">
<?php 
include "conexion.php";
$conn->set_charset("utf8");

// Recibir valores
$niveldificultad = $_GET['nd'] ?? [];
$tipoestambre = $_GET['te'] ?? [];
$cantidadestambre = $_GET['mt'] ?? '';
$grosor = $_GET['g'] ?? [];
$noaguja = $_GET['agu'] ?? '';
$tamanoproyecto = $_GET['tp'] ?? [];
$bul = false;

// Obtener categorías
$sqlcategorias = "SELECT * FROM categorias;";
$resultadocategorias = $conn->query($sqlcategorias);

if($resultadocategorias->num_rows > 0){

    $encontrado = false; // al inicio
    while($filacatego = $resultadocategorias->fetch_assoc()){

        // Construir consulta dinámica para esta categoría
        $sqlpatrones = 'SELECT a.* FROM amigurumi a 
                INNER JOIN amigurumicategoria ac ON a.id = ac.amigurumiid 
                LEFT JOIN estambre e ON a.id = e.amigurumiid 
                WHERE ac.categoriaid = '.$filacatego["id"].'
                GROUP BY a.id';


        $condiciones = [];

        if(!empty($niveldificultad)){
            $niveles = array_map(fn($n)=>'"'.$n.'"', (array)$niveldificultad);
            $condiciones[] = 'a.niveldificultad IN ('.implode(',', $niveles).')';
        }

        if(!empty($tipoestambre)){
            $tipos = array_map(fn($t)=>'"'.$t.'"', (array)$tipoestambre);
            $condiciones[] = 'e.tipo IN ('.implode(',', $tipos).')';
        }

        if(!empty($cantidadestambre)){
            $condiciones[] = 'e.cantidad >= '.intval($cantidadestambre);
        }

        if(!empty($grosor)){
            $gro = array_map(fn($g)=>'"'.$g.'"', (array)$grosor);
            $condiciones[] = 'e.grosor IN ('.implode(',', $gro).')';
        }

        if(!empty($noaguja)){
            $condiciones[] = 'a.tamanoaguja = '.floatval($noaguja);
        }

        if(!empty($tamanoproyecto)){
            $tp = array_map(fn($t)=>'"'.$t.'"', (array)$tamanoproyecto);
            $condiciones[] = 'a.tamanoproyecto IN ('.implode(',', $tp).')';
        }

        if(count($condiciones) > 0){
            $sqlpatrones .= ' AND '.implode(' AND ', $condiciones);
        }

        $resultadopatrones = $conn->query($sqlpatrones);
        if(!$resultadopatrones){
            echo "Error en la consulta: " . $conn->error;
            continue;
        }

        // ✅ Solo mostrar la categoría si hay patrones
        if($resultadopatrones->num_rows > 0){
            $encontrado = true; // al inicio   
            echo '<h1 class="grupo">'.$filacatego["nombre"].'</h1>';
            echo '<div id="carousel'.$filacatego["id"].'" class="carousel slide carousel-fade mt-0" data-bs-ride="carousel">';
            echo '<div class="carousel-inner">';

            $contador = 0;
            while($filapatron = $resultadopatrones->fetch_assoc()){

                if ($contador % 6 == 0) {
                    $active = ($contador == 0) ? 'active' : '';
                    echo '<div class="carousel-item '.$active.'"><div class="d-flex justify-content-center gap-5">';
                }

                echo '<div class="contim">
                    <a href="patron.php?usuario='.$usuario.'&patron='.$filapatron["id"].'" class="sinazulito"> 
                        <img src="'.$filapatron["imagen"].'" class="d-block" alt="...">
                        <p style="
    color: black !important;
    text-decoration: none !important;
    cursor: pointer;
    margin-left: 20px;
    width: 100px;
    text-align: center;
    text-decoration: none; /* quita el subrayado */
    color: inherit;        /* hereda el color del elemento padre */
    cursor: pointer;       /* opcional: mantiene el cursor de mano */" >'.$filapatron["nombre"].'</p> 
                    </a>
                      </div>';

                $contador++;

                if ($contador % 6 == 0) {
                    echo '</div></div>';
                }
            }

            if ($contador % 6 != 0) {
                echo '</div></div>';
            }

            // Mostrar flechas solo si hay más de 6 elementos
            if($contador > 6){
                echo '<button class="carousel-control-prev" type="button" data-bs-target="#carousel'.$filacatego["id"].'" data-bs-slide="prev">
                        
                        <img src="ImagenesAmigurumis/flechaizquierda.png" class="btn">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Anterior</span>
                      </button>
                      <button class="carousel-control-next" type="button" data-bs-target="#carousel'.$filacatego["id"].'" data-bs-slide="next">
                        <img src="ImagenesAmigurumis/flechaderecha.png" class="btn">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Siguiente</span>
                      </button>';
            }

            echo '</div></div>'; // cierre del carrusel
        }

    } // fin while categorias
}
if($bul) echo "No hay resultados que coincidan con tu busqueda";

?>
            </div>

        </div>
    </div>

    <script src="js.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
