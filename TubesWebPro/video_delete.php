<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $pdo->prepare("DELETE FROM Video_mitigasi WHERE video_id = ?");
    $stmt->execute([$id]);

    header("Location: dasboard_admin.php");
    exit;
}
?>