<?php
include 'db.php';
session_start();

if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $video_url = $_POST['video_url'];
    $user_id = $_SESSION['user_id']; // pastikan user sudah login

    mysqli_query($conn, "INSERT INTO video_mitigasi (title, description, category, video_url, user_id) VALUES ('$title', '$description', '$category', '$video_url', $user_id)");
    header("Location: dashboard_admin.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Video</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-6">
  <h1 class="text-2xl font-bold mb-6">Tambah Video Mitigasi</h1>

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
      <label class="block text-sm font-medium">URL Video (YouTube Embed Link)</label>
      <input type="text" name="video_url" required class="w-full border rounded px-3 py-2 mt-1">
    </div>
    <div>
      <label class="block text-sm font-medium">Deskripsi</label>
      <textarea name="description" rows="5" required class="w-full border rounded px-3 py-2 mt-1"></textarea>
    </div>
    <div class="flex justify-end space-x-2">
      <a href="admin_mitigasi.php" class="px-4 py-2 bg-gray-500 text-white rounded">Batal</a>
      <button type="submit" name="submit" class="px-4 py-2 bg-green-600 text-white rounded">Simpan</button>
    </div>
  </form>
</body>
</html>
