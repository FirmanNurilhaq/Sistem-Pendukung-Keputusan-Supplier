<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="max-w-5xl mx-auto">
    <div class="flex items-center gap-4 mb-6">
        <a href="<?= base_url('banding') ?>" class="w-10 h-10 flex items-center justify-center bg-white border border-gray-200 rounded-full hover:bg-gray-50 text-gray-600 transition shadow-sm">
            <i class="ph ph-arrow-left text-xl"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Input Matriks Perbandingan</h1>
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <span>Aspek Penilaian:</span>
                <span class="font-bold bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded text-xs uppercase tracking-wide border border-indigo-200"><?= $sub['nama_sub'] ?></span>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
        <form action="<?= base_url('banding/save') ?>" method="post">
            <input type="hidden" name="sub_id" value="<?= $sub['id_sub_kriteria'] ?>">
            
            <div class="overflow-x-auto rounded-lg border border-gray-200 mb-6">
                <table class="w-full text-sm whitespace-nowrap">
                    <thead>
                        <tr class="bg-gray-50 text-gray-500 border-b border-gray-200">
                            <th class="p-3 text-left w-1/4">Toko A (Kiri)</th>
                            <th class="p-3 text-center w-1/2">Intensitas Kepentingan</th>
                            <th class="p-3 text-left w-1/4">Toko B (Kanan)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        <?php 
                        $n = count($suppliers);
                        for($i=0; $i<$n; $i++): 
                            for($j=$i+1; $j<$n; $j++): 
                                $a = $suppliers[$i]; 
                                $b = $suppliers[$j];
                        ?>
                        <tr class="hover:bg-indigo-50/30 transition">
                            <td class="p-3 font-semibold text-gray-700 text-right pr-6"><?= $a['nama_supplier'] ?></td>
                            <td class="p-2">
                                <select name="nilai[<?= $a['id_suppliers'] ?>][<?= $b['id_suppliers'] ?>]" class="w-full border-gray-300 border p-2 rounded focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 text-center bg-gray-50 focus:bg-white shadow-sm">
                                    <option value="1" class="font-bold">1 - Sama Penting</option>
                                    <optgroup label="Toko A Lebih Unggul">
                                        <option value="3">3 - <?= $a['nama_supplier'] ?> Sedikit Lebih</option>
                                        <option value="5">5 - <?= $a['nama_supplier'] ?> Jelas Lebih</option>
                                        <option value="7">7 - <?= $a['nama_supplier'] ?> Sangat Lebih</option>
                                        <option value="9">9 - <?= $a['nama_supplier'] ?> Mutlak</option>
                                    </optgroup>
                                    <optgroup label="Toko B Lebih Unggul">
                                        <option value="0.3333">1/3 - <?= $b['nama_supplier'] ?> Sedikit Lebih</option>
                                        <option value="0.2">1/5 - <?= $b['nama_supplier'] ?> Jelas Lebih</option>
                                        <option value="0.1428">1/7 - <?= $b['nama_supplier'] ?> Sangat Lebih</option>
                                        <option value="0.1111">1/9 - <?= $b['nama_supplier'] ?> Mutlak</option>
                                    </optgroup>
                                </select>
                            </td>
                            <td class="p-3 font-semibold text-gray-700 pl-6"><?= $b['nama_supplier'] ?></td>
                        </tr>
                        <?php endfor; endfor; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="flex justify-end">
                <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-lg font-bold shadow-lg shadow-indigo-200 transition transform hover:-translate-y-0.5 flex items-center gap-2">
                    <i class="ph ph-floppy-disk text-xl"></i> Simpan & Hitung Bobot
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>