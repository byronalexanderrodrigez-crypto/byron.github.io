<?php
session_start();

$conexion = mysqli_connect("localhost", "root", "", "alumno");

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

/* CERRAR SESIÓN */
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}

/* LOGIN ADMINISTRADOR */
$error_login = "";

if (isset($_POST['login'])) {

    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contrasena'];

    if (
        ($usuario == "byron" && $contrasena == "byron123") ||
        ($usuario == "clara" && $contrasena == "clara123")
    ) {

        $_SESSION['admin'] = $usuario;

    } else {

        $error_login = "Usuario o contraseña incorrectos.";

    }
}

/* REGISTRAR ALUMNO */
if (isset($_POST['registrar'])) {

    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $edad = $_POST['edad'];
    $matricula = $_POST['matricula'];
    $carrera = $_POST['carrera'];
    $semestre = $_POST['semestre'];
    $grupo = $_POST['grupo'];
    $turno = $_POST['turno'];
    $estado = $_POST['estado'];

    mysqli_query($conexion,"
        INSERT INTO alumno(
            nombre,
            apellido,
            edad,
            matricula,
            carrera,
            semestre,
            grupo,
            turno,
            estado
        )
        VALUES(
            '$nombre',
            '$apellido',
            '$edad',
            '$matricula',
            '$carrera',
            '$semestre',
            '$grupo',
            '$turno',
            '$estado'
        )
    ");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Sistema CONALEP</title>

<style>

body{
    margin:0;
    font-family:Arial;
    background:linear-gradient(135deg,#006b3f,#00a651);
}

.contenedor{
    width:90%;
    max-width:1200px;
    margin:40px auto;
    background:white;
    border-radius:25px;
    padding:30px;
    box-shadow:0 0 30px rgba(0,0,0,.3);
}

.encabezado{
    text-align:center;
}

h1{
    color:#006b3f;
}

p{
    color:#555;
}

input,
select{
    width:100%;
    padding:14px;
    margin:10px 0;
    border:2px solid #00a651;
    border-radius:10px;
    box-sizing:border-box;
}

button{
    width:100%;
    padding:14px;
    background:#006b3f;
    color:white;
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-size:16px;
}

button:hover{
    background:#008c52;
}

.login{
    margin-top:40px;
    border-top:2px solid #ddd;
    padding-top:20px;
}

.error{
    color:red;
    text-align:center;
}

/* RESPONSIVE */

@media screen and (max-width:768px){

    .contenedor{
        width:95%;
        padding:20px;
    }

    h1{
        font-size:28px;
    }

    input,
    select,
    button{
        font-size:15px;
    }
}

@media screen and (max-width:480px){

    .contenedor{
        padding:15px;
    }

    h1{
        font-size:24px;
    }
}

</style>

</head>

<body>

<div class="contenedor">

<div class="encabezado">

<h1>Sistema de Registro CONALEP</h1>

<p>Colegio Nacional de Educación Profesional Técnica</p>

</div>

<?php if(!isset($_SESSION['admin'])) { ?>

<h2>Registro de Alumnos</h2>

<form method="POST">

    <input type="text" name="nombre" placeholder="Nombre" required>

    <input type="text" name="apellido" placeholder="Apellido" required>

    <input type="number" name="edad" placeholder="Edad" required>

    <input type="text" name="matricula" placeholder="Matrícula" required>

    <input type="text" name="carrera" placeholder="Carrera" required>

    <input type="text" name="semestre" placeholder="Semestre" required>

    <input type="text" name="grupo" placeholder="Grupo" required>

    <select name="turno" required>
        <option value="">Seleccione Turno</option>
        <option>Matutino</option>
        <option>Vespertino</option>
    </select>

    <select name="estado" required>
        <option value="">Seleccione Estado</option>
        <option>Activo</option>
        <option>Baja temporal</option>
        <option>Egresado</option>
    </select>

    <button type="submit" name="registrar">
        Registrar Alumno
    </button>

</form>

<div class="login">

<h2>Administrador</h2>

<?php
if($error_login != ""){
    echo "<p class='error'>$error_login</p>";
}
?>

<form method="POST">

    <input type="text"
           name="usuario"
           placeholder="Usuario"
           required>

    <input type="password"
           name="contrasena"
           placeholder="Contraseña"
           required>

    <button type="submit" name="login">
        Ingresar
    </button>

</form>

</div>

<?php } ?>
<?php if(isset($_SESSION['admin'])) { ?>

<p style="text-align:right;">
    Bienvenido, <b><?php echo $_SESSION['admin']; ?></b>
    |
    <a href="index.php?logout=1"
       style="color:red; text-decoration:none;">
       Cerrar sesión
    </a>
</p>

<?php

/* ELIMINAR ALUMNO */
if(isset($_GET['eliminar'])){

    $id = $_GET['eliminar'];

    mysqli_query(
        $conexion,
        "DELETE FROM alumno WHERE id='$id'"
    );

    echo "<script>
            window.location='index.php';
          </script>";
}

/* GUARDAR EDICIÓN */
if(isset($_POST['guardar'])){

    $id = $_POST['id'];

    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $edad = $_POST['edad'];
    $matricula = $_POST['matricula'];

    $carrera = $_POST['carrera'];
    $semestre = $_POST['semestre'];
    $grupo = $_POST['grupo'];
    $turno = $_POST['turno'];
    $estado = $_POST['estado'];

    mysqli_query($conexion,"
        UPDATE alumno
        SET
            nombre='$nombre',
            apellido='$apellido',
            edad='$edad',
            matricula='$matricula',
            carrera='$carrera',
            semestre='$semestre',
            grupo='$grupo',
            turno='$turno',
            estado='$estado'
        WHERE id='$id'
    ");

    echo "<script>
            window.location='index.php';
          </script>";
}

?>

<h2 style="color:#006b3f;">
    Panel de Administrador
</h2>

<?php

/* FORMULARIO EDITAR */

if(isset($_GET['editar'])){

    $id = $_GET['editar'];

    $consultaEditar = mysqli_query(
        $conexion,
        "SELECT * FROM alumno WHERE id='$id'"
    );

    $dato = mysqli_fetch_assoc($consultaEditar);

?>

<h3>Editar Alumno</h3>

<form method="POST">

    <input type="hidden"
           name="id"
           value="<?php echo $dato['id']; ?>">

    <input type="text"
           name="nombre"
           value="<?php echo $dato['nombre']; ?>"
           required>

    <input type="text"
           name="apellido"
           value="<?php echo $dato['apellido']; ?>"
           required>

    <input type="number"
           name="edad"
           value="<?php echo $dato['edad']; ?>"
           required>

    <input type="text"
           name="matricula"
           value="<?php echo $dato['matricula']; ?>"
           required>

    <input type="text"
           name="carrera"
           value="<?php echo $dato['carrera']; ?>"
           required>

    <input type="text"
           name="semestre"
           value="<?php echo $dato['semestre']; ?>"
           required>

    <input type="text"
           name="grupo"
           value="<?php echo $dato['grupo']; ?>"
           required>

    <select name="turno" required>

        <option value="Matutino"
        <?php if($dato['turno']=="Matutino") echo "selected"; ?>>
            Matutino
        </option>

        <option value="Vespertino"
        <?php if($dato['turno']=="Vespertino") echo "selected"; ?>>
            Vespertino
        </option>

    </select>

    <select name="estado" required>

        <option value="Activo"
        <?php if($dato['estado']=="Activo") echo "selected"; ?>>
            Activo
        </option>

        <option value="Baja temporal"
        <?php if($dato['estado']=="Baja temporal") echo "selected"; ?>>
            Baja temporal
        </option>

        <option value="Egresado"
        <?php if($dato['estado']=="Egresado") echo "selected"; ?>>
            Egresado
        </option>

    </select>

    <button type="submit" name="guardar">
        Guardar Cambios
    </button>

</form>

<hr>

<?php } ?>

<h3>Alumnos Registrados</h3>

<div style="overflow-x:auto;">

<table style="
width:100%;
border-collapse:collapse;
margin-top:20px;
">

<tr style="background:#006b3f;color:white;">

    <th style="padding:12px;">ID</th>
    <th>Nombre</th>
    <th>Apellido</th>
    <th>Edad</th>
    <th>Matrícula</th>
    <th>Carrera</th>
    <th>Semestre</th>
    <th>Grupo</th>
    <th>Turno</th>
    <th>Estado</th>
    <th>Acciones</th>

</tr>

<?php

$consulta = mysqli_query(
    $conexion,
    "SELECT * FROM alumno"
);

while($fila = mysqli_fetch_assoc($consulta)){

?>

<tr style="text-align:center;">

    <td style="padding:10px;">
        <?php echo $fila['id']; ?>
    </td>

    <td><?php echo $fila['nombre']; ?></td>

    <td><?php echo $fila['apellido']; ?></td>

    <td><?php echo $fila['edad']; ?></td>

    <td><?php echo $fila['matricula']; ?></td>

    <td><?php echo $fila['carrera']; ?></td>

    <td><?php echo $fila['semestre']; ?></td>

    <td><?php echo $fila['grupo']; ?></td>

    <td><?php echo $fila['turno']; ?></td>

    <td><?php echo $fila['estado']; ?></td>

    <td>

        <a href="index.php?editar=<?php echo $fila['id']; ?>"
           style="
           color:#006b3f;
           font-weight:bold;
           text-decoration:none;
           ">
           Editar
        </a>

        |

        <a href="index.php?eliminar=<?php echo $fila['id']; ?>"
           onclick="return confirm('¿Deseas eliminar este alumno?')"
           style="
           color:red;
           font-weight:bold;
           text-decoration:none;
           ">
           Eliminar
        </a>

    </td>

</tr>

<?php } ?>

</table>

</div>

<?php } ?>

</div>

</body>
</html>