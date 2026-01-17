<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="max-w-4xl mx-auto text-center py-12">
    <div class="mb-8">
        <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">Metode AHP Rating</span>
    </div>
    <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-4 tracking-tight">
        Sistem Pendukung Keputusan <br> <span class="text-indigo-600">Pemilihan Toko Benang</span>
    </h1>
    <p class="text-lg text-gray-600 mb-10 max-w-2xl mx-auto leading-relaxed">
        Aplikasi ini membantu bagian pengadaan untuk menentukan supplier benang terbaik berdasarkan kriteria harga, kualitas, dan pelayanan.
    </p>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-2xl mx-auto">
        <a href="<?= base_url('banding') ?>" class="group bg-white p-8 rounded-2xl shadow-sm hover:shadow-xl border border-gray-100 transition duration-300 transform hover:-translate-y-1">
            <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-blue-600 group-hover:text-white transition">
                <i class="ph ph-pencil-simple text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Admin Input</h3>
            <p class="text-gray-500 text-sm">Input fakta lapangan & bandingkan kinerja antar toko.</p>
        </a>

        <a href="<?= base_url('rekomendasi') ?>" class="group bg-indigo-600 p-8 rounded-2xl shadow-md hover:shadow-xl border border-indigo-600 transition duration-300 transform hover:-translate-y-1">
            <div class="w-14 h-14 bg-white/20 text-white rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="ph ph-trophy text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold text-white mb-2">User Rekomendasi</h3>
            <p class="text-indigo-100 text-sm">Cari supplier terbaik berdasarkan preferensi kebutuhan Anda.</p>
        </a>
    </div>
</div>

<?= $this->endSection() ?>