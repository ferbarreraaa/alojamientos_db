<?php
include '../includes/header.php';

if(isset($_POST['register'])){
    $nombre = mysqli_real_escape_string($conn, $_POST['nombre']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (nombre, email, password) VALUES ('$nombre', '$email', '$password')";
    if(mysqli_query($conn, $sql)){
        echo "Usuario registrado correctamente. <a href='login.php'>Inicia sesión</a>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<form method="POST">
    Nombre: <input type="text" name="nombre" required><br>
    Email: <input type="email" name="email" required><br>
    Contraseña: <input type="password" name="password" required><br>
    <button type="submit" name="register">Registrarse</button>
</form>

<?php include '../includes/footer.php'; ?>
