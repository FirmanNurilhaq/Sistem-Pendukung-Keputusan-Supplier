<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK AHP - Pemilihan Toko Benang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col font-sans text-gray-800">

    <nav class="bg-indigo-700 shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-6 py-3 flex justify-between items-center">
            <a href="<?= base_url('/') ?>" class="flex items-center gap-2 text-white font-bold text-xl tracking-tight">
                <i class="ph ph-yarn text-2xl"></i>
                SPK TOKO
            </a>
            
            <div class="hidden md:flex items-center space-x-6 text-sm font-medium text-indigo-100">
                <a href="<?= base_url('kriteria') ?>" class="hover:text-white transition">Data Kriteria</a>
                <span class="text-indigo-400">|</span>
                <a href="<?= base_url('supplier') ?>" class="hover:text-white transition">Data Supplier</a>
                
                <a href="<?= base_url('banding') ?>" class="flex items-center gap-1 hover:text-white transition ml-4 border-l border-indigo-500 pl-6">
                    <i class="ph ph-scales"></i> Banding (Admin)
                </a>
                <a href="<?= base_url('rekomendasi') ?>" class="bg-white text-indigo-700 px-4 py-2 rounded-full font-bold shadow hover:bg-indigo-50 transition transform hover:scale-105 ml-4 flex items-center gap-2">
                    <i class="ph ph-magnifying-glass"></i> Cari Rekomendasi
                </a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-6 py-8 flex-grow">
        <?php if(session()->getFlashdata('success')): ?>
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm flex items-center justify-between animate-fade-in-down">
                <div class="flex items-center gap-2">
                    <i class="ph ph-check-circle text-xl"></i>
                    <span><?= session()->getFlashdata('success') ?></span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-green-800 hover:text-green-900">&times;</button>
            </div>
        <?php endif; ?>
        
        <?= $this->renderSection('content') ?>
    </div>

    <footer class="bg-white border-t mt-auto py-6 text-center text-sm text-gray-500">
        <p>&copy; <?= date('Y') ?> Sistem Pendukung Keputusan - Metode AHP Rating</p>
    </footer>

</body>
</html>