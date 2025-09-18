<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $pdo->prepare("UPDATE berita SET is_approved = 1 WHERE berita_id = ?");
    $stmt->execute([$id]);

    header("Location: dasboard_admin.php");
    exit;
}
?>
