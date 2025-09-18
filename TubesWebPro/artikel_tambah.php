<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    die("Akses ditolak. Anda belum login.");
}

if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $category = $_POST['category'];
    $user_id = $_SESSION['user_id'];

    // Query menggunakan PDO
    $stmt = $pdo->prepare("INSERT INTO artikel_mitigasi (title, content, category, user_id) 
                           VALUES (:title, :content, :category, :user_id)");
    $stmt->execute([
        ':title' => $title,
        ':content' => $content,
        ':category' => $category,
        ':user_id' => $user_id
    ]);

    header("Location: dasboard_admin.php");
    exit;
}
?>



<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Artikel</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-6">
  <h1 class="text-2xl font-bold mb-6">Tambah Artikel Mitigasi</h1>

  <form method="POST" class="bg-white shadow-md p-6 rounded space-y-4 max-w-xl mx-auto">
    <div>
      <label class="block text-sm font-medium">Judul</label>
      <input type="text" name="title" required class="w-full border rounded px-3 py-2 mt-1">
    </div>
    <div>
      <label class="block text-sm font-medium">Kategori</label>
      <input type="text" name="category" required class="w-full border rounded px-3 py-2 mt-1">
    </div>
    <div>
      <label class="block text-sm font-medium">Konten</label>
      <textarea name="content" rows="6" required class="w-full border rounded px-3 py-2 mt-1"></textarea>
    </div>
    <div class="flex justify-end space-x-2">
      <a href="admin_mitigasi.php" class="px-4 py-2 bg-gray-500 text-white rounded">Batal</a>
      <button type="submit" name="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
    </div>
  </form>
</body>
</html>
