<?php
include '../includes/db.php';
include '../includes/functions.php';
redirectIfNotLogged();

if(!in_array($_SESSION['rol'], ['admin','admin_usuario'])){
    header("Location: ../index.php");
    exit;
}

$id = $_GET['id'] ?? 0;

$sql = "SELECT * FROM alojamientos WHERE id='$id'";
$res = mysqli_query($conn, $sql);

if(mysqli_num_rows($res) == 0){
    echo "Alojamiento no encontrado.";
    exit;
}

$alojamiento = mysqli_fetch_assoc($res);

if(isset($_POST['update'])){
    $nombre = mysqli_real_escape_string($conn, $_POST['nombre']);
    $descripcion = mysqli_real_escape_string($conn, $_POST['descripcion']);
    $precio = $_POST['precio'];

    if(isset($_FILES['imagen']) && $_FILES['imagen']['name'] != ''){
        $imagen = $_FILES['imagen']['name'];
        $tmp = $_FILES['imagen']['tmp_name'];
        move_uploaded_file($tmp, "../images/$imagen");

        $sql_update = "UPDATE alojamientos SET nombre='$nombre', descripcion='$descripcion', precio='$precio', imagen='$imagen' WHERE id='$id'";
    } else {
        $sql_update = "UPDATE alojamientos SET nombre='$nombre', descripcion='$descripcion', precio='$precio' WHERE id='$id'";
    }

    if(mysqli_query($conn, $sql_update)){
        header("Location: ../mi_cuenta.php");
        exit;
    } else {
        echo "Error al actualizar: " . mysqli_error($conn);
    }
}
?>

<?php include '../../includes/header.php'; ?>

<h2>Editar Alojamiento</h2>

<form action="" method="POST" enctype="multipart/form-data" class="mb-4">
    <div class="mb-3">
        <label>Nombre</label>
        <input type="text" name="nombre" class="form-control" value="<?php echo $alojamiento['nombre']; ?>" required>
    </div>
    <div class="mb-3">
        <label>Descripción</label>
        <textarea name="descripcion" class="form-control" required><?php echo $alojamiento['descripcion']; ?></textarea>
    </div>
    <div class="mb-3">
        <label>Precio</label>
        <input type="number" step="0.01" name="precio" class="form-control" value="<?php echo $alojamiento['precio']; ?>" required>
    </div>
    <div class="mb-3">
        <label>Imagen actual</label><br>
        <img src="../../images/<?php echo $alojamiento['imagen']; ?>" width="120"><br><br>
        <label>Cambiar Imagen</label>
        <input type="file" name="imagen" class="form-control">
    </div>
    <button type="submit" name="update" class="btn btn-primary">Actualizar</button>
</form>

<?php include '../../includes/footer.php'; ?>
