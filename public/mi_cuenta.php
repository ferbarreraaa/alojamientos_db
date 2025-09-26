<?php
include '../includes/header.php';
include '../includes/functions.php';
redirectIfNotLogged();

if ($_SESSION['rol'] == 'usuario') {
    $usuario_id = $_SESSION['user_id'];
    $sql = "SELECT a.*, ua.id as ua_id 
            FROM alojamientos a
            JOIN usuario_alojamientos ua ON a.id = ua.alojamiento_id
            WHERE ua.usuario_id='$usuario_id'";
    $result = mysqli_query($conn, $sql);
?>

    <h1>Mis Alojamientos</h1>
    <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <div class="col">
                <div class="card h-100 border-primary">
                    <img src="../images/<?php echo $row['imagen']; ?>" class="card-img-top" alt="">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $row['nombre']; ?></h5>
                        <p class="card-text"><?php echo $row['descripcion']; ?></p>
                        <p class="fw-bold text-success">Precio: $<?php echo $row['precio']; ?></p>
                        <a href="eliminar.php?id=<?php echo $row['ua_id']; ?>" class="btn btn-danger btn-sm">Eliminar</a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

<?php
}
?>