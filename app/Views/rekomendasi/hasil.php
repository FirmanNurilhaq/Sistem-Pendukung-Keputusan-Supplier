<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Hasil Rekomendasi</h1>
        <p class="text-gray-500">Berdasarkan profil: <span class="font-semibold text-indigo-600 bg-indigo-50 px-2 py-1 rounded"><?= $profil['nama_profil'] ?></span></p>
    </div>
    <a href="<?= base_url('rekomendasi') ?>" class="text-sm font-medium text-gray-500 hover:text-indigo-600 flex items-center gap-1 transition">
        <i class="ph ph-arrow-left"></i> Ganti Profil
    </a>
</div>

<?php
// Memisahkan 3 Teratas
$top3 = array_slice($hasil, 0, 3);
$others = array_slice($hasil, 3);
?>

<?php if (!empty($top3)): ?>
    <div class="mb-12">
        <div class="flex items-center gap-2 mb-6">
            <i class="ph ph-crown text-yellow-500 text-2xl"></i>
            <h2 class="text-xl font-bold text-gray-800">3 Rekomendasi Terbaik</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-end">
            <?php if (isset($top3[1])): ?>
                <div class="order-2 md:order-1 bg-white rounded-2xl shadow-sm border border-gray-200 p-6 flex flex-col items-center text-center transform hover:-translate-y-1 transition duration-300">
                    <div class="w-12 h-12 rounded-full bg-gray-200 text-gray-600 flex items-center justify-center text-lg font-bold mb-3 border-4 border-white shadow">#2</div>
                    <h3 class="font-bold text-gray-800 text-lg mb-1"><?= $top3[1]['nama'] ?></h3>
                    <p class="text-2xl font-extrabold text-gray-400"><?= number_format($top3[1]['skor'], 4) ?></p>
                    <div class="w-full bg-gray-100 h-1.5 rounded-full mt-3 overflow-hidden">
                        <div class="bg-gray-400 h-full" style="width: <?= ($top3[1]['skor'] / $top3[0]['skor']) * 100 ?>%"></div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (isset($top3[0])): ?>
                <div class="order-1 md:order-2 bg-gradient-to-b from-indigo-600 to-indigo-800 rounded-2xl shadow-lg shadow-indigo-200 p-8 flex flex-col items-center text-center transform scale-105 z-10 relative">
                    <div class="absolute -top-6">
                        <i class="ph ph-trophy-fill text-yellow-400 text-5xl drop-shadow-md"></i>
                    </div>
                    <div class="mt-6 text-indigo-200 text-sm font-semibold uppercase tracking-wider mb-2">Pilihan Terbaik</div>
                    <h3 class="font-bold text-white text-2xl mb-2"><?= $top3[0]['nama'] ?></h3>
                    <p class="text-4xl font-extrabold text-white mb-4"><?= number_format($top3[0]['skor'], 4) ?></p>
                    <span class="bg-white/20 text-white px-4 py-1 rounded-full text-sm backdrop-blur-sm">Sangat Direkomendasikan</span>
                </div>
            <?php endif; ?>

            <?php if (isset($top3[2])): ?>
                <div class="order-3 md:order-3 bg-white rounded-2xl shadow-sm border border-gray-200 p-6 flex flex-col items-center text-center transform hover:-translate-y-1 transition duration-300">
                    <div class="w-12 h-12 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center text-lg font-bold mb-3 border-4 border-white shadow">#3</div>
                    <h3 class="font-bold text-gray-800 text-lg mb-1"><?= $top3[2]['nama'] ?></h3>
                    <p class="text-2xl font-extrabold text-orange-400"><?= number_format($top3[2]['skor'], 4) ?></p>
                    <div class="w-full bg-gray-100 h-1.5 rounded-full mt-3 overflow-hidden">
                        <div class="bg-orange-400 h-full" style="width: <?= ($top3[2]['skor'] / $top3[0]['skor']) * 100 ?>%"></div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<?php if (!empty($others)): ?>
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex items-center gap-2">
            <i class="ph ph-list-dashes text-gray-500"></i>
            <h3 class="font-bold text-gray-700">Daftar Peringkat Lainnya</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-xs text-gray-500 uppercase tracking-wider border-b border-gray-100">
                        <th class="px-6 py-3 font-medium">Rank</th>
                        <th class="px-6 py-3 font-medium">Nama Toko</th>
                        <th class="px-6 py-3 font-medium text-right">Skor (Nilai Akhir)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php $rank = 4;
                    foreach ($others as $h): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-medium text-gray-400">#<?= $rank++ ?></td>
                            <td class="px-6 py-4 text-gray-700 font-medium"><?= $h['nama'] ?></td>
                            <td class="px-6 py-4 text-right">
                                <div class="font-bold text-gray-600"><?= number_format($h['skor'], 4) ?></div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>