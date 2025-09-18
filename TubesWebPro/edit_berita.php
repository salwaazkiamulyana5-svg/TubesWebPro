<?php
include 'db.php';

if (!isset($_GET['id'])) {
    header("Location: berita.php");
    exit;
}

$id = $_GET['id'];

// Ambil data berita berdasarkan id
$stmt = $pdo->prepare("SELECT * FROM berita WHERE berita_id = ?");
$stmt->execute([$id]);
$berita = $stmt->fetch();

if (!$berita) {
    echo "Berita tidak ditemukan.";
    exit;
}

// Proses update saat form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = $_POST['title'];
    $konten = $_POST['content'];

    $stmt = $pdo->prepare("UPDATE berita SET title = ?, content = ? WHERE berita_id = ?");
    $stmt->execute([$judul, $konten, $id]);

    header("Location: dasboard_admin.php");
    exit;
}
?>

<!-- HTML form edit -->
<h2>Edit Berita</h2>
<form method="POST">
    <label>Judul:</label><br>
    <input type="text" name="title" value="<?= htmlspecialchars($berita['title']) ?>" required><br><br>

    <label>Konten:</label><br>
    <textarea name="content" rows="6" cols="50" required><?= htmlspecialchars($berita['content']) ?></textarea><br><br>

    <button type="submit">Simpan</button>
    <a href="dasboard_admin.php">Kembali</a>
</form>
