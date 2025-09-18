<?php
require 'db.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $user_id = $_SESSION['user_id']; // Assuming user_id is stored in session after login

}

$artikel_mitigasi = [];
$video_mitigasi = [];

try {
    $stmtArtikel = $pdo->query("SELECT * FROM artikel_mitigasi ORDER BY created_at DESC");
    $artikel_mitigasi = $stmtArtikel->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "<p class='text-red-500'>Gagal memuat artikel: " . $e->getMessage() . "</p>";
}

try {
    $stmtVideo = $pdo->query("SELECT * FROM video_mitigasi ORDER BY created_at DESC");
    $video_mitigasi = $stmtVideo->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "<p class='text-red-500'>Gagal memuat video: " . $e->getMessage() . "</p>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Mitigasi | Mitigasi+</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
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
  <!-- Artikel Mitigasi -->
  <section class="mb-12">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Artikel Mitigasi</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php if (empty($artikel_mitigasi)): ?>
        <p class="text-gray-500">Belum ada artikel mitigasi tersedia.</p>
      <?php else: ?>
        <?php foreach ($artikel_mitigasi as $artikel): ?>
          <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <div class="p-5">
              <h3 class="text-xl font-semibold text-gray-900 mb-2"><?= htmlspecialchars($artikel['title']) ?></h3>
              <p class="text-sm text-gray-500 mb-3"><?= htmlspecialchars($artikel['category']) ?></p>
              <p class="text-gray-700 text-sm"><?= nl2br(htmlspecialchars($artikel['content'])) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </section>

  <!-- Video Mitigasi -->
  <section>
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Video Mitigasi</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php if (empty($video_mitigasi)): ?>
        <p class="text-gray-500">Belum ada video mitigasi tersedia.</p>
      <?php else: ?>
        <?php foreach ($video_mitigasi as $video): ?>
          <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <div class="aspect-w-16 aspect-h-9">
            <iframe class="w-full h-48" src="<?= htmlspecialchars($video['video_url']) ?>" frameborder="0" allowfullscreen></iframe>
            </div>
            <div class="p-5">
              <h3 class="text-xl font-semibold text-gray-900 mb-2"><?= htmlspecialchars($video['title']) ?></h3>
              <p class="text-sm text-gray-500 mb-3"><?= htmlspecialchars($video['category']) ?></p>
              <p class="text-gray-700 text-sm"><?= nl2br(htmlspecialchars($video['description'])) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </section>
</div>

<footer class="bg-blue-600 text-white mt-12">
  <div class="max-w-7xl mx-auto py-6 px-4">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      <div>
        <h3 class="text-lg font-semibold mb-4">MITIGASI+</h3>
        <p class="text-sm">Platform mitigasi bencana untuk Kota Palu yang membantu masyarakat dalam mempersiapkan diri menghadapi bencana.</p>
      </div>
      <div>
        <h3 class="text-lg font-semibold mb-4">Kontak Darurat</h3>
        <ul class="text-sm space-y-2">
          <li>BPBD Kota Palu: 0451-4131091</li>
          <li>PMI Kota Palu: 0451-421173</li>
          <li>Polresta Palu: 0451-421100</li>
        </ul>
      </div>
      <div>
        <h3 class="text-lg font-semibold mb-4">Ikuti Kami</h3>
        <div class="flex space-x-4">
          <a href="https://twitter.com/BpbdPalu" class="hover:text-gray-200"><i class="fab fa-twitter"></i></a>
          <a href="https://www.instagram.com/bpbd.kotapalu" class="hover:text-gray-200"><i class="fab fa-instagram"></i></a>
        </div>
      </div>
    </div>
    <div class="mt-8 pt-6 border-t border-blue-500 text-center text-sm">
      <p>&copy; 2025 MITIGASI+ . All rights reserved.</p>
    </div>
  </div>
</footer>

</body>
</html>
