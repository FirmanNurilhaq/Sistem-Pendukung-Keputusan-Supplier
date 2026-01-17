<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="max-w-6xl mx-auto">
    <div class="text-center mb-10">
        <h1 class="text-3xl font-bold text-gray-900">Mulai Pencarian</h1>
        <p class="text-gray-500 mt-2">Pilih skenario kebutuhan atau buat kriteria baru.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <a href="<?= base_url('profil/baru') ?>" class="group border-2 border-dashed border-gray-300 bg-gray-50 rounded-xl p-8 flex flex-col items-center justify-center text-center hover:border-indigo-500 hover:bg-indigo-50 transition duration-200">
            <div class="w-16 h-16 bg-white rounded-full shadow-sm flex items-center justify-center mb-4 text-gray-400 group-hover:text-indigo-600 transition">
                <i class="ph ph-plus text-3xl"></i>
            </div>
            <h3 class="font-bold text-lg text-gray-600 group-hover:text-indigo-700">Buat Kriteria Baru</h3>
            <p class="text-xs text-gray-400 mt-1">Sesuaikan bobot prioritas sendiri</p>
        </a>

        <?php foreach($profil as $p): ?>
        <a href="<?= base_url('rekomendasi/hasil/'.$p['id_ahp_profil']) ?>" class="relative bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-lg hover:border-indigo-200 transition duration-300 flex flex-col h-full group">
            <div class="absolute top-4 right-4 text-gray-300 group-hover:text-indigo-500">
                <i class="ph ph-chart-bar text-2xl"></i>
            </div>
            <h3 class="font-bold text-xl text-gray-800 mb-2 group-hover:text-indigo-700"><?= $p['nama_profil'] ?></h3>
            <p class="text-sm text-gray-500 mb-6 flex-grow"><?= $p['deskripsi'] ?></p>
            
            <div class="mt-auto pt-4 border-t border-gray-100 flex items-center justify-between text-indigo-600 font-semibold text-sm">
                <span>Gunakan Profil Ini</span>
                <i class="ph ph-arrow-right group-hover:translate-x-1 transition"></i>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</div>
<?= $this->endSection() ?>