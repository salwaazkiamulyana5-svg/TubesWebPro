<?php
session_start();
require 'db.php'; // Ensure the path to db.php is correct

// Handle form submission for creating news
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $user_id = $_SESSION['user_id']; // Assuming user_id is stored in session after login

    $stmt = $pdo->prepare("INSERT INTO berita (title, content, user_id) VALUES (?, ?, ?)");
    $stmt->execute([$title, $content, $user_id]);
    $_SESSION['success'] = "Berita berhasil dikirim dan menunggu persetujuan admin!";
}

// Fetch all approved news articles
$stmt = $pdo->query("SELECT * FROM berita WHERE is_approved = TRUE ORDER BY created_at DESC");
$news_articles = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>CRUD Berita | Mitigasi+</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
<div class="min-h-screen flex flex-col"> 
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex">
                    <div class="flex-shrink-0 flex items-center">
                        <a class="text-xl font-bold text-blue-600">Mitigasi+</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h2 class="text-2xl font-bold mb-6">Tambah Berita Baru</h2>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="mt-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                <span><?php echo $_SESSION['success']; ?></span>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <form action="berita.php" method="POST" class="bg-white shadow rounded-lg p-6 mb-8">
            <div class="space-y-6">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700">Judul Berita</label>
                    <div class="mt-1">
                        <input type="text" id="title" name="title" required
                            class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" />
                    </div>
                </div>

                <div>
                    <label for="content" class="block text-sm font-medium text-gray-700">Konten Berita</label>
                    <div class="mt-1">
                        <textarea id="content" name="content" rows="6" required
                            class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"></textarea>
                    </div>
                </div>

                <div>
                    <button type="submit" name="create"
                        class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Kirim Berita
                    </button>
                </div>
            </div>
        </form>

        <h2 class="text-2xl font-bold mb-6">Daftar Berita</h2>
        <div class="bg-white shadow rounded-lg p-6">
            <div class="grid grid-cols-1 gap-6">
                <?php foreach ($news_articles as $article): ?>
                    <div class="bg-white border rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-300">
                        <div class="p-6">
                            <h3 class="text-xl font-semibold text-gray-900 mb-2"><?php echo htmlspecialchars($article['title']); ?></h3>
                            <div class="prose max-w-none text-gray-600 mb-4">
                                <?php echo htmlspecialchars($article['content']); ?>
                            </div>
                            <div class="flex justify-between items-center text-sm text-gray-500">
                                <div>
                                    <span class="font-medium">Tanggal:</span> <?php echo date('d F Y H:i', strtotime($article['created_at'])); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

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
</script>

</body>
</html>
