<?php
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include '../includes/db.php';
include '../includes/functions.php';

if (!isAdmin() && $_SESSION['rol'] != 'admin_usuario') {
    header("Location: ../login.php");
    exit;
}

if (isset($_POST['agregar'])) {
    $nombre = mysqli_real_escape_string($conn, $_POST['nombre']);
    $descripcion = mysqli_real_escape_string($conn, $_POST['descripcion']);
    $precio = $_POST['precio'];

    if(isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0){
        $imagen = $_FILES['imagen']['name'];
        $tmp = $_FILES['imagen']['tmp_name'];
        move_uploaded_file($tmp, "../images/$imagen");
    } else {
        $imagen = ''; 
    }

    $sql = "INSERT INTO alojamientos (nombre, descripcion, imagen, precio) 
            VALUES ('$nombre', '$descripcion', '$imagen', '$precio')";
    
    if(mysqli_query($conn, $sql)){
        if($_SESSION['rol'] == 'admin_usuario'){
            header("Location: admin_usuario.php");
        } else {
            header("Location: mi_cuenta.php");
        }
        exit;
    } else {
        echo "Error al agregar: " . mysqli_error($conn);
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="container mt-5">
    <h2>Agregar Alojamiento</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" name="nombre" id="nombre" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea name="descripcion" id="descripcion" class="form-control" rows="4" required></textarea>
        </div>

        <div class="mb-3">
            <label for="precio" class="form-label">Precio</label>
            <input type="number" step="0.01" name="precio" id="precio" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="imagen" class="form-label">Imagen</label>
            <input type="file" name="imagen" id="imagen" class="form-control">
        </div>

        <button type="submit" name="agregar" class="btn btn-success">Agregar Alojamiento</button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
