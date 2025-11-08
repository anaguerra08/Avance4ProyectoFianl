<?php

$host = 'localhost'; 
$db = 'formColombia'; 
$user = 'root'; 
$pass = ''; 

$mysqli = new mysqli($host, $user, $pass, $db);

if ($mysqli->connect_error) {
    die("Conexión fallida: " . $mysqli->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $ciudad = $_POST['ciudad'];
    $forma_comunicacion = $_POST['forma_comunicacion'];
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $ingredientes = $_POST['ingredientes'];
    $preparacion = $_POST['preparacion'];

    if (empty($nombre) || empty($apellido) || empty($ciudad) || empty($titulo) || empty($descripcion) || empty($ingredientes) || empty($preparacion)) {
        echo "Todos los campos son obligatorios.";
        exit;
    }

    $sql_ciudad = "INSERT INTO Ciudad (nombre_ciudad) SELECT '$ciudad' WHERE NOT EXISTS (SELECT 1 FROM Ciudad WHERE nombre_ciudad = '$ciudad')";
    $mysqli->query($sql_ciudad);


    $sql_get_ciudad = "SELECT id_ciudad FROM Ciudad WHERE nombre_ciudad = '$ciudad'";
    $result = $mysqli->query($sql_get_ciudad);
    $ciudad_id = $result->fetch_assoc()['id_ciudad'];

    $sql_usuario = "INSERT INTO Usuario (nombre, apellido, id_ciudad, forma_comunicacion) VALUES ('$nombre', '$apellido', '$ciudad_id', '$forma_comunicacion')";
    if ($mysqli->query($sql_usuario) === TRUE) {
        $usuario_id = $mysqli->insert_id; 


        $sql_receta = "INSERT INTO Receta (titulo, descripcion, ingredientes, preparacion, id_usuario) VALUES ('$titulo', '$descripcion', '$ingredientes', '$preparacion', '$usuario_id')";
        
        if ($mysqli->query($sql_receta) === TRUE) {
            echo "¡Receta compartida con éxito!";
        } else {
            echo "Error al insertar la receta: " . $mysqli->error;
        }
    } else {
        echo "Error al insertar el usuario: " . $mysqli->error;
    }

    $mysqli->close();
}
?>
