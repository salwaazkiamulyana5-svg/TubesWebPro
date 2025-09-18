<?php
include 'db.php';

if (!isset($_GET['id'])) {
    header("Location: dasboard_admin.php");
    exit;
}

$id = $_GET['id'];

// Ambil data artikel
$stmt = $pdo->prepare("SELECT * FROM artikel_mitigasi WHERE article_id = ?");
$stmt->execute([$id]);
$artikel = $stmt->fetch();

if (!$artikel) {
    echo "Artikel tidak ditemukan.";
    exit;
}

// Proses update saat form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = $_POST['title'];
    $konten = $_POST['content'];
    $kategori = $_POST['category'];

    $stmt = $pdo->prepare("UPDATE artikel_mitigasi SET title = ?, content = ?, category = ? WHERE article_id = ?");
    $stmt->execute([$judul, $konten, $kategori, $id]);

    header("Location: dasboard_admin.php");
    exit;
}
?>

<!-- Form edit -->
<h2>Edit Artikel</h2>
<form method="POST">
    <label>Judul:</label><br>
    <input type="text" name="title" value="<?= htmlspecialchars($artikel['title']) ?>" required><br><br>

    <label>Konten:</label><br>
    <textarea name="content" rows="6" cols="60" required><?= htmlspecialchars($artikel['content']) ?></textarea><br><br>

    <label>Kategori:</label><br>
    <input type="text" name="category" value="<?= htmlspecialchars($artikel['category']) ?>" required><br><br>

    <button type="submit">Simpan</button>
    <a href="dasboard_admin.php">Kembali</a>
</form>
