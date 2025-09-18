<?php
session_start();
require '../koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$checked_items = isset($_POST['item_ids']) ? $_POST['item_ids'] : [];

// Ambil semua item dari database
$item_query = "SELECT item_id FROM tas_siaga_item";
$item_result = $conn->query($item_query);

while ($row = $item_result->fetch_assoc()) {
    $item_id = $row['item_id'];
    $is_checked = in_array($item_id, $checked_items) ? 1 : 0;

    // Gunakan INSERT ... ON DUPLICATE KEY UPDATE
    $stmt = $conn->prepare("
        INSERT INTO user_tas_siaga (user_id, item_id, is_checked)
        VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE is_checked = VALUES(is_checked), updated_at = CURRENT_TIMESTAMP
    ");
    $stmt->bind_param("iii", $user_id, $item_id, $is_checked);
    $stmt->execute();
}

header("Location: tas_siaga.php?status=success");
exit();
