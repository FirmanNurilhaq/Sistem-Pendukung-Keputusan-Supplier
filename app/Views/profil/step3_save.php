<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="max-w-lg mx-auto bg-white p-8 rounded shadow text-center">
    <h1 class="text-2xl font-bold mb-4">Selesai!</h1>
    <p class="mb-6">Simpan bobot perhitungan ini sebagai Profil Baru.</p>
    <form action="<?= base_url('profil/save_db') ?>" method="post" class="text-left">
        <label class="block font-bold mb-1">Nama Profil</label>
        <input type="text" name="nama" class="w-full border p-2 rounded mb-4" placeholder="Misal: Cari Murah" required>
        
        <label class="block font-bold mb-1">Deskripsi</label>
        <textarea name="desc" class="w-full border p-2 rounded mb-6"></textarea>
        
        <button class="w-full bg-green-600 text-white py-3 rounded font-bold">Simpan</button>
    </form>
</div>
<?= $this->endSection() ?>