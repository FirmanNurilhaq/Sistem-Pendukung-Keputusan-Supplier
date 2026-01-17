<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-xl font-bold mb-4">Manajemen Profil AHP</h1>
    <a href="<?= base_url('profil/baru') ?>" class="bg-blue-600 text-white px-4 py-2 rounded inline-block mb-4">+ Buat Profil Baru</a>
    <table class="w-full border">
        <tr class="bg-gray-100"><th class="p-2">Nama Profil</th><th class="p-2">Deskripsi</th><th class="p-2">Aksi</th></tr>
        <?php foreach($profil as $p): ?>
        <tr class="border-b">
            <td class="p-2"><?= $p['nama_profil'] ?></td>
            <td class="p-2 text-sm text-gray-600"><?= $p['deskripsi'] ?></td>
            <td class="p-2 text-center"><a href="<?= base_url('profil/hapus/'.$p['id_ahp_profil']) ?>" class="text-red-500">Hapus</a></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
<?= $this->endSection() ?>