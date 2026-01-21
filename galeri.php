<?php
// Folder tempat menyimpan foto
$directory = 'hasil/';
// Mengambil semua file gambar dan mengurutkan berdasarkan waktu terbaru
$images = glob($directory . "*.{jpg,png,jpeg}", GLOB_BRACE);
usort($images, function($a, $b) {
    return filemtime($b) - filemtime($a);
});
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Foto - AJI STUDIO</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-slate-50">
    <nav class="bg-white border-b px-6 py-4 flex justify-between items-center sticky top-0 z-50">
        <div class="font-black text-xl italic text-indigo-600 uppercase">AJI GALLERY</div>
        <a href="index.php" class="text-sm font-bold text-slate-500 hover:text-indigo-600">Ambil Foto Lagi</a>
    </nav>

    <main class="max-w-6xl mx-auto p-6">
        <header class="mb-10 text-center">
            <h1 class="text-4xl font-black text-slate-900 mb-2">Semua Koleksi Foto</h1>
            <p class="text-slate-500">Klik pada foto untuk mengunduh kualitas penuh.</p>
        </header>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            <?php foreach ($images as $image): ?>
                <div class="group relative bg-white p-2 rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <img src="<?php echo $image; ?>" class="w-full aspect-[3/4] object-cover rounded-xl transition group-hover:scale-105">
                    
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                        <a href="<?php echo $image; ?>" download class="bg-white text-indigo-600 p-3 rounded-full shadow-xl hover:bg-indigo-600 hover:text-white transition">
                            <i data-lucide="download"></i>
                        </a>
                        <button onclick="window.open('<?php echo $image; ?>', '_blank')" class="bg-white text-slate-600 p-3 rounded-full shadow-xl hover:bg-slate-100">
                            <i data-lucide="maximize-2"></i>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <script>lucide.createIcons();</script>
</body>
</html>