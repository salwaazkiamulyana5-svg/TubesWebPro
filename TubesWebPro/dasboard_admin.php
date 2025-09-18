<?php
include 'db.php';

$stmt = $pdo->query("SELECT * FROM artikel_mitigasi ORDER BY created_at DESC");
$artikel = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
          <a href="admin_beranda.php" class="border-transparent text-gray-500 hover:border-blue-500 hover:text-blue-600 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
            Beranda
          </a>
          <a href="dasboard_admin.php" class="border-transparent text-gray-500 hover:border-blue-500 hover:text-blue-600 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
            Dasboard Admin
          </a>
        </div>
      </div>
      <div class="hidden sm:ml-6 sm:flex sm:items-center">
        <!-- Jika sudah login -->
        <div class="ml-3 relative">
          <button type="button" class="bg-white rounded-full flex text-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500" id="user-menu-button">
            <div class="h-8 w-8 rounded-full bg-blue-600 flex items-center justify-center text-white font-semibold">
              A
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

<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Dashboard Admin</h1>
   <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <!-- Pending News Card -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Berita Pending</p>
                    <p class="text-lg font-semibold text-gray-800">total</p>
                </div>
            </div>
        </div>

        <!-- Total News Card -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Berita</p>
                    <p class="text-lg font-semibold text-gray-800">total</p>
                </div>
            </div>
        </div>

        <!-- Total Mitigasi Card -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Mitigasi</p>
                    <p class="text-lg font-semibold text-gray-800">total</p>
                </div>
            </div>
        </div>

        <!-- Total Tas Siaga Card -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Tas Siaga</p>
                    <p class="text-lg font-semibold text-gray-800">total</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow mb-8">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">Aksi Cepat</h2>
        </div>
        <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="berita.php" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Tambah Berita
            </a>
            <a href="artikel_tambah.php" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Tambah Mitigasi Artikel
            </a>
            <a href="video_tambah.php" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Tambah Mitigasi Video
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow">
  <div class="px-6 py-4 border-b border-gray-200">
    <h2 class="text-lg font-medium text-gray-900">Berita Terbaru</h2>
  </div>
  <div class="p-6">
    <!-- Jika tidak ada berita -->
    <!-- <p class="text-gray-500 text-center py-4">Tidak ada berita</p> -->

    <!-- Jika ada berita -->


