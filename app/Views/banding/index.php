<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Perbandingan Supplier (Fakta Lapangan)</h1>
        <p class="text-gray-500">Admin wajib menilai kinerja antar toko untuk setiap sub kriteria di bawah ini.</p>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-gray-800 text-white text-xs uppercase tracking-wider">
                    <th class="p-4 font-medium">Kriteria</th>
                    <th class="p-4 font-medium">Sub Kriteria</th>
                    <th class="p-4 font-medium text-center">Status Data</th>
                    <th class="p-4 font-medium text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach($subs as $s): ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="p-4 font-semibold text-gray-600 text-sm"><?= $s['nama_kriteria'] ?></td>
                    <td class="p-4 text-gray-800 font-medium"><?= $s['nama_sub'] ?></td>
                    <td class="p-4 text-center">
                        <?php if($s['status'] == 'Sudah Ada Data'): ?>
                            <span class="inline-flex items-center gap-1 bg-green-100 text-green-700 px-2.5 py-1 rounded-full text-xs font-bold border border-green-200">
                                <i class="ph ph-check"></i> Selesai
                            </span>
                        <?php else: ?>
                            <span class="inline-flex items-center gap-1 bg-red-50 text-red-600 px-2.5 py-1 rounded-full text-xs font-bold border border-red-100">
                                <i class="ph ph-warning-circle"></i> Kosong
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="p-4 text-right">
                        <a href="<?= base_url('banding/form/'.$s['id_sub_kriteria']) ?>" class="inline-flex items-center gap-1 bg-white border border-indigo-200 text-indigo-600 hover:bg-indigo-600 hover:text-white px-3 py-1.5 rounded-lg text-sm font-medium transition shadow-sm">
                            <i class="ph ph-scales"></i> Nilai
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>