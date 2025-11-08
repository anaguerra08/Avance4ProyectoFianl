<?php
include("db.php");

// Verificar si se envió el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Evitar inyección SQL
    $email = mysqli_real_escape_string($conn, $email);
    $password = mysqli_real_escape_string($conn, $password);

    // Consulta a la base de datos
    $sql = "SELECT * FROM usuarioslogin WHERE email='$email' AND password='$password'";
    $resultado = mysqli_query($conn, $sql);

    if (mysqli_num_rows($resultado) == 1) {
        // Usuario encontrado
        echo "<script>alert('Inicio de sesión exitoso'); window.location='bienvenido.html';</script>";
    } else {
        // Usuario no encontrado
        echo "<script>alert('Correo o contraseña incorrectos'); window.location='index.html';</script>";
    }
}

mysqli_close($conn);
?>