<div class="overflow-x-auto">
  <table class="min-w-full divide-y divide-gray-200">
    <thead class="bg-gray-50">
      <tr>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Penulis</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
      </tr>
    </thead>
    <tbody class="bg-white divide-y divide-gray-200">
      <?php
        $stmt = $pdo->query("SELECT b.*, u.username FROM berita b JOIN users u ON b.user_id = u.user_id ORDER BY b.created_at DESC");
        while ($row = $stmt->fetch()) {
          $statusLabel = $row['is_approved'] ? 'Disetujui' : 'Pending';
          $statusColor = $row['is_approved'] ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800';
          $createdAt = date('d/m/Y H:i', strtotime($row['created_at']));
      ?>
      <tr>
        <td class="px-6 py-4 whitespace-nowrap">
          <div class="text-sm font-medium text-gray-900"><?= htmlspecialchars($row['title']) ?></div>
        </td>
        <td class="px-6 py-4 whitespace-nowrap">
          <div class="text-sm text-gray-500"><?= htmlspecialchars($row['username']) ?></div>
        </td>
        <td class="px-6 py-4 whitespace-nowrap">
          <div class="text-sm text-gray-500"><?= $createdAt ?></div>
        </td>
        <td class="px-6 py-4 whitespace-nowrap">
          <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $statusColor ?>">
            <?= $statusLabel ?>
          </span>
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
          <?php if (!$row['is_approved']): ?>
            <a href="setujui_berita.php?id=<?= $row['berita_id'] ?>" class="text-green-600 hover:text-green-900 mr-3">Setujui</a>
          <?php endif; ?>
          <a href="edit_berita.php?id=<?= $row['berita_id'] ?>" class="text-blue-600 hover:text-blue-900 mr-3">Edit</a>
          <a href="hapus_berita.php?id=<?= $row['berita_id'] ?>" class="text-red-600 hover:text-red-900" onclick="return confirm('Apakah Anda yakin ingin menghapus berita ini?')">Hapus</a>
        </td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</div>

<?php
$stmt = $pdo->query("SELECT * FROM artikel_mitigasi ORDER BY created_at DESC");
$artikel = $stmt->fetchAll();
?>

<div class="bg-white rounded-lg shadow">
  <div class="px-6 py-4 border-b border-gray-200">
    <h2 class="text-lg font-medium text-gray-900">Daftar Artikel</h2>
  </div>
  <div class="p-6">
    <!-- ARTIKEL -->
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          <?php foreach ($artikel as $a): ?>
            <tr>
              <td class="py-2 px-4"><?= htmlspecialchars($a['title']) ?></td>
              <td class="py-2 px-4"><?= htmlspecialchars($a['category']) ?></td>
              <td class="py-2 px-4 space-x-2">
                <a href="artikel_edit.php?id=<?= $a['article_id'] ?>" class="text-blue-600 hover:text-blue-900">Edit</a>
                <a href="artikel_delete.php?id=<?= $a['article_id'] ?>"
                   class="text-red-600 hover:text-red-900"
                   onclick="return confirm('Apakah Anda yakin ingin menghapus artikel ini?')">
                  Hapus
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>


<?php
$stmt = $pdo->query("SELECT * FROM video_mitigasi ORDER BY created_at DESC");
$video = $stmt->fetchAll();
?>

<div class="bg-white rounded-lg shadow">
  <div class="px-6 py-4 border-b border-gray-200">
    <h2 class="text-lg font-medium text-gray-900">Daftar Video</h2>
  </div>
  <div class="p-6">
    <!-- Video -->
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          <?php foreach ($video as $v): ?>
            <tr>
              <td class="py-2 px-4"><?= htmlspecialchars($v['title']) ?></td>
              <td class="py-2 px-4"><?= htmlspecialchars($v['category']) ?></td>
              <td class="py-2 px-4 space-x-2">
                <a href="video_edit.php?id=<?= $v['video_id'] ?>" class="text-blue-600 hover:text-blue-900">Edit</a>
                <a href="video_delete.php?id=<?= $v['video_id'] ?>"
                   class="text-red-600 hover:text-red-900"
                   onclick="return confirm('Apakah Anda yakin ingin menghapus video ini?')">
                  Hapus
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

  </div>
</div>
</div>
</div>


   </div> <!-- End of min-h-screen div -->
    <footer class="bg-blue-600 text-white mt-auto">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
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
                        <a href="https://twitter.com/BpbdPalu" class="hover:text-gray-200">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://www.instagram.com/bpbd.kotapalu" class="hover:text-gray-200">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="mt-8 pt-8 border-t border-blue-500 text-center text-sm">
                <p>&copy; 2025 MITIGASI+ . All rights reserved.</p>
            </div>
        </div>
    </footer>
    <script>
        // Initialize Feather Icons
        feather.replace();
        
        // Mobile menu toggle
        document.querySelector('[aria-controls="mobile-menu"]').addEventListener('click', function() {
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenu.classList.toggle('hidden');
        });
    </script>
    <script>
  document.addEventListener('DOMContentLoaded', function () {
    const userMenuButton = document.getElementById('user-menu-button');
    const userMenu = document.getElementById('user-menu');
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');

    if (userMenuButton && userMenu) {
      userMenuButton.addEventListener('click', () => {
        userMenu.classList.toggle('hidden');
      });
    }

    if (mobileMenuButton && mobileMenu) {
      mobileMenuButton.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
      });
    }

    document.addEventListener('click', (event) => {
      if (userMenu && !userMenuButton.contains(event.target) && !userMenu.contains(event.target)) {
        userMenu.classList.add('hidden');
      }
    });
  });
</script>
</body>
</html>
