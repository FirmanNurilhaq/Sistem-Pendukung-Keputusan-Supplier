<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="max-w-3xl mx-auto">
    <div class="flex justify-between items-end mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Master Supplier</h1>
            <p class="text-gray-500 text-sm">Kelola data toko benang yang akan dinilai.</p>
        </div>
    </div>

    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200 mb-6">
        <form action="<?= base_url('supplier/store') ?>" method="post" class="flex gap-3">
            <div class="flex-grow relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                    <i class="ph ph-storefront"></i>
                </div>
                <input type="text" name="nama" placeholder="Nama Toko Baru..." class="w-full pl-10 border-gray-300 border p-2.5 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition" required>
            </div>
            <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-lg font-medium transition flex items-center gap-2">
                <i class="ph ph-plus-circle"></i> Tambah
            </button>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama Supplier</th>
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if (empty($suppliers)): ?>
                    <tr>
                        <td colspan="2" class="px-6 py-8 text-center text-gray-400">Belum ada data supplier.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($suppliers as $s): ?>
                        <tr class="group hover:bg-gray-50 transition">
                            <td class="px-6 py-3 text-gray-700 font-medium"><?= $s['nama_supplier'] ?></td>
                            <td class="px-6 py-3 text-right">
                                <a href="<?= base_url('supplier/delete/' . $s['id_suppliers']) ?>"
                                    onclick="return confirm('Yakin hapus toko ini? Data penilaian akan hilang.')"
                                    class="text-red-400 hover:text-red-600 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-md text-xs font-medium transition inline-flex items-center gap-1">
                                    <i class="ph ph-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>