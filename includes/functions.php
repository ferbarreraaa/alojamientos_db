<?php
function isAdmin()
{
    return isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin';
}

function redirectIfNotLogged()
{
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}
