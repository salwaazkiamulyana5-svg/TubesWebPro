<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $user_id = $_SESSION['user_id']; // Assuming user_id is stored in session after login

}
$stmt = $pdo->query("SELECT * FROM berita WHERE is_approved = TRUE ORDER BY created_at DESC");
$news_articles = $stmt->fetchAll();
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

<div class="bg-white">
    <!-- Hero Section -->
    <div class="relative bg-gradient-to-r from-blue-600 to-blue-800">
        <div class="max-w-7xl mx-auto py-16 px-4 sm:py-24 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl">
                    Selamat Datang di MITIGASI+
                <p class="mt-6 max-w-2xl mx-auto text-xl text-blue-100">
                    Platform mitigasi bencana untuk Kota Palu yang membantu masyarakat dalam mempersiapkan diri
                    menghadapi bencana.
                </p>
            </div>
        </div>
    </div>

<!-- Weather Section -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white shadow-lg rounded-lg p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-900 flex items-center">
                <i class="fas fa-cloud-sun mr-3 text-blue-500"></i>
                Cuaca di Kota Palu
            </h2>
            <span class="text-sm text-gray-500">Diperbarui: 16:02, 07 Jun 2025</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Current Weather -->
            <div class="lg:col-span-2 bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-thermometer-half mr-2 text-blue-600"></i>
                    Cuaca Saat Ini
                </h3>
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 mr-6">
                            <img src="http://openweathermap.org/img/wn/03d@4x.png" alt="Weather icon" class="w-20 h-20">
                        </div>
                        <div>
                            <p class="text-4xl font-bold text-gray-900 mb-1">31°C</p>
                            <p class="text-lg text-gray-700 capitalize mb-2">Berawan</p>
                            <p class="text-sm text-gray-600">Terasa seperti 34°C</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="grid grid-cols-1 gap-3">
                            <div class="flex items-center justify-end">
                                <i class="fas fa-tint mr-2 text-blue-500"></i>
                                <span class="text-sm text-gray-600">Kelembaban: <strong>75%</strong></span>
                            </div>
                            <div class="flex items-center justify-end">
                                <i class="fas fa-gauge-high mr-2 text-gray-500"></i>
                                <span class="text-sm text-gray-600">Tekanan: <strong>1008 hPa</strong></span>
                            </div>
                            <div class="flex items-center justify-end">
                                <i class="fas fa-wind mr-2 text-green-500"></i>
                                <span class="text-sm text-gray-600">Angin: <strong>4 m/s</strong></span>
                            </div>
                            <div class="flex items-center justify-end">
                                <i class="fas fa-eye mr-2 text-purple-500"></i>
                                <span class="text-sm text-gray-600">Jarak Pandang: <strong>9 km</strong></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Weather Info -->
            <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-info-circle mr-2 text-green-600"></i>
                    Info Tambahan
                </h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Matahari Terbit</span>
                        <span class="text-sm font-medium text-gray-900">06:00</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Matahari Terbenam</span>
                        <span class="text-sm font-medium text-gray-900">18:00</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Suhu Min/Max</span>
                        <span class="text-sm font-medium text-gray-900">28°C / 33°C</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Tutupan Awan</span>
                        <span class="text-sm font-medium text-gray-900">60%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Latest News Section -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white shadow-lg rounded-lg p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-900 flex items-center">
                <i class="fas fa-newspaper mr-3 text-blue-500"></i>
                Berita Terkini
            </h2>
            <a href="berita.php"
               class="text-blue-600 hover:text-blue-500 flex items-center text-sm transition-transform duration-200 hover:translate-x-1">
                Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>

        <!-- Berita Card -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Ulangi div ini untuk setiap berita -->
             <?php foreach ($news_articles as $article): ?>
            <div class="bg-white border rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 hover:transform hover:scale-105">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">
                        <?php echo htmlspecialchars($article['title']); ?>
                    </h3>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                        <?php echo htmlspecialchars($article['content']); ?>
                    </p>
                    <div class="flex justify-between items-center text-sm text-gray-500">
                        <span class="flex items-center">
                            <i class="fas fa-calendar mr-1"></i>
                             <span class="font-medium">Tanggal:</span> <?php echo date('d F Y H:i', strtotime($article['created_at'])); ?>
                        </span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Jika tidak ada berita -->
        <!--
        <div class="text-center text-gray-500 py-8">
            <i class="fas fa-newspaper text-4xl mb-4"></i>
            <p>Belum ada berita terkini yang tersedia.</p>
        </div>
        -->
    </div>
</div>

<!-- Quick Access Section -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-lg p-8 text-white">
        <h2 class="text-2xl font-bold mb-6 text-center">Akses Cepat Mitigasi Bencana</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <a href="berita.php" class="bg-white bg-opacity-20 rounded-lg p-4 text-center hover:bg-opacity-30 transition-all duration-300">
                <i class="fas fa-book text-2xl mb-2"></i>
                <p class="font-semibold">Panduan Bencana</p>
            </a>
            <a href="mitigasi.php" class="bg-white bg-opacity-20 rounded-lg p-4 text-center hover:bg-opacity-30 transition-all duration-300">
                <i class="fas fa-map text-2xl mb-2"></i>
                <p class="font-semibold">Mitigasi Bencana</p>
            </a>
            <a href="layanan_darurat.php" class="bg-white bg-opacity-20 rounded-lg p-4 text-center hover:bg-opacity-30 transition-all duration-300">
                <i class="fas fa-phone text-2xl mb-2"></i>
                <p class="font-semibold">Emergency Call</p>
            </a>
            <a href="tas_siaga.php" class="bg-white bg-opacity-20 rounded-lg p-4 text-center hover:bg-opacity-30 transition-all duration-300">
                <i class="fas fa-briefcase text-2xl mb-2"></i>
                <p class="font-semibold">Tas Siaga</p>
            </a>
            <a href="notifikasi.php" class="bg-white bg-opacity-20 rounded-lg p-4 text-center hover:bg-opacity-30 transition-all duration-300">
                <i class="fas fa-bell text-2xl mb-2"></i>
                <p class="font-semibold">Notifikasi</p>
            </a>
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
