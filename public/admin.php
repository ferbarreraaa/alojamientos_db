<?php
include '../includes/header.php';
include '../includes/functions.php';
redirectIfNotLogged();

if($_SESSION['rol'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

$sql = "SELECT * FROM alojamientos";
$result = mysqli_query($conn, $sql);
?>

<h1>Panel Admin</h1>

<a href="agregar_alojamiento.php" class="btn btn-success mb-3">Agregar Nuevo Alojamiento</a>

<table class="table table-bordered table-striped">
    <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Precio</th>
            <th>Imagen</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['nombre']; ?></td>
            <td><?php echo $row['descripcion']; ?></td>
            <td><?php echo $row['precio']; ?></td>
            <td><img src="../images/<?php echo $row['imagen']; ?>" width="80"></td>
            <td>
                <a href="editar_alojamiento.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Actualizar</a>
                <a href="eliminar.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include '../includes/footer.php'; ?>
