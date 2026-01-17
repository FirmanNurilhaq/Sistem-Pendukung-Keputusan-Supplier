<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Master Kriteria & Sub Kriteria</h1>
        <p class="text-gray-500 text-sm">Definisikan aspek penilaian dan turunannya.</p>
    </div>

    <form action="<?= base_url('kriteria/store') ?>" method="post" class="flex gap-3 mb-8 bg-indigo-50 p-4 rounded-xl border border-indigo-100">
        <input type="text" name="nama" placeholder="Nama Kriteria Utama (Contoh: Harga)" class="flex-grow border-gray-300 border p-2.5 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none" required>
        <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-lg font-medium transition shadow-sm">
            + Kriteria Utama
        </button>
    </form>

    <div class="grid gap-6">
        <?php foreach($kriteria as $k): ?>
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="font-bold text-gray-800 text-lg flex items-center gap-2">
                    <i class="ph ph-tag text-indigo-500"></i> <?= $k['nama_kriteria'] ?>
                </h3>
                <a href="<?= base_url('kriteria/delete/'.$k['id_kriteria']) ?>" onclick="return confirm('Hapus kriteria ini beserta sub-nya?')" class="text-red-500 hover:text-red-700 text-sm font-medium">Hapus</a>
            </div>

            <div class="p-6">
                <?php if(!empty($k['subs'])): ?>
                <ul class="space-y-2 mb-4">
                    <?php foreach($k['subs'] as $s): ?>
                        <li class="flex justify-between items-center bg-gray-50 px-4 py-2 rounded-lg text-sm text-gray-700 group border border-transparent hover:border-gray-200">
                            <span class="flex items-center gap-2"><div class="w-1.5 h-1.5 bg-indigo-400 rounded-full"></div> <?= $s['nama_sub'] ?></span>
                            <a href="<?= base_url('kriteria/delete_sub/'.$s['id_sub_kriteria']) ?>" class="text-gray-400 hover:text-red-500 opacity-0 group-hover:opacity-100 transition"><i class="ph ph-x-circle text-lg"></i></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <?php else: ?>
                    <p class="text-sm text-gray-400 italic mb-4 ml-2">Belum ada sub kriteria.</p>
                <?php endif; ?>

                <form action="<?= base_url('kriteria/store_sub') ?>" method="post" class="flex gap-2">
                    <input type="hidden" name="kriteria_id" value="<?= $k['id_kriteria'] ?>">
                    <input type="text" name="nama_sub" placeholder="Tambah sub kriteria..." class="flex-grow border border-gray-300 p-2 rounded-lg text-sm focus:border-indigo-500 outline-none bg-gray-50 focus:bg-white transition" required>
                    <button class="bg-gray-800 hover:bg-gray-900 text-white px-3 py-2 rounded-lg text-sm font-medium transition">
                        Tambahkan
                    </button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?= $this->endSection() ?>