<?php
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Encriptar la contraseña (recomendado)
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarioslogin (email, password) VALUES ('$email', '$password_hash')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Registro exitoso'); window.location='index.html';</script>";
    } else {
        echo "Error al registrar: " . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>
