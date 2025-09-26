<?php include '../includes/header.php'; ?>

<h1 class="mb-4">Alojamientos</h1>

<div class="row row-cols-1 row-cols-md-3 g-4">
    <?php
    $sql = "SELECT * FROM alojamientos";
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)):
    ?>
        <div class="col">
            <div class="card h-100">
                <img src="../images/<?php echo $row['imagen']; ?>" class="card-img-top" alt="<?php echo $row['nombre']; ?>">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $row['nombre']; ?></h5>
                    <p class="card-text"><?php echo $row['descripcion']; ?></p>
                    <p class="text-primary fw-bold">Precio: $<?php echo $row['precio']; ?></p>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="agregar.php?id=<?php echo $row['id']; ?>" class="btn btn-success">Agregar a mi cuenta</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-primary">Inicia sesión para agregar</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<?php include '../includes/footer.php'; ?>