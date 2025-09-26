<?php
include '../includes/header.php';

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM usuarios WHERE email='$email'";
    $res = mysqli_query($conn, $sql);
    if (mysqli_num_rows($res) > 0) {
        $user = mysqli_fetch_assoc($res);
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['rol'] = $user['rol'];

            if ($user['rol'] == 'usuario') {
                header("Location: index.php");
            } elseif ($user['rol'] == 'admin_usuario') {
                header("Location: admin_usuario.php");
            } elseif ($user['rol'] == 'admin') {
                header("Location: admin.php"); 
            }
            exit;
        }
    } else {
        echo "Usuario no encontrado";
    }
}


?>

<form method="POST">
    Email: <input type="email" name="email" required><br>
    Contraseña: <input type="password" name="password" required><br>
    <button type="submit" name="login">Iniciar Sesión</button>
</form>

<?php include '../includes/footer.php'; ?>