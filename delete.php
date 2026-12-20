<?php
include 'db.php';
if (!isset($_SESSION['id'])) {
    header("Location:login.php");
}

if (isset($_GET['id'])) {

    $sql = $conn->prepare("delete from plants where id = ?");
    $sql->bind_param("s", $_GET['id']);
    if ($sql->execute()) {
        header("Location:dashboard.php");
    }
}
