<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $pdo->prepare("DELETE FROM berita WHERE berita_id = ?");
    $stmt->execute([$id]);

    header("Location: dasboard_admin.php");
    exit;
}
?>
