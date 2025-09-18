<?php
include 'db.php';

if (!isset($_GET['id'])) {
    header("Location: dasboard_admin.php");
    exit;
}

$id = $_GET['id'];

// Ambil data artikel
$stmt = $pdo->prepare("SELECT * FROM video_mitigasi WHERE video_id = ?");
$stmt->execute([$id]);
$video = $stmt->fetch();

if (!$video) {
    echo "Video tidak ditemukan.";
    exit;
}

// Proses update saat form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = $_POST['title'];
    $deskripsi = $_POST['description'];
    $url = $_POST['video_url'];
    $kategori = $_POST['category'];

    $stmt = $pdo->prepare("UPDATE video_mitigasi SET title = ?, description = ?, video_url = ?,  category = ? WHERE video_id = ?");
    $stmt->execute([$judul, $deskripsi, $url, $kategori, $id]);

    header("Location: dasboard_admin.php");
    exit;
}
?>

<!-- Form edit -->
<h2>Edit video</h2>
<form method="POST">
    <label>Judul:</label><br>
    <input type="text" name="title" value="<?= htmlspecialchars($video['title']) ?>" required><br><br>

    <label>deskripsi:</label><br>
    <textarea name="content" rows="6" cols="60" required><?= htmlspecialchars($video['description']) ?></textarea><br><br>

     <label>URL Video:</label><br>
    <input type="text" name="video_url" value="<?= htmlspecialchars($video['video_url']) ?>"><br><br>

    <label>Kategori:</label><br>
    <input type="text" name="category" value="<?= htmlspecialchars($video['category']) ?>" required><br><br>

    <button type="submit">Simpan</button>
    <a href="dasboard_admin.php">Kembali</a>
</form>
