<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $user_id = $_SESSION['user_id']; // Assuming user_id is stored in session after login

}

// Cek login user
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Handle penyimpanan checklist
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $checkedItems = $_POST['item_ids'] ?? [];

    // Hapus data lama user
    $pdo->prepare("DELETE FROM user_tas_siaga WHERE user_id = ?")->execute([$user_id]);

    // Simpan data baru
    $stmt = $pdo->prepare("INSERT INTO user_tas_siaga (user_id, item_id, is_checked) VALUES (?, ?, 1)");
    foreach ($checkedItems as $item_id) {
        $stmt->execute([$user_id, $item_id]);
    }
  }


// Ambil item tas siaga + status checklist user
$stmt = $pdo->prepare("
    SELECT i.item_id, i.name, i.category, i.description, i.is_essential,
           COALESCE(u.is_checked, 0) AS is_checked
    FROM tas_siaga_item i
    LEFT JOIN user_tas_siaga u ON i.item_id = u.item_id AND u.user_id = ?
");
$stmt->execute([$user_id]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register | Mitigasi+</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/feather-icons"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<head>
<body class="bg-gray-50">
<div class="min-h-screen flex flex-col"> 
  <!-- Navbar -->
  <nav class="bg-white shadow-lg sticky top-0 z-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between h-16">
      <div class="flex">
        <div class="flex-shrink-0 flex items-center">
          <a class="text-xl font-bold text-blue-600">
            Mitigasi+
          </a>
        </div>
        <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
          <a href="dashboard.php" class="border-transparent text-gray-500 hover:border-blue-500 hover:text-blue-600 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
            Beranda
          </a>
          <a href="berita.php" class="border-transparent text-gray-500 hover:border-blue-500 hover:text-blue-600 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
            Berita
          </a>
          <a href="mitigasi.php" class="border-transparent text-gray-500 hover:border-blue-500 hover:text-blue-600 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
            Mitigasi
          </a>
          <a href="tas_siaga.php" class="border-transparent text-gray-500 hover:border-blue-500 hover:text-blue-600 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
            Tas Siaga
          </a>
        </div>
      </div>
      <div class="hidden sm:ml-6 sm:flex sm:items-center">
        <!-- Jika sudah login -->
        <div class="ml-3 relative">
          <button type="button" class="bg-white rounded-full flex text-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500" id="user-menu-button">
            <div class="h-8 w-8 rounded-full bg-blue-600 flex items-center justify-center text-white font-semibold">
              U
            </div>
          </button>
          <div class="hidden origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-white ring-1 ring-black ring-opacity-5" id="user-menu">
            <a href="profile.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profil</a>
            <a href="logout.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Logout</a>
          </div>
        </div>
      </div>
    </div>
  </div>
  </nav>

  <div class="max-w-6xl mx-auto py-10 px-4">
    <h2 class="text-3xl font-bold mb-6 text-blue-700">Checklist Tas Siaga Bencana</h2>

    <form method="POST" action="tas_siaga.php">
      <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-lg shadow">
          <thead class="bg-blue-600 text-white">
            <tr>
              <th class="px-4 py-2">Checklist</th>
              <th class="px-4 py-2">Nama Item</th>
              <th class="px-4 py-2">Kategori</th>
              <th class="px-4 py-2">Deskripsi</th>
              <th class="px-4 py-2">Wajib</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($items as $item): ?>
            <tr class="border-t">
              <td class="px-4 py-2 text-center">
                <input type="checkbox" name="item_ids[]" value="<?= $item['item_id'] ?>" <?= $item['is_checked'] ? 'checked' : '' ?>>
              </td>
              <td class="px-4 py-2"><?= htmlspecialchars($item['name']) ?></td>
              <td class="px-4 py-2"><?= htmlspecialchars($item['category']) ?></td>
              <td class="px-4 py-2"><?= htmlspecialchars($item['description']) ?></td>
              <td class="px-4 py-2 text-center"><?= $item['is_essential'] ? '✅' : '❌' ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <button type="submit" class="mt-6 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Simpan Checklist</button>
    </form>
  </div>
</body>
</html>
